<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Moul&family=Siemreap&display=swap" rel="stylesheet">

<style>
    @font-face {
        font-family: 'Khmer OS Muol Light';
        src: url('{{ asset('fonts/KhmerOSmuollight.ttf') }}') format('truetype');
        font-weight: 400;
        font-style: normal;
        font-display: swap;
    }
    @font-face {
        font-family: 'Khmer OS Siemreap';
        src: url('{{ asset('fonts/KhmerOSsiemreap.ttf') }}') format('truetype');
        font-weight: 400;
        font-style: normal;
        font-display: swap;
    }

    .studio-left-card h2.font-khmer-title {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif !important;
        font-weight: 700 !important;
    }
    .studio-a4-sheet {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', serif !important;
        width: 100%;
        max-width: 794px;
        min-height: 1122px;
        padding: 1.5cm 1.5cm 1.5cm 2.0cm;
        background: #ffffff !important;
        color: #0f172a !important;
        box-sizing: border-box;
        overflow-wrap: break-word;
        font-size: 12pt;
        line-height: 1.55;
    }
    .studio-a4-sheet * {
        color: #0f172a;
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', serif !important;
    }
    .studio-a4-sheet .studio-font-siemreap {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', serif !important;
    }
    .studio-a4-sheet .studio-font-muol {
        font-family: 'Times New Roman', Times, 'Khmer OS Muol Light', 'Moul', serif !important;
        font-weight: 400 !important;
        font-synthesis-weight: none;
    }
    .studio-a4-sheet strong {
        font-weight: 700 !important;
    }
    .studio-indent-first {
        text-indent: 1.25rem;
        text-align: justify;
    }
    @media (min-width: 640px) {
        .studio-indent-first {
            text-indent: 2.5cm;
        }
    }
    @media (max-width: 639px) {
        .studio-a4-sheet {
            padding: 18px 14px;
            min-height: auto;
            font-size: 11pt;
            line-height: 1.5;
        }
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }
        html, body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .sidebar, .top-header, .app-footer, .studio-no-print {
            display: none !important;
        }
        .main-area, .content-area {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #ffffff !important;
        }
        .studio-preview-shell {
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            max-height: none !important;
            overflow: visible !important;
        }
        .studio-a4-sheet {
            box-shadow: none !important;
            margin: 0 !important;
            width: 210mm !important;
            max-width: none !important;
            min-height: 296mm !important;
            padding: 1.5cm 1.5cm 1.5cm 2.0cm !important;
            font-size: 12pt !important;
            line-height: 1.55 !important;
            page-break-after: auto;
        }
    }
</style>
