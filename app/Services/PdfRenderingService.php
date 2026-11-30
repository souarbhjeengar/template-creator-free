<?php

namespace App\Services;

use App\Models\LegalTemplate;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class PdfRenderingService
{
    /**
     * Render a template preview to PDF.
     */
    public function renderTemplatePdf(LegalTemplate $template, mixed $customData = null, string $filename = 'template-preview.pdf'): Response
    {
        $tempDir = storage_path('app/mpdf');
        File::ensureDirectoryExists($tempDir);

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => $tempDir,
            'mode' => 'utf-8',
            'format' => 'Legal',
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_left' => 18,
            'margin_right' => 18,
            'setAutoTopMargin' => false,
            'setAutoBottomMargin' => 'stretch',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'shrink_tables_to_fit' => 1,
            'keep_table_proportions' => true,
            'fontDir' => array_merge($fontDirs, [
                public_path('assets/fonts'),
            ]),
            'fontdata' => $fontData + [
                'krutidev010' => [
                    'R' => 'krutidev-010.ttf',
                ],
                'krutidev-010' => [
                    'R' => 'krutidev-010.ttf',
                ],
                'kruti dev 010' => [
                    'R' => 'krutidev-010.ttf',
                ],
                'krutidev' => [
                    'R' => 'krutidev-010.ttf',
                ],
                'kruti dev' => [
                    'R' => 'krutidev-010.ttf',
                ],
            ],
        ]);

        $subject = $template->renderSubject($customData);
        $body = $template->renderBody($customData);

        $html = View::make('pdf.template', [
            'template' => $template,
            'subject' => $subject,
            'body' => $body,
        ])->render();

        $mpdf->WriteHTML($html);

        return response($mpdf->Output($filename, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }
}
