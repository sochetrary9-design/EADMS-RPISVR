<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;

class DirectiveLetterBuilder extends OfficialDocumentBase
{
    /**
     * Build the PhpWord document for លិខិតបង្គាប់ការ (Directive / Assignment Order — ល.ប.ក).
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
            (string) ($data['letter_code'] ?? 'ល.ប.ក'),
            true
        );

        // 2. Centered Title (14pt Muol Light)
        $this->addCenteredTitle($section, $lang, 'លិខិតបង្គាប់ការ');

        // 3. References (យោង ៖)
        $refs = array_values(array_filter(array_map('trim', (array) ($data['references'] ?? [])), fn ($r) => $r !== ''));
        if (count($refs) > 0) {
            $this->addSubjectAndReferences($section, $lang, '', $refs, $autoBoldQuotes);
        }

        // 4. Assignment Intro Paragraph (2.5cm first-line indent)
        $this->addBodyParagraph($section, $lang, (string) ($data['intro_text'] ?? ''), $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 60, 60);

        // 5. Dynamic Staff List Table (Name | Position/Unit | Committee Role)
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
            $boldStyle = $this->siemreapStyle(12, $lang, true);
            $muolName  = $this->muolStyle(12, $lang);

            foreach ($staffList as $index => $person) {
                $num      = IntroductionLetterBuilder::toKhmerNumerals($index + 1);
                $parts    = IntroductionLetterBuilder::splitStaffNameParts($person);
                $pos      = trim((string) ($person['position'] ?? ''));
                $dept     = trim((string) ($person['department'] ?? ''));
                $posDept  = $pos !== '' && $dept !== '' && !str_contains($pos, $dept)
                    ? "{$pos} ({$dept})"
                    : ($pos !== '' ? $pos : ($dept !== '' ? $dept : '—'));
                $commRole = trim((string) ($person['committee_role'] ?? '')) ?: 'ជាសមាជិក';

                $row = $staffTable->addRow(null, ['cantSplit' => true]);
                $row->addCell(320, $this->noBorderCell())->addText('', $bodyStyle);

                $nameRun = $row->addCell(3400, $this->noBorderCell())->addTextRun([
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
                    $row->addCell(4102, $this->noBorderCell()),
                    $posDept,
                    $bodyStyle,
                    ['spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.08]
                );

                IntroductionLetterBuilder::addMixedParagraphText(
                    $row->addCell(2100, $this->noBorderCell()),
                    $commRole,
                    $boldStyle,
                    ['spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.08]
                );
            }
        }

        // 6. Optional Additional Directive Notes + Closing Validity Sentence
        foreach (preg_split('/\r\n|\r|\n/', (string) ($data['extra_text'] ?? '')) ?: [] as $para) {
            $this->addBodyParagraph($section, $lang, $para, $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 50, 30);
        }

        $this->addBodyParagraph(
            $section,
            $lang,
            (string) ($data['validity_text'] ?? 'លិខិតបង្គាប់ការនេះ មានប្រសិទ្ធភាពរហូតដល់ថ្ងៃចប់បេសកកម្ម។'),
            $autoBoldQuotes,
            self::FIRST_LINE_INDENT_TWIPS,
            60,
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
            (bool) ($data['include_copy_to'] ?? true)
        );

        return $phpWord;
    }

    public function saveToTempFile(array $data): string
    {
        return $this->savePhpWordToTemp($this->build($data), 'directive_letter');
    }
}
