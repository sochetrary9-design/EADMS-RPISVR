<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser;

class StaffPdfParserService
{
    /**
     * Supports both clean Khmer Unicode month names and legacy Word->PDF CMap variants.
     */
    private const KHMER_MONTHS = [
        'មករា'       => 1,
        'មក្រា'      => 1,
        'កុម្ភៈ'     => 2,
        'កុម្ភះ'     => 2,
        'ក្ុមភៈ'    => 2,
        'ក្ុមភះ'    => 2,
        'មីនា'       => 3,
        'មិនា'       => 3,
        'មេសា'       => 4,
        'ឈមសា'       => 4,
        'ឧសភា'       => 5,
        'មិថុនា'     => 6,
        'មិងុនា'     => 6,
        'កក្កដា'     => 7,
        'ក្ក្កដា'    => 7,
        'សីហា'       => 8,
        'សើហា'       => 8,
        'កញ្ញា'      => 9,
        'ក្ញ្ញា'     => 9,
        'តុលា'       => 10,
        'ត្ុលា'      => 10,
        'វិច្ឆិកា'   => 11,
        'វិេឆិកា'   => 11,
        'វិេឆិោ'    => 11,
        'ធ្នូ'        => 12,
        'ធនូ'        => 12,
    ];

    /**
     * Canonical clean Khmer specialization terms matched against clean & legacy PDF text.
     */
    private const KNOWN_SPECIALIZATIONS = [
        'វិទ្យាសាស្ត្រកុំព្យូទ័រ' => [
            'វិទ្យាសាស្ត្រកុំព្យូទ័រ',
            'វិទ្យាសាស្ដ្រកុំព្យូទ័រ',
            'វិទាសាន្ទ្សដក្ុាំពយូទ័រ',
            'វិទាសា្សតក្ុាំពយូទ័រ',
            'វិទាសា្សដក្ុាំពយូទ័រ',
            'វិទាសាស្ត្រកុំព្យូទ័រ',
            'Computer Science',
        ],
        'បច្ចេកវិទ្យាព័ត៌មាន'    => ['បច្ចេកវិទ្យាព័ត៌មាន', 'បច្ចេកវិទ្យាព័ត៌មានវិទ្យា', 'Information Technology'],
        'រចនាគេហទំព័រ'           => ['ជំនាញរចនាគេហទំព័រ', 'រចនាគេហទំព័រ', 'Web Design', 'Web Development'],
        'វិស្វកម្មសូហ្វវែរ'       => ['វិស្វកម្មសូហ្វវែរ', 'Software Engineering'],
        'អគ្គិសនី'                => ['ជំនាញអគ្គិសនី', 'អគ្គិសនី', 'Electrical'],
        'មេកានិច'                => ['ជំនាញមេកានិច', 'មេកានិច', 'Mechanical'],
        'គណនេយ្យ'                => ['គណនេយ្យ', 'Accounting'],
    ];

    /**
     * Extract text from a PDF file on disk and parse structured profile fields.
     *
     * @return array<string, string|null>
     */
    public function parse(string $absolutePdfPath, ?string $originalFilename = null): array
    {
        if (!is_file($absolutePdfPath)) {
            return [];
        }

        try {
            $parser  = new Parser();
            $pdf     = $parser->parseFile($absolutePdfPath);
            $rawText = (string) $pdf->getText();
        } catch (\Throwable) {
            return [];
        }

        if (trim($rawText) === '') {
            return [];
        }

        return $this->parseText($rawText, $originalFilename);
    }

    /**
     * Parse structured staff profile fields from extracted PDF text.
     *
     * @return array<string, string|null>
     */
    public function parseText(string $rawText, ?string $originalFilename = null): array
    {
        $text = $this->normalizeText($rawText);

        $employmentType = $this->extractEmploymentType($text, $originalFilename);
        $position       = $this->extractPosition($text, $employmentType);

        return array_filter([
            'gender'          => $this->extractGender($text),
            'date_of_birth'   => $this->extractDateOfBirth($text),
            'phone'           => $this->extractPhone($text),
            'email'           => $this->extractEmail($text),
            'full_name_en'    => $this->extractLatinName($text),
            'employment_type' => $employmentType,
            'position'        => $position,
            'highest_degree'  => $this->extractEducationLevel($text),
            'specialization'  => $this->extractSpecialization($text),
            'join_date'       => $this->extractStartDate($text),
        ], static fn ($value) => $value !== null && $value !== '');
    }

    /**
     * Populate only blank/placeholder fields on UserProfile and User from parsed data.
     *
     * @param  array<string, string|null>  $parsed
     * @return array<int, string> Human-readable Khmer labels of fields that were updated.
     */
    public function fillEmptyProfileFields(UserProfile $profile, User $user, array $parsed): array
    {
        return $this->fillProfileFields($profile, $user, $parsed, false);
    }

    /**
     * Populate UserProfile and User fields from parsed PDF data.
     * When $overwriteExisting is true, every non-empty parsed value replaces existing data.
     *
     * @param  array<string, string|null>  $parsed
     * @param  array<int, string>  $forceFields Field keys that may overwrite DB defaults on initial creation.
     * @return array<int, string> Human-readable Khmer labels of fields that were updated.
     */
    public function fillProfileFields(
        UserProfile $profile,
        User $user,
        array $parsed,
        bool $overwriteExisting = false,
        array $forceFields = []
    ): array {
        $filledLabels = [];

        if (!empty($parsed['gender']) && ($overwriteExisting || in_array('gender', $forceFields, true) || empty($profile->gender))) {
            $profile->gender = $parsed['gender'];
            $filledLabels[]  = 'ភេទ';
        }

        if (!empty($parsed['date_of_birth']) && ($overwriteExisting || in_array('date_of_birth', $forceFields, true) || empty($profile->date_of_birth))) {
            $profile->date_of_birth = $parsed['date_of_birth'];
            $filledLabels[]         = 'ថ្ងៃខែឆ្នាំកំណើត';
        }

        if (!empty($parsed['phone']) && ($overwriteExisting || in_array('phone', $forceFields, true) || $this->isEmptyOrPlaceholderPhone($profile->phone))) {
            $profile->phone = Str::limit($parsed['phone'], 20, '');
            $filledLabels[] = 'លេខទូរស័ព្ទ';
        }

        if (!empty($parsed['full_name_en']) && ($overwriteExisting || in_array('full_name_en', $forceFields, true) || $this->isEmptyValue($profile->full_name_en))) {
            $profile->full_name_en = Str::limit($parsed['full_name_en'], 150, '');
            $filledLabels[]        = 'ឈ្មោះជាអក្សរឡាតាំង';
        }

        if (!empty($parsed['highest_degree']) && ($overwriteExisting || in_array('highest_degree', $forceFields, true) || $this->isEmptyValue($profile->highest_degree))) {
            $profile->highest_degree = Str::limit($parsed['highest_degree'], 100, '');
            $filledLabels[]          = 'កម្រិតវប្បធម៌';
        }

        if (!empty($parsed['specialization']) && ($overwriteExisting || in_array('specialization', $forceFields, true) || $this->isEmptyValue($profile->specialization))) {
            $profile->specialization = Str::limit($parsed['specialization'], 150, '');
            $filledLabels[]          = 'ជំនាញឯកទេស';
        }

        if (!empty($parsed['join_date']) && ($overwriteExisting || in_array('join_date', $forceFields, true) || empty($profile->join_date))) {
            $profile->join_date = $parsed['join_date'];
            $filledLabels[]     = 'ថ្ងៃចូលបម្រើការងារ';
        }

        if (!empty($parsed['employment_type']) && ($overwriteExisting || in_array('employment_type', $forceFields, true) || $this->shouldUpdateEmploymentType($profile, $parsed['employment_type']))) {
            $profile->employment_type = $parsed['employment_type'];
            $filledLabels[]           = 'ក្របខ័ណ្ឌការងារ';
        }

        if ($profile->isDirty()) {
            $profile->save();
        }

        $userDirty = false;

        if (!empty($parsed['email']) && ($overwriteExisting || in_array('email', $forceFields, true) || $this->shouldReplaceUserEmail($user))) {
            $candidateEmail = mb_strtolower(trim($parsed['email']), 'UTF-8');
            $alreadyUsed    = User::where('email', $candidateEmail)
                ->where('user_id', '!=', $user->user_id)
                ->exists();

            if (!$alreadyUsed) {
                $user->email    = $candidateEmail;
                $userDirty      = true;
                $filledLabels[] = 'អ៊ីមែល';
            }
        }

        if (!empty($parsed['position']) && ($overwriteExisting || in_array('position', $forceFields, true) || $this->isEmptyValue($user->position))) {
            $user->position = Str::limit($parsed['position'], 150, '');
            $userDirty      = true;
            $filledLabels[] = 'មុខតំណែង';
        }

        if ($userDirty) {
            $user->save();
        }

        return $filledLabels;
    }

    public function normalizeKhmerDigits(string $value): string
    {
        return strtr($value, [
            '០' => '0',
            '១' => '1',
            '២' => '2',
            '៣' => '3',
            '៤' => '4',
            '៥' => '5',
            '៦' => '6',
            '៧' => '7',
            '៨' => '8',
            '៩' => '9',
        ]);
    }

    private function normalizeText(string $rawText): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $rawText);
        $text = str_replace("\u{200B}", '', $text);
        $text = $this->normalizeKhmerDigits($text);

        // Word-exported Khmer PDFs frequently wrap dependent vowels/diacritics onto an isolated newline (e.g., "ធន\nូ\n")
        $text = preg_replace('/\r?\n+([\x{17B6}-\x{17D3}\x{17DD}]+)\r?\n?/u', '$1', $text) ?? $text;
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace("/\n{3,}/u", "\n\n", $text) ?? $text;

        return trim($text);
    }

    private function extractGender(string $text): ?string
    {
        $checkedMarks = '(?:☑|✓|✔|■|●|☒|||þ|\[x\]|\(x\))';

        if (preg_match('/' . $checkedMarks . '\s*(?:ស្រី|ស្សី)|(?:ស្រី|ស្សី)\s*' . $checkedMarks . '/iu', $text)) {
            return 'Female';
        }

        if (preg_match('/' . $checkedMarks . '\s*(?:ប្រុស|ស្បុស)|(?:ប្រុស|ស្បុស)\s*' . $checkedMarks . '/iu', $text)) {
            return 'Male';
        }

        if (preg_match('/(?:ភេទ|ឈេទ|Gender)\s*[:៖]?\s*(ស្រី|ស្សី|Female)(?![A-Za-z\p{Khmer}])/iu', $text)) {
            return 'Female';
        }

        if (preg_match('/(?:ភេទ|ឈេទ|Gender)\s*[:៖]?\s*(ប្រុស|ស្បុស|Male)(?![A-Za-z\p{Khmer}])/iu', $text)) {
            return 'Male';
        }

        // Fallback for floating Word textboxes where gender sits without the ភេទ label (e.g. "រើ សុច្ិស្ត ស្រី")
        $personalSection = $this->slicePersonalSection($text);
        if (preg_match('/(?:^|[\t\s])(ស្រី|ស្សី)(?![\p{Khmer}]|\s*(?:ចំនួន|ច្ាំនួន|នាក់))/mu', $personalSection)) {
            return 'Female';
        }
        if (preg_match('/(?:^|[\t\s])(ប្រុស|ស្បុស)(?![\p{Khmer}]|\s*(?:ចំនួន|ច្ាំនួន|នាក់))/mu', $personalSection)) {
            return 'Male';
        }

        return null;
    }

    private function extractDateOfBirth(string $text): ?string
    {
        $minYear = 1940;
        $maxYear = (int) date('Y') - 14;

        $monthPattern = implode('|', array_map(static fn ($k) => preg_quote($k, '/'), array_keys(self::KHMER_MONTHS)));

        // 1. Khmer dotted/spaced format: ថ្ងៃទី......09........ ខ្ម...ក្ញ្ញា........ ឆ្ន ាំ.....2005
        if (preg_match('/(?:ថ្ងៃ\s*ទី|ថ្ងៃទី)[\s\.]*(\d{1,2})[\s\.]*(?:ខែ|ខ្ម)[\s\.]*([^\d\s\.\/\-]+|\d{1,2})[\s\.]*(?:ឆ្នាំ|ឆ្ន\s*ាំ)[\s\.]*(\d{4})/u', $text, $m)) {
            $day   = (int) $m[1];
            $month = $this->resolveMonth($m[2]);
            $year  = (int) $m[3];
            if ($month && $year >= $minYear && $year <= $maxYear && checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        // 2. Khmer month format without "ថ្ងៃទី ... ខែ ...": 09 កញ្ញា 2005
        if (preg_match('/\b(\d{1,2})\s+(' . $monthPattern . ')\s+(\d{4})\b/u', $text, $m)) {
            $day   = (int) $m[1];
            $month = $this->resolveMonth($m[2]);
            $year  = (int) $m[3];
            if ($month && $year >= $minYear && $year <= $maxYear && checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        // 3. Numeric dd/mm/yyyy or yyyy-mm-dd near birth-date labels, excluding ID card validity lines
        $personalSection = $this->slicePersonalSection($text);
        $scopes          = [];
        if (preg_match('/(?:ថ្ងៃខែឆ្នាំកំណើត|ថ្ងៃកំណើត|ក្ាំឈ\s*ីត្|Date of Birth|DOB)[^\n]{0,100}/iu', $personalSection, $near)) {
            $scopes[] = $near[0];
        }
        $scopes[] = $personalSection;

        foreach ($scopes as $scope) {
            if (preg_match('/\b(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})\b/', $scope, $m)) {
                $y  = (int) $m[1];
                $mo = (int) $m[2];
                $d  = (int) $m[3];
                if ($y >= $minYear && $y <= $maxYear && checkdate($mo, $d, $y)) {
                    return sprintf('%04d-%02d-%02d', $y, $mo, $d);
                }
            }

            if (preg_match('/\b(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})\b/', $scope, $m)) {
                $d  = (int) $m[1];
                $mo = (int) $m[2];
                $y  = (int) $m[3];
                if ($y >= $minYear && $y <= $maxYear && checkdate($mo, $d, $y)) {
                    return sprintf('%04d-%02d-%02d', $y, $mo, $d);
                }
            }
        }

        return null;
    }

    private function resolveMonth(string $rawMonth): ?int
    {
        $cleaned = trim($rawMonth, " \t\n\r\0\x0B.");
        if (ctype_digit($cleaned)) {
            $num = (int) $cleaned;
            return ($num >= 1 && $num <= 12) ? $num : null;
        }

        return self::KHMER_MONTHS[$cleaned] ?? null;
    }

    private function extractPhone(string $text): ?string
    {
        $phonePattern    = '/(?:\+855[\s\-\.]?|0)(?:1\d|2\d|3\d|6\d|7\d|8\d|9\d)(?:[\s\-\.]?\d){6,8}\b/';
        $personalSection = $this->slicePersonalSection($text);

        if (preg_match('/(?:លេខទូរស័ព្ទ|ទូរស័ព្ទ|ទូរសព្ទ|ឈេមទូរសពា|Phone|Tel|Mobile)[^\n]{0,120}/iu', $personalSection, $near)) {
            if (preg_match($phonePattern, $near[0], $m)) {
                return preg_replace('/\s+/', ' ', trim($m[0])) ?: null;
            }
        }

        if (preg_match($phonePattern, $personalSection, $m)) {
            return preg_replace('/\s+/', ' ', trim($m[0])) ?: null;
        }

        if (preg_match($phonePattern, $text, $m)) {
            return preg_replace('/\s+/', ' ', trim($m[0])) ?: null;
        }

        return null;
    }

    private function extractEmail(string $text): ?string
    {
        $emailPattern    = '/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/';
        $personalSection = $this->slicePersonalSection($text);

        if (preg_match('/(?:អ៊ីមែល|អុីខ្ម៉ែេ|E-?mail|Gmail)[^\n]{0,120}/iu', $personalSection, $near)) {
            if (preg_match($emailPattern, $near[0], $m)) {
                return mb_strtolower($m[0], 'UTF-8');
            }
        }

        if (preg_match($emailPattern, $personalSection, $m)) {
            return mb_strtolower($m[0], 'UTF-8');
        }

        if (preg_match($emailPattern, $text, $m)) {
            return mb_strtolower($m[0], 'UTF-8');
        }

        return null;
    }

    private function extractLatinName(string $text): ?string
    {
        // Format A: - ឈ្ម ោះជាអក្សរពុមពទាតាំង ឈោត្តនាម...SAN... នាមមលួន SOKPANHA
        if (preg_match('/(?:ជាអក្សរ(?:ពុម្ព|ពុមព)?(?:ឡាតាំង|ទាតាំង)|អក្សរឡាតាំង|Latin\s+Name|Name\s+in\s+Latin|Full\s*Name\s*\(?EN\)?)\)?[^\n]{0,180}/iu', $text, $lineMatch)) {
            $line = preg_replace('/\b(?:Gender|DOB|Phone|Tel|Email|Date|Name|in|Latin|Full)\b/i', ' ', $lineMatch[0]) ?? $lineMatch[0];
            if (preg_match_all('/[A-Za-z][A-Za-z\-\']{1,40}/', $line, $tokens)) {
                $parts = array_values(array_filter(array_map(static fn ($w) => trim($w, '.'), $tokens[0]), static fn ($w) => mb_strlen($w) >= 2));
                if (count($parts) > 0) {
                    return implode(' ', $parts);
                }
            }
        }

        // Format B: Name: SAN SOKPANHA
        if (preg_match('/(?:Name)\s*[:៖]\s*([A-Za-z][A-Za-z\s\.\-\']{2,80})/u', $text, $m)) {
            $candidate = trim(preg_replace('/\s+/', ' ', $m[1]) ?? '');
            if (mb_strlen($candidate) >= 3) {
                return $candidate;
            }
        }

        // Format C: Standalone uppercase Latin name line in floating Word textboxes (e.g. "RY SOCHETRA")
        $personalSection = $this->slicePersonalSection($text);
        if (preg_match_all('/^\s*([A-Z]{2,20}(?:\s+[A-Z]{2,20}){1,3})\s*$/mu', $personalSection, $matches)) {
            foreach ($matches[1] as $line) {
                $candidate = trim(preg_replace('/\s+/', ' ', $line) ?? '');
                if (!in_array($candidate, ['RPISVR'], true)) {
                    return $candidate;
                }
            }
        }

        return null;
    }

    private function extractEmploymentType(string $text, ?string $originalFilename = null): ?string
    {
        // Check explicit body text first so មន្ត្រីកិច្ចសន្យា vs គ្រូកិច្ចសន្យា matches faithfully
        if (preg_match('/(?:មន្ត្រីកិច្ចសន្យា|មន្រ្តីកិច្ចសន្យា|ម្នដើក្ិច្ចសនា|មន្ទ្នតីកិច្ចសន្យា)/u', $text)) {
            return 'មន្ត្រីកិច្ចសន្យា';
        }

        if (preg_match('/(?:គ្រូកិច្ចសន្យា|ស្រូក្ិេចសនា)/u', $text)) {
            return 'គ្រូកិច្ចសន្យា';
        }

        $filename = (string) ($originalFilename ?? '');
        if (preg_match('/(?:មន្ត្រីកិច្ចសន្យា|មន្រ្តីកិច្ចសន្យា)/u', $filename)) {
            return 'មន្ត្រីកិច្ចសន្យា';
        }

        if (preg_match('/គ្រូកិច្ចសន្យា/u', $filename)) {
            return 'គ្រូកិច្ចសន្យា';
        }

        $combined = $filename . "\n" . $text;

        if (preg_match('/(?:កិច្ចសន្យា|ក្ិច្ចសនា|ក្ិេចសនា)/u', $combined)) {
            return 'មន្ត្រីកិច្ចសន្យា';
        }

        if (preg_match('/បុគ្គលិកអចិន្ត្រៃយ៍/u', $combined)) {
            return 'បុគ្គលិកអចិន្ត្រៃយ៍';
        }

        if (preg_match('/មន្ត្រីរាជការ(?!\s*នេះ)/u', $combined)) {
            return 'មន្ត្រីរាជការ';
        }

        return null;
    }

    private function extractPosition(string $text, ?string $employmentType): ?string
    {
        // Check work history section ច.១ / explicit labels first
        if (preg_match('/(?:មុខតំណែង|តួនាទី|Position)\s*[:៖]\s*([^\n\r\.]{2,80})/iu', $text, $m)) {
            $val = $this->cleanExtractedFragment($m[1]);
            if ($val !== null && !str_contains($val, 'ជាំនាញ')) {
                return $val;
            }
        }

        if (preg_match('/(?:មន្ត្រីកិច្ចសន្យា|មន្រ្តីកិច្ចសន្យា|ម្នដើក្ិច្ចសនា)/u', $text)) {
            return 'មន្ត្រីកិច្ចសន្យា';
        }

        if (preg_match('/(?:គ្រូកិច្ចសន្យា|ស្រូក្ិេចសនា)/u', $text)) {
            return 'គ្រូកិច្ចសន្យា';
        }

        return $employmentType;
    }

    private function extractEducationLevel(string $text): ?string
    {
        $degreeLabelPattern = '/(?:កម្រិតវប្បធម៌ខ្ពស់បំផុត|កម្រិតវប្បធម៌|កម្រិតសិក្សា|សញ្ញាបត្រខ្ពស់បំផុត|Education\s*Level|Highest\s*Degree)\s*[:៖]\s*([^\n\r]+)/iu';
        if (preg_match($degreeLabelPattern, $text, $m)) {
            $val = $this->cleanExtractedFragment($m[1]);
            if ($val !== null && !str_contains($val, '☐') && !str_contains($val, '□') && !preg_match('/សូមបាំឈពញ|សូមបំពេញ/u', $val)) {
                return $val;
            }
        }

        $degreeHierarchy = [
            'បណ្ឌិត'            => ['បណ្ឌិត', 'PhD', 'Doctorate'],
            'អនុបណ្ឌិត'         => ['អនុបណ្ឌិត', 'Master'],
            'បរិញ្ញាបត្រ'       => ['បរិញ្ញាបត្រ', 'បរិញ្ញាបស្ត្', 'បរិញ្ជាបស្ត្', 'Bachelor'],
            'បរិញ្ញាបត្ររង'     => ['បរិញ្ញាបត្ររង', 'បរិញ្ជាបស្ត្រង', 'Associate'],
            'មធ្យមសិក្សាទុតិយភូមិ' => ['មធ្យមសិក្សាទុតិយភូមិ', 'មធយមសិក្ាទុត្ិយេូមិ', 'មធ្យមរិកាទុត្ិយភូមិ', 'High School'],
        ];

        foreach ($degreeHierarchy as $canonical => $variants) {
            foreach ($variants as $variant) {
                if (stripos($text, $variant) !== false) {
                    return $canonical;
                }
            }
        }

        return null;
    }

    private function extractSpecialization(string $text): ?string
    {
        $checkedMarks = '(?:☑|✓|✔|■|●|☒|||þ|\[x\]|\(x\))';
        $skills       = [];

        // 1. Explicit checked specialization checkboxes
        if (preg_match_all('/(?:' . $checkedMarks . '\s*([^\n\r☐□☑✓✔■●☒]{3,90}))/u', $text, $matches)) {
            foreach ($matches[1] as $rawItem) {
                $item = $this->cleanExtractedFragment($rawItem);
                if ($item === null || $this->isNonSkillCheckboxItem($item)) {
                    continue;
                }
                $item = $this->normalizeSpecialization($item);
                if (!in_array($item, $skills, true)) {
                    $skills[] = $item;
                }
            }
        }

        if (count($skills) > 0) {
            return implode(', ', $skills);
        }

        // 2. Explicit specialization / major label
        if (preg_match('/(?:ជំនាញឯកទេស|ឯកទេស|Specialization|Major)\s*[:៖]\s*([^\n\r]+)/iu', $text, $m)) {
            $val = $this->cleanExtractedFragment($m[1]);
            if ($val !== null && !str_contains($val, '☐') && !str_contains($val, '□')) {
                return preg_match('/\p{Khmer}/u', $val) ? $this->normalizeSpecialization($val) : $val;
            }
        }

        // 3. Education Table (ឃ) column right after degree name, before enrollment/graduation dates
        $degreeTriggers = '(?:បរិញ្ញាបត្ររង|បរិញ្ញាបត្រ|បរិញ្ញាបស្ត្|បរិញ្ជាបស្ត្|អនុបណ្ឌិត|បណ្ឌិត)';
        if (preg_match('/' . $degreeTriggers . '\s+([^\d\n\r]{3,90}?)(?:\s+\d{1,2}[\/\-]|\s+\d{4}\b|$)/u', $text, $m)) {
            $candidate = $this->cleanExtractedFragment($m[1]);
            if ($candidate !== null && !preg_match('/^(?:សូមបាំឈពញ|សូមបំពេញ|ថ្ងៃខែឆ្នាំ)/u', $candidate)) {
                return $this->normalizeSpecialization($candidate);
            }
        }

        // 4. Match known specializations in the work-history / technical section (ច- / whole document)
        $workSection = $this->sliceAfter($text, 'ច-');
        foreach ([$workSection, $text] as $scope) {
            if ($scope === '') {
                continue;
            }
            foreach (self::KNOWN_SPECIALIZATIONS as $canonical => $variants) {
                foreach ($variants as $variant) {
                    if (stripos($scope, $variant) !== false) {
                        return $canonical;
                    }
                }
            }
        }

        // 5. Generic ជំនាញ label fallback
        if (preg_match('/ជំនាញ\s*[:៖]\s*([^\n\r]+)/iu', $text, $m)) {
            $val = $this->cleanExtractedFragment($m[1]);
            if ($val !== null && !str_contains($val, '☐') && !str_contains($val, '□')) {
                return $this->normalizeSpecialization($val);
            }
        }

        return null;
    }

    private function normalizeSpecialization(string $value): string
    {
        foreach (self::KNOWN_SPECIALIZATIONS as $canonical => $variants) {
            foreach ($variants as $variant) {
                if (stripos($value, $variant) !== false) {
                    return $canonical;
                }
            }
        }

        return $value;
    }

    private function extractStartDate(string $text): ?string
    {
        $monthPattern = implode('|', array_map(static fn ($k) => preg_quote($k, '/'), array_keys(self::KHMER_MONTHS)));

        // Look inside ច- (Work history) or explicit label
        $workSection = $this->sliceAfter($text, 'ច-');
        $scopes      = $workSection !== '' ? [$workSection, $text] : [$text];

        foreach ($scopes as $scope) {
            // Pattern: 01 ធ្នូ 2025 (often followed by បច្ចុប្បន្ន / បេចុបបនន)
            if (preg_match('/\b(\d{1,2})\s+(' . $monthPattern . ')\s+(\d{4})(?:\s*(?:បច្ចុប្បន្ន|បេចុបបនន))?/u', $scope, $m)) {
                $day   = (int) $m[1];
                $month = $this->resolveMonth($m[2]);
                $year  = (int) $m[3];
                if ($month && $year >= 1980 && $year <= (int) date('Y') + 1 && checkdate($month, $day, $year)) {
                    return sprintf('%04d-%02d-%02d', $year, $month, $day);
                }
            }

            if (preg_match('/(?:ថ្ងៃចូលបម្រើការងារ|ចាប់ផ្តើមការងារ|Start\s*Date)\s*[:៖]?\s*(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/iu', $scope, $m)) {
                $d  = (int) $m[1];
                $mo = (int) $m[2];
                $y  = (int) $m[3];
                if ($y >= 1980 && $y <= (int) date('Y') + 1 && checkdate($mo, $d, $y)) {
                    return sprintf('%04d-%02d-%02d', $y, $mo, $d);
                }
            }
        }

        return null;
    }

    private function slicePersonalSection(string $text): string
    {
        foreach (['គ-ព័ត៌មាន', 'រ-រ័ត៌មានទំនា', 'ឃ-កម្រិត', 'ឃ-រព្ម្ិត', 'Emergency'] as $marker) {
            $pos = mb_strpos($text, $marker);
            if ($pos !== false && $pos > 80) {
                return mb_substr($text, 0, $pos);
            }
        }

        return $text;
    }

    private function sliceAfter(string $text, string $marker): string
    {
        $pos = mb_strpos($text, $marker);
        if ($pos === false) {
            return '';
        }

        $section = mb_substr($text, $pos);
        $endPos  = mb_strpos($section, 'ច.២');
        if ($endPos !== false) {
            $section = mb_substr($section, 0, $endPos);
        }

        return $section;
    }

    private function cleanExtractedFragment(string $value): ?string
    {
        $cleaned = trim($value);
        $cleaned = preg_replace('/^[.\-_៖:\s]+|[.\-_\s]+$/u', '', $cleaned) ?? '';
        $cleaned = preg_replace('/\s{2,}/u', ' ', $cleaned) ?? $cleaned;

        if ($cleaned === '' || preg_match('/^[\.\-_…\s]+$/u', $cleaned)) {
            return null;
        }

        return $cleaned;
    }

    private function isNonSkillCheckboxItem(string $item): bool
    {
        if (preg_match('/^(?:ស្រី|ស្សី|ប្រុស|ស្បុស|Male|Female|នៅលីវ|ឈៅេីវ|រៀបការ|ឈរៀបោរឈ\s*ីយ|ពោះម៉ាយ|មេម៉ាយ|គ្រប់គ្រាន់|ស្រប់ស្ោន់|មិនដូចអាសយដ្ឋានបច្ចុប្បន្ន|មិនដូេអាសយដ្ឋា នបេចុបបនន|រស់|ស្លាប់|សាល\s*ប់)/iu', $item)) {
            return true;
        }

        if (str_contains($item, 'មិនដូេអាសយដ្ឋាន') || str_contains($item, 'រស់') || str_contains($item, 'ឈៅេីវ')) {
            return true;
        }

        return (bool) preg_match('/(?:បណ្ឌិត|អនុបណ្ឌិត|បរិញ្ញាបត្រ|បរិញ្ញាបស្ត្|ទុតិយភូមិ|មធ្យមសិក្សា|Master|Bachelor|PhD|Doctorate)/iu', $item);
    }

    private function isEmptyValue(?string $value): bool
    {
        if ($value === null) {
            return true;
        }

        $trimmed = trim($value);

        return $trimmed === '' || $trimmed === '—' || $trimmed === '-';
    }

    private function isEmptyOrPlaceholderPhone(?string $phone): bool
    {
        if ($this->isEmptyValue($phone)) {
            return true;
        }

        $normalized = preg_replace('/\s+/', '', trim((string) $phone)) ?? '';

        return (bool) preg_match('/^012-?000-?\d+$/', $normalized);
    }

    private function shouldReplaceUserEmail(User $user): bool
    {
        $email = trim((string) $user->email);

        return $email === '' || str_ends_with(mb_strtolower($email, 'UTF-8'), '@rpitssvr.edu.kh');
    }

    private function shouldUpdateEmploymentType(UserProfile $profile, string $parsedType): bool
    {
        if ($this->isEmptyValue($profile->employment_type)) {
            return true;
        }

        // Replace default 'មន្ត្រីរាជការ' when the PDF explicitly indicates contract/permanent staff
        return $profile->employment_type === 'មន្ត្រីរាជការ' && $parsedType !== 'មន្ត្រីរាជការ';
    }
}
