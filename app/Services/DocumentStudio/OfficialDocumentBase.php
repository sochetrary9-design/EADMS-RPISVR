<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Language;
use PhpOffice\PhpWord\Style\Table;

abstract class OfficialDocumentBase
{
    public const FONT_MUOL     = 'Khmer OS Muol Light';
    public const FONT_SIEMREAP = 'Khmer OS Siemreap';
    public const FONT_TACTEING = 'Tacteing';
    public const FONT_LATIN    = 'Times New Roman';

    /**
     * Standard Official Cambodian A4 Portrait usable width in twips:
     * A4 width (11906) - Left 2.0cm (1134) - Right 1.5cm (850) = 9922 twips (17.5cm).
     */
    protected const CONTENT_WIDTH_TWIPS = 9922;

    /**
     * Aligned colon offset: label = 2.0cm (1134 twips), colon = 0.5cm (283 twips) => content starts at 2.5cm (1417 twips).
     */
    protected const LABEL_WIDTH_TWIPS = 1134;
    protected const COLON_WIDTH_TWIPS = 283;

    /**
     * Standard 2.5cm first-line paragraph indent in twips (~1417 twips).
     */
    protected const FIRST_LINE_INDENT_TWIPS = 1417;

    /**
     * Create a pre-configured A4 Portrait PhpWord document following exact official layout margins:
     * Top 1.5cm (850), Bottom 1.5cm (850), Left 2.0cm (1134), Right 1.5cm (850).
     *
     * @return array{phpWord: PhpWord, section: Section, lang: Language}
     */
    protected function createOfficialDocument(float $defaultFontSize = 12, int $marginLeftTwips = 1134): array
    {
        Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord();
        $lang    = new Language('km-KH', 'km-KH', 'km-KH');

        $phpWord->getSettings()->setThemeFontLang($lang);
        $phpWord->setDefaultFontName(self::FONT_SIEMREAP);
        $phpWord->setDefaultFontSize($defaultFontSize);
        $phpWord->setDefaultParagraphStyle([
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.08,
        ]);

        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'pageSizeW'    => Converter::cmToTwip(21.0),
            'pageSizeH'    => Converter::cmToTwip(29.7),
            'marginTop'    => 850,             // 0.59" (1.5cm)
            'marginBottom' => 850,             // 0.59" (1.5cm)
            'marginLeft'   => $marginLeftTwips, // e.g. 1134 (2.0cm) or 1417 (2.5cm / 0.98")
            'marginRight'  => 850,             // 0.59" (1.5cm)
            'gutter'       => 0,
        ]);

        return [
            'phpWord' => $phpWord,
            'section' => $section,
            'lang'    => $lang,
        ];
    }

    /**
     * Build a Khmer OS Muol Light font style (bold ALWAYS false to prevent faux-bold distortion).
     */
    protected function muolStyle(float $size, Language $lang, ?string $underline = null): array
    {
        $style = [
            'name'  => self::FONT_MUOL,
            'size'  => $size,
            'bold'  => false,
            'color' => '0F172A',
            'hint'  => 'cs',
            'lang'  => $lang,
        ];

        if ($underline !== null) {
            $style['underline'] = $underline;
        }

        return $style;
    }

    /**
     * Build a Khmer OS Siemreap font style (never Battambang).
     */
    protected function siemreapStyle(float $size, Language $lang, bool $bold = false, bool $italic = false): array
    {
        return [
            'name'   => self::FONT_SIEMREAP,
            'size'   => $size,
            'bold'   => $bold,
            'italic' => $italic,
            'color'  => '0F172A',
            'hint'   => 'cs',
            'lang'   => $lang,
        ];
    }

    /**
     * Build a Tacteing ornamental divider font style (22pt).
     */
    protected function tacteingStyle(float $size = 22): array
    {
        return [
            'name'  => self::FONT_TACTEING,
            'size'  => $size,
            'bold'  => false,
            'color' => '0F172A',
        ];
    }

    /**
     * Standard invisible border style for layout table cells.
     */
    protected function noBorderCell(string $valign = 'top'): array
    {
        return [
            'valign'            => $valign,
            'borderTopSize'     => 0,
            'borderBottomSize'  => 0,
            'borderLeftSize'    => 0,
            'borderRightSize'   => 0,
            'borderTopColor'    => 'FFFFFF',
            'borderBottomColor' => 'FFFFFF',
            'borderLeftColor'   => 'FFFFFF',
            'borderRightColor'  => 'FFFFFF',
        ];
    }

    /**
     * Render centered National Motto + Tacteing '3' ornamental divider:
     * - ព្រះរាជាណាចក្រកម្ពុជា: Khmer OS Muol Light 13pt, centered
     * - ជាតិ សាសនា ព្រះមហាក្សត្រ: Khmer OS Siemreap 13pt, centered
     * - Tacteing '3': 22pt, centered
     */
    protected function addNationalMottoHeader(Section $section, Language $lang): void
    {
        $section->addText('ព្រះរាជាណាចក្រកម្ពុជា', $this->muolStyle(13, $lang), [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.05,
        ]);
        $section->addText('ជាតិ សាសនា ព្រះមហាក្សត្រ', $this->siemreapStyle(13, $lang), [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);
        $section->addText('3', $this->tacteingStyle(22), [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 20,
            'lineHeight'  => 1.0,
        ]);
    }

    /**
     * Render the left-aligned RPITSSVR Logo (Height: 3cm, Width: 2.9cm), Ministry & Institute names
     * (12pt Khmer OS Muol Light, Line Spacing: Single, Left-Aligned), and Document Number line
     * (`លេខៈ ០១២/២៦ ស.ជ.ណ`, 12pt Muol Light, Left-Aligned, auto-converting digits to Khmer digits).
     */
    protected function addInstituteHeader(
        Section $section,
        Language $lang,
        string $docNo = '',
        string $docNoSuffix = '',
        bool $includeMinistry = true
    ): void {
        $logoPath = public_path('images/logo.png');
        if (is_file($logoPath)) {
            $section->addImage($logoPath, [
                'width'     => Converter::cmToPoint(2.9),
                'height'    => Converter::cmToPoint(3.0),
                'alignment' => Jc::START,
            ]);
        }

        $muolHeader = $this->muolStyle(12, $lang);

        if ($includeMinistry) {
            $section->addText('ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ', $muolHeader, [
                'alignment'   => Jc::START,
                'spaceBefore' => 20,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
        }

        $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolHeader, [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        $noInput = trim($docNo);
        $noText  = $noInput !== '' ? IntroductionLetterBuilder::toKhmerNumerals($noInput) : '.................';
        $suffix  = trim($docNoSuffix);

        $noRun = $section->addTextRun([
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 100,
            'lineHeight'  => 1.0,
        ]);
        $noRun->addText('លេខៈ ', $muolHeader);
        IntroductionLetterBuilder::addMixedRunText($noRun, $noText, $muolHeader);
        if ($suffix !== '') {
            IntroductionLetterBuilder::addMixedRunText($noRun, ' ' . $suffix, $muolHeader);
        }
    }

    /**
     * Render centered document title in Khmer OS Muol Light (14pt).
     */
    protected function addCenteredTitle(
        Section $section,
        Language $lang,
        string $title,
        ?string $subtitle = null,
        ?string $underline = null
    ): void {
        IntroductionLetterBuilder::addMixedParagraphText(
            $section,
            $title,
            $this->muolStyle(14, $lang, $underline),
            [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 40,
                'spaceAfter'  => $subtitle ? 20 : 100,
                'lineHeight'  => 1.1,
            ]
        );

        if ($subtitle !== null && trim($subtitle) !== '') {
            $subRun = $section->addTextRun([
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 100,
                'lineHeight'  => 1.15,
            ]);
            $this->appendRichInlineText(
                $subRun,
                trim($subtitle),
                $this->muolStyle(12, $lang),
                $this->muolStyle(12, $lang),
                false,
                $lang
            );
        }
    }

    /**
     * Render centered Salutation + Recipient block (12pt Muol Light, Line Spacing: Single),
     * and optional តាមរយៈ row aligned at 2.0cm colon / 2.5cm content.
     */
    protected function addSalutationAndRecipient(
        Section $section,
        Language $lang,
        string $salutation,
        string $recipient,
        string $via = ''
    ): void {
        $sal = trim($salutation) ?: 'សូមគោរពជូន';
        $rec = trim($recipient);

        if ($rec !== '') {
            $run = $section->addTextRun([
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 20,
                'spaceAfter'  => trim($via) !== '' ? 60 : 100,
                'lineHeight'  => 1.0,
            ]);
            IntroductionLetterBuilder::addMixedRunText($run, $sal . ' ', $this->muolStyle(12, $lang));
            IntroductionLetterBuilder::addMixedRunText($run, $rec, $this->muolStyle(12, $lang));
        }

        if (trim($via) !== '') {
            $this->addAlignedLabelBlock($section, $lang, [
                ['label' => 'តាមរយៈ', 'lines' => [trim($via)], 'isList' => false],
            ]);
        }
    }

    /**
     * Render aligned label/colon/content rows where labels sit at left margin (0cm),
     * colons (`៖`) align at 2.0cm (1134 twips), and content starts at 2.5cm (1417 twips).
     *
     * @param array<int, array{label: string, lines: array<int, string>, isList: bool}> $rows
     */
    protected function addAlignedLabelBlock(
        Section $section,
        Language $lang,
        array $rows,
        bool $autoBoldQuotes = true
    ): void {
        if (count($rows) === 0) {
            return;
        }

        $table = $section->addTable([
            'layout'           => Table::LAYOUT_FIXED,
            'width'            => self::CONTENT_WIDTH_TWIPS,
            'unit'             => TblWidth::TWIP,
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 12,
            'cellMarginBottom' => 12,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 0,
        ]);

        $valWidth   = self::CONTENT_WIDTH_TWIPS - self::LABEL_WIDTH_TWIPS - self::COLON_WIDTH_TWIPS;
        $muolLabel  = $this->muolStyle(12, $lang);
        $colonStyle = $this->siemreapStyle(12, $lang, true);
        $bodyStyle  = $this->siemreapStyle(12, $lang);
        $boldStyle  = $this->siemreapStyle(12, $lang, true);

        foreach ($rows as $entry) {
            $row = $table->addRow(null, ['cantSplit' => true]);
            $row->addCell(self::LABEL_WIDTH_TWIPS, $this->noBorderCell())->addText($entry['label'], $muolLabel, [
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.15,
            ]);
            $row->addCell(self::COLON_WIDTH_TWIPS, $this->noBorderCell())->addText('៖', $colonStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.15,
            ]);
            $valCell = $row->addCell($valWidth, $this->noBorderCell());

            foreach ($entry['lines'] as $line) {
                $prefix = (!empty($entry['isList']) && !str_starts_with($line, '-') && !str_starts_with($line, '–')) ? '- ' : '';
                $run    = $valCell->addTextRun([
                    'alignment'   => Jc::START,
                    'spaceBefore' => 0,
                    'spaceAfter'  => 15,
                    'lineHeight'  => 1.15,
                ]);
                $this->appendRichInlineText($run, $prefix . $line, $bodyStyle, $boldStyle, $autoBoldQuotes, $lang);
            }
        }
    }

    /**
     * Render aligned កម្មវត្ថុ ៖ & យោង ៖ block (colons at 2.0cm, content at 2.5cm).
     *
     * @param array<int, string> $references
     */
    protected function addSubjectAndReferences(
        Section $section,
        Language $lang,
        string $subject,
        array $references = [],
        bool $autoBoldQuotes = true
    ): void {
        $rows         = [];
        $cleanSubject = trim($subject);
        $cleanRefs    = array_values(array_filter(array_map('trim', $references), fn ($r) => $r !== ''));

        if ($cleanSubject !== '') {
            $rows[] = ['label' => 'កម្មវត្ថុ', 'lines' => [$cleanSubject], 'isList' => false];
        }
        if (count($cleanRefs) > 0) {
            $rows[] = ['label' => 'យោង', 'lines' => $cleanRefs, 'isList' => true];
        }

        $this->addAlignedLabelBlock($section, $lang, $rows, $autoBoldQuotes);
    }

    /**
     * Add a justified official body paragraph with 2.5cm first-line indentation,
     * Khmer OS Siemreap 12pt (+ Times New Roman for Latin & Khmer OS Muol Light 12pt for ^^...^^).
     */
    protected function addBodyParagraph(
        AbstractContainer $container,
        Language $lang,
        string $text,
        bool $autoBoldQuotes = true,
        int $firstLineIndent = self::FIRST_LINE_INDENT_TWIPS,
        int $spaceBefore = 60,
        int $spaceAfter = 40,
        string $alignment = Jc::BOTH
    ): void {
        $trimmed = trim($text);
        if ($trimmed === '') {
            return;
        }

        $pStyle = [
            'alignment'   => $alignment,
            'spaceBefore' => $spaceBefore,
            'spaceAfter'  => $spaceAfter,
            'lineHeight'  => 1.18,
        ];
        if ($firstLineIndent > 0) {
            $pStyle['indentation'] = [
                'left'      => 0,
                'firstLine' => $firstLineIndent,
            ];
        }

        $run = $container->addTextRun($pStyle);
        $this->appendRichInlineText(
            $run,
            $trimmed,
            $this->siemreapStyle(12, $lang),
            $this->siemreapStyle(12, $lang, true),
            $autoBoldQuotes,
            $lang
        );
    }

    /**
     * Render inline bold (**text** / optional quotes) and Muol titles (^^text^^) with Times New Roman for Latin substrings.
     */
    protected function appendRichInlineText(
        TextRun $run,
        string $text,
        array $normalStyle,
        array $boldStyle,
        bool $autoBoldQuotes = true,
        ?Language $lang = null,
        bool $boldAsUnderlinedMuol = false
    ): void {
        $muolSize  = (float) ($normalStyle['size'] ?? 12);
        $muolStyle = $lang !== null
            ? $this->muolStyle($muolSize, $lang)
            : array_merge($normalStyle, ['name' => self::FONT_MUOL, 'bold' => false]);
        $muolUnderlinedStyle = $lang !== null
            ? $this->muolStyle($muolSize, $lang, Font::UNDERLINE_SINGLE)
            : array_merge($muolStyle, ['underline' => Font::UNDERLINE_SINGLE]);

        foreach (IntroductionLetterBuilder::parseRichSegments($text, $autoBoldQuotes) as $segment) {
            if (!empty($segment['underline']) || ($boldAsUnderlinedMuol && !empty($segment['bold']))) {
                $style = $muolUnderlinedStyle;
            } elseif (!empty($segment['muol'])) {
                $style = $muolStyle;
            } elseif (!empty($segment['bold'])) {
                $style = $boldStyle;
            } else {
                $style = $normalStyle;
            }

            IntroductionLetterBuilder::addMixedRunText($run, $segment['text'], $style);
        }
    }

    /**
     * Render lunar/solar dates (12pt Siemreap) and signatory (12pt Muol Light) on the right side,
     * optionally alongside an internal leadership approval box.
     */
    protected function addSignatoryBlock(
        Section $section,
        Language $lang,
        string $lunarDate,
        string $solarDate,
        string $signatory,
        bool $withApprovalBox = false,
        string $approvalHeading = 'ចំណាររបស់ថ្នាក់ដឹកនាំ',
        int $contentWidthTwips = self::CONTENT_WIDTH_TWIPS
    ): void {
        $lunar = trim($lunarDate);
        $solar = trim($solarDate);
        $sig   = trim($signatory) ?: 'នាយកវិទ្យាស្ថាន';

        $dateStyle = $this->siemreapStyle(12, $lang);
        $sigStyle  = $this->muolStyle(12, $lang);

        $table = $section->addTable([
            'layout'           => Table::LAYOUT_FIXED,
            'width'            => $contentWidthTwips,
            'unit'             => TblWidth::TWIP,
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 0,
            'cellMarginBottom' => 0,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 0,
        ]);
        $row = $table->addRow(null, ['cantSplit' => true]);

        if ($withApprovalBox) {
            $boxWidth = 4300;
            $sigWidth = 5200;
            $gapWidth = max(100, $contentWidthTwips - $boxWidth - $sigWidth);
            $boxCell  = $row->addCell($boxWidth, [
                'valign'            => 'top',
                'borderTopSize'     => 6,
                'borderBottomSize'  => 6,
                'borderLeftSize'    => 6,
                'borderRightSize'   => 6,
                'borderTopColor'    => '334155',
                'borderBottomColor' => '334155',
                'borderLeftColor'   => '334155',
                'borderRightColor'  => '334155',
            ]);
            IntroductionLetterBuilder::addMixedParagraphText($boxCell, $approvalHeading, $this->muolStyle(11, $lang), [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 60,
                'spaceAfter'  => 20,
                'lineHeight'  => 1.1,
            ]);
            $boxCell->addText('....................................................................', $this->siemreapStyle(10, $lang), [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 140,
                'spaceAfter'  => 60,
            ]);
            $boxCell->addText('....................................................................', $this->siemreapStyle(10, $lang), [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 60,
            ]);
            $boxCell->addText('ថ្ងៃទី........ ខែ............ ឆ្នាំ២០២....', $this->siemreapStyle(10.5, $lang), [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 40,
                'spaceAfter'  => 80,
            ]);

            $row->addCell($gapWidth, $this->noBorderCell())->addText('', $dateStyle);
            $sigCell = $row->addCell($sigWidth, $this->noBorderCell());
        } else {
            $sigWidth  = 6000;
            $leftWidth = max(1000, $contentWidthTwips - $sigWidth);
            $row->addCell($leftWidth, $this->noBorderCell())->addText('', $dateStyle);
            $sigCell = $row->addCell($sigWidth, $this->noBorderCell());
        }

        if ($lunar !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $lunar, $dateStyle, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'spaceBefore' => 100,
                'spaceAfter'  => 15,
                'lineHeight'  => 1.08,
            ]);
        }
        if ($solar !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $solar, $dateStyle, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'spaceBefore' => $lunar === '' ? 100 : 0,
                'spaceAfter'  => 15,
                'lineHeight'  => 1.08,
            ]);
        }
        IntroductionLetterBuilder::addMixedParagraphText($sigCell, $sig, $sigStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => ($lunar === '' && $solar === '') ? 100 : 20,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.1,
        ]);
    }

    /**
     * Render optional bottom-left ចម្លងជូនៈ block (9pt Muol Light heading + 9pt Siemreap items),
     * always ending with "- ឯកសារ កាលប្បវត្តិ".
     *
     * @param array<int, string> $items
     */
    protected function addCopyToBlock(
        Section $section,
        Language $lang,
        array $items,
        bool $enabled = true,
        string $heading = 'ចម្លងជូនៈ',
        string $defaultArchive = 'ឯកសារ កាលប្បវត្តិ'
    ): void {
        if (!$enabled) {
            return;
        }

        $clean = array_values(array_filter(array_map('trim', $items), fn ($i) => $i !== ''));
        $hasArchive = false;
        foreach ($clean as $line) {
            if (str_contains($line, 'កាលប្បវត្តិ')) {
                $hasArchive = true;
                break;
            }
        }
        if (!$hasArchive) {
            $clean[] = $defaultArchive;
        }

        $section->addText($heading, $this->muolStyle(9, $lang), [
            'alignment'   => Jc::START,
            'spaceBefore' => 160,
            'spaceAfter'  => 15,
            'lineHeight'  => 1.05,
        ]);

        $itemStyle = $this->siemreapStyle(9, $lang);
        foreach ($clean as $line) {
            $prefix = (str_starts_with($line, '-') || str_starts_with($line, '–')) ? '' : '- ';
            IntroductionLetterBuilder::addMixedParagraphText($section, $prefix . $line, $itemStyle, [
                'alignment'   => Jc::START,
                'indentation' => ['left' => 240],
                'spaceBefore' => 0,
                'spaceAfter'  => 10,
                'lineHeight'  => 1.05,
            ]);
        }
    }

    /**
     * Persist PhpWord instance into a temporary .docx path for download or EADMS ingestion.
     */
    protected function savePhpWordToTemp(PhpWord $phpWord, string $prefix): string
    {
        $tempDir = storage_path('app/private/tmp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempPath = $tempDir . DIRECTORY_SEPARATOR . $prefix . '_' . uniqid('', true) . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tempPath);

        $zip = new \ZipArchive();
        if ($zip->open($tempPath) === true) {
            $xml = $zip->getFromName('word/document.xml');
            if ($xml !== false) {
                $changed = false;

                if (str_contains($xml, '__EADMS_TAB__')) {
                    $xml = str_replace(
                        ['<w:t xml:space="preserve">__EADMS_TAB__</w:t>', '<w:t>__EADMS_TAB__</w:t>'],
                        '<w:tab/>',
                        $xml
                    );
                    $changed = true;
                }

                // PhpWord Indentation defaults both firstLine and hanging to 0;
                // remove the zero counterpart so Word honors firstLine / hanging indents properly.
                $cleanedXml = preg_replace_callback('/<w:ind\b[^>]*\/>/', function (array $m): string {
                    $tag = $m[0];
                    if (preg_match('/\bw:firstLine="(?!0")\d+"/', $tag) === 1) {
                        $tag = (string) preg_replace('/\s+w:hanging="0"/', '', $tag);
                    }
                    if (preg_match('/\bw:hanging="(?!0")\d+"/', $tag) === 1) {
                        $tag = (string) preg_replace('/\s+w:firstLine="0"/', '', $tag);
                    }
                    return $tag;
                }, $xml);

                if (is_string($cleanedXml) && $cleanedXml !== $xml) {
                    $xml     = $cleanedXml;
                    $changed = true;
                }

                if ($changed) {
                    $zip->addFromString('word/document.xml', $xml);
                }
            }
            $zip->close();
        }

        return $tempPath;
    }
}
