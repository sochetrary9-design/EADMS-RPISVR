<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Table;

class NotificationLetterBuilder extends OfficialDocumentBase
{
    /**
     * Build the PhpWord document for សេចក្តីជូនដំណឹង (Notification Letter — ស.ជ.ណ).
     */
    public function build(array $data): PhpWord
    {
        // A4 Portrait: Top 1.5cm (850), Bottom 1.5cm (850), Left 2.0cm (1134), Right 1.5cm (850)
        ['phpWord' => $phpWord, 'section' => $section, 'lang' => $lang] = $this->createOfficialDocument(
            12,
            self::LABEL_WIDTH_TWIPS
        );

        $autoBoldQuotes   = (bool) ($data['auto_bold_quotes'] ?? false);
        $isTitled         = ($data['title_mode'] ?? 'titled') === 'titled';
        $includeLetterNo  = (bool) ($data['include_letter_no'] ?? false);
        $includeReference = (bool) ($data['include_reference'] ?? false);
        $includeCopyTo    = (bool) ($data['include_copy_to'] ?? false);

        // 1. Top-Center Motto + Tacteing Ornamental Divider
        $this->addNationalMottoHeader($section, $lang);

        // 2. Left Header (Ministry + Institute, NO school logo) + Optional Letter Number
        $section->addText('ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ', $this->muolStyle(12, $lang), [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 20,
            'lineHeight'  => 1.1,
        ]);
        $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $this->muolStyle(12, $lang), [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => $includeLetterNo ? 20 : 80,
            'lineHeight'  => 1.1,
        ]);

        if ($includeLetterNo) {
            $letterNo   = trim((string) ($data['letter_no'] ?? ''));
            $letterCode = trim((string) ($data['letter_code'] ?? 'ស.ជ.ណ')) ?: 'ស.ជ.ណ';
            $displayNo  = $letterNo !== '' ? IntroductionLetterBuilder::toKhmerNumerals($letterNo) : '.......................';

            $noRun = $section->addTextRun([
                'alignment'   => Jc::START,
                'spaceBefore' => 0,
                'spaceAfter'  => 80,
                'lineHeight'  => 1.1,
            ]);
            $noRun->addText('លេខ ៖ ', $this->muolStyle(12, $lang));
            IntroductionLetterBuilder::addMixedRunText($noRun, $displayNo . ' ' . $letterCode, $this->siemreapStyle(12, $lang));
        }

        // 3. Title Block vs Untitled Salutation Mode
        $refs = $includeReference
            ? array_values(array_filter(array_map('trim', (array) ($data['references'] ?? [])), static fn ($r) => $r !== ''))
            : [];

        if ($isTitled) {
            // Three separate centered & underlined lines matching official notice template
            $titleStyle = $this->muolStyle(13, $lang, Font::UNDERLINE_SINGLE);
            $topicLine  = trim((string) ($data['topic_line'] ?? 'ការចូលរួមកម្មវិធី សហគ្រិនមហាវិទ្យាល័យ'));
            if (str_starts_with($topicLine, 'ស្តីពី')) {
                $topicLine = trim(mb_substr($topicLine, mb_strlen('ស្តីពី')));
            }

            $section->addText('សេចក្តីជូនដំណឹង', $titleStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 20,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.15,
            ]);
            $section->addText('ស្តីពី', $titleStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => $topicLine !== '' ? 0 : 100,
                'lineHeight'  => 1.15,
            ]);
            if ($topicLine !== '') {
                $topicRun = $section->addTextRun([
                    'alignment'   => Jc::CENTER,
                    'spaceBefore' => 0,
                    'spaceAfter'  => 100,
                    'lineHeight'  => 1.2,
                ]);
                IntroductionLetterBuilder::addMixedRunText($topicRun, $topicLine, $titleStyle);
            }

            if (!empty($refs)) {
                $this->addSubjectAndReferences($section, $lang, '', $refs, $autoBoldQuotes);
            }
        } else {
            $this->addSalutationAndRecipient(
                $section,
                $lang,
                (string) ($data['salutation'] ?? 'សូមជម្រាបជូន'),
                (string) ($data['recipient'] ?? ''),
                ''
            );

            $this->addSubjectAndReferences(
                $section,
                $lang,
                (string) ($data['subject'] ?? ''),
                $refs,
                $autoBoldQuotes
            );
        }

        // 4. Body & Optional Closing Paragraphs (2.5cm first-line indent, Align Left, 12pt Siemreap + Times New Roman, __...__ / **...** = Muol Underlined)
        $normal12 = $this->siemreapStyle(12, $lang);
        $bold12   = $this->siemreapStyle(12, $lang, true);

        $allParagraphs = array_merge(
            preg_split('/\r\n|\r|\n/', (string) ($data['body_text'] ?? '')) ?: [],
            preg_split('/\r\n|\r|\n/', (string) ($data['closing_text'] ?? '')) ?: []
        );

        foreach ($allParagraphs as $paraRaw) {
            $para = preg_replace('/[\t\r\n]+/u', ' ', trim((string) $paraRaw));
            $para = preg_replace('/ {2,}/u', ' ', (string) $para);
            if ($para === null || $para === '') {
                continue;
            }

            $run = $section->addTextRun([
                'alignment'   => Jc::START,
                'indentation' => [
                    'left'      => 0,
                    'firstLine' => self::FIRST_LINE_INDENT_TWIPS,
                ],
                'spaceBefore' => 0,
                'spaceAfter'  => 40,
                'lineHeight'  => 1.25,
            ]);
            $this->appendRichInlineText($run, $para, $normal12, $bold12, $autoBoldQuotes, $lang, true);
        }

        // 5. Right-Side Dates & Institute Signatory (7122 twips = 12.56cm wide so full institute name never wraps)
        $lunar = trim((string) ($data['lunar_date'] ?? ''));
        $solar = trim((string) ($data['solar_date'] ?? ''));
        $sig   = trim((string) ($data['signatory'] ?? 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង')) ?: 'វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង';

        $sigWidth  = 7122;
        $leftWidth = max(1000, self::CONTENT_WIDTH_TWIPS - $sigWidth);
        $sigTable  = $section->addTable([
            'alignment'        => JcTable::CENTER,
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
        $sigCell = $sigRow->addCell($sigWidth, array_merge($this->noBorderCell(), [
            'marginLeft'  => 0,
            'marginRight' => 0,
        ]));

        if ($lunar !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $lunar, $normal12, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'spaceBefore' => 120,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.15,
            ]);
        }
        if ($solar !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($sigCell, $solar, $normal12, [
                'alignment'   => Jc::CENTER,
                'keepNext'    => true,
                'spaceBefore' => $lunar === '' ? 120 : 0,
                'spaceAfter'  => 20,
                'lineHeight'  => 1.15,
            ]);
        }
        IntroductionLetterBuilder::addMixedParagraphText($sigCell, $sig, $this->muolStyle(12, $lang), [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => ($lunar === '' && $solar === '') ? 120 : 20,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.15,
        ]);

        // 6. Optional Copy-To (ចម្លងជូន៖) — unchecked by default
        $this->addCopyToBlock(
            $section,
            $lang,
            (array) ($data['copy_to'] ?? []),
            $includeCopyTo
        );

        return $phpWord;
    }

    public function saveToTempFile(array $data): string
    {
        return $this->savePhpWordToTemp($this->build($data), 'notification_letter');
    }
}
