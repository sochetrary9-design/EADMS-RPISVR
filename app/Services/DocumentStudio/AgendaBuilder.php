<?php

namespace App\Services\DocumentStudio;

use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Style\Language;

class AgendaBuilder
{
    private const FONT_MUOL     = 'Khmer OS Muol Light';
    private const FONT_SIEMREAP = 'Khmer OS Siemreap';
    private const FONT_TACTEING = 'Tacteing';

    /**
     * Append parsed inline bold and regular segments onto a PhpWord TextRun.
     */
    private function appendInlineSegments(TextRun $run, string $text, array $normalStyle, array $boldStyle): void
    {
        foreach (IntroductionLetterBuilder::parseInlineBoldSegments($text, false) as $segment) {
            IntroductionLetterBuilder::addMixedRunText($run, $segment['text'], $segment['bold'] ? $boldStyle : $normalStyle);
        }
    }

    /**
     * Build the PhpWord document for Template #3: របៀបវារៈ (Agenda).
     */
    public function build(array $data): PhpWord
    {
        Settings::setOutputEscapingEnabled(true);
        $phpWord   = new PhpWord();
        $khmerLang = new Language('km-KH', 'km-KH', 'km-KH');

        $phpWord->getSettings()->setThemeFontLang($khmerLang);
        $phpWord->setDefaultFontName(self::FONT_SIEMREAP);
        $phpWord->setDefaultFontSize(11);
        $phpWord->setDefaultParagraphStyle([
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.0,
        ]);

        // Exact A4 Portrait Page Setup:
        // Top 0.39" (562 twips), Bottom 0.39" (562 twips), Left 0.39" (562 twips), Right 0.39" (562 twips), Gutter 0"
        // Usable content width: 11906 - 562 - 562 = 10782 twips
        $section = $phpWord->addSection([
            'paperSize'    => 'A4',
            'pageSizeW'    => Converter::cmToTwip(21.0),
            'pageSizeH'    => Converter::cmToTwip(29.7),
            'marginTop'    => 562,
            'marginBottom' => 562,
            'marginLeft'   => 562,
            'marginRight'  => 562,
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
        $muolHeaderLeftStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 11,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolProgramStyle = [
            'name'  => self::FONT_MUOL,
            'size'  => 11.5,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $muolTableHeaderStyle = [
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
        $cellTextStyle = [
            'name'  => self::FONT_SIEMREAP,
            'size'  => 11,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $cellBoldTextStyle = [
            'name'  => self::FONT_SIEMREAP,
            'size'  => 11,
            'bold'  => true,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $sectionBannerStyle = [
            'name'  => self::FONT_SIEMREAP,
            'size'  => 11.5,
            'bold'  => false,
            'color' => '0F172A',
            'lang'  => $khmerLang,
        ];
        $italicNoteStyle = [
            'name'   => self::FONT_SIEMREAP,
            'size'   => 10.5,
            'bold'   => false,
            'italic' => true,
            'color'  => '0F172A',
            'lang'   => $khmerLang,
        ];

        // Tacteing ornament style (26pt)
        $tacteingStyle = [
            'name'  => self::FONT_TACTEING,
            'size'  => 26,
            'bold'  => false,
            'color' => '0F172A',
        ];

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

        // ── 2. Left-Aligned Ministry & Institute Block (No Logo) ────────
        $section->addText('ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ', $muolHeaderLeftStyle, [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 20,
            'lineHeight'  => 1.08,
        ]);
        $section->addText('វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង', $muolHeaderLeftStyle, [
            'alignment'   => Jc::START,
            'spaceBefore' => 0,
            'spaceAfter'  => 100,
            'lineHeight'  => 1.08,
        ]);

        // ── 3. Centered Program Title, Topic & Dates (Khmer OS Muol Light)
        $section->addText('កម្មវិធី', $muolProgramStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 20,
            'spaceAfter'  => 60,
            'lineHeight'  => 1.15,
        ]);

        $topic = trim((string) ($data['topic'] ?? ''));
        if ($topic !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($section, $topic, $muolProgramStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 40,
                'lineHeight'  => 1.2,
            ]);
        }

        $lunarDate = trim((string) ($data['lunar_date'] ?? ''));
        if ($lunarDate !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($section, $lunarDate, $muolProgramStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 40,
                'lineHeight'  => 1.15,
            ]);
        }

        $solarDate = trim((string) ($data['solar_date'] ?? ''));
        if ($solarDate !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($section, $solarDate, $muolProgramStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 140,
                'lineHeight'  => 1.15,
            ]);
        }

        // ── 4. Dynamic 3-Column Agenda Table (1940 + 6686 + 2156 = 10782)
        $colTime    = 1940;
        $colDesc    = 6686;
        $colRemarks = 2156;
        $totalWidth = $colTime + $colDesc + $colRemarks;

        $table = $section->addTable([
            'borderSize'       => 6,
            'borderColor'      => '000000',
            'cellMarginTop'    => 70,
            'cellMarginBottom' => 70,
            'cellMarginLeft'   => 100,
            'cellMarginRight'  => 100,
            'alignment'        => JcTable::CENTER,
        ]);

        // Table Header Row
        $hdrRow = $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
        $hdrRow->addCell($colTime, ['valign' => 'center'])->addText('ម៉ោង', $muolTableHeaderStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.1,
        ]);
        $hdrRow->addCell($colDesc, ['valign' => 'center'])->addText('បរិយាយ', $muolTableHeaderStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.1,
        ]);
        $hdrRow->addCell($colRemarks, ['valign' => 'center'])->addText('ផ្សេងៗ', $muolTableHeaderStyle, [
            'alignment'   => Jc::CENTER,
            'spaceBefore' => 0,
            'spaceAfter'  => 0,
            'lineHeight'  => 1.1,
        ]);

        $items = array_values($data['items'] ?? []);
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $type = ($item['type'] ?? 'item') === 'section' ? 'section' : 'item';

            if ($type === 'section') {
                $bannerText = trim((string) ($item['description'] ?? ''));
                if ($bannerText === '') {
                    continue;
                }
                $bannerRow = $table->addRow(null, ['cantSplit' => true]);
                IntroductionLetterBuilder::addMixedParagraphText(
                    $bannerRow->addCell($totalWidth, ['gridSpan' => 3, 'valign' => 'center']),
                    $bannerText,
                    $sectionBannerStyle,
                    [
                        'alignment'   => Jc::CENTER,
                        'spaceBefore' => 20,
                        'spaceAfter'  => 20,
                        'lineHeight'  => 1.15,
                    ]
                );
                continue;
            }

            $timeText    = trim((string) ($item['time'] ?? ''));
            $descText    = trim((string) ($item['description'] ?? ''));
            $remarksText = trim((string) ($item['remarks'] ?? ''));

            if ($timeText === '' && $descText === '' && $remarksText === '') {
                continue;
            }

            $row = $table->addRow(null, ['cantSplit' => true]);

            IntroductionLetterBuilder::addMixedParagraphText($row->addCell($colTime, ['valign' => 'center']), $timeText, $cellTextStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.15,
            ]);

            $descCell = $row->addCell($colDesc, ['valign' => 'center']);
            $lines    = $descText !== '' ? (preg_split('/\r\n|\r|\n/', $descText) ?: [$descText]) : [''];
            foreach ($lines as $line) {
                $descRun = $descCell->addTextRun([
                    'alignment'   => Jc::START,
                    'spaceBefore' => 0,
                    'spaceAfter'  => 0,
                    'lineHeight'  => 1.15,
                ]);
                $this->appendInlineSegments($descRun, trim($line), $cellTextStyle, $cellBoldTextStyle);
            }

            IntroductionLetterBuilder::addMixedParagraphText($row->addCell($colRemarks, ['valign' => 'center']), $remarksText, $cellTextStyle, [
                'alignment'   => Jc::CENTER,
                'spaceBefore' => 0,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.15,
            ]);
        }

        // ── 5. Bottom Italic Note ───────────────────────────────────────
        $bottomNote = trim((string) ($data['bottom_note'] ?? ''));
        if ($bottomNote !== '') {
            IntroductionLetterBuilder::addMixedParagraphText($section, $bottomNote, $italicNoteStyle, [
                'alignment'   => Jc::START,
                'spaceBefore' => 80,
                'spaceAfter'  => 0,
                'lineHeight'  => 1.1,
            ]);
        }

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

        $tempPath = $tempDir . DIRECTORY_SEPARATOR . 'agenda_' . uniqid('', true) . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tempPath);

        return $tempPath;
    }
}
