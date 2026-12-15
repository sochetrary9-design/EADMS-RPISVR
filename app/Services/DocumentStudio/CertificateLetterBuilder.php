<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

class CertificateLetterBuilder extends OfficialDocumentBase
{
    /**
     * Build the PhpWord document for លិខិតបញ្ជាក់ (Study / Employment Certificate — ល.ប.ជ).
     */
    public function build(array $data): PhpWord
    {
        ['phpWord' => $phpWord, 'section' => $section, 'lang' => $lang] = $this->createOfficialDocument(12);

        $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? true);
        $certMode       = ($data['cert_mode'] ?? 'study') === 'employment' ? 'employment' : 'study';

        $defaultTitle = $certMode === 'employment'
            ? 'លិខិតបញ្ជាក់ការងារ'
            : 'លិខិតបញ្ជាក់ការសិក្សា';
        $titleText = trim((string) ($data['title_text'] ?? '')) ?: $defaultTitle;

        // 1. Motto & RPITSSVR Header
        $this->addNationalMottoHeader($section, $lang);
        $this->addInstituteHeader(
            $section,
            $lang,
            (string) ($data['letter_no'] ?? ''),
            (string) ($data['letter_code'] ?? 'ល.ប.ជ'),
            true
        );

        // 2. Centered Certificate Title (14pt Muol Light)
        $this->addCenteredTitle($section, $lang, $titleText);

        // 3. Lead-in Issuer Sentence (2.5cm indent)
        $leadIn = trim((string) ($data['issuer_line'] ?? ''))
            ?: 'នាយកវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង សូមបញ្ជាក់ថា៖';
        $this->addBodyParagraph($section, $lang, $leadIn, $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 40, 80);

        // 4. Aligned Key-Value Certificate Rows
        $fields = array_values(array_filter(
            (array) ($data['fields'] ?? []),
            fn ($f) => is_array($f) && trim((string) ($f['label'] ?? '')) !== ''
        ));

        if (count($fields) > 0) {
            $kvTable = $section->addTable([
                'borderSize'       => 0,
                'borderColor'      => 'FFFFFF',
                'cellMarginTop'    => 18,
                'cellMarginBottom' => 18,
                'cellMarginLeft'   => 20,
                'cellMarginRight'  => 20,
            ]);

            $bodyStyle = $this->siemreapStyle(12, $lang);
            $boldStyle = $this->siemreapStyle(12, $lang, true);
            $muolName  = $this->muolStyle(12, $lang);

            foreach ($fields as $idx => $field) {
                $label    = trim((string) ($field['label'] ?? ''));
                $value    = trim((string) ($field['value'] ?? '')) ?: '...........................';
                $isName   = $idx === 0 || str_contains($label, 'នាមត្រកូល');
                $valStyle = $isName ? $muolName : $bodyStyle;

                $row = $kvTable->addRow(null, ['cantSplit' => true]);
                $row->addCell(600, $this->noBorderCell())->addText('', $bodyStyle);
                IntroductionLetterBuilder::addMixedParagraphText(
                    $row->addCell(3200, $this->noBorderCell()),
                    '– ' . $label,
                    $bodyStyle,
                    ['spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.12]
                );
                $row->addCell(300, $this->noBorderCell())->addText('៖', $boldStyle, [
                    'alignment'   => Jc::CENTER,
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.12,
                ]);
                IntroductionLetterBuilder::addMixedParagraphText(
                    $row->addCell(5822, $this->noBorderCell()),
                    $value,
                    $valStyle,
                    ['spaceBefore' => 0, 'spaceAfter' => 0, 'lineHeight' => 1.12]
                );
            }
        }

        // 5. Official Closing Statement (2.5cm indent)
        $closing = trim((string) ($data['closing_text'] ?? ''))
            ?: 'លិខិតបញ្ជាក់នេះ ត្រូវបានចេញជូនសាមីខ្លួន ដើម្បីយកទៅប្រើប្រាស់ជាផ្លូវការតាមដែលអាចប្រើបាន។';
        $this->addBodyParagraph($section, $lang, $closing, $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 100, 60);

        // 6. Signatory Block
        $this->addSignatoryBlock(
            $section,
            $lang,
            (string) ($data['lunar_date'] ?? ''),
            (string) ($data['solar_date'] ?? ''),
            (string) ($data['signatory'] ?? 'នាយកវិទ្យាស្ថាន'),
            false
        );

        // 7. Optional Copy-To (9pt)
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
        return $this->savePhpWordToTemp($this->build($data), 'certificate_letter');
    }
}
