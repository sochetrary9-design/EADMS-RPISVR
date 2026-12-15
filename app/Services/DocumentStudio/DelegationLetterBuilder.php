<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Tab;

class DelegationLetterBuilder extends OfficialDocumentBase
{
    /**
     * Exact Page Setup for Delegation Letter:
     * A4 (11906 twips) - Left 0.98" (1417 twips / 2.5cm) - Right 0.59" (850 twips / 1.5cm) = 9639 twips.
     */
    private const DELEGATION_LEFT_MARGIN_TWIPS   = 1417;
    private const DELEGATION_CONTENT_WIDTH_TWIPS = 9639;

    /**
     * Insert Zero-Width Space (\u{200B}) between Khmer words/syllables cleanly
     * without breaking subscript clusters (\u{17D2}) or dependent vowels/marks,
     * enabling smooth flush-left + flush-right Word justification (Jc::BOTH).
     */
    public static function segmentKhmerWords(string $text): string
    {
        if ($text === '') {
            return '';
        }

        // Remove any pre-existing ZWSP before inserting clean dictionary boundaries
        $clean = str_replace("\u{200B}", '', $text);

        if (class_exists(\IntlBreakIterator::class)) {
            $it = \IntlBreakIterator::createWordInstance('km_KH');
            $it->setText($clean);

            $out  = '';
            $prev = '';
            foreach ($it->getPartsIterator() as $part) {
                if (
                    $prev !== ''
                    && preg_match('/\p{Khmer}$/u', $prev) === 1
                    && preg_match('/\x{17D2}$/u', $prev) !== 1
                    && preg_match('/^[\x{1780}-\x{17B3}]/u', $part) === 1
                ) {
                    $out .= "\u{200B}";
                }
                $out .= $part;
                $prev = $part;
            }

            return $out;
        }

        // Fallback syllable-cluster split if intl is unavailable (never breaks coeng or combining marks)
        return preg_replace(
            '/([\x{1780}-\x{17B3}](?:\x{17D2}[\x{1780}-\x{17B3}])*[\x{17B6}-\x{17D1}\x{17D3}\x{17DD}]*)(?=[\x{1780}-\x{17B3}])/u',
            "$1\u{200B}",
            $clean
        ) ?? $clean;
    }

    /**
     * Build the PhpWord document for លិខិតផ្ទេរសិទ្ធិ (Delegation of Authority Letter — ល.ផ.ស).
     */
    public function build(array $data): PhpWord
    {
        ['phpWord' => $phpWord, 'section' => $section, 'lang' => $lang] = $this->createOfficialDocument(
            12,
            self::DELEGATION_LEFT_MARGIN_TWIPS
        );

        $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? false);
        $headerLevel    = ($data['header_level'] ?? 'director') === 'office' ? 'office' : 'director';

        // 1. Top-Center National Motto (13pt Muol / 13pt Siemreap) + Tacteing '3' (22pt)
        $this->addNationalMottoHeader($section, $lang);

        // 2. Left Header Block: Director Level (Ministry + Institute + No, NO Logo)
        //    vs Office/Department Level (Logo 3cm x 2.9cm + Institute + Office, NO Ministry)
        $muolHeader     = $this->muolStyle(12, $lang);
        $siemreapHeader = $this->siemreapStyle(12, $lang);
        $noInput        = trim((string) ($data['letter_no'] ?? ''));
        $noText         = $noInput !== '' ? IntroductionLetterBuilder::toKhmerNumerals($noInput) : '.......................';
        $letterCode     = trim((string) ($data['letter_code'] ?? '')) ?: 'វ.ព.ភ.ត.ស.ស្វ.រ/ល.ផ.ស';

        if ($headerLevel === 'office') {
            $logoPath = public_path('images/logo.png');
            if (is_file($logoPath)) {
                $section->addImage($logoPath, [
                    'width'     => Converter::cmToPoint(2.9),
                    'height'    => Converter::cmToPoint(3.0),
                    'alignment' => Jc::START,
                ]);
            }

            $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolHeader, [
                'alignment'   => Jc::START,
                'spaceBefore' => 20,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);

            $officeName = trim((string) ($data['office_name'] ?? '')) ?: 'ការិយាល័យរដ្ឋបាល និងបុគ្គលិក';
            IntroductionLetterBuilder::addMixedParagraphText($section, $officeName, $muolHeader, [
                'alignment'   => Jc::START,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
        } else {
            $section->addText('ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ', $muolHeader, [
                'alignment'   => Jc::START,
                'spaceBefore' => 10,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
            $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolHeader, [
                'alignment'   => Jc::START,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.0,
            ]);
        }

        // 'លេខ ៖ ' in Khmer OS Muol Light 12pt; dots + code in Khmer OS Siemreap 12pt (untouched, no ZWSP)
        $noRun = $section->addTextRun([
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 100,
            'lineHeight'  => 1.0,
        ]);
        $noRun->addText('លេខ ៖ ', $muolHeader);
        IntroductionLetterBuilder::addMixedRunText($noRun, $noText . ' ', $siemreapHeader);
        IntroductionLetterBuilder::addMixedRunText($noRun, $letterCode, $siemreapHeader);

        // 3. Centered Title: លិខិតផ្ទេរសិទ្ធិ (14pt Khmer OS Muol Light)
        $this->addCenteredTitle($section, $lang, 'លិខិតផ្ទេរសិទ្ធិ');

        // 4. Reference (យោង ៖) — hanging indent 2.5cm (1417 twips) with tab stops at 2.0cm (1134) and 2.5cm (1417)
        $refs = array_values(array_filter(array_map('trim', (array) ($data['references'] ?? [])), fn ($r) => $r !== ''));
        if (count($refs) > 0) {
            $body12    = $this->siemreapStyle(12, $lang);
            $bold12    = $this->siemreapStyle(12, $lang, true);
            $muolLabel = $this->muolStyle(12, $lang);

            foreach ($refs as $idx => $line) {
                $refRun = $section->addTextRun([
                    'alignment'   => Jc::START,
                    'indentation' => [
                        'left'    => self::FIRST_LINE_INDENT_TWIPS,
                        'hanging' => self::FIRST_LINE_INDENT_TWIPS,
                    ],
                    'tabs'        => [
                        new Tab(Tab::TAB_STOP_LEFT, self::LABEL_WIDTH_TWIPS),
                        new Tab(Tab::TAB_STOP_LEFT, self::FIRST_LINE_INDENT_TWIPS),
                    ],
                    'spaceBefore' => $idx === 0 ? 20 : 0,
                    'spaceAfter'  => $idx === count($refs) - 1 ? 60 : 15,
                    'lineHeight'  => 1.15,
                ]);

                if ($idx === 0) {
                    $refRun->addText('យោង', $muolLabel);
                    $refRun->addText('__EADMS_TAB__', $muolLabel);
                    $refRun->addText('៖', $muolLabel);
                    $refRun->addText('__EADMS_TAB__', $muolLabel);
                } else {
                    $refRun->addText('__EADMS_TAB__', $muolLabel);
                    $refRun->addText('__EADMS_TAB__', $muolLabel);
                }

                $prefix = (count($refs) > 1 && !str_starts_with($line, '-') && !str_starts_with($line, '–')) ? '- ' : '';
                $this->appendRichInlineText($refRun, $prefix . $line, $body12, $bold12, $autoBoldQuotes, $lang);
            }
        }

        // 5. Main Delegation Body Paragraph — clean single spaces, Khmer word ZWSP segmentation,
        //    2.5cm first-line indent (1417 twips), Justify (Jc::BOTH), Before 0 / After 0, Siemreap 12pt
        $rawBody = str_replace("\u{200B}", '', (string) ($data['body_text'] ?? ''));
        $rawBody = preg_replace('/[\t\r\n\s]+/u', ' ', trim($rawBody)) ?? '';
        $rawBody = trim((string) preg_replace('/ {2,}/u', ' ', $rawBody));
        if ($rawBody !== '') {
            $bodyRun = $section->addTextRun([
                'alignment'   => Jc::BOTH,
                'indentation' => [
                    'left'      => 0,
                    'firstLine' => self::FIRST_LINE_INDENT_TWIPS,
                ],
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.18,
            ]);

            $normal12 = $this->siemreapStyle(12, $lang);
            $bold12   = $this->siemreapStyle(12, $lang, true);
            $muol12   = $this->muolStyle(12, $lang);

            foreach (IntroductionLetterBuilder::parseRichSegments($rawBody, $autoBoldQuotes) as $segment) {
                $style     = !empty($segment['muol']) ? $muol12 : ($segment['bold'] ? $bold12 : $normal12);
                $segmented = self::segmentKhmerWords($segment['text']);
                IntroductionLetterBuilder::addMixedRunText($bodyRun, $segmented, $style);
            }
        }

        // 6. Right-Aligned Lunar & Solar Dates (12pt Siemreap) + Signatory (12pt Muol Light)
        $this->addSignatoryBlock(
            $section,
            $lang,
            (string) ($data['lunar_date'] ?? ''),
            (string) ($data['solar_date'] ?? ''),
            (string) ($data['signatory'] ?? 'នាយកវិទ្យាស្ថាន'),
            false,
            'ចំណាររបស់ថ្នាក់ដឹកនាំ',
            self::DELEGATION_CONTENT_WIDTH_TWIPS
        );

        // 7. Optional Bottom-Left ចម្លងជូន (9pt Muol Light heading + 9pt Siemreap items ending with - ឯកសារកាលប្បវត្តិ)
        $this->addCopyToBlock(
            $section,
            $lang,
            (array) ($data['copy_to'] ?? []),
            (bool) ($data['include_copy_to'] ?? false),
            'ចម្លងជូន',
            'ឯកសារកាលប្បវត្តិ'
        );

        return $phpWord;
    }

    public function saveToTempFile(array $data): string
    {
        return $this->savePhpWordToTemp($this->build($data), 'delegation_letter');
    }
}
