<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;

class MissionOrderBuilder extends OfficialDocumentBase
{
    /**
     * Build the PhpWord document for លិខិតបញ្ជាបេសកកម្ម (Mission Order — ល.ប.ប).
     */
    public function build(array $data): PhpWord
    {
        ['phpWord' => $phpWord, 'section' => $section, 'lang' => $lang] = $this->createOfficialDocument(12);

        $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? true);

        // 1. Motto & RPITSSVR Header
        $this->addNationalMottoHeader($section, $lang);
        $this->addInstituteHeader(
            $section,
            $lang,
            (string) ($data['letter_no'] ?? ''),
            (string) ($data['letter_code'] ?? 'ល.ប.ប'),
            true
        );

        // 2. Centered Title (14pt Muol Light)
        $this->addCenteredTitle($section, $lang, 'លិខិតបញ្ជាបេសកកម្ម');

        // 3. References (យោង ៖)
        $refs = array_values(array_filter(array_map('trim', (array) ($data['references'] ?? [])), fn ($r) => $r !== ''));
        if (count($refs) > 0) {
            $this->addSubjectAndReferences($section, $lang, '', $refs, $autoBoldQuotes);
        }

        // 4. Mission Assignment Paragraph (2.5cm first-line indent)
        $this->addBodyParagraph($section, $lang, (string) ($data['mission_text'] ?? ''), $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 60, 60);

        // 5. Dynamic Staff List Table (Name | Position / Unit)
        $staffList = array_values(array_filter(
            (array) ($data['staff'] ?? []),
            fn ($s) => is_array($s) && trim((string) ($s['name'] ?? '')) !== ''
        ));

        if (count($staffList) > 0) {
            $staffTable = $section->addTable([
                'borderSize'       => 0,
                'borderColor'      => 'FFFFFF',
                'cellMarginTop'    => 15,
                'cellMarginBottom' => 15,
                'cellMarginLeft'   => 20,
                'cellMarginRight'  => 20,
            ]);

            $bodyStyle = $this->siemreapStyle(12, $lang);
            $muolName  = $this->muolStyle(12, $lang);

            foreach ($staffList as $index => $person) {
                $num     = IntroductionLetterBuilder::toKhmerNumerals($index + 1);
                $parts   = IntroductionLetterBuilder::splitStaffNameParts($person);
                $pos     = trim((string) ($person['position'] ?? ''));
                $dept    = trim((string) ($person['department'] ?? ''));
                $posDept = $pos !== '' && $dept !== '' && !str_contains($pos, $dept)
                    ? "{$pos} — {$dept}"
                    : ($pos !== '' ? $pos : ($dept !== '' ? $dept : '—'));

                $row = $staffTable->addRow(null, ['cantSplit' => true]);
                $row->addCell(600, $this->noBorderCell())->addText('', $bodyStyle);

                $nameRun = $row->addCell(3900, $this->noBorderCell())->addTextRun([
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.08,
                ]);
                IntroductionLetterBuilder::addMixedRunText(
                    $nameRun,
                    "{$num}. " . ($parts['honorific'] !== '' ? $parts['honorific'] . ' ' : ''),
                    $bodyStyle
                );
                IntroductionLetterBuilder::addMixedRunText($nameRun, $parts['name'], $muolName);

                IntroductionLetterBuilder::addMixedParagraphText(
                    $row->addCell(5422, $this->noBorderCell()),
                    $posDept,
                    $bodyStyle,
                    ['spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.08]
                );
            }
        }

        // 6. Standard Authority Support Closing
        $this->addBodyParagraph(
            $section,
            $lang,
            (string) ($data['closing_text'] ?? 'សូមបណ្តាអង្គភាពមានសមត្ថកិច្ច មេត្តាទទួលស្គាល់ ជួយសម្រួល និងផ្តល់ការគាំទ្រចាំបាច់នានាដល់មន្ត្រីខាងលើ ដើម្បីបំពេញបេសកកម្មឱ្យទទួលបានជោគជ័យ។'),
            $autoBoldQuotes,
            self::FIRST_LINE_INDENT_TWIPS,
            80,
            60
        );

        // 7. Signatory Block
        $this->addSignatoryBlock(
            $section,
            $lang,
            (string) ($data['lunar_date'] ?? ''),
            (string) ($data['solar_date'] ?? ''),
            (string) ($data['signatory'] ?? 'នាយកវិទ្យាស្ថាន'),
            false
        );

        // 8. Optional Copy-To (9pt)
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
        return $this->savePhpWordToTemp($this->build($data), 'mission_order');
    }
}
