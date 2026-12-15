<?php

namespace App\Services\DocumentStudio;

use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class StudioPdfFactory
{
    /**
     * Create a configured mPDF instance with local Khmer OS fonts & OTL enabled.
     */
    public function make(array $overrides = []): Mpdf
    {
        $tempDir = storage_path('app/private/tmp/mpdf');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $defaultConfig     = (new ConfigVariables())->getDefaults();
        $defaultFontConfig = (new FontVariables())->getDefaults();

        $config = array_merge([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'default_font'      => 'khmersiemreap',
            'default_font_size' => 12,
            'margin_top'        => 15,
            'margin_bottom'     => 15,
            'margin_left'       => 25,
            'margin_right'      => 15,
            'autoScriptToLang'  => false,
            'autoLangToFont'    => false,
            'tempDir'           => $tempDir,
            'fontDir'          => array_merge($defaultConfig['fontDir'], [public_path('fonts')]),
            'fontdata'         => $defaultFontConfig['fontdata'] + [
                'khmermuol' => [
                    'R'      => 'KhmerOSmuollight.ttf',
                    'useOTL' => 0xFF,
                ],
                'khmersiemreap' => [
                    'R'      => 'KhmerOSsiemreap.ttf',
                    'useOTL' => 0xFF,
                ],
            ],
        ], $overrides);

        return new Mpdf($config);
    }

    /**
     * Render a Blade view through mPDF and return raw PDF binary bytes.
     */
    public function renderView(string $view, array $data = [], array $overrides = [], ?string $title = null): string
    {
        $html = view($view, $data)->render();
        $mpdf = $this->make($overrides);
        if ($title !== null && $title !== '') {
            $mpdf->SetTitle($title);
        }
        $mpdf->WriteHTML($html);

        return $mpdf->Output('', Destination::STRING_RETURN);
    }
}
