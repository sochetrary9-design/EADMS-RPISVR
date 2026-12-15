<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Language;

class IntroductionLetterBuilder
{
    private const FONT_MUOL     = 'Khmer OS Muol Light';
    private const FONT_SIEMREAP = 'Khmer OS Siemreap';
    private const FONT_TACTEING = 'Tacteing';
    public const FONT_LATIN     = 'Times New Roman';

    /**
     * Append mixed Khmer and English/Latin text to a PhpWord TextRun,
     * rendering Latin letters, numerals, and inline Latin parentheticals
     * in Times New Roman while keeping Khmer script in the supplied Khmer style.
     */
    public static function addMixedRunText(TextRun $run, string $text, array $khmerStyle): void
    {
        if ($text === '') {
            return;
        }

        $pattern = '/((?:\([A-Za-z0-9\x{00C0}-\x{024F}][^()\p{Khmer}]*\)|[A-Za-z0-9\x{00C0}-\x{024F}]+)(?:[ \t\-_\/.,:;!?@&+=*#\'"%]*(?:\([A-Za-z0-9\x{00C0}-\x{024F}][^()\p{Khmer}]*\)|[A-Za-z0-9\x{00C0}-\x{024F}]+))*)/u';
        $parts   = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        if ($parts === false) {
            $run->addText($text, $khmerStyle);
            return;
        }

        $latinStyle         = $khmerStyle;
        $latinStyle['name'] = self::FONT_LATIN;
        $latinStyle['hint'] = 'default';
        $latinStyle['lang'] = new Language('en-US');

        foreach ($parts as $part) {
            $isLatin = preg_match('/[A-Za-z0-9\x{00C0}-\x{024F}]/u', $part) === 1
                && preg_match('/\p{Khmer}/u', $part) !== 1;
            $run->addText($part, $isLatin ? $latinStyle : $khmerStyle);
        }
    }

    /**
     * Add a paragraph of mixed Khmer and Latin text onto a PhpWord Section or Cell.
     */
    public static function addMixedParagraphText(AbstractContainer $container, string $text, array $khmerStyle, array $paragraphStyle = []): void
    {
        if ($text === '') {
            $container->addText('', $khmerStyle, $paragraphStyle);
            return;
        }

        $run = $container->addTextRun($paragraphStyle);
        self::addMixedRunText($run, $text, $khmerStyle);
    }

    /**
     * Convert ASCII digits to Khmer numerals.
     */
    public static function toKhmerNumerals(string|int $value): string
    {
        return strtr((string) $value, [
            '0' => '០',
            '1' => '១',
            '2' => '២',
            '3' => '៣',
            '4' => '៤',
            '5' => '៥',
            '6' => '៦',
            '7' => '៧',
            '8' => '៨',
            '9' => '៩',
        ]);
    }

    /**
     * Split honorific and pure name cleanly so the name can be styled with Muol Light.
     *
     * @return array{honorific: string, name: string}
     */
    public static function splitStaffNameParts(array $person): array
    {
        $honorific = trim((string) ($person['honorific'] ?? ''));
        $name      = trim((string) ($person['name'] ?? ''));

        if ($honorific !== '' && str_starts_with($name, $honorific)) {
            $name = ltrim(mb_substr($name, mb_strlen($honorific)));
        }

        return [
            'honorific' => $honorific,
            'name'      => $name,
        ];
    }

    /**
     * Format an honorific + full name cleanly without redundant spacing.
     */
    public static function formatPersonName(array $person): string
    {
        $parts = self::splitStaffNameParts($person);

        return trim($parts['honorific'] . ($parts['honorific'] !== '' && $parts['name'] !== '' ? ' ' : '') . $parts['name']);
    }

    /**
     * Parse **bold** markdown and optional quoted segments ("..." / “...”) into runs.
     *
     * @return array<int, array{text: string, bold: bool}>
     */
    public static function parseInlineBoldSegments(string $text, bool $autoBoldQuotes = true): array
    {
        return array_map(
            fn (array $seg) => ['text' => $seg['text'], 'bold' => $seg['bold']],
            self::parseRichSegments($text, $autoBoldQuotes)
        );
    }

    /**
     * Parse **bold**, ^^Khmer OS Muol Light^^, and optional quoted segments ("..." / “...”).
     *
     * @return array<int, array{text: string, bold: bool, muol: bool}>
     */
    public static function parseRichSegments(string $text, bool $autoBoldQuotes = true): array
    {
        if ($text === '') {
            return [];
        }

        $pattern = $autoBoldQuotes
            ? '/(\^\^.*?\^\^|\*\*.*?\*\*|__[^_\r\n].*?__|“[^”]+”|"[^"]+")/us'
            : '/(\^\^.*?\^\^|\*\*.*?\*\*|__[^_\r\n].*?__)/us';

        $tokens   = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$text];
        $segments = [];

        foreach ($tokens as $token) {
            if (mb_strlen($token) >= 4 && str_starts_with($token, '^^') && str_ends_with($token, '^^')) {
                $inner = mb_substr($token, 2, mb_strlen($token) - 4);
                if ($inner !== '') {
                    $segments[] = ['text' => $inner, 'bold' => false, 'muol' => true, 'underline' => false];
                }
                continue;
            }

            if (mb_strlen($token) >= 4 && str_starts_with($token, '__') && str_ends_with($token, '__')) {
                $inner = mb_substr($token, 2, mb_strlen($token) - 4);
                if ($inner !== '' && trim($inner, '_') !== '') {
                    $segments[] = ['text' => $inner, 'bold' => false, 'muol' => true, 'underline' => true];
                    continue;
                }
            }

            if (mb_strlen($token) >= 4 && str_starts_with($token, '**') && str_ends_with($token, '**')) {
                $inner = mb_substr($token, 2, mb_strlen($token) - 4);
                if ($inner !== '') {
                    $segments[] = ['text' => $inner, 'bold' => true, 'muol' => false, 'underline' => false];
                }
                continue;
            }

            if ($autoBoldQuotes && (preg_match('/^“[^”]+”$/us', $token) === 1 || preg_match('/^"[^"]+"$/us', $token) === 1)) {
                $segments[] = ['text' => $token, 'bold' => true, 'muol' => false, 'underline' => false];
                continue;
            }

            $segments[] = ['text' => $token, 'bold' => false, 'muol' => false, 'underline' => false];
        }

        return $segments;
    }

    /**
     * Append parsed inline bold/regular text segments onto a PhpWord TextRun.
     */
    private function appendInlineSegments(TextRun $run, string $text, array $normalStyle, array $boldStyle, bool $autoBoldQuotes): void
    {
        foreach (self::parseInlineBoldSegments($text, $autoBoldQuotes) as $segment) {
            self::addMixedRunText($run, $segment['text'], $segment['bold'] ? $boldStyle : $normalStyle);
        }
    }

    /**
     * Build the PhpWord document for Template #1: លិខិតឧទ្ទេសនាម.
     */
    public function build(array $data): PhpWord
    {
        Settings::setOutputEscapingEnabled(true);
        $phpWord   = new PhpWord();
        $khmerLang = new Language('km-KH', 'km-KH', 'km-KH');

        $phpWord->getSettings()->setThemeFontLang($khmerLang);
        $phpWord->setDefaultFontName(self::FONT_SIEMREAP);
        $phpWord->setDefaultFontSize(12);
        $phpWord->setDefaultParagraphStyle([
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        // Exact official RPITSSVR A4 page margins (usable width: 11906 - 1411 - 850 = 9645 twips)
        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'pageSizeW'    => Converter::cmToTwip(21.0),
            'pageSizeH'    => Converter::cmToTwip(29.7),
            'marginTop'    => 850,
            'marginBottom' => 850,
            'marginLeft'   => 1411,
            'marginRight'  => 850,
        ]);

        // Khmer OS Muol Light styles (bold ALWAYS false, Khmer proofing language km-KH)
        $muolMottoStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 12,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolHeaderLeftStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 11,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolTitleStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 12,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolRefLabelStyle = [
            'name'      => self::FONT_MUOL,
            'size'      => 11,
            'bold'      => false,
            'underline' => 'single',
            'color'     => '0F172A',
            'lang'      => $khmerLang,
        ];
        $muolNameStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 11,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolSignatoryStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 11,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];

        // Khmer OS Siemreap styles
        $siemreapMottoStyle = [
            'name'  => self::FONT_SIEMREAP,
            'size'  => 12,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $bodyStyle = [
            'name'  => self::FONT_SIEMREAP,
            'size'  => 12,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $boldBodyStyle = [
            'name'  => self::FONT_SIEMREAP,
            'size'  => 12,
            'bold'  => true,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];

        // Tacteing ornament style (26pt)
        $tacteingStyle = [
            'name'  => self::FONT_TACTEING,
            'size'  => 26,
            'bold'  => false,
            'color' => '0F172A',
        ];

        $noBorderCell = [
            'borderTopSize'     => 0,
            'borderBottomSize'  => 0,
            'borderLeftSize'    => 0,
            'borderRightSize'   => 0,
            'borderTopColor'    => 'FFFFFF',
            'borderBottomColor' => 'FFFFFF',
            'borderLeftColor'   => 'FFFFFF',
            'borderRightColor'  => 'FFFFFF',
        ];

        $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? true);

        // ── 1. Top Center National Motto + Tacteing '3' Ornament ────────
        $section->addText('ព្រះរាជាណាចក្រកម្ពុជា', $muolMottoStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.05,
        ]);
        $section->addText('ជាតិ សាសនា ព្រះមហាក្សត្រ', $siemreapMottoStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);
        $section->addText('3', $tacteingStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 60,
            'lineHeight'  => 1.0,
        ]);

        // ── 2. Left Ministry / Institute / Letter Number ─────────────────
        $section->addText('ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ', $muolHeaderLeftStyle, [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 20,
            'lineHeight'  => 1.05,
        ]);
        $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolHeaderLeftStyle, [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 20,
            'lineHeight'  => 1.05,
        ]);

        $letterNoInput = trim((string) ($data['letter_no'] ?? ''));
        $letterNoPart  = $letterNoInput !== ''
            ? self::toKhmerNumerals($letterNoInput)
            : '.........................';

        $letterNoRun = $section->addTextRun([
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 100,
            'lineHeight'  => 1.05,
        ]);
        $letterNoRun->addText('លេខ ៖ ', $muolHeaderLeftStyle);
        self::addMixedRunText($letterNoRun, $letterNoPart . ' ', $muolHeaderLeftStyle);
        $letterNoRun->addText('វ.ព.ភ.ត.ស.ស្វរ/ឧ.ទ.ន', $muolHeaderLeftStyle);

        // ── 3. Centered Document Title ───────────────────────────────────
        $section->addText('លិខិតឧទ្ទេសនាម', $muolTitleStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 40,
            'spaceAfter'  => 120,
            'lineHeight'  => 1.0,
        ]);

        // ── 4. Reference (យោង ៖) Flush-Left Hanging Table (9645 twips) ──
        $reference = trim((string) ($data['reference'] ?? ''));
        if ($reference !== '') {
            $refTable = $section->addTable([
                'borderSize'       => 0,
                'borderColor'      => 'FFFFFF',
                'cellMarginTop'    => 0,
                'cellMarginBottom' => 0,
                'cellMarginLeft'   => 0,
                'cellMarginRight'  => 0,
            ]);
            $refRow = $refTable->addRow(null, ['cantSplit' => true]);
            $refRow->addCell(850, $noBorderCell)->addText('យោង', $muolRefLabelStyle, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.08,
            ]);
            $refRow->addCell(300, $noBorderCell)->addText('៖', $boldBodyStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.08,
            ]);

            $refCell = $refRow->addCell(8495, $noBorderCell);
            $lines   = preg_split('/\r\n|\r|\n/', $reference) ?: [$reference];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    continue;
                }
                $lineRun = $refCell->addTextRun([
                    'alignment'   => Jc::START,
                    'lineHeight'  => 1.08,
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                ]);
                $this->appendInlineSegments($lineRun, $trimmed, $bodyStyle, $boldBodyStyle, $autoBoldQuotes);
            }
        }

        // ── 5. Mission Description Paragraph (firstLine 1150, Jc::START) ─
        $staffList = array_values(array_filter($data['staff'] ?? [], fn ($s) => trim((string) ($s['name'] ?? '')) !== ''));
        $mission   = trim((string) ($data['mission'] ?? ''));

        $leadPhrase = 'មន្ត្រីរាជការ នៃវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង ដែលមាននាមដូចខាងក្រោមត្រូវបានចាត់តាំងដើម្បី';

        $missionRun = $section->addTextRun([
            'alignment'   => Jc::START,
            'lineHeight'  => 1.08,
            'spaceBefore' => $reference !== '' ? 100 : 40,
            'spaceAfter'  => 80,
            'indentation' => ['firstLine' => 1150],
        ]);
        $missionRun->addText($leadPhrase, $bodyStyle);
        if ($mission !== '') {
            if (str_starts_with($mission, '“') || str_starts_with($mission, '"') || str_starts_with($mission, '**')) {
                $missionRun->addText(' ', $bodyStyle);
            }
            $this->appendInlineSegments($missionRun, $mission, $bodyStyle, $boldBodyStyle, $autoBoldQuotes);
        } else {
            $missionRun->addText('ចុះបំពេញបេសកកម្ម។', $bodyStyle);
        }

        // ── 6. Inline Staff List (colon aligned at 1200 + 3300 = 4500) ────
        if (count($staffList) > 0) {
            $staffTable = $section->addTable([
                'borderSize'       => 0,
                'borderColor'      => 'FFFFFF',
                'cellMarginTop'    => 15,
                'cellMarginBottom' => 15,
                'cellMarginLeft'   => 20,
                'cellMarginRight'  => 20,
            ]);
            foreach ($staffList as $index => $person) {
                $num      = self::toKhmerNumerals($index + 1);
                $parts    = self::splitStaffNameParts($person);
                $roleText = trim((string) ($person['position'] ?? ''));
                $deptText = trim((string) ($person['department'] ?? ''));
                $rightCol = $roleText !== '' ? $roleText : ($deptText !== '' ? $deptText : '—');

                $row = $staffTable->addRow(null, ['cantSplit' => true]);
                $row->addCell(1200, $noBorderCell)->addText('', $bodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);

                $nameRun = $row->addCell(3300, $noBorderCell)->addTextRun([
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
                self::addMixedRunText($nameRun, "{$num}. " . ($parts['honorific'] !== '' ? $parts['honorific'] . ' ' : ''), $bodyStyle);
                self::addMixedRunText($nameRun, $parts['name'], $muolNameStyle);

                $row->addCell(320, $noBorderCell)->addText('', $bodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
                self::addMixedParagraphText($row->addCell(4825, $noBorderCell), $rightCol, $bodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
            }

            // Single crisp visual line spacer between Staff List and Travel Details
            $section->addText('', ['name' => self::FONT_SIEMREAP, 'size' => 4, 'lang' => $khmerLang], [
                'spaceBefore' => 0,
                'spaceAfter'  => 80,
                'lineHeight'  => 1.0,
            ]);
        }

        // ── 7. Travel Details Table (colon aligned at 900 + 3600 = 4500) ─
        $infoRows = [
            ['– កាលបរិច្ឆេទចេញដំណើរ', trim((string) ($data['departure_date'] ?? '')) ?: '...........................'],
            ['– កាលបរិច្ឆេទត្រឡប់មកវិញ', trim((string) ($data['return_date'] ?? '')) ?: '...........................'],
            ['– មធ្យោបាយធ្វើដំណើរ', trim((string) ($data['transport'] ?? '')) ?: 'រថយន្ត។'],
        ];

        $metaTable = $section->addTable([
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 15,
            'cellMarginBottom' => 15,
            'cellMarginLeft'   => 20,
            'cellMarginRight'  => 20,
        ]);
        foreach ($infoRows as [$label, $value]) {
            $row = $metaTable->addRow(null, ['cantSplit' => true]);
            $row->addCell(900, $noBorderCell)->addText('', $bodyStyle, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
            $row->addCell(3600, $noBorderCell)->addText($label, $bodyStyle, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
            $row->addCell(320, $noBorderCell)->addText('៖', $boldBodyStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
            self::addMixedParagraphText($row->addCell(4825, $noBorderCell), $value, $bodyStyle, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
        }

        // ── 8. Closing Sentence (Jc::START, firstLine 1150) ──────────────
        $section->addText(
            'សំណូមពរដល់អាជ្ញាធរមានសមត្ថកិច្ចគ្រប់លំដាប់ថ្នាក់មេត្តាជួយសម្រួលបេសកកម្មនេះឱ្យទទួលបានជោគជ័យ។',
            $bodyStyle,
            [
                'alignment'   => Jc::START,
                'lineHeight'  => 1.08,
                'spaceBefore' => 80,
                'spaceAfter'  => 80,
                'indentation' => ['firstLine' => 1150],
            ]
        );

        // ── 9. Optional Remarks & Dress Code (Flush-Left, 1600+300+7745) ─
        $optionalRows = [];
        if (trim((string) ($data['remarks'] ?? '')) !== '') {
            $optionalRows[] = ['បញ្ជាក់', trim((string) $data['remarks'])];
        }
        if (trim((string) ($data['dress_code'] ?? '')) !== '') {
            $optionalRows[] = ['សម្លៀកបំពាក់', trim((string) $data['dress_code'])];
        }

        if (count($optionalRows) > 0) {
            $optTable = $section->addTable([
                'borderSize'       => 0,
                'borderColor'      => 'FFFFFF',
                'cellMarginTop'    => 10,
                'cellMarginBottom' => 10,
                'cellMarginLeft'   => 0,
                'cellMarginRight'  => 0,
            ]);
            foreach ($optionalRows as [$label, $value]) {
                $row = $optTable->addRow(null, ['cantSplit' => true]);
                $row->addCell(1600, $noBorderCell)->addText($label, $boldBodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
                $row->addCell(300, $noBorderCell)->addText('៖', $boldBodyStyle, [
                    'alignment'   => Jc::CENTER,
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
                self::addMixedParagraphText($row->addCell(7745, $noBorderCell), $value, $boldBodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
            }
        }

        // ── 10. Signature & Date Block (3245 + 6400 = 9645 twips) ────────
        $lunarDate = trim((string) ($data['lunar_date'] ?? ''));
        $solarDate = trim((string) ($data['solar_date'] ?? ''));
        $signatory = trim((string) ($data['signatory'] ?? '')) ?: 'នាយកវិទ្យាស្ថាន';

        $sigTable = $section->addTable([
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 0,
            'cellMarginBottom' => 0,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 0,
        ]);
        $sigRow = $sigTable->addRow(null, ['cantSplit' => true]);
        $sigRow->addCell(3245, $noBorderCell)->addText('', $bodyStyle, [
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        $sigCell = $sigRow->addCell(6400, $noBorderCell);
        if ($lunarDate !== '') {
            self::addMixedParagraphText($sigCell, $lunarDate, $bodyStyle, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'lineHeight'  => 1.08,
                'spaceBefore' => 60,
                'spaceAfter'  => 20,
            ]);
        }
        if ($solarDate !== '') {
            self::addMixedParagraphText($sigCell, $solarDate, $bodyStyle, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'lineHeight'  => 1.08,
                'spaceBefore' => $lunarDate === '' ? 60 : 0,
                'spaceAfter'  => 20,
            ]);
        }
        self::addMixedParagraphText($sigCell, $signatory, $muolSignatoryStyle, [
            'alignment'   => Jc::CENTER,
            'lineHeight'  => 1.08,
            'spaceBefore' => ($lunarDate === '' && $solarDate === '') ? 60 : 20,
            'spaceAfter'  => 0,
        ]);

        return $phpWord;
    }

    /**
     * Build and save the generated .docx to a temporary file path.
     */
    public function saveToTempFile(array $data): string
    {
        $phpWord = $this->build($data);
        $tempDir = storage_path('app/private/tmp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempPath = $tempDir . DIRECTORY_SEPARATOR . 'intro_letter_' . uniqid('', true) . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tempPath);

        return $tempPath;
    }
}
