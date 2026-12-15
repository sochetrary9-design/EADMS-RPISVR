<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Language;

class InvitationLetterBuilder
{
    private const FONT_MUOL     = 'Khmer OS Muol Light';
    private const FONT_SIEMREAP = 'Khmer OS Siemreap';
    private const FONT_TACTEING = 'Tacteing';

    /**
     * Parse **bold** markdown and optional single-line quoted segments ("..." / “...”)
     * without bleeding bold formatting onto quote marks, trailing punctuation, or across lines.
     *
     * @return array<int, array{text: string, bold: bool}>
     */
    private function parseSubjectSegments(string $text, bool $autoBoldQuotes = true): array
    {
        if ($text === '') {
            return [];
        }

        $pattern = $autoBoldQuotes
            ? '/(\*\*[^*\r\n]+?\*\*|“[^”\r\n]+”|"[^"\r\n]+")/u'
            : '/(\*\*[^*\r\n]+?\*\*)/u';

        $tokens   = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$text];
        $segments = [];

        foreach ($tokens as $token) {
            if (mb_strlen($token) >= 4 && str_starts_with($token, '**') && str_ends_with($token, '**')) {
                $inner = mb_substr($token, 2, mb_strlen($token) - 4);
                if ($inner !== '') {
                    $segments[] = ['text' => $inner, 'bold' => true];
                }
                continue;
            }

            if ($autoBoldQuotes && ((str_starts_with($token, '“') && str_ends_with($token, '”')) || (str_starts_with($token, '"') && str_ends_with($token, '"')))) {
                $openQuote  = mb_substr($token, 0, 1);
                $closeQuote = mb_substr($token, -1);
                $inner      = str_replace('**', '', mb_substr($token, 1, mb_strlen($token) - 2));

                $segments[] = ['text' => $openQuote, 'bold' => false];
                if ($inner !== '') {
                    $segments[] = ['text' => $inner, 'bold' => true];
                }
                $segments[] = ['text' => $closeQuote, 'bold' => false];
                continue;
            }

            $segments[] = ['text' => $token, 'bold' => false];
        }

        return $segments;
    }

    /**
     * Append parsed inline bold/regular text segments onto a PhpWord TextRun.
     */
    private function appendInlineSegments(TextRun $run, string $text, array $normalStyle, array $boldStyle, bool $autoBoldQuotes): void
    {
        foreach ($this->parseSubjectSegments($text, $autoBoldQuotes) as $segment) {
            IntroductionLetterBuilder::addMixedRunText($run, $segment['text'], $segment['bold'] ? $boldStyle : $normalStyle);
        }
    }

    /**
     * Build the PhpWord document for Template #2: លិខិតអញ្ជើញ (Invitation Letter).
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

        // Exact A4 Portrait Page Setup:
        // Top 0.59" (850 twips), Bottom 0.59" (850 twips), Left 0.98" (1411 twips), Right 0.59" (850 twips), Gutter 0"
        // Usable content width: 11906 - 1411 - 850 = 9645 twips
        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'pageSizeW'    => Converter::cmToTwip(21.0),
            'pageSizeH'    => Converter::cmToTwip(29.7),
            'marginTop'    => 850,
            'marginBottom' => 850,
            'marginLeft'   => 1411,
            'marginRight'  => 850,
            'gutter'       => 0,
        ]);

        // Khmer OS Muol Light styles (bold ALWAYS false to prevent faux-bold distortion)
        $muolMottoStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 12,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolInstituteStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 10.5,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolTitleStyle = [
            'name'      => self::FONT_MUOL,
            'size'      => 12.5,
            'bold'      => false,
            'underline' => 'double',
            'color'     => '0F172A',
            'lang'      => $khmerLang,
        ];
        $muolIssuerStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 11,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolLeadInStyle = [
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
            'spaceAfter'  => 40,
            'lineHeight'  => 1.0,
        ]);

        // ── 2. Left Header Block: Institute Emblem + Institute Name ─────
        $logoPath    = public_path('images/logo.png');
        $headerTable = $section->addTable([
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 0,
            'cellMarginBottom' => 0,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 0,
        ]);
        $headerRow  = $headerTable->addRow(null, ['cantSplit' => true]);
        $logoCell   = $headerRow->addCell(6400, $noBorderCell);
        $headerRow->addCell(3245, $noBorderCell)->addText('', $bodyStyle, [
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        if (is_file($logoPath)) {
            $logoCell->addImage($logoPath, [
                'width'     => 66,
                'height'    => 67,
                'alignment' => Jc::CENTER,
            ]);
        }
        $logoCell->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolInstituteStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 30,
            'spaceAfter'  => 80,
            'lineHeight'  => 1.05,
        ]);

        // ── 3. Centered Title (Double Underline) & Issuer & Lead-in ─────
        $section->addText('លិខិតអញ្ជើញ', $muolTitleStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 40,
            'spaceAfter'  => 80,
            'lineHeight'  => 1.1,
        ]);

        $section->addText('នាយកវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolIssuerStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 100,
            'lineHeight'  => 1.1,
        ]);

        $section->addText('សូមអញ្ជើញ៖', $muolLeadInStyle, [
            'alignment'   => Jc::START,
            'spaceBefore' => 20,
            'spaceAfter'  => 60,
            'lineHeight'  => 1.05,
            'indentation' => ['firstLine' => 240],
        ]);

        // ── 4. Dynamic Invited Attendees List (9645 twips total) ────────
        $attendees = array_values(array_filter(
            $data['attendees'] ?? [],
            fn ($p) => trim((string) ($p['name'] ?? '')) !== ''
        ));

        if (count($attendees) > 0) {
            $attTable = $section->addTable([
                'borderSize'       => 0,
                'borderColor'      => 'FFFFFF',
                'cellMarginTop'    => 4,
                'cellMarginBottom' => 4,
                'cellMarginLeft'   => 20,
                'cellMarginRight'  => 20,
            ]);

            foreach ($attendees as $index => $person) {
                $num      = IntroductionLetterBuilder::toKhmerNumerals($index + 1);
                $parts    = IntroductionLetterBuilder::splitStaffNameParts($person);
                $roleText = trim((string) ($person['position'] ?? ''));
                $deptText = trim((string) ($person['department'] ?? ''));
                $rightCol = $roleText !== '' ? $roleText : ($deptText !== '' ? $deptText : '—');

                $row = $attTable->addRow(null, ['cantSplit' => true]);
                $row->addCell(600, $noBorderCell)->addText('', $bodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);

                $nameRun = $row->addCell(4000, $noBorderCell)->addTextRun([
                    'spaceBefore' => 0,
                    'spaceAfter'  => 10,
                    'lineHeight'  => 1.0,
                ]);
                IntroductionLetterBuilder::addMixedRunText($nameRun, "{$num}. " . ($parts['honorific'] !== '' ? $parts['honorific'] . ' ' : ''), $bodyStyle);
                IntroductionLetterBuilder::addMixedRunText($nameRun, $parts['name'], $muolNameStyle);

                $row->addCell(280, $noBorderCell)->addText('', $bodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.0,
                ]);
                IntroductionLetterBuilder::addMixedParagraphText($row->addCell(4765, $noBorderCell), $rightCol, $bodyStyle, [
                    'spaceBefore' => 0,
                    'spaceAfter'  => 10,
                    'lineHeight'  => 1.0,
                ]);
            }

            $section->addText('', ['name' => self::FONT_SIEMREAP, 'size' => 6, 'lang' => $khmerLang], [
                'spaceBefore' => 60,
                'spaceAfter'  => 140,
                'lineHeight'  => 1.0,
            ]);
        }

        // ── 5. Meeting / Event Details Table (Flush-Left Aligned '៖') ───
        $subject       = trim((string) ($data['subject'] ?? '')) ?: 'ចូលរួមកិច្ចប្រជុំ។';
        $eventDateTime = trim((string) ($data['event_datetime'] ?? '')) ?: '...........................';
        $venue         = trim((string) ($data['venue'] ?? '')) ?: '...........................';
        $notes         = trim((string) ($data['notes'] ?? ''));

        $detailTable = $section->addTable([
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 15,
            'cellMarginBottom' => 15,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 20,
        ]);

        // Row 1: ដើម្បីចូលរួម ៖ [Subject with inline bold support]
        $subjRow = $detailTable->addRow(null, ['cantSplit' => true]);
        $subjRow->addCell(2350, $noBorderCell)->addText('ដើម្បីចូលរួម', $bodyStyle, [
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.08,
        ]);
        $subjRow->addCell(300, $noBorderCell)->addText('៖', $boldBodyStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.08,
        ]);
        $subjRun = $subjRow->addCell(6995, $noBorderCell)->addTextRun([
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.08,
        ]);
        $this->appendInlineSegments($subjRun, $subject, $bodyStyle, $boldBodyStyle, $autoBoldQuotes);

        $detailRows = [
            ['ដែលនឹងប្រព្រឹត្តិទៅ', $eventDateTime, false],
            ['ទីកន្លែង', $venue, false],
        ];
        if ($notes !== '') {
            $detailRows[] = ['បញ្ជាក់', $notes, true];
        }

        foreach ($detailRows as [$label, $value, $isBoldRow]) {
            $row      = $detailTable->addRow(null, ['cantSplit' => true]);
            $rowStyle = $isBoldRow ? $boldBodyStyle : $bodyStyle;

            $row->addCell(2350, $noBorderCell)->addText($label, $rowStyle, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.08,
            ]);
            $row->addCell(300, $noBorderCell)->addText('៖', $boldBodyStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.08,
            ]);
            IntroductionLetterBuilder::addMixedParagraphText($row->addCell(6995, $noBorderCell), $value, $rowStyle, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.08,
            ]);
        }

        // ── 6. Center-Right Date & Signatory Block (2800 + 5800 + 1045) ──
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
        $sigRow->addCell(2800, $noBorderCell)->addText('', $bodyStyle, [
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        $sigCell = $sigRow->addCell(5800, $noBorderCell);
        if ($lunarDate !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $lunarDate, $bodyStyle, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'lineHeight'  => 1.08,
                'spaceBefore' => 140,
                'spaceAfter'  => 20,
            ]);
        }
        if ($solarDate !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $solarDate, $bodyStyle, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'lineHeight'  => 1.08,
                'spaceBefore' => $lunarDate === '' ? 140 : 0,
                'spaceAfter'  => 20,
            ]);
        }
        IntroductionLetterBuilder::addMixedParagraphText($sigCell, $signatory, $muolSignatoryStyle, [
            'alignment'   => Jc::CENTER,
            'lineHeight'  => 1.08,
            'spaceBefore' => ($lunarDate === '' && $solarDate === '') ? 140 : 20,
            'spaceAfter'  => 0,
        ]);

        $sigRow->addCell(1045, $noBorderCell)->addText('', $bodyStyle, [
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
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

        $tempPath = $tempDir . DIRECTORY_SEPARATOR . 'invitation_letter_' . uniqid('', true) . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tempPath);

        return $tempPath;
    }
}
