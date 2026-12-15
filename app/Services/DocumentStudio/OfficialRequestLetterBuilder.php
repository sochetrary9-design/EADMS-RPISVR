<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\Style\Tab;
use PhpOffice\PhpWord\Style\Table;

class OfficialRequestLetterBuilder extends OfficialDocumentBase
{
    /**
     * Build the PhpWord document for លិខិតគោរពជូន — សំណើចាត់តាំងមន្ត្រី (វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន).
     */
    public function build(array $data): PhpWord
    {
        // A4 Portrait: Top 1.2cm (680), Bottom 1.2cm (680), Left 2.0cm (1134), Right 1.5cm (850)
        ['phpWord' => $phpWord, 'section' => $section, 'lang' => $lang] = $this->createOfficialDocument(
            12,
            self::LABEL_WIDTH_TWIPS
        );
        $section->getStyle()
            ->setMarginTop(680)
            ->setMarginBottom(680);
        $phpWord->setDefaultParagraphStyle([
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? false);
        $showMinistry   = array_key_exists('show_ministry', $data) ? (bool) $data['show_ministry'] : true;

        // 1. Top-Center National Motto + Tacteing Ornamental Divider
        $this->addNationalMottoHeader($section, $lang);

        // 2. Conditional Header: Ministry + Institute (No Logo, default) vs Institute + RPITSSVR Logo (3cm x 2.9cm)
        if ($showMinistry) {
            $section->addText('ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ', $this->muolStyle(12, $lang), [
                'alignment'   => Jc::START,
                'spaceBefore' => 0,
                'spaceAfter'  => 20,
                'lineHeight'  => 1.0,
            ]);
            $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $this->muolStyle(12, $lang), [
                'alignment'   => Jc::START,
                'spaceBefore' => 0,
                'spaceAfter'  => 20,
                'lineHeight'  => 1.0,
            ]);
        } else {
            $logoPath = public_path('images/logo.png');
            if (is_file($logoPath)) {
                $section->addImage($logoPath, [
                    'width'         => Converter::cmToPoint(2.9),
                    'height'        => Converter::cmToPoint(3.0),
                    'alignment'     => Jc::START,
                    'wrappingStyle' => 'inline',
                ]);
            }
            $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $this->muolStyle(12, $lang), [
                'alignment'   => Jc::START,
                'spaceBefore' => 20,
                'spaceAfter'  => 20,
                'lineHeight'  => 1.0,
            ]);
        }

        // Document Number: "លេខ ៖ " (Muol Light 12pt) + "....................... វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន" (Siemreap 12pt)
        $letterNo   = trim((string) ($data['letter_no'] ?? ''));
        $letterCode = trim((string) ($data['letter_code'] ?? 'វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន'));
        if ($letterCode === '') {
            $letterCode = 'វ.ព.ភ.ត.ស.ស្វ.រ/ឧ.ទ.ន';
        }
        $displayNo = $letterNo !== '' ? IntroductionLetterBuilder::toKhmerNumerals($letterNo) : '.......................';

        $noRun = $section->addTextRun([
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 30,
            'lineHeight'  => 1.0,
        ]);
        $noRun->addText('លេខ ៖ ', $this->muolStyle(12, $lang));
        IntroductionLetterBuilder::addMixedRunText($noRun, $displayNo . ' ' . $letterCode, $this->siemreapStyle(12, $lang));

        // 3. Salutation & Recipient on two separate centered lines (Muol Light 12pt)
        $salutation = trim((string) ($data['salutation'] ?? 'សូមគោរពជូន')) ?: 'សូមគោរពជូន';
        $recipient  = trim((string) ($data['recipient'] ?? 'ឯកឧត្តមរដ្ឋមន្ត្រីក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ'));

        $salRun = $section->addTextRun([
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);
        IntroductionLetterBuilder::addMixedRunText($salRun, $salutation, $this->muolStyle(12, $lang));

        if ($recipient !== '') {
            $recRun = $section->addTextRun([
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 40,
                'lineHeight'  => 1.0,
            ]);
            IntroductionLetterBuilder::addMixedRunText($recRun, $recipient, $this->muolStyle(12, $lang));
        }

        // 4. Aligned តាមរយៈ ៖, កម្មវត្ថុ ៖, យោង ៖ (label at 0cm, colon at 2.0cm, content at 2.5cm with hanging indent)
        $metaTabParagraphStyle = [
            'alignment'   => Jc::START,
            'indentation' => [
                'left'    => self::FIRST_LINE_INDENT_TWIPS,
                'hanging' => self::FIRST_LINE_INDENT_TWIPS,
            ],
            'tabs' => [
                new Tab(Tab::TAB_STOP_LEFT, self::LABEL_WIDTH_TWIPS),
                new Tab(Tab::TAB_STOP_LEFT, self::FIRST_LINE_INDENT_TWIPS),
            ],
            'spaceBefore' => 0,
            'spaceAfter'  => 30,
            'lineHeight'  => 1.0,
        ];

        $metaContinuationStyle = [
            'alignment'   => Jc::START,
            'indentation' => [
                'left' => self::FIRST_LINE_INDENT_TWIPS,
            ],
            'spaceBefore' => 0,
            'spaceAfter'  => 30,
            'lineHeight'  => 1.0,
        ];

        $muol12   = $this->muolStyle(12, $lang);
        $normal12 = $this->siemreapStyle(12, $lang);
        $bold12   = $this->siemreapStyle(12, $lang, true);

        // 4a. តាមរយៈ ៖ (multi-line routing)
        $viaLines = array_values(array_filter(
            array_map(static fn ($v) => trim((string) $v), (array) ($data['via_lines'] ?? [])),
            static fn ($v) => $v !== ''
        ));
        $this->addAlignedMetaLines($section, $lang, 'តាមរយៈ', $viaLines, $metaTabParagraphStyle, $metaContinuationStyle, $muol12, $normal12, $bold12, $autoBoldQuotes, 30);

        // 4b. កម្មវត្ថុ ៖
        $subject = trim((string) ($data['subject'] ?? ''));
        if ($subject !== '') {
            $this->addAlignedMetaLines($section, $lang, 'កម្មវត្ថុ', [$subject], $metaTabParagraphStyle, $metaContinuationStyle, $muol12, $normal12, $bold12, $autoBoldQuotes, 30);
        }

        // 4c. យោង ៖
        $references = array_values(array_filter(
            array_map(static fn ($v) => trim((string) $v), (array) ($data['references'] ?? [])),
            static fn ($v) => $v !== ''
        ));
        $this->addAlignedMetaLines($section, $lang, 'យោង', $references, $metaTabParagraphStyle, $metaContinuationStyle, $muol12, $normal12, $bold12, $autoBoldQuotes, 30);

        // 5. Opening Body Paragraph (2.5cm first-line indent, Align Left Jc::START, Single spacing, Before 0, After 30)
        $openingParagraph = preg_replace('/[\t\r\n]+/u', ' ', trim((string) ($data['opening_paragraph'] ?? '')));
        $openingParagraph = preg_replace('/ {2,}/u', ' ', (string) $openingParagraph);
        if ($openingParagraph !== '') {
            $this->addCompactBodyParagraph($section, $lang, $openingParagraph, $autoBoldQuotes, 30);
        }

        // 6. Dynamic 2-Tier Merged Staff Table (7 physical columns summing to 9922 twips)
        $staff = array_values(array_filter(
            (array) ($data['staff'] ?? []),
            static fn ($row) => is_array($row) && (
                trim((string) ($row['name_km'] ?? '')) !== '' ||
                trim((string) ($row['name_latin'] ?? '')) !== ''
            )
        ));

        if (!empty($staff)) {
            // Widths sum cleanly to 9922 twips (17.5cm)
            $colWidths = [
                'no'       => 560,
                'name_km'  => 1650,
                'name_lat' => 1700,
                'gender'   => 720,
                'position' => 1750,
                'phone'    => 1450,
                'email'    => 2092,
            ];

            $table = $section->addTable([
                'borderSize'       => 6,
                'borderColor'      => '000000',
                'cellMarginTop'    => 40,
                'cellMarginBottom' => 40,
                'cellMarginLeft'   => 70,
                'cellMarginRight'  => 70,
                'alignment'        => JcTable::CENTER,
                'layout'           => Table::LAYOUT_FIXED,
                'width'            => self::CONTENT_WIDTH_TWIPS,
                'unit'             => TblWidth::TWIP,
            ]);

            $headerParaStyle = ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.0];
            $cellCenterStyle = ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.0];
            $cellLeftStyle   = ['alignment' => Jc::START,  'spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.0];

            // Header Row 1: ល.រ (vMerge), នាម និងគោត្តនាម (gridSpan=2), ភេទ, តួនាទី, លេខទូរស័ព្ទ, អ៊ីម៉ែល
            $row1 = $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
            $row1->addCell($colWidths['no'], ['vMerge' => 'restart', 'valign' => 'center'])
                ->addText('ល.រ', $this->muolStyle(11, $lang), $headerParaStyle);
            $row1->addCell($colWidths['name_km'] + $colWidths['name_lat'], ['gridSpan' => 2, 'valign' => 'center'])
                ->addText('នាម និងគោត្តនាម', $this->muolStyle(11, $lang), $headerParaStyle);
            $row1->addCell($colWidths['gender'], ['vMerge' => 'restart', 'valign' => 'center'])
                ->addText('ភេទ', $this->muolStyle(11, $lang), $headerParaStyle);
            $row1->addCell($colWidths['position'], ['vMerge' => 'restart', 'valign' => 'center'])
                ->addText('តួនាទី', $this->muolStyle(11, $lang), $headerParaStyle);
            $row1->addCell($colWidths['phone'], ['vMerge' => 'restart', 'valign' => 'center'])
                ->addText('លេខទូរស័ព្ទ', $this->muolStyle(11, $lang), $headerParaStyle);
            $row1->addCell($colWidths['email'], ['vMerge' => 'restart', 'valign' => 'center'])
                ->addText('អ៊ីម៉ែល', $this->muolStyle(11, $lang), $headerParaStyle);

            // Header Row 2: continue, អក្សរខ្មែរ, ឡាតាំង, continue x4
            $row2 = $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
            $row2->addCell($colWidths['no'], ['vMerge' => 'continue']);
            $row2->addCell($colWidths['name_km'], ['valign' => 'center'])
                ->addText('អក្សរខ្មែរ', $this->muolStyle(11, $lang), $headerParaStyle);
            $row2->addCell($colWidths['name_lat'], ['valign' => 'center'])
                ->addText('ឡាតាំង', $this->muolStyle(11, $lang), $headerParaStyle);
            $row2->addCell($colWidths['gender'], ['vMerge' => 'continue']);
            $row2->addCell($colWidths['position'], ['vMerge' => 'continue']);
            $row2->addCell($colWidths['phone'], ['vMerge' => 'continue']);
            $row2->addCell($colWidths['email'], ['vMerge' => 'continue']);

            $normal11 = $this->siemreapStyle(11, $lang);
            $bold11   = $this->siemreapStyle(11, $lang, true);

            foreach ($staff as $idx => $person) {
                $dataRow = $table->addRow(null, ['cantSplit' => true]);

                // 1. ល.រ (Khmer numerals)
                $dataRow->addCell($colWidths['no'], ['valign' => 'center'])
                    ->addText(IntroductionLetterBuilder::toKhmerNumerals((string) ($idx + 1)), $normal11, $cellCenterStyle);

                // 2. Khmer Name
                $kmRun = $dataRow->addCell($colWidths['name_km'], ['valign' => 'center'])->addTextRun($cellLeftStyle);
                $this->appendRichInlineText($kmRun, trim((string) ($person['name_km'] ?? '')), $normal11, $bold11, false, $lang);

                // 3. Latin Name (Times New Roman 11pt via appendRichInlineText/addMixedRunText)
                $latRun = $dataRow->addCell($colWidths['name_lat'], ['valign' => 'center'])->addTextRun($cellLeftStyle);
                $this->appendRichInlineText($latRun, trim((string) ($person['name_latin'] ?? '')), $normal11, $bold11, false, $lang);

                // 4. Gender
                $genRun = $dataRow->addCell($colWidths['gender'], ['valign' => 'center'])->addTextRun($cellCenterStyle);
                $this->appendRichInlineText($genRun, trim((string) ($person['gender'] ?? '')), $normal11, $bold11, false, $lang);

                // 5. Position
                $posRun = $dataRow->addCell($colWidths['position'], ['valign' => 'center'])->addTextRun($cellLeftStyle);
                $this->appendRichInlineText($posRun, trim((string) ($person['position'] ?? '')), $normal11, $bold11, false, $lang);

                // 6. Phone (Times New Roman / Siemreap 11pt)
                $phRun = $dataRow->addCell($colWidths['phone'], ['valign' => 'center'])->addTextRun($cellCenterStyle);
                $this->appendRichInlineText($phRun, trim((string) ($person['phone'] ?? '')), $normal11, $bold11, false, $lang);

                // 7. Email (Times New Roman 11pt)
                $emRun = $dataRow->addCell($colWidths['email'], ['valign' => 'center'])->addTextRun($cellLeftStyle);
                $this->appendRichInlineText($emRun, trim((string) ($person['email'] ?? '')), $normal11, $bold11, false, $lang);
            }
        }

        // 7. Indented Travel Dates below the table (optional lines)
        $departureDate = trim((string) ($data['departure_date'] ?? ''));
        $returnDate    = trim((string) ($data['return_date'] ?? ''));
        $travelLines   = [];
        if ($departureDate !== '') {
            $travelLines[] = '- កាលបរិច្ឆេទចេញដំណើរ ៖ ' . $departureDate;
        }
        if ($returnDate !== '') {
            $travelLines[] = '- កាលបរិច្ឆេទត្រឡប់មកវិញ ៖ ' . $returnDate;
        }
        foreach ($travelLines as $tIdx => $tLine) {
            $tRun = $section->addTextRun([
                'alignment'   => Jc::START,
                'indentation' => ['left' => self::FIRST_LINE_INDENT_TWIPS],
                'spaceBefore' => $tIdx === 0 ? 30 : 0,
                'spaceAfter'  => 30,
                'lineHeight'  => 1.0,
            ]);
            $this->appendRichInlineText($tRun, $tLine, $normal12, $bold12, false, $lang);
        }

        // 8. Request & Courtesy Closing Paragraphs (2.5cm first-line indent, Align Left Jc::START, Single spacing, Before 0, After 30)
        $requestParagraph = preg_replace('/[\t\r\n]+/u', ' ', trim((string) ($data['request_paragraph'] ?? '')));
        $requestParagraph = preg_replace('/ {2,}/u', ' ', (string) $requestParagraph);
        if ($requestParagraph !== '') {
            $this->addCompactBodyParagraph($section, $lang, $requestParagraph, $autoBoldQuotes, 30);
        }

        $courtesyClosing = preg_replace('/[\t\r\n]+/u', ' ', trim((string) ($data['courtesy_closing'] ?? '')));
        $courtesyClosing = preg_replace('/ {2,}/u', ' ', (string) $courtesyClosing);
        if ($courtesyClosing !== '') {
            $this->addCompactBodyParagraph($section, $lang, $courtesyClosing, $autoBoldQuotes, 30);
        }

        // 9. Compact Lunar Date, Solar Date & Signatory Block (Single line spacing so it fits Page 1)
        $lunar = trim((string) ($data['lunar_date'] ?? ''));
        $solar = trim((string) ($data['solar_date'] ?? ''));
        $sig   = trim((string) ($data['signatory'] ?? 'នាយកវិទ្យាស្ថាន')) ?: 'នាយកវិទ្យាស្ថាន';

        $sigWidth  = 6000;
        $leftWidth = max(1000, self::CONTENT_WIDTH_TWIPS - $sigWidth);
        $sigTable  = $section->addTable([
            'layout'           => Table::LAYOUT_FIXED,
            'width'            => self::CONTENT_WIDTH_TWIPS,
            'unit'             => TblWidth::TWIP,
            'borderSize'       => 0,
            'borderColor'      => 'FFFFFF',
            'cellMarginTop'    => 0,
            'cellMarginBottom' => 0,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 0,
        ]);
        $sigRow = $sigTable->addRow(null, ['cantSplit' => true]);
        $sigRow->addCell($leftWidth, $this->noBorderCell())->addText('', $normal12);
        $sigCell = $sigRow->addCell($sigWidth, $this->noBorderCell());

        if ($lunar !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $lunar, $normal12, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'spaceBefore' => 30,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
        }
        if ($solar !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $solar, $normal12, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'spaceBefore' => $lunar === '' ? 30 : 0,
                'spaceAfter'  => 15,
                'lineHeight'  => 1.0,
            ]);
        }
        IntroductionLetterBuilder::addMixedParagraphText($sigCell, $sig, $muol12, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => ($lunar === '' && $solar === '') ? 30 : 15,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        // 10. Optional Copy-To (ចម្លងជូន៖) — unchecked by default
        $this->addCopyToBlock(
            $section,
            $lang,
            (array) ($data['copy_to'] ?? []),
            (bool) ($data['include_copy_to'] ?? false)
        );

        return $phpWord;
    }

    public function saveToTempFile(array $data): string
    {
        return $this->savePhpWordToTemp($this->build($data), 'official_request_letter');
    }

    /**
     * Render a compact single-spaced left-aligned body paragraph with 2.5cm first-line indent.
     */
    private function addCompactBodyParagraph(
        \PhpOffice\PhpWord\Element\Section $section,
        \PhpOffice\PhpWord\Style\Language $lang,
        string $text,
        bool $autoBoldQuotes,
        int $spaceAfter = 30
    ): void {
        $run = $section->addTextRun([
            'alignment'   => Jc::START,
            'indentation' => [
                'left'      => 0,
                'firstLine' => self::FIRST_LINE_INDENT_TWIPS,
            ],
            'spaceBefore' => 0,
            'spaceAfter'  => $spaceAfter,
            'lineHeight'  => 1.0,
        ]);

        $this->appendRichInlineText(
            $run,
            $text,
            $this->siemreapStyle(12, $lang),
            $this->siemreapStyle(12, $lang, true),
            $autoBoldQuotes,
            $lang
        );
    }

    /**
     * Render aligned label ៖ lines with separate __EADMS_TAB__ runs and 2.5cm hanging indent.
     */
    private function addAlignedMetaLines(
        \PhpOffice\PhpWord\Element\Section $section,
        \PhpOffice\PhpWord\Style\Language $lang,
        string $label,
        array $lines,
        array $firstLineStyle,
        array $continuationStyle,
        array $muolStyle,
        array $normalStyle,
        array $boldStyle,
        bool $autoBoldQuotes,
        int $lastSpaceAfter
    ): void {
        if (empty($lines)) {
            return;
        }

        $total = count($lines);
        foreach ($lines as $idx => $rawLine) {
            $line = $rawLine;
            if ($total > 1 && !str_starts_with($line, '-') && !str_starts_with($line, '–')) {
                $line = '- ' . $line;
            }

            if ($idx === 0) {
                $style = $firstLineStyle;
                if ($total === 1) {
                    $style['spaceAfter'] = $lastSpaceAfter;
                }
                $run = $section->addTextRun($style);
                $run->addText($label, $muolStyle);
                $run->addText('__EADMS_TAB__', $muolStyle);
                $run->addText('៖', $muolStyle);
                $run->addText('__EADMS_TAB__', $muolStyle);
            } else {
                $style = $continuationStyle;
                if ($idx === $total - 1) {
                    $style['spaceAfter'] = $lastSpaceAfter;
                }
                $run = $section->addTextRun($style);
            }

            $this->appendRichInlineText($run, $line, $normalStyle, $boldStyle, $autoBoldQuotes, $lang);
        }
    }
}
