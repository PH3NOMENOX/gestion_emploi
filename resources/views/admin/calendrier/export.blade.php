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
    <table class="header-table">
        <tr>
            <td width="30%">
                @if($cmcLogo)
                    <img src="{{ $cmcLogo }}" class="logo-cmc">
                @endif
            </td>
            <td width="40%" class="header-center">
                <div class="arabic">{{ $arabicHeadline }}</div>
                <div style="font-size: 9px; margin-top: 5px;">Office de la formation professionnelle et de la promotion du travail</div>
            </td>
            <td width="30%">
                @if($ofpptLogo)
                    <img src="{{ $ofpptLogo }}" class="logo-ofppt">
                @endif
            </td>
        </tr>
    </table>

    <div class="main-title">Emplois du Temps du {{ str_replace('Groupe : ', '', $filterTitle) }}</div>

    <table class="info-bar">
        <tr>
            <td class="label">PÔLE</td>
            <td class="value">DIGITAL & AI</td>
            <td class="label">DATE</td>
            <td class="value">{{ $startOfWeek->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">GROUPE</td>
            <td class="value" style="font-weight: bold; font-size: 10px;">{{ str_replace('Groupe : ', '', $filterTitle) }}</td>
            <td class="label">ANNEE DE FORMATION</td>
            <td class="value">2025/2026</td>
        </tr>
        <tr>
            <td class="label">Masse Horaire Hebdomadaire</td>
            <td class="value">{{ $masseHoraire }} Heures</td>
            <td class="label" style="background-color: #31acc1; color: white; border-color: #000;">CMC TAMESNA</td>
            <td class="value" style="text-align: center; font-weight: bold;">{{ $startOfWeek->format('Y') }}</td>
        </tr>
    </table>

    <table class="timetable">
        <thead>
            <tr>
                <th style="width: 70px;">Jours \ Séance</th>
                @foreach($creneaux as $debut => $label)
                    <th>{{ str_replace(' - ', ' ------> ', $label) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($jours as $jour)
                <tr>
                    <td class="day-column">{{ $jour }}</td>
                    @foreach($creneaux as $debut => $label)
                        <td>
                            @php $seance = $timetable[$jour][$debut] ?? null; @endphp
                            @if($seance)
                                <div class="session-box">
                                    <span class="formateur">FORMATEUR : {{ strtoupper($seance->formateur->prenom) }} {{ strtoupper($seance->formateur->nom) }}</span>
                                    <span class="salle">SALLE : {{ $seance->salle->code }}</span>
                                    @if(!str_contains($filterTitle, 'Groupe'))
                                        <div style="color: #31acc1; margin-top: 2px;">GR : {{ $seance->groupe->code }}</div>
                                    @endif
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="nb">N.B/ Le présent emploi du temps peut subir un changement, si nécessaire par la direction de l'établissement.</div>
        
        <table class="signatures">
            <tr>
                <td class="signature-box" style="text-align: left;">
                    <div style="margin-top: 10px;">
                        <strong>Le : </strong> {{ date('d/m/Y') }}
                    </div>
                </td>
                <td class="signature-box">
                    <strong><u>La Direction:</u></strong><br>
                    <span style="font-size: 8px;">Fait à Tamesna</span><br>
                    <span style="font-size: 8px;">{{ date('d/m/Y') }}</span>
                </td>
                <td class="signature-box" style="text-align: right;">
                    <div class="stamp">
                        {{ $arabicStamp }}<br>
                        * Rabat *
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
