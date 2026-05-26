<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 297mm;
            height: 210mm;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: #ffffff;
        }

        .certificate-page {
            display: block;
            width: 297mm;
            height: 210mm;
            margin: 0;
            padding: 0;
            page-break-after: avoid;
            page-break-before: avoid;
            page-break-inside: avoid;
        }

        .certificate-image {
            display: block;
            width: 297mm;
            height: 210mm;
        }
    </style>
</head>
<body>
    <main class="certificate-page">
        <img
            class="certificate-image"
            src="data:image/svg+xml;base64,{{ base64_encode($svg) }}"
            alt="Certificate for {{ $certificate->recipient_name }}"
        >
    </main>
</body>
</html>
