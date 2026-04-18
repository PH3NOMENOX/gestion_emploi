<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du Temps - {{ $filterTitle }}</title>
    <style>
        @page {
            margin: 0.5cm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.2;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            margin-bottom: 5px;
        }
        .header-table td {
            height: 60px;
            border: 1px solid #333;
            vertical-align: middle;
            text-align: center;
            padding: 2px;
        }
        .logo-cmc {
            max-height: 45px;
            display: block;
            margin: 0 auto;
        }
        .logo-ofppt {
            max-height: 45px;
            display: block;
            margin: 0 auto;
        }
        .header-center {
            font-weight: bold;
        }
        .main-title {
            text-align: center;
            color: #31acc1;
            font-size: 14px;
            font-weight: bold;
            margin: 3px 0;
            text-decoration: underline;
        }
        .info-bar {
            width: 100%;
            margin-bottom: 3px;
            border-collapse: collapse;
        }
        .info-bar td {
            padding: 2px 5px;
            border: 1px solid #000;
            font-size: 8px;
        }
        .label {
            font-weight: bold;
            background-color: #f2f2f2;
            width: 15%;
        }
        .value {
            width: 35%;
        }
        .timetable {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 30px; /* Increased margin top */
        }
        .timetable th, .timetable td {
            border: 1.5px solid #000;
            padding: 3px;
            text-align: center;
            height: 60px; /* Fine-tuned height: smaller but fills page */
            vertical-align: middle;
            overflow: hidden;
        }
        .timetable th {
            background-color: #d9d9d9;
            font-weight: bold;
            font-size: 9px;
            height: 30px;
        }
        .day-column {
            background-color: #eee;
            font-weight: bold;
            width: 75px;
        }
        .session-box {
            font-size: 8px;
        }
        .formateur {
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }
        .salle {
            color: #333;
            font-weight: bold;
        }
        .footer {
            margin-top: 8px;
            width: 100%;
        }
        .nb {
            font-style: italic;
            font-size: 7.5px;
            margin-bottom: 5px;
        }
        .signatures {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-box {
            width: 33%;
            text-align: center;
            vertical-align: top;
            padding: 0 5px;
        }
        .stamp {
            border: 3px double #31acc1;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            display: inline-block;
            margin-top: -5px;
            color: #31acc1;
            font-size: 7px;
            padding: 5px;
            padding-top: 15px;
            line-height: 1.1;
            transform: rotate(-5deg);
            font-weight: bold;
        }
        .arabic {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            /* Reshaped text via Ar-PHP doesn't always need direction: rtl in DOMPDF,
               but we keep it for context if needed. */
        }
    </style>
</head>
<body>
@include('admin.calendrier._export_pdf_block')
</body>
</html>
