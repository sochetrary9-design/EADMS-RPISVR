<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;

class RequestLetterBuilder extends OfficialDocumentBase
{
    /**
     * Build the PhpWord document for លិខិតស្នើ (Request Letter — ល.ស.ន).
     */
    public function build(array $data): PhpWord
    {
        ['phpWord' => $phpWord, 'section' => $section, 'lang' => $lang] = $this->createOfficialDocument(12);

        $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? true);
        $isInternal     = ($data['request_mode'] ?? 'external') === 'internal';

        // 1. Motto & RPITSSVR Header
        $this->addNationalMottoHeader($section, $lang);
        $this->addInstituteHeader(
            $section,
            $lang,
            (string) ($data['letter_no'] ?? ''),
            (string) ($data['letter_code'] ?? 'ល.ស.ន'),
            true
        );

        // 2. Centered Title (optional for internal/standard request letter if shown)
        if (!empty($data['show_title'])) {
            $this->addCenteredTitle($section, $lang, 'លិខិតស្នើ');
        }

        // 3. Salutation, Recipient & Optional Via (តាមរយៈ)
        $this->addSalutationAndRecipient(
            $section,
            $lang,
            (string) ($data['salutation'] ?? 'សូមគោរពជូន'),
            (string) ($data['recipient'] ?? ''),
            (string) ($data['via'] ?? '')
        );

        // 4. Subject (កម្មវត្ថុ) & Dynamic References (យោង)
        $this->addSubjectAndReferences(
            $section,
            $lang,
            (string) ($data['subject'] ?? ''),
            (array) ($data['references'] ?? []),
            $autoBoldQuotes
        );

        // 5. Body Paragraphs (2.5cm first-line indent)
        $bodyParagraphs = preg_split('/\r\n|\r|\n/', (string) ($data['body_text'] ?? '')) ?: [];
        foreach ($bodyParagraphs as $para) {
            $this->addBodyParagraph($section, $lang, $para, $autoBoldQuotes);
        }

        // 6. Request Paragraph & Courtesy Closing
        $this->addBodyParagraph($section, $lang, (string) ($data['request_paragraph'] ?? ''), $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 40, 40);
        $this->addBodyParagraph($section, $lang, (string) ($data['courtesy_closing'] ?? ''), $autoBoldQuotes, self::FIRST_LINE_INDENT_TWIPS, 20, 60);

        // 7. Signatory Block (External vs Internal with Approval Box)
        $this->addSignatoryBlock(
            $section,
            $lang,
            (string) ($data['lunar_date'] ?? ''),
            (string) ($data['solar_date'] ?? ''),
            (string) ($data['signatory'] ?? 'នាយកវិទ្យាស្ថាន'),
            $isInternal,
            (string) ($data['approval_heading'] ?? 'ចំណាររបស់ថ្នាក់ដឹកនាំ')
        );

        // 8. Optional Copy-To (ចម្លងជូន៖)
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
        return $this->savePhpWordToTemp($this->build($data), 'request_letter');
    }
}
