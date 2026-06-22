<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Rapport {{ $label }}</title>
<style>
    @page { margin: 128px 26px 65px 26px; }
    * { box-sizing: border-box; }
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #1f2937; font-size: 11px; line-height: 1.4; }

    /* ===== HEADER ===== */
    header {
        position: fixed; top: -112px; left: 0; right: 0; height: 102px;
        background: #4338ca;
        color: #fff; padding: 0;
    }
    header .strip {
        height: 4px;
        background: #fbbf24;
    }
    header .inner { padding: 12px 24px 0 24px; }
    header .logo {
        display: inline-block; width: 48px; height: 48px; border-radius: 10px;
        background: #fbbf24; color: #1e1b4b; text-align: center; line-height: 48px;
        font-size: 25px; font-weight: bold; margin-right: 14px; vertical-align: middle;
        border: 2px solid #fde68a;
        padding: 2px;
    }
    header .logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 8px;
    }
    header .title { display: inline-block; vertical-align: middle; }
    header .title .country { font-size: 10px; letter-spacing: 2.8px; color: #fde68a; text-transform: uppercase; font-weight: bold; }
    header .title .name { font-size: 23px; font-weight: bold; margin-top: 4px; letter-spacing: 0.3px; }
    header .title .scope-line { font-size: 12px; color: #fef3c7; margin-top: 4px; font-weight: bold; }
    header .meta { float: right; text-align: right; font-size: 9px; color: #c7d2fe; margin-top: 0; line-height: 1.35; }
    header .meta .doc-type { display: block; font-size: 11px; color: #fff; margin-bottom: 4px; font-weight: bold; letter-spacing: 0.3px; }
    header .meta .edit-date { display: block; margin-bottom: 2px; }
    header .meta .edit-by { display: block; margin-bottom: 5px; }
    header .meta .edit-by strong { color: #fff; }
    header .meta .stamp {
        display: inline-block; padding: 2px 10px;
        border: 1px solid #c7d2fe; border-radius: 3px; color: #e0e7ff; font-size: 8px;
        letter-spacing: 1.3px; text-transform: uppercase; font-weight: bold;
    }

    /* ===== FOOTER ===== */
    footer {
        position: fixed; bottom: -55px; left: 0; right: 0; height: 50px;
        font-size: 9px; color: #6b7280; text-align: center;
        border-top: 2px solid #4338ca; padding-top: 6px;
    }
    footer .pagenum:before { content: counter(page); }
    footer .row { color: #4b5563; font-weight: bold; }
    footer .address { font-size: 8px; color: #9ca3af; margin-top: 3px; font-style: italic; }

    /* ===== TITRE DU RAPPORT ===== */
    .report-head {
        background: #f1f5ff;
        border-left: 4px solid #4338ca;
        padding: 10px 16px 12px 16px;
        margin-bottom: 14px;
        border-radius: 3px;
    }
    .report-head h1 {
        margin: 0 0 5px 0; font-size: 15px; color: #312e81;
        font-weight: bold; letter-spacing: 0.2px;
    }
    .report-head h1 .sep { color: #c7d2fe; font-weight: normal; margin: 0 7px; }
    .report-head h1 .scope { color: #4338ca; }
    .report-head .meta-line { font-size: 10px; color: #4b5563; margin: 2px 0 0 0; }
    .report-head .meta-line strong { color: #1e293b; }
    .report-head .period { color: #4338ca; font-weight: bold; }
    .report-head .individual {
        margin-top: 8px; padding-top: 6px;
        border-top: 1px dashed #c7d2fe; font-size: 10px;
    }

    /* ===== STATS CARDS ===== */
    .stats { width: 100%; margin-bottom: 14px; border-collapse: separate; border-spacing: 7px 0; }
    .stats td {
        border-radius: 6px; padding: 9px 12px; width: 25%; vertical-align: top;
        border: 1px solid;
        position: relative;
    }
    .stats .label {
        font-size: 8px; text-transform: uppercase; letter-spacing: 1.2px; font-weight: bold;
        margin-bottom: 3px;
    }
    .stats .value { font-size: 22px; font-weight: bold; line-height: 1; }
    .stats .hint { font-size: 8px; color: #6b7280; margin-top: 4px; font-style: italic; }
    .stats .s1 { background: #eef2ff; border-color: #c7d2fe; }
    .stats .s1 .label { color: #4338ca; } .stats .s1 .value { color: #312e81; }
    .stats .s2 { background: #ecfdf5; border-color: #a7f3d0; }
    .stats .s2 .label { color: #059669; } .stats .s2 .value { color: #064e3b; }
    .stats .s3 { background: #fffbeb; border-color: #fde68a; }
    .stats .s3 .label { color: #b45309; } .stats .s3 .value { color: #78350f; }
    .stats .s4 { background: #fdf2f8; border-color: #fbcfe8; }
    .stats .s4 .label { color: #be185d; } .stats .s4 .value { color: #831843; }

    /* ===== SYNTHESE ===== */
    .synthese {
        margin-bottom: 14px; padding: 9px 14px;
        background: #fafafa; border: 1px solid #e5e7eb; border-radius: 4px;
        font-size: 10px; color: #374151;
    }
    .synthese strong { color: #4338ca; }
    .synthese .pill {
        display: inline-block; padding: 1px 7px; margin-left: 4px;
        border-radius: 10px; font-size: 9px; font-weight: bold;
    }
    .synthese .pill-good { background: #d1fae5; color: #065f46; }
    .synthese .pill-warn { background: #fef3c7; color: #92400e; }
    .synthese .pill-bad  { background: #fee2e2; color: #991b1b; }

    /* ===== TABLE ===== */
    table.data { width: 100%; border-collapse: collapse; }
    table.data thead th {
        background: #312e81;
        color: #fff;
        padding: 9px 10px; text-align: left;
        font-size: 9px; text-transform: uppercase; letter-spacing: 0.6px;
        font-weight: bold;
        border-right: 1px solid #4338ca;
    }
    table.data thead th:last-child { border-right: none; }
    table.data thead th.center { text-align: center; }

    table.data tbody td {
        padding: 7px 10px; border-bottom: 1px solid #e5e7eb;
        vertical-align: middle; background: #fff;
    }
    table.data tbody tr:nth-child(even) td { background: #f9fafb; }
    table.data tbody td.center { text-align: center; }

    .c-date { color: #4338ca; font-weight: bold; font-family: DejaVu Sans Mono, monospace; font-size: 10px; }
    .c-mat  { color: #6366f1; font-family: DejaVu Sans Mono, monospace; font-size: 10px; font-weight: bold; }
    .c-nom  { font-weight: bold; color: #111827; font-size: 11px; }
    .c-fnc  { color: #0e7490; font-size: 10px; }
    .c-arr  { color: #047857; font-weight: bold; font-family: DejaVu Sans Mono, monospace; font-size: 10px; }
    .c-dep  { color: #b45309; font-weight: bold; font-family: DejaVu Sans Mono, monospace; font-size: 10px; }
    .c-empty { color: #cbd5e1; }

    /* ===== BADGES ===== */
    .badge {
        display: inline-block; padding: 3px 10px; border-radius: 12px;
        font-size: 9px; font-weight: bold; text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .badge-present { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .badge-retard  { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .badge-absent  { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .badge-default { background: #e5e7eb; color: #374151; border: 1px solid #cbd5e1; }

    .empty {
        text-align: center; padding: 50px; color: #9ca3af; font-style: italic;
        background: #fafafa; border: 2px dashed #e5e7eb; border-radius: 8px;
    }

    /* ===== LEGENDE ===== */
    .legend {
        margin-top: 12px; font-size: 9px; color: #6b7280;
        padding: 7px 12px; background: #fafafa;
        border-radius: 4px; border: 1px solid #f3f4f6;
    }
    .legend strong { color: #4338ca; margin-right: 8px; }
    .legend .item { display: inline-block; margin-right: 14px; }
    .legend .dot {
        display: inline-block; width: 9px; height: 9px; border-radius: 50%;
        margin-right: 4px; vertical-align: middle;
    }
    .legend .dot-pres { background: #10b981; }
    .legend .dot-ret  { background: #f59e0b; }
    .legend .dot-abs  { background: #ef4444; }

    /* ===== SIGNATURES ===== */
    .signatures {
        margin-top: 14px; width: 100%;
        page-break-inside: avoid;
    }
    .signatures td {
        width: 50%; padding: 0 16px;
        font-size: 10px; color: #374151;
        vertical-align: top;
    }
    .signatures .label {
        text-transform: uppercase; letter-spacing: 1.2px; font-size: 8px;
        color: #6b7280; font-weight: bold; margin-bottom: 24px;
    }
    .signatures .line { border-top: 1px solid #4b5563; padding-top: 5px; }
    .signatures .sig-name {
        font-size: 11px; font-weight: bold; color: #111827;
    }
    .signatures .sig-placeholder {
        font-size: 10px; color: #9ca3af; font-style: italic;
    }
    .signatures .sig-function {
        font-size: 9px; color: #4338ca; font-weight: bold;
        margin-top: 2px;
    }
    .signatures .sig-note {
        font-size: 8px; color: #9ca3af; font-style: italic; margin-top: 4px;
    }
</style>
</head>
<body>

<header>
    <div class="strip"></div>
    <div class="inner">
        <div class="logo">
            <img src="{{ public_path('LOGO APLU.png') }}" alt="APLU">
        </div>
        <div class="title">
            <div class="country">République Démocratique du Congo</div>
            <div class="name">Assemblée Provinciale du Lualaba</div>
            @if(!empty($scope['subtitle']))
                <div class="scope-line">{{ $scope['subtitle'] }}</div>
            @endif
        </div>
        <div class="meta">
            <span class="doc-type">Système de pointage biométrique</span>
            <span class="edit-date">Édité le {{ now()->format('d/m/Y à H:i') }}</span>
            @if(!empty($scope['generated_by']))
                <span class="edit-by">Par : <strong>{{ $scope['generated_by'] }}</strong></span>
            @endif
            <div class="stamp">Document officiel</div>
        </div>
    </div>
</header>

<footer>
    <div class="row">Assemblée Provinciale du Lualaba · Document confidentiel · Page <span class="pagenum"></span></div>
    <div class="address">
        Siège : avenue Fifi Masuka, quartier Kanina, commune de Dilala — Kolwezi, Lualaba (R.D. Congo)
    </div>
</footer>

<main>
    @php
        $titleMain = 'Rapport de présence';
        $titleSpec = null;
        if (($scope['role'] ?? null) === 'admin') {
            $titleMain = 'Rapport général de présence';
        } elseif (($scope['role'] ?? null) === 'rh') {
            $titleSpec = 'Personnel administratif';
        } elseif (($scope['role'] ?? null) === 'cabinet_admin') {
            $titleSpec = $scope['subtitle'] ?? 'Cabinet';
        }
        $periodLabel = match($period) {
            'week' => 'hebdomadaire',
            'month' => 'mensuel',
            'year' => 'annuel',
            default => 'journalier',
        };
    @endphp

    <div class="report-head">
        <h1>
            {{ $titleMain }}@if($titleSpec)<span class="sep">|</span><span class="scope">{{ $titleSpec }}</span>@endif
        </h1>
        <div class="meta-line"><strong>Période :</strong> <span class="period">{{ $label }}</span> · {{ ucfirst($periodLabel) }}</div>
        @if(!empty($scope['scope_label']))
            <div class="meta-line"><strong>Périmètre :</strong> <span style="color:#4338ca">{{ $scope['scope_label'] }}</span></div>
        @endif
        @if(isset($selectedAgent) && $selectedAgent)
            <div class="individual">
                <strong style="color:#1e293b">Rapport individuel</strong>
                &nbsp;·&nbsp; Agent : <strong>{{ $selectedAgent->nom_complet }}</strong>
                <span style="color:#6b7280">(Mat. {{ $selectedAgent->matricule }})</span>
                &nbsp;·&nbsp; Fonction : {{ $selectedAgent->fonction }}
            </div>
        @endif
    </div>

    @php
        $total = $presences->count();
        $agents = $presences->pluck('agent_id')->unique()->count();
        $retards = $presences->where('statut', 'retard')->count();
        $complets = $presences->whereNotNull('heure_depart')->count();
        $tauxPonctualite = $total > 0 ? round((($total - $retards) / $total) * 100) : 0;
        $tauxCompletion = $total > 0 ? round(($complets / $total) * 100) : 0;
    @endphp

    <table class="stats">
        <tr>
            <td class="s1">
                <div class="label">Total pointages</div>
                <div class="value">{{ $total }}</div>
                <div class="hint">enregistrements</div>
            </td>
            <td class="s2">
                <div class="label">Agents distincts</div>
                <div class="value">{{ $agents }}</div>
                <div class="hint">personnes pointées</div>
            </td>
            <td class="s3">
                <div class="label">Retards</div>
                <div class="value">{{ $retards }}</div>
                <div class="hint">arrivées après l'heure limite</div>
            </td>
            <td class="s4">
                <div class="label">Journées complètes</div>
                <div class="value">{{ $complets }}</div>
                <div class="hint">arrivée + départ pointés</div>
            </td>
        </tr>
    </table>

    @if($total > 0)
        @php
            $pillPunct = $tauxPonctualite >= 90 ? 'pill-good' : ($tauxPonctualite >= 70 ? 'pill-warn' : 'pill-bad');
            $pillComp  = $tauxCompletion >= 80 ? 'pill-good' : ($tauxCompletion >= 50 ? 'pill-warn' : 'pill-bad');
        @endphp
        <div class="synthese">
            <strong>Synthèse :</strong>
            Taux de ponctualité <span class="pill {{ $pillPunct }}">{{ $tauxPonctualite }}%</span>
            &nbsp;·&nbsp;
            Taux de complétion (arrivée + départ) <span class="pill {{ $pillComp }}">{{ $tauxCompletion }}%</span>
            &nbsp;·&nbsp;
            {{ $retards }} retard(s) sur {{ $total }} pointage(s)
        </div>
    @endif

    @if($presences->isEmpty())
        <div class="empty">Aucune donnée sur la période sélectionnée.</div>
    @else
    @php
        $showCabinet = ($scope['role'] ?? null) === 'admin';
    @endphp
    <table class="data">
        <thead>
            <tr>
                <th style="width:75px">Date</th>
                <th style="width:90px">Matricule</th>
                <th>Nom complet</th>
                <th>Fonction</th>
                <th>Division / Bureau</th>
                @if($showCabinet)<th>Cabinet</th>@endif
                <th class="center" style="width:60px">Arrivée</th>
                <th class="center" style="width:60px">Départ</th>
                <th class="center" style="width:75px">Statut</th>
            </tr>
        </thead>
        <tbody>
        @foreach($presences as $p)
            <tr>
                <td class="c-date">{{ $p->date->format('d/m/Y') }}</td>
                <td class="c-mat">{{ $p->agent->matricule }}</td>
                <td class="c-nom">{{ $p->agent->nom_complet }}</td>
                <td class="c-fnc">{{ $p->agent->fonction }}</td>
                <td>
                    @if($p->agent->division)<div style="color:#0e7490;font-weight:bold;font-size:10px">{{ $p->agent->division }}</div>@endif
                    @if($p->agent->bureau)<div style="color:#6b7280;font-size:9px">{{ $p->agent->bureau }}</div>@endif
                    @if(!$p->agent->division && !$p->agent->bureau)<span class="c-empty">—</span>@endif
                </td>
                @if($showCabinet)
                <td>
                    @if($p->agent->cabinet)
                        <span style="color:#92400e;font-size:9px;font-weight:bold">{{ $p->agent->cabinet_label }}</span>
                    @else
                        <span class="c-empty" style="font-size:9px">Administratif</span>
                    @endif
                </td>
                @endif
                <td class="c-arr center">{{ $p->heure_arrivee ?? '—' }}</td>
                <td class="{{ $p->heure_depart ? 'c-dep' : 'c-empty' }} center">{{ $p->heure_depart ?? '—' }}</td>
                <td class="center">
                    @php
                        $st = strtolower($p->statut);
                        $cls = match($st) {
                            'present' => 'badge-present',
                            'retard'  => 'badge-retard',
                            'absent'  => 'badge-absent',
                            default   => 'badge-default',
                        };
                    @endphp
                    <span class="badge {{ $cls }}">{{ $p->statut }}</span>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="legend">
        <strong>Légende :</strong>
        <span class="item"><span class="dot dot-pres"></span>Présent</span>
        <span class="item"><span class="dot dot-ret"></span>Retard (après l'heure limite)</span>
        <span class="item"><span class="dot dot-abs"></span>Absent</span>
    </div>

    {{-- Bloc signatures --}}
    <table class="signatures">
        <tr>
            <td>
                <div class="label">Établi par</div>
                <div class="line">
                    <div class="sig-name">{{ $scope['generated_by'] ?? '—' }}</div>
                    @if(!empty($scope['generated_by_function']))
                        <div class="sig-function">{{ $scope['generated_by_function'] }}</div>
                    @endif
                    <div class="sig-note">Fait à Kolwezi, le {{ now()->format('d/m/Y') }}</div>
                </div>
            </td>
            <td>
                <div class="label">Visa de la hiérarchie</div>
                <div class="line">
                    @if(!empty($scope['visa_name']))
                        <div class="sig-name">{{ $scope['visa_name'] }}</div>
                    @else
                        <div class="sig-placeholder">(Nom du responsable à compléter)</div>
                    @endif
                    @if(!empty($scope['visa_function']))
                        <div class="sig-function">{{ $scope['visa_function'] }}</div>
                    @endif
                    <div class="sig-note">Signature et cachet</div>
                </div>
            </td>
        </tr>
    </table>
    @endif
</main>

</body>
</html>
