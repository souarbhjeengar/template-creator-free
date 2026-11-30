<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $subject }}</title>
    <style>
        @page {
            margin-top: 15mm;
            margin-bottom: 15mm;
            margin-left: 18mm;
            margin-right: 18mm;
        }
        @if($template->header_image_path)
        @page :first {
            margin-top: 45mm;
            header: html_page-header;
        }
        @endif
        body {
            font-family: sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }
        .header-content {
            text-align: center;
            margin-bottom: 10px;
        }
        .header-content img {
            max-width: 100%;
            max-height: 85px;
        }
        .footer-content {
            margin-top: 35px;
            text-align: center;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            page-break-inside: avoid;
        }
        .footer-image-content {
            margin-top: 35px;
            text-align: center;
            padding: 0;
            border: none;
            page-break-inside: avoid;
        }
        .footer-image-content img {
            max-width: 100%;
        }
        .subject {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .body {
            margin-bottom: 30px;
        }
        .font-kruti,
        [data-font="krutidev-010"],
        [style*="krutidev"],
        [style*="kruti"],
        [style*="Kruti"] {
            font-family: krutidev010, krutidev-010, krutidev, sans-serif !important;
        }
        .num-shield,
        span.num-shield,
        span[style*="arial"],
        span[style*="Arial"],
        span[style*="helvetica"],
        span[style*="sans-serif"] {
            font-family: sans-serif, Arial, DejaVuSans !important;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
            page-break-inside: avoid;
        }
        .signature img {
            max-width: 200px;
            max-height: 80px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 12px;
        }
        th, td {
            vertical-align: top;
            padding: 4px;
        }
        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    @if($template->header_image_path)
    <htmlpageheader name="page-header">
        <div class="header-content">
            <img src="{{ storage_path('app/public/' . $template->header_image_path) }}" alt="Header">
        </div>
    </htmlpageheader>
    @endif

    @php
        $isKruti = \App\Services\KrutiDevConverterService::isKrutiDev($template->body ?? '');
    @endphp

    <div class="body">
        @if($isKruti)
        <div class="font-kruti" style="font-family: krutidev010, krutidev-010, krutidev, sans-serif !important;">
            {!! \App\Models\LegalTemplate::sanitizeHtmlForPdf($body) !!}
        </div>
        @else
            {!! \App\Models\LegalTemplate::sanitizeHtmlForPdf($body) !!}
        @endif
    </div>

    @if($template->signature_image_path)
    <div class="signature">
        <img src="{{ storage_path('app/public/' . $template->signature_image_path) }}" alt="Signature">
    </div>
    @endif

    @if($template->footer_type === 'image' && $template->footer_image_path)
    <div class="footer-image-content">
        <img src="{{ storage_path('app/public/' . $template->footer_image_path) }}" alt="Footer">
    </div>
    @elseif($template->footer_text)
    <div class="footer-content">
        {!! nl2br(e($template->footer_text)) !!}
    </div>
    @endif
</body>
</html>
