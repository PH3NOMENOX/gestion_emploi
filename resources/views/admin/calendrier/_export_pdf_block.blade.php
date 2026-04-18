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
