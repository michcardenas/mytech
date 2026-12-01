@extends('layouts.app_admin')

@section('content')
<style>
    :root {
        --primary-blue: #007BFF;
        --primary-dark: #0056b3;
        --dark-text: #2c3e50;
        --light-gray: #f8f9fa;
        --white: #ffffff;
        --success: #28a745;
        --danger: #dc3545;
        --warning: #f7a831;
        --gradient-blue: linear-gradient(135deg, #007BFF 0%, #0056b3 100%);
        --gradient-success: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        --gradient-danger: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
        --gradient-warning: linear-gradient(135deg, #f7a831 0%, #d38a1a 100%);
        --shadow-soft: 0 4px 15px rgba(0, 0, 0, 0.06);
        --shadow-hover: 0 8px 25px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .show-container { background: var(--light-gray); max-width: 1200px; margin: 0 auto; padding: 2rem; min-height: 80vh; }

    /* HEADER */
    .show-header { padding: 1.5rem 2rem; background: var(--gradient-blue); border-radius: 16px; color: white; margin-bottom: 1.25rem; box-shadow: var(--shadow-soft); }
    .show-header-top { display: flex; justify-content: space-between; align-items: start; gap: 1rem; flex-wrap: wrap; }
    .show-header h1 { font-size: 1.4rem; font-weight: 700; margin: 0.4rem 0 0.3rem; color: white; }
    .show-header-badges { display: flex; gap: 0.4rem; flex-wrap: wrap; }
    .h-badge { padding: 0.25rem 0.6rem; border-radius: 8px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    .h-badge-estado { background: rgba(255,255,255,0.22); color: white; }
    .h-badge-fuente { background: rgba(255,255,255,0.12); color: rgba(255,255,255,0.95); }
    .h-badge-rec { background: rgba(255,255,255,0.22); color: white; }
    .show-header-cliente { font-size: 0.85rem; opacity: 0.92; }
    .show-header-cliente i { margin-right: 0.3rem; opacity: 0.8; }
    .show-header-actions { display: flex; gap: 0.5rem; flex-shrink: 0; flex-wrap: wrap; }
    .btn-h { padding: 0.5rem 0.95rem; border-radius: 10px; font-weight: 600; text-decoration: none; font-size: 0.8rem; transition: var(--transition); display: inline-flex; align-items: center; gap: 0.4rem; border: none; cursor: pointer; }
    .btn-h-back { background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.4); color: white; }
    .btn-h-back:hover { background: rgba(255,255,255,0.35); color: white; text-decoration: none; }
    .btn-h-edit { background: white; color: var(--primary-blue); }
    .btn-h-edit:hover { background: #f0f7ff; color: var(--primary-dark); text-decoration: none; }
    .btn-h-cobro { background: #2563EB; color: white; border: none; cursor: pointer; }
    .btn-h-cobro:hover { background: #1D4ED8; color: white; text-decoration: none; }
    .btn-h-delete { background: rgba(220,53,69,0.85); color: white; }
    .btn-h-delete:hover { background: var(--danger); }

    /* RESUMEN FINANCIERO (minimalista) */
    .fin { background: #fff; border: 1px solid #edeff2; border-radius: 16px; padding: 1.3rem 1.4rem 1.4rem; margin-bottom: 1.25rem; }
    .fin-head { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
    .fin-head h2 { font-size: 0.9rem; font-weight: 700; color: var(--dark-text); margin: 0; letter-spacing: 0.2px; display: flex; align-items: center; gap: 0.45rem; }
    .fin-head h2 i { color: #b9c0c9; }
    .fin-tasa { display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.74rem; font-weight: 600; color: var(--primary-blue); background: rgba(0,123,255,0.06); border: 1px solid rgba(0,123,255,0.16); border-radius: 999px; padding: 0.32rem 0.75rem; }
    .fin-hero { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; padding-bottom: 1.15rem; border-bottom: 1px solid #f1f3f5; margin-bottom: 1.2rem; }
    .fin-hero-label { font-size: 0.66rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; color: #9aa4b2; margin-bottom: 0.3rem; display: flex; align-items: center; gap: 0.35rem; }
    .fin-hero-value { font-size: 2.1rem; font-weight: 800; line-height: 1; letter-spacing: -0.5px; }
    .fin-hero-value.pos { color: #059669; }
    .fin-hero-value.neg { color: #DC2626; }
    .fin-hero-sub { font-size: 0.7rem; color: #9aa4b2; margin-top: 0.45rem; }
    .fin-hero-saldo { text-align: right; }
    .fin-hero-saldo .n { font-size: 1.15rem; font-weight: 800; color: var(--dark-text); line-height: 1; }
    .fin-hero-saldo .l { font-size: 0.64rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.4px; color: #9aa4b2; margin-top: 0.3rem; }
    .fin-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.1rem 1.2rem; }
    .fin-tile { min-width: 0; }
    .fin-tile-label { font-size: 0.64rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.4px; color: #9aa4b2; margin-bottom: 0.32rem; display: flex; align-items: center; gap: 0.32rem; }
    .fin-tile-value { font-size: 1.2rem; font-weight: 800; color: var(--dark-text); line-height: 1.1; }
    .fin-tile-cop { font-size: 0.72rem; color: var(--primary-blue); margin-top: 0.18rem; font-weight: 600; display: flex; align-items: center; gap: 0.28rem; }
    .fin-tile-sub { font-size: 0.68rem; color: #9aa4b2; margin-top: 0.18rem; }
    .fin-bar { margin-top: 0.5rem; height: 4px; background: #eef1f4; border-radius: 3px; overflow: hidden; }
    .fin-bar > span { display: block; height: 100%; border-radius: 3px; transition: width 0.5s; }
    @media (max-width: 640px) { .fin-grid { grid-template-columns: repeat(2, 1fr); } .fin-hero-value { font-size: 1.7rem; } }

    /* KPI STRIP (estado del proyecto de un vistazo) */
    .kpi-strip { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.9rem; margin-bottom: 1.25rem; }
    .kpi-card { background: #fff; border: 1px solid #edeff2; border-radius: 14px; padding: 1rem 1.1rem 1.05rem 1.25rem; position: relative; overflow: hidden; box-shadow: var(--shadow-soft); }
    .kpi-card::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--kpi-color, var(--primary-blue)); }
    .kpi-label { font-size: 0.65rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.4px; color: #9aa4b2; display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.45rem; }
    .kpi-label i { color: var(--kpi-color, var(--primary-blue)); }
    .kpi-value { font-size: 1.4rem; font-weight: 800; line-height: 1; letter-spacing: -0.5px; color: var(--dark-text); }
    .kpi-value.pos { color: #059669; }
    .kpi-value.neg { color: #DC2626; }
    .kpi-value.muted { color: #cbd2da; font-size: 1.1rem; }
    .kpi-sub { font-size: 0.66rem; color: #9aa4b2; margin-top: 0.4rem; font-weight: 600; }
    @media (max-width: 640px) { .kpi-strip { grid-template-columns: repeat(2, 1fr); } .kpi-value { font-size: 1.2rem; } }

    /* SUB-NAV DINERO (pills dentro de la pestaña Dinero) */
    .money-subnav { display: flex; gap: 0.45rem; flex-wrap: wrap; margin-bottom: 1.4rem; padding-bottom: 1.1rem; border-bottom: 1px solid #f1f3f5; }
    .money-pill { display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.5rem 0.95rem; border-radius: 999px; border: 1.5px solid #e9ecef; background: #fff; color: #667085; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: var(--transition); }
    .money-pill:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
    .money-pill.active { background: var(--gradient-blue); border-color: transparent; color: #fff; box-shadow: 0 3px 10px rgba(0,123,255,0.25); }
    .money-pill .mp-count { background: rgba(0,0,0,0.08); padding: 0.05rem 0.45rem; border-radius: 10px; font-size: 0.68rem; color: #666; }
    .money-pill.active .mp-count { background: rgba(255,255,255,0.25); color: #fff; }
    .money-panel { display: none; }
    .money-panel.active { display: block; }
    @media (max-width: 640px) { .money-subnav { gap: 0.35rem; } .money-pill { padding: 0.45rem 0.7rem; font-size: 0.74rem; } }

    /* TABS */
    .tabs-wrapper { background: white; border-radius: 14px; box-shadow: var(--shadow-soft); border: 1px solid rgba(0,0,0,0.04); overflow: hidden; margin-bottom: 1.25rem; }
    .tabs-nav { display: flex; gap: 0; border-bottom: 1px solid rgba(0,0,0,0.06); background: rgba(0,0,0,0.015); overflow-x: auto; }
    .tab-btn { padding: 0.95rem 1.4rem; background: none; border: none; cursor: pointer; font-size: 0.85rem; font-weight: 600; color: #777; display: inline-flex; align-items: center; gap: 0.5rem; border-bottom: 3px solid transparent; transition: var(--transition); white-space: nowrap; }
    .tab-btn:hover { color: var(--primary-blue); background: rgba(0,123,255,0.04); }
    .tab-btn.active { color: var(--primary-blue); border-bottom-color: var(--primary-blue); background: white; }
    .tab-btn .tab-count { background: rgba(0,0,0,0.08); padding: 0.1rem 0.5rem; border-radius: 10px; font-size: 0.7rem; font-weight: 700; color: #666; }
    .tab-btn.active .tab-count { background: rgba(0,123,255,0.15); color: var(--primary-blue); }
    .tab-content { display: none; padding: 1.5rem; }
    .tab-content.active { display: block; }

    /* INFO ITEM (cliente data) */
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
    .info-item { display: flex; flex-direction: column; gap: 0.2rem; padding: 0.75rem 1rem; background: var(--light-gray); border-radius: 10px; border-left: 3px solid var(--primary-blue); }
    .info-item-label { font-size: 0.7rem; text-transform: uppercase; font-weight: 700; color: #888; letter-spacing: 0.3px; }
    .info-item-value { font-size: 0.9rem; font-weight: 600; color: var(--dark-text); word-break: break-word; }
    .info-item a { color: var(--primary-blue); text-decoration: none; }
    .info-item a:hover { text-decoration: underline; }

    /* ITEM LIST */
    .item-list { list-style: none; padding: 0; margin: 0 0 1rem; }
    .item-row { display: flex; align-items: center; justify-content: space-between; padding: 0.85rem 1rem; border-radius: 10px; gap: 0.75rem; transition: var(--transition); background: var(--light-gray); margin-bottom: 0.4rem; }
    .item-row:hover { background: #eef5ff; }
    .item-info { flex: 1; min-width: 0; }
    .item-primary { font-size: 0.9rem; font-weight: 700; color: var(--dark-text); display: flex; align-items: center; gap: 0.4rem; }
    .item-secondary { font-size: 0.75rem; color: #888; margin-top: 0.15rem; }
    .item-amount { font-weight: 800; color: var(--dark-text); font-size: 0.95rem; white-space: nowrap; text-align: right; }
    .item-amount small { font-size: 0.65rem; color: #999; font-weight: 600; margin-left: 0.2rem; }
    .item-amount-sub { font-size: 0.7rem; color: var(--success); font-weight: 600; margin-top: 0.15rem; }
    .btn-delete-sm { width: 28px; height: 28px; border-radius: 8px; border: none; background: rgba(220,53,69,0.08); color: var(--danger); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.72rem; transition: var(--transition); flex-shrink: 0; }
    .btn-delete-sm:hover { background: var(--danger); color: white; }
    .btn-receipt-sm { display:inline-flex; align-items:center; gap:.35rem; padding:.35rem .7rem; border-radius:8px; background:rgba(37,99,235,.08); color:#2563EB; text-decoration:none; font-size:.72rem; font-weight:700; transition:var(--transition); border:1px solid rgba(37,99,235,.16); flex-shrink:0; }
    .btn-receipt-sm:hover { background:#2563EB; color:#fff; text-decoration:none; }
    .btn-receipt-sm i { font-size:.7rem; }

    /* ADD FORM */
    .add-form-card { background: linear-gradient(135deg, rgba(0,123,255,0.04) 0%, rgba(0,123,255,0.01) 100%); border: 1px dashed rgba(0,123,255,0.2); border-radius: 12px; padding: 1.1rem 1.25rem; }
    .add-form-card h4 { font-size: 0.85rem; font-weight: 700; color: var(--dark-text); margin: 0 0 0.85rem; display: flex; align-items: center; gap: 0.4rem; }
    .add-form-card h4 i { color: var(--primary-blue); }
    .add-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.6rem; align-items: end; }
    .add-field label { font-size: 0.7rem; font-weight: 700; color: #777; margin-bottom: 0.25rem; display: block; text-transform: uppercase; letter-spacing: 0.3px; }
    .add-field label small { text-transform: none; font-weight: 500; color: #aaa; letter-spacing: 0; }
    .add-field input, .add-field select, .add-field textarea { width: 100%; font-size: 0.85rem; padding: 0.5rem 0.75rem; border: 2px solid #e9ecef; border-radius: 9px; background: white; transition: var(--transition); }
    .add-field input:focus, .add-field select:focus, .add-field textarea:focus { border-color: var(--primary-blue); outline: none; box-shadow: 0 0 0 3px rgba(0,123,255,0.08); }
    .btn-add { padding: 0.55rem 1.2rem; border-radius: 10px; border: none; background: var(--gradient-blue); color: white; font-weight: 700; font-size: 0.82rem; cursor: pointer; transition: var(--transition); display: inline-flex; align-items: center; gap: 0.4rem; white-space: nowrap; box-shadow: 0 3px 10px rgba(0,123,255,0.25); }
    .btn-add:hover { transform: translateY(-1px); box-shadow: 0 5px 14px rgba(0,123,255,0.35); }
    .btn-add.btn-add-success { background: var(--gradient-success); box-shadow: 0 3px 10px rgba(40,167,69,0.25); }
    .btn-add.btn-add-warning { background: var(--gradient-warning); box-shadow: 0 3px 10px rgba(247,168,49,0.25); }

    /* ALERT */
    .alert-success { background: white; color: #155724; border: 1px solid rgba(40,167,69,0.2); border-left: 4px solid var(--success); border-radius: 12px; padding: 1rem 1.5rem; margin-bottom: 1.25rem; font-weight: 500; box-shadow: var(--shadow-soft); }
    .alert-error { background: white; color: #842029; border: 1px solid rgba(220,53,69,0.2); border-left: 4px solid var(--danger); border-radius: 12px; padding: 1rem 1.5rem; margin-bottom: 1.25rem; font-weight: 500; box-shadow: var(--shadow-soft); }

    /* IMPORT RESULT */
    .import-result { background: white; border-radius: 12px; margin-bottom: 1.25rem; box-shadow: var(--shadow-soft); overflow: hidden; border: 1px solid rgba(0,0,0,0.05); }
    .import-result-head { padding: 1rem 1.5rem; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 0.55rem; color: white; }
    .import-result-head.ok { background: var(--gradient-success); }
    .import-result-head.fail { background: var(--gradient-warning); }
    .import-result-head.empty { background: var(--gradient-danger); }
    .import-errores { list-style: none; margin: 0; padding: 0.5rem 0; max-height: 260px; overflow-y: auto; }
    .import-errores li { padding: 0.5rem 1.5rem; font-size: 0.82rem; color: #666; border-bottom: 1px solid #f2f2f2; }
    .import-errores li:last-child { border-bottom: none; }
    .import-errores li strong { color: var(--danger); }

    /* TEMA CHIP (bitácora bolsa) */
    .mov-tema-chip { display: inline-block; padding: 0.12rem 0.6rem; border-radius: 999px; background: rgba(0,123,255,0.1); color: var(--primary-blue); font-size: 0.68rem; font-weight: 700; letter-spacing: 0.2px; }
    .mov-trace { font-size: 0.68rem; color: #aeb6c2; margin-top: 0.2rem; display: flex; align-items: center; gap: 0.3rem; }
    .mov-trace i { font-size: 0.62rem; }
    .mov-trace .mt-edit { color: var(--warning); font-weight: 600; }

    /* BULK ACTIONS (bolsa) */
    .bolsa-bulk-bar { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.6rem; padding: 0.5rem 0.75rem; background: var(--light-gray); border-radius: 10px; }
    .bolsa-selall { display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.8rem; font-weight: 600; color: #555; cursor: pointer; user-select: none; }
    .bolsa-selall input { width: 16px; height: 16px; cursor: pointer; accent-color: var(--primary-blue); }
    #bolsa-bulk-delete:disabled { opacity: 0.5; cursor: not-allowed; box-shadow: none !important; }

    /* FILES & MISC */
    .file-icon { font-size: 1.4rem; color: #666; margin-right: 0.5rem; flex-shrink: 0; }
    .file-download { padding: 0.4rem 0.85rem; border-radius: 8px; background: rgba(0,123,255,0.1); color: var(--primary-blue); font-size: 0.75rem; font-weight: 700; text-decoration: none; transition: var(--transition); }
    .file-download:hover { background: var(--primary-blue); color: white; text-decoration: none; }
    .notes-content { font-size: 0.9rem; color: #555; line-height: 1.7; white-space: pre-wrap; padding: 1rem; background: var(--light-gray); border-radius: 10px; }
    .no-data { color: #bbb; font-size: 0.9rem; font-style: italic; text-align: center; padding: 2rem 1rem; }
    .no-data i { display: block; font-size: 2.5rem; margin-bottom: 0.5rem; color: #ddd; }

    .section-summary { display: flex; align-items: center; gap: 1.25rem; padding: 1rem 1.25rem; background: var(--light-gray); border-radius: 12px; margin-bottom: 1.25rem; flex-wrap: wrap; }
    .section-summary .ss-stat { text-align: center; min-width: 80px; }
    .ss-stat-num { font-size: 1.2rem; font-weight: 800; }
    .ss-stat-label { font-size: 0.68rem; color: #888; text-transform: uppercase; font-weight: 700; letter-spacing: 0.3px; }
    .ss-progress-bar { flex: 1; min-width: 150px; height: 8px; background: #e0e0e0; border-radius: 4px; overflow: hidden; }
    .ss-progress-fill { height: 100%; transition: width 0.5s; }

    @media (max-width: 768px) {
        .show-container { padding: 1rem; }
        .show-header-top { flex-direction: column; }
        .show-header-actions { width: 100%; }
        .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        .add-row { grid-template-columns: 1fr; }
        .section-summary { flex-direction: column; align-items: stretch; }
    }
</style>

<div class="show-container">
    @if(session('success'))
        <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
    @endif

    @if(session('import_bolsa'))
        @php $imp = session('import_bolsa'); $impErr = count($imp['errores']); @endphp
        <div class="import-result">
            <div class="import-result-head {{ $imp['ok'] > 0 ? ($impErr ? 'fail' : 'ok') : 'empty' }}">
                <i class="fas fa-{{ $imp['ok'] > 0 ? ($impErr ? 'exclamation-triangle' : 'check-circle') : 'times-circle' }}"></i>
                @if($imp['ok'] > 0)
                    Se importaron {{ $imp['ok'] }} registro(s) de horas correctamente
                @else
                    No se importó ningún registro
                @endif
                @if($impErr) &nbsp;·&nbsp; {{ $impErr }} fila(s) con problemas @endif
            </div>
            @if($impErr)
                <ul class="import-errores">
                    @foreach($imp['errores'] as $e)
                        <li><strong>Fila {{ $e['fila'] }}:</strong> {{ $e['motivo'] }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    {{-- ============ HEADER ============ --}}
    <div class="show-header">
        <div class="show-header-top">
            <div style="min-width: 0; flex: 1;">
                <div class="show-header-badges">
                    <span class="h-badge h-badge-estado"><i class="fas fa-circle" style="font-size:0.45rem;"></i> {{ $project->estado_label }}</span>
                    <span class="h-badge h-badge-fuente">{{ $project->fuente == 'workana' ? 'Workana' : 'Directo' }}</span>
                    @if($project->es_recurrente)
                        <span class="h-badge h-badge-rec"><i class="fas fa-sync-alt"></i> Recurrente</span>
                    @endif
                </div>
                <h1>{{ $project->nombre }}</h1>
                <div class="show-header-cliente">
                    <i class="fas fa-user"></i> {{ $project->cliente_nombre }}
                    @if($project->fuente_url)
                        <a href="{{ $project->fuente_url }}" target="_blank" style="color:rgba(255,255,255,0.85); margin-left:0.5rem;"><i class="fas fa-external-link-alt"></i></a>
                    @endif
                </div>
            </div>
            <div class="show-header-actions">
                <a href="{{ route('admin.internal-projects.index') }}" class="btn-h btn-h-back"><i class="fas fa-arrow-left"></i> Volver</a>
                <a href="{{ route('admin.internal-projects.board', $project) }}" class="btn-h btn-h-edit"><i class="fas fa-table-columns"></i> Tablero</a>
                <button type="button" class="btn-h btn-h-cobro" data-bs-toggle="modal" data-bs-target="#modalCuentaCobro">
                    <i class="fas fa-file-invoice"></i> Cuenta de cobro
                </button>
                <a href="{{ route('admin.internal-projects.edit', $project) }}" class="btn-h btn-h-edit"><i class="fas fa-edit"></i> Editar</a>
                <form action="{{ route('admin.internal-projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Eliminar este proyecto y todos sus datos?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-h btn-h-delete"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>

    {{-- ============ CALCULOS FINANCIEROS ============ --}}
    @php
        $esCop = $project->moneda === 'COP';
        $sim = $esCop ? '$' : ($project->moneda === 'EUR' ? '€' : 'US$');
        $pctClient = $project->precio > 0 ? min(round(($project->total_pagado / $project->precio) * 100), 100) : 0;
        $colorClient = $pctClient >= 100 ? 'var(--success)' : ($pctClient >= 50 ? 'var(--primary-blue)' : 'var(--warning)');
        $pctDev = ($project->desarrollador_pago ?? 0) > 0 ? min(round(($project->total_pagado_dev / $project->desarrollador_pago) * 100), 100) : 0;
        $colorDev = $pctDev >= 100 ? 'var(--success)' : ($pctDev >= 50 ? 'var(--primary-blue)' : 'var(--warning)');
        $utilidad = $project->utilidad;
        $tasa = (float) $project->tasa_cambio_estimada;
        $mostrarGestion = $project->comision_calculada > 0 || $project->vendedor_id;
        $comCalc = (float) $project->comision_calculada;
        $comPag = (float) $project->total_pagado_gestion;
        $pctGest = $comCalc > 0 ? min(round(($comPag / $comCalc) * 100), 100) : 0;
        $colorGest = $pctGest >= 100 ? 'var(--success)' : ($pctGest >= 50 ? 'var(--primary-blue)' : 'var(--warning)');
        // KPIs de estado (lo que requiere accion)
        $saldoCobrar = (float) $project->saldo_pendiente;
        $saldoDevPend = ($project->desarrollador_pago ?? 0) > 0 ? max((float) $project->saldo_pendiente_dev, 0) : null;
        $comPend = $mostrarGestion && $comCalc > 0 ? max($comCalc - $comPag, 0) : null;
    @endphp

    {{-- ============ ESTADO DEL PROYECTO (de un vistazo) ============ --}}
    <div class="kpi-strip">
        {{-- Saldo por cobrar --}}
        <div class="kpi-card" style="--kpi-color: {{ $saldoCobrar > 0 ? 'var(--warning)' : 'var(--success)' }};">
            <div class="kpi-label"><i class="fas fa-hand-holding-dollar"></i> Por cobrar</div>
            <div class="kpi-value {{ $saldoCobrar > 0 ? '' : 'pos' }}">{{ $sim }}{{ number_format($saldoCobrar, 0, ',', '.') }}</div>
            <div class="kpi-sub">{{ $saldoCobrar > 0 ? $pctClient . '% cobrado del precio' : 'Cobrado al 100%' }}</div>
        </div>
        {{-- Por pagar al dev --}}
        <div class="kpi-card" style="--kpi-color: var(--primary-blue);">
            <div class="kpi-label"><i class="fas fa-laptop-code"></i> Pagar al dev</div>
            @if($saldoDevPend !== null)
                <div class="kpi-value {{ $saldoDevPend > 0 ? '' : 'pos' }}">${{ number_format($saldoDevPend, 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ $saldoDevPend > 0 ? 'de $' . number_format($project->desarrollador_pago, 0, ',', '.') . ' · ' . $pctDev . '%' : 'Dev pagado al 100%' }}</div>
            @else
                <div class="kpi-value muted">—</div>
                <div class="kpi-sub">Sin dev asignado</div>
            @endif
        </div>
        {{-- Comision por pagar (gestion) --}}
        <div class="kpi-card" style="--kpi-color: #8b5cf6;">
            <div class="kpi-label"><i class="fas fa-handshake"></i> Comisión gestión</div>
            @if($comPend !== null)
                <div class="kpi-value {{ $comPend > 0 ? '' : 'pos' }}">${{ number_format($comPend, 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ $comPend > 0 ? 'de $' . number_format($comCalc, 0, ',', '.') . ' · ' . $pctGest . '%' : 'Comisión pagada' }}</div>
            @else
                <div class="kpi-value muted">—</div>
                <div class="kpi-sub">{{ $project->vendedor_id ? 'Sin comisión definida' : 'Sin vendedor' }}</div>
            @endif
        </div>
        {{-- Utilidad neta --}}
        <div class="kpi-card" style="--kpi-color: {{ $utilidad >= 0 ? '#059669' : '#DC2626' }};">
            <div class="kpi-label"><i class="fas fa-chart-line"></i> Utilidad neta</div>
            <div class="kpi-value {{ $utilidad >= 0 ? 'pos' : 'neg' }}">${{ number_format($utilidad, 0, ',', '.') }}</div>
            <div class="kpi-sub">En pesos, ya realizada</div>
        </div>
    </div>

    {{-- ============ RESUMEN FINANCIERO (detalle) ============ --}}
    <div class="fin">
        <div class="fin-head">
            <h2><i class="fas fa-chart-pie"></i> Resumen financiero</h2>
            @if(! $esCop && $tasa > 0)
                <span class="fin-tasa"><i class="fas fa-right-left"></i> Tasa {{ $project->moneda }} &rarr; COP · ${{ number_format($tasa, 0, ',', '.') }}</span>
            @endif
        </div>

        <div class="fin-hero">
            <div>
                <div class="fin-hero-label"><i class="fas fa-chart-line"></i> Utilidad neta (en pesos)</div>
                <div class="fin-hero-value {{ $utilidad >= 0 ? 'pos' : 'neg' }}">${{ number_format($utilidad, 0, ',', '.') }}</div>
                <div class="fin-hero-sub">Recibido en COP &minus; pagado al dev &minus; gastos{!! $mostrarGestion ? ' &minus; gestión' : '' !!}</div>
            </div>
            <div class="fin-hero-saldo">
                <div class="n">{{ $sim }}{{ number_format($project->saldo_pendiente, 0, ',', '.') }}</div>
                <div class="l">Saldo por cobrar</div>
            </div>
        </div>

        <div class="fin-grid">
            {{-- Precio --}}
            <div class="fin-tile">
                <div class="fin-tile-label"><i class="fas fa-tag"></i> Precio acordado</div>
                <div class="fin-tile-value">{{ $sim }}{{ number_format($project->precio, 0, ',', '.') }}</div>
                @if($project->precio_cop_estimado)
                    <div class="fin-tile-cop"><i class="fas fa-right-left" style="font-size:0.62rem;"></i> ≈ ${{ number_format($project->precio_cop_estimado, 0, ',', '.') }} COP</div>
                @else
                    <div class="fin-tile-sub">{{ $project->moneda }} · cliente</div>
                @endif
            </div>

            {{-- Cobrado --}}
            <div class="fin-tile">
                <div class="fin-tile-label"><i class="fas fa-money-bill-wave"></i> Cobrado</div>
                <div class="fin-tile-value">{{ $sim }}{{ number_format($project->total_pagado, 0, ',', '.') }}</div>
                @if(! $esCop)
                    <div class="fin-tile-cop"><i class="fas fa-arrow-down" style="font-size:0.6rem;"></i> ${{ number_format($project->total_recibido_cop, 0, ',', '.') }} COP recibido</div>
                @endif
                <div class="fin-bar"><span style="width:{{ $pctClient }}%; background:{{ $colorClient }};"></span></div>
                <div class="fin-tile-sub">{{ $pctClient }}% del precio</div>
            </div>

            {{-- Pagado al dev --}}
            <div class="fin-tile">
                <div class="fin-tile-label"><i class="fas fa-laptop-code"></i> Pagado al dev</div>
                <div class="fin-tile-value">${{ number_format($project->total_pagado_dev, 0, ',', '.') }}</div>
                @if($project->desarrollador_pago)
                    <div class="fin-bar"><span style="width:{{ $pctDev }}%; background:{{ $colorDev }};"></span></div>
                    <div class="fin-tile-sub">de ${{ number_format($project->desarrollador_pago, 0, ',', '.') }} · {{ $pctDev }}%</div>
                @else
                    <div class="fin-tile-sub">Sin acuerdo definido</div>
                @endif
            </div>

            {{-- Gestión (vendedor) --}}
            @if($mostrarGestion)
                <div class="fin-tile">
                    <div class="fin-tile-label"><i class="fas fa-handshake"></i> Gestión (vendedor)</div>
                    <div class="fin-tile-value">${{ number_format($comPag, 0, ',', '.') }}</div>
                    @if($comCalc > 0)
                        <div class="fin-bar"><span style="width:{{ $pctGest }}%; background:{{ $colorGest }};"></span></div>
                        <div class="fin-tile-sub">de ${{ number_format($comCalc, 0, ',', '.') }} · {{ $pctGest }}%</div>
                    @else
                        <div class="fin-tile-sub">sin comisión definida</div>
                    @endif
                </div>
            @endif

            {{-- Otros gastos --}}
            <div class="fin-tile">
                <div class="fin-tile-label"><i class="fas fa-receipt"></i> Otros gastos</div>
                <div class="fin-tile-value">${{ number_format($project->total_gastos, 0, ',', '.') }}</div>
                <div class="fin-tile-sub">{{ $project->expenses->count() }} {{ Str::plural('item', $project->expenses->count()) }}</div>
            </div>
        </div>
    </div>

    {{-- ============ TABS ============ --}}
    <div class="tabs-wrapper">
        <div class="tabs-nav">
            @php $totalDinero = $project->payments->count() + $project->developerPayments->count() + $project->gestionPayments->count() + $project->expenses->count(); @endphp
            <button class="tab-btn active" data-tab="info"><i class="fas fa-info-circle"></i> Información</button>
            @if($project->es_bolsa_horas)
                <button class="tab-btn" data-tab="bolsa"><i class="fas fa-hourglass-half"></i> Bolsa de horas <span class="tab-count" id="bolsa-tab-count">{{ $project->bolsaMovimientos->count() }}</span></button>
            @endif
            <button class="tab-btn" data-tab="dinero"><i class="fas fa-wallet"></i> Dinero <span class="tab-count">{{ $totalDinero }}</span></button>
            <button class="tab-btn" data-tab="archivos"><i class="fas fa-paperclip"></i> Archivos <span class="tab-count">{{ $project->files->count() }}</span></button>
            <button class="tab-btn" data-tab="entrega"><i class="fas fa-clipboard-check"></i> Entrega <span class="tab-count">{{ $project->feedbacks->count() }}</span></button>
            <button class="tab-btn" data-tab="notas"><i class="fas fa-sticky-note"></i> Notas</button>
        </div>

        {{-- TAB: INFORMACION --}}
        <div class="tab-content active" id="tab-info">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-item-label">Cliente</span>
                    <span class="info-item-value">{{ $project->cliente_nombre }}</span>
                </div>
                @if($project->cliente_contacto)
                <div class="info-item">
                    <span class="info-item-label">Contacto</span>
                    <span class="info-item-value">{{ $project->cliente_contacto }}</span>
                </div>
                @endif
                @if($project->cliente_email)
                <div class="info-item">
                    <span class="info-item-label">Email Cliente</span>
                    <span class="info-item-value"><a href="mailto:{{ $project->cliente_email }}">{{ $project->cliente_email }}</a></span>
                </div>
                @endif
                <div class="info-item">
                    <span class="info-item-label">Fecha Inicio</span>
                    <span class="info-item-value">{{ $project->fecha_inicio ? $project->fecha_inicio->format('d/m/Y') : '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-item-label">Fecha Entrega</span>
                    <span class="info-item-value">
                        @if($project->es_recurrente)
                            <span style="color:var(--primary-blue);"><i class="fas fa-sync-alt"></i> Recurrente</span>
                        @else
                            {{ $project->fecha_entrega ? $project->fecha_entrega->format('d/m/Y') : '-' }}
                        @endif
                    </span>
                </div>
                @if($project->fecha_facturacion)
                    @php
                        $diasFact = (int) now()->startOfDay()->diffInDays($project->fecha_facturacion->startOfDay(), false);
                        $factColor = $diasFact < 0 ? '#DC2626' : ($diasFact <= 3 ? '#B45309' : '#0F766E');
                    @endphp
                    <div class="info-item">
                        <span class="info-item-label"><i class="fas fa-file-invoice-dollar" style="color:#aaa;"></i> Fecha de facturación</span>
                        <span class="info-item-value" style="color:{{ $factColor }}; font-weight:700;">
                            {{ $project->fecha_facturacion->format('d/m/Y') }}
                            @if($diasFact < 0)
                                <small style="font-weight:600;">· vencida hace {{ abs($diasFact) }}d</small>
                            @elseif($diasFact === 0)
                                <small style="font-weight:600;">· hoy</small>
                            @elseif($diasFact <= 7)
                                <small style="font-weight:600;">· en {{ $diasFact }}d</small>
                            @endif
                        </span>
                    </div>
                @endif
                @if($project->notas_facturacion)
                    <div class="info-item" style="grid-column:1/-1;">
                        <span class="info-item-label"><i class="fas fa-sticky-note" style="color:#aaa;"></i> Notas de facturación</span>
                        <span class="info-item-value" style="white-space:pre-line;">{{ $project->notas_facturacion }}</span>
                    </div>
                @endif
                @if($project->desarrollador_nombre)
                <div class="info-item">
                    <span class="info-item-label">Desarrollador</span>
                    <span class="info-item-value"><i class="fas fa-laptop-code" style="color:#aaa;"></i> {{ $project->desarrollador_nombre }}</span>
                </div>
                @endif
                @if($project->desarrollador_email)
                <div class="info-item">
                    <span class="info-item-label">Email Dev</span>
                    <span class="info-item-value"><a href="mailto:{{ $project->desarrollador_email }}">{{ $project->desarrollador_email }}</a></span>
                </div>
                @endif
                @if($project->desarrollador_pago)
                <div class="info-item">
                    <span class="info-item-label">Pago Acordado Dev</span>
                    <span class="info-item-value">{{ $project->desarrollador_moneda == 'COP' ? '$' : 'US$' }}{{ number_format($project->desarrollador_pago, 0, ',', '.') }} {{ $project->desarrollador_moneda }}</span>
                </div>
                @endif
            </div>
            @if($project->descripcion)
                <div style="margin-top: 1.25rem;">
                    <div style="font-size:0.78rem; font-weight:700; color:#777; text-transform:uppercase; letter-spacing:0.3px; margin-bottom:0.5rem;"><i class="fas fa-align-left"></i> Descripcion</div>
                    <div class="notes-content">{{ $project->descripcion }}</div>
                </div>
            @endif
        </div>

        {{-- TAB: BOLSA DE HORAS --}}
        @if($project->es_bolsa_horas)
        <div class="tab-content" id="tab-bolsa">
            @php
                $fmtH = fn ($h) => rtrim(rtrim(number_format((float) $h, 2, ',', '.'), '0'), ',');
                $hTot = (float) $project->horas_totales;
                $hCons = $project->horas_consumidas;
                $hRest = $project->horas_restantes;
                $pctH = $project->porcentaje_horas;
                $colorH = $pctH >= 100 ? 'var(--danger)' : ($pctH >= 75 ? 'var(--warning)' : 'var(--success)');
                $simH = $project->moneda === 'USD' ? 'US$' : ($project->moneda === 'EUR' ? '€' : '$');
                $estadoMap = [
                    'pendiente' => ['Pendiente', '#64748B', '#F1F5F9'],
                    'en_progreso' => ['En progreso', '#1D4ED8', '#DBEAFE'],
                    'hecho' => ['Hecho', '#166534', '#DCFCE7'],
                ];
            @endphp

            <div class="section-summary">
                <div class="ss-stat">
                    <div class="ss-stat-num" style="color: var(--dark-text);">{{ $fmtH($hTot) }} h</div>
                    <div class="ss-stat-label">Contratadas</div>
                </div>
                <div class="ss-stat">
                    <div class="ss-stat-num" id="bolsa-consumidas" style="color: {{ $colorH }};">{{ $fmtH($hCons) }} h</div>
                    <div class="ss-stat-label">Consumidas (<span id="bolsa-pct">{{ $pctH }}</span>%)</div>
                </div>
                <div class="ss-progress-bar"><div class="ss-progress-fill" id="bolsa-progress" style="width:{{ $pctH }}%; background: {{ $colorH }};"></div></div>
                <div class="ss-stat">
                    <div class="ss-stat-num" id="bolsa-restantes" style="color: {{ $hRest < 0 ? 'var(--danger)' : 'var(--success)' }};">{{ $fmtH($hRest) }} h</div>
                    <div class="ss-stat-label" id="bolsa-restantes-label">{{ $hRest < 0 ? 'Excedidas' : 'Restantes' }}</div>
                </div>
                @if($project->valor_hora)
                    <div class="ss-stat">
                        <div class="ss-stat-num" style="color: var(--dark-text);">{{ $simH }}{{ number_format((float) $project->valor_hora * $hTot, 0, ',', '.') }}</div>
                        <div class="ss-stat-label">Valor bolsa</div>
                    </div>
                @endif
            </div>

            <div class="add-form-card" style="margin-top:1rem; border-color: rgba(124,58,237,0.3); background: linear-gradient(135deg, rgba(124,58,237,0.06) 0%, rgba(124,58,237,0.01) 100%);">
                <h4><i class="fas fa-plus-circle" style="color:#7C3AED;"></i> Recargar horas <span style="font-weight:500; color:#888; font-size:0.8rem;">(suma al total contratado)</span></h4>
                <p style="font-size:0.76rem; color:#888; margin:-0.5rem 0 0.85rem; line-height:1.5;">Agrega horas nuevas al pool de la bolsa (ej. una recarga mensual o una nueva compra). Suben las horas <strong>contratadas</strong> y <strong>restantes</strong>; no cuenta como consumo.</p>
                <form action="{{ route('admin.internal-projects.bolsa.recargar', $project) }}" method="POST">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Horas a recargar *</label><input type="number" name="horas" step="0.5" min="0.5" required placeholder="Ej: 10"></div>
                        <div class="add-field" style="grid-column: span 2;"><label>Nota (opcional)</label><input type="text" name="nota" placeholder="Ej: recarga mensual, nueva compra..."></div>
                        <div class="add-field"><button type="submit" class="btn-add" style="background:#7C3AED; box-shadow:0 3px 10px rgba(124,58,237,0.25);"><i class="fas fa-plus"></i> Sumar horas</button></div>
                    </div>
                </form>
            </div>

            @if(!empty($project->puntos_acuerdo))
                <div style="font-size:0.78rem; font-weight:700; color:#777; text-transform:uppercase; letter-spacing:0.3px; margin:0.5rem 0 0.6rem;"><i class="fas fa-list-check"></i> Puntos acordados</div>
                <ul class="item-list">
                    @foreach($project->puntos_acuerdo as $pt)
                        @php $em = $estadoMap[$pt['estado'] ?? 'pendiente'] ?? $estadoMap['pendiente']; @endphp
                        <li class="item-row">
                            <div class="item-info">
                                <div class="item-primary">{{ $pt['texto'] ?? '' }}</div>
                                @if(!empty($pt['horas']))
                                    <div class="item-secondary"><i class="fas fa-clock" style="font-size:0.72rem;"></i> {{ $fmtH($pt['horas']) }} h estimadas</div>
                                @endif
                            </div>
                            <span style="padding:0.2rem 0.6rem; border-radius:999px; font-size:0.7rem; font-weight:700; color:{{ $em[1] }}; background:{{ $em[2] }};">{{ $em[0] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div style="font-size:0.78rem; font-weight:700; color:#777; text-transform:uppercase; letter-spacing:0.3px; margin:1rem 0 0.6rem;"><i class="fas fa-clock-rotate-left"></i> Bitácora de consumo</div>

            <div class="bolsa-bulk-bar" id="bolsa-bulk-bar" @if($project->bolsaMovimientos->count() === 0) style="display:none;" @endif>
                <label class="bolsa-selall"><input type="checkbox" id="bolsa-check-all"> Seleccionar todo</label>
                <button type="button" class="btn-add" id="bolsa-bulk-delete" style="background:var(--gradient-danger); box-shadow:0 3px 10px rgba(220,53,69,0.25); padding:0.4rem 0.85rem; font-size:0.78rem;" disabled><i class="fas fa-trash"></i> Eliminar seleccionados (<span id="bolsa-sel-count">0</span>)</button>
            </div>

            <ul class="item-list" id="bolsa-bitacora-list" {!! $project->bolsaMovimientos->count() > 0 ? '' : 'style=display:none' !!}>
                @foreach($project->bolsaMovimientos as $mov)
                    <li class="item-row" style="flex-wrap:wrap;" id="mov-row-{{ $mov->id }}" data-mov-id="{{ $mov->id }}">
                        <input type="checkbox" class="bolsa-row-check" value="{{ $mov->id }}" title="Seleccionar" style="width:16px; height:16px; cursor:pointer; flex-shrink:0; accent-color:var(--primary-blue);">
                        <div class="item-info">
                            <div class="item-primary js-mov-primary"><i class="fas fa-calendar-day" style="color:#aaa; font-size:0.8rem;"></i> <span class="js-mov-fecha">{{ $mov->fecha->format('d/m/Y') }}</span> <span class="js-mov-tema">@if($mov->tema)<span class="mov-tema-chip">{{ $mov->tema }}</span>@endif</span></div>
                            <div class="item-secondary js-mov-desc">{{ $mov->descripcion }}</div>
                            <div class="mov-trace"><i class="fas fa-cloud-arrow-up"></i> <span class="js-mov-trace">Cargado el {{ $mov->created_at->format('d/m/Y H:i') }}@if($mov->created_at->ne($mov->updated_at)) <span class="mt-edit">· editado el {{ $mov->updated_at->format('d/m/Y H:i') }}</span>@endif</span></div>
                        </div>
                        <div class="item-amount"><span class="js-mov-horas">{{ $fmtH($mov->horas) }}</span><small>horas</small></div>
                        <button type="button" class="btn-delete-sm" style="background:#EEF2FF; color:#4F46E5;" title="Editar" onclick="toggleMovEdit({{ $mov->id }})"><i class="fas fa-pen"></i></button>
                        <form action="{{ route('admin.internal-projects.movimientos.destroy', [$project, $mov]) }}" method="POST" class="js-mov-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete-sm" title="Eliminar"><i class="fas fa-times"></i></button>
                        </form>

                        <div id="mov-edit-{{ $mov->id }}" style="display:none; width:100%; margin-top:0.6rem; padding-top:0.6rem; border-top:1px dashed #e2e8f0;">
                            <form action="{{ route('admin.internal-projects.movimientos.update', [$project, $mov]) }}" method="POST" class="js-mov-edit">
                                @csrf @method('PUT')
                                <div class="add-row">
                                    <div class="add-field"><label>Fecha *</label><input type="date" name="fecha" required value="{{ $mov->fecha->format('Y-m-d') }}"></div>
                                    <div class="add-field"><label>Tema *</label><input type="text" name="tema" required value="{{ $mov->tema }}" placeholder="Ej: Checkout"></div>
                                    <div class="add-field" style="grid-column: span 2;"><label>¿Qué se hizo? *</label><input type="text" name="descripcion" required value="{{ $mov->descripcion }}"></div>
                                    <div class="add-field"><label>Cantidad *</label><input type="number" name="cantidad" step="0.01" min="0.01" required value="{{ rtrim(rtrim(number_format((float) $mov->horas, 2, '.', ''), '0'), '.') }}"></div>
                                    <div class="add-field"><label>Unidad *</label><select name="unidad"><option value="horas" selected>Horas</option><option value="minutos">Minutos</option></select></div>
                                    <div class="add-field" style="display:flex; gap:0.4rem;">
                                        <button type="submit" class="btn-add btn-add-success"><i class="fas fa-save"></i> Guardar</button>
                                        <button type="button" class="btn-add" style="background:#f1f5f9; color:#475569;" onclick="toggleMovEdit({{ $mov->id }})">Cancelar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="no-data" id="bolsa-no-data" {!! $project->bolsaMovimientos->count() > 0 ? 'style=display:none' : '' !!}><i class="fas fa-hourglass-half"></i> Aún no hay horas registradas. Usa el formulario de abajo para descontar horas de la bolsa.</div>

            <div class="add-form-card">
                <h4><i class="fas fa-cloud-arrow-up"></i> Cargar horas</h4>
                <p style="font-size:0.76rem; color:#888; margin:-0.5rem 0 0.85rem; line-height:1.5;">Cada carga queda como una línea nueva con su fecha y hora de carga (no se pierde la trazabilidad). Usa el lápiz solo para <strong>corregir</strong> un registro.</p>
                <form action="{{ route('admin.internal-projects.movimientos.store', $project) }}" method="POST">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Fecha *</label><input type="date" name="fecha" required value="{{ date('Y-m-d') }}"></div>
                        <div class="add-field"><label>Tema *</label><input type="text" name="tema" required placeholder="Ej: Checkout"></div>
                        <div class="add-field" style="grid-column: span 2;"><label>¿Qué se hizo? *</label><input type="text" name="descripcion" required placeholder="Ej: Ajustes en el checkout y pruebas"></div>
                        <div class="add-field"><label>Cantidad *</label><input type="number" name="cantidad" step="0.01" min="0.01" required placeholder="Ej: 2,5 o 30"></div>
                        <div class="add-field"><label>Unidad *</label><select name="unidad"><option value="horas" selected>Horas</option><option value="minutos">Minutos</option></select></div>
                        <div class="add-field"><button type="submit" class="btn-add btn-add-success"><i class="fas fa-cloud-arrow-up"></i> Cargar horas</button></div>
                    </div>
                </form>
            </div>

            <div class="add-form-card" style="margin-top:1rem; border-color: rgba(40,167,69,0.25); background: linear-gradient(135deg, rgba(40,167,69,0.05) 0%, rgba(40,167,69,0.01) 100%);">
                <h4><i class="fas fa-file-excel" style="color:var(--success);"></i> Importar horas desde Excel</h4>
                <p style="font-size:0.78rem; color:#777; margin:-0.5rem 0 0.85rem; line-height:1.5;">
                    Columnas: <strong>Fecha</strong>, <strong>Tema</strong>, <strong>Descripción</strong>, <strong>Cantidad</strong> y <strong>Unidad</strong> (horas o minutos). Descarga la plantilla para no equivocarte con el formato.
                </p>
                <form action="{{ route('admin.internal-projects.movimientos.import', $project) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="add-row" style="grid-template-columns: minmax(200px,1fr) auto auto;">
                        <div class="add-field"><label>Archivo Excel / CSV *</label><input type="file" name="archivo" accept=".xlsx,.xls,.csv" required></div>
                        <div class="add-field"><label>&nbsp;</label><button type="submit" class="btn-add btn-add-success"><i class="fas fa-upload"></i> Subir archivo</button></div>
                        <div class="add-field"><label>&nbsp;</label><a href="{{ route('admin.internal-projects.movimientos.plantilla', $project) }}" class="btn-add" style="background:#fff; color:var(--success); border:2px solid rgba(40,167,69,0.35); box-shadow:none;"><i class="fas fa-download"></i> Plantilla</a></div>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- ============ TAB: DINERO (agrupa Cobros / Dev / Gestión / Gastos) ============ --}}
        <div class="tab-content" id="tab-dinero">
            <div class="money-subnav">
                <button class="money-pill active" data-money="cobros"><i class="fas fa-money-bill-wave"></i> Cobros <span class="mp-count">{{ $project->payments->count() }}</span></button>
                <button class="money-pill" data-money="dev"><i class="fas fa-laptop-code"></i> Pagos al Dev <span class="mp-count">{{ $project->developerPayments->count() }}</span></button>
                <button class="money-pill" data-money="gestion"><i class="fas fa-handshake"></i> Pagos de Gestión <span class="mp-count">{{ $project->gestionPayments->count() }}</span></button>
                <button class="money-pill" data-money="gastos"><i class="fas fa-receipt"></i> Otros Gastos <span class="mp-count">{{ $project->expenses->count() }}</span></button>
            </div>

            {{-- COBROS (Cliente) --}}
            <div class="money-panel active" id="money-cobros">
            @php
                $saldo = $project->saldo_pendiente;
            @endphp
            <div class="section-summary">
                <div class="ss-stat">
                    <div class="ss-stat-num" style="color: {{ $colorClient }};">{{ $pctClient }}%</div>
                    <div class="ss-stat-label">Cobrado</div>
                </div>
                <div class="ss-progress-bar"><div class="ss-progress-fill" style="width:{{ $pctClient }}%; background: {{ $colorClient }};"></div></div>
                <div class="ss-stat">
                    <div class="ss-stat-num" style="color: {{ $saldo > 0 ? 'var(--danger)' : 'var(--success)' }};">
                        {{ $project->moneda == 'COP' ? '$' : 'US$' }}{{ number_format(abs($saldo), 0, ',', '.') }}
                    </div>
                    <div class="ss-stat-label">{{ $saldo > 0 ? 'Pendiente' : 'Saldado' }}</div>
                </div>
                <div class="ss-stat">
                    <div class="ss-stat-num" style="color: var(--success);">${{ number_format($project->total_recibido_cop, 0, ',', '.') }}</div>
                    <div class="ss-stat-label">Recibido COP</div>
                </div>
            </div>

            @if($project->payments->count() > 0)
                <ul class="item-list">
                    @foreach($project->payments as $payment)
                        <li class="item-row">
                            <div class="item-info">
                                <div class="item-primary"><i class="fas fa-calendar-day" style="color:#aaa; font-size:0.8rem;"></i> {{ $payment->fecha->format('d/m/Y') }}</div>
                                <div class="item-secondary">
                                    {{ $payment->metodo ?: 'Sin metodo' }}
                                    @if($payment->referencia) &middot; Ref: {{ $payment->referencia }} @endif
                                    @if($payment->nota) &middot; {{ $payment->nota }} @endif
                                </div>
                            </div>
                            <div class="item-amount">
                                {{ $project->moneda == 'COP' ? '$' : 'US$' }}{{ number_format($payment->monto, 0, ',', '.') }}<small>{{ $project->moneda }}</small>
                                @if($payment->monto_recibido_cop)
                                    <div class="item-amount-sub"><i class="fas fa-arrow-down"></i> ${{ number_format($payment->monto_recibido_cop, 0, ',', '.') }} COP neto</div>
                                @endif
                            </div>
                            <a href="{{ route('admin.internal-projects.payments.receipt', [$project, $payment]) }}"
                               target="_blank"
                               class="btn-receipt-sm"
                               title="Generar recibo con membrete MyTech">
                                <i class="fas fa-file-invoice"></i> Recibo
                            </a>
                            <form action="{{ route('admin.internal-projects.payments.destroy', [$project, $payment]) }}" method="POST" onsubmit="return confirm('Eliminar este pago?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="no-data"><i class="fas fa-money-bill-wave"></i> No hay cobros registrados</div>
            @endif

            <div class="add-form-card">
                <h4><i class="fas fa-plus-circle"></i> Registrar Cobro</h4>
                <form action="{{ route('admin.internal-projects.payments.store', $project) }}" method="POST">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Monto * <small>({{ $project->moneda }})</small></label><input type="text" inputmode="decimal" name="monto" id="cobro-monto" required class="js-money-input" placeholder="0"></div>
                        <div class="add-field"><label>Fecha *</label><input type="date" name="fecha" required value="{{ date('Y-m-d') }}"></div>
                        <div class="add-field">
                            <label>Metodo</label>
                            <select name="metodo">
                                <option value="">Seleccionar</option>
                                <option value="Transferencia">Transferencia</option>
                                <option value="Nequi">Nequi</option>
                                <option value="Daviplata">Daviplata</option>
                                <option value="Bancolombia">Bancolombia</option>
                                <option value="PayPal">PayPal</option>
                                <option value="Workana">Workana</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Efectivo">Efectivo</option>
                            </select>
                        </div>
                        <div class="add-field"><label>Recibido COP <small>(neto)</small></label><input type="text" inputmode="decimal" name="monto_recibido_cop" id="cobro-cop" class="js-money-input" placeholder="Despues de impuestos" data-tasa="{{ $project->moneda !== 'COP' ? (float) $project->tasa_cambio_estimada : 0 }}"><small id="cobro-cop-hint" style="display:none; color:#9aa4b2; margin-top:0.2rem;"></small></div>
                        <div class="add-field"><label>Referencia</label><input type="text" name="referencia" placeholder="# transaccion"></div>
                        <div class="add-field"><button type="submit" class="btn-add btn-add-success"><i class="fas fa-plus"></i> Registrar</button></div>
                    </div>
                </form>
            </div>
        </div>

            {{-- PAGOS DEV --}}
            <div class="money-panel" id="money-dev">
            @if($project->desarrollador_pago)
                @php $saldoDev = $project->saldo_pendiente_dev; @endphp
                <div class="section-summary">
                    <div class="ss-stat">
                        <div class="ss-stat-num" style="color: {{ $colorDev }};">{{ $pctDev }}%</div>
                        <div class="ss-stat-label">Pagado Dev</div>
                    </div>
                    <div class="ss-progress-bar"><div class="ss-progress-fill" style="width:{{ $pctDev }}%; background: {{ $colorDev }};"></div></div>
                    <div class="ss-stat">
                        <div class="ss-stat-num" style="color: {{ $saldoDev > 0 ? 'var(--danger)' : 'var(--success)' }};">
                            {{ $project->desarrollador_moneda == 'COP' ? '$' : 'US$' }}{{ number_format(abs($saldoDev), 0, ',', '.') }}
                        </div>
                        <div class="ss-stat-label">{{ $saldoDev > 0 ? 'Por pagar' : 'Saldado' }}</div>
                    </div>
                </div>
            @endif

            @if($project->developerPayments->count() > 0)
                <ul class="item-list">
                    @foreach($project->developerPayments as $devPayment)
                        <li class="item-row">
                            <div class="item-info">
                                <div class="item-primary"><i class="fas fa-calendar-day" style="color:#aaa; font-size:0.8rem;"></i> {{ $devPayment->fecha->format('d/m/Y') }}</div>
                                <div class="item-secondary">
                                    {{ $devPayment->metodo ?: 'Sin metodo' }}
                                    @if($devPayment->referencia) &middot; Ref: {{ $devPayment->referencia }} @endif
                                    @if($devPayment->nota) &middot; {{ $devPayment->nota }} @endif
                                </div>
                            </div>
                            <div class="item-amount">
                                {{ $devPayment->moneda == 'COP' ? '$' : 'US$' }}{{ number_format($devPayment->monto, 0, ',', '.') }}<small>{{ $devPayment->moneda }}</small>
                            </div>
                            <form action="{{ route('admin.internal-projects.developer-payments.destroy', [$project, $devPayment]) }}" method="POST" onsubmit="return confirm('Eliminar este pago?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="no-data"><i class="fas fa-laptop-code"></i> No hay pagos al desarrollador registrados</div>
            @endif

            <div class="add-form-card">
                <h4><i class="fas fa-plus-circle"></i> Registrar Pago al Desarrollador @if($project->desarrollador_nombre)<span style="color:#999; font-weight:500;">- {{ $project->desarrollador_nombre }}</span>@endif</h4>
                <form action="{{ route('admin.internal-projects.developer-payments.store', $project) }}" method="POST">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Monto *</label><input type="text" inputmode="decimal" name="monto" required class="js-money-input" placeholder="0"></div>
                        <div class="add-field">
                            <label>Moneda</label>
                            <select name="moneda">
                                <option value="COP" {{ ($project->desarrollador_moneda ?? 'COP') == 'COP' ? 'selected' : '' }}>COP</option>
                                <option value="USD" {{ ($project->desarrollador_moneda ?? '') == 'USD' ? 'selected' : '' }}>USD</option>
                            </select>
                        </div>
                        <div class="add-field"><label>Fecha *</label><input type="date" name="fecha" required value="{{ date('Y-m-d') }}"></div>
                        <div class="add-field">
                            <label>Metodo</label>
                            <select name="metodo">
                                <option value="">Seleccionar</option>
                                <option value="Transferencia">Transferencia</option>
                                <option value="Nequi">Nequi</option>
                                <option value="Daviplata">Daviplata</option>
                                <option value="Bancolombia">Bancolombia</option>
                                <option value="PayPal">PayPal</option>
                                <option value="Efectivo">Efectivo</option>
                            </select>
                        </div>
                        <div class="add-field"><label>Nota</label><input type="text" name="nota" placeholder="Opcional"></div>
                        <div class="add-field"><button type="submit" class="btn-add btn-add-warning"><i class="fas fa-plus"></i> Registrar</button></div>
                    </div>
                </form>
            </div>
        </div>

            {{-- PAGOS DE GESTION (vendedor) --}}
            <div class="money-panel" id="money-gestion">
            @php
                $comCalc = (float) $project->comision_calculada;
                $comPag = (float) $project->total_pagado_gestion;
                $saldoGest = max($comCalc - $comPag, 0);
                $pctG = $comCalc > 0 ? min(round(($comPag / $comCalc) * 100), 100) : 0;
                $colG = $pctG >= 100 ? 'var(--success)' : ($pctG >= 50 ? 'var(--primary-blue)' : 'var(--warning)');
            @endphp

            @if($project->vendedor_id && $project->vendedor)
                <div class="info-grid" style="margin-bottom: 1.25rem;">
                    <div class="info-item" style="border-left-color: #059669;">
                        <span class="info-item-label">Vendedor</span>
                        <span class="info-item-value"><i class="fas fa-user-tie" style="color:#aaa;"></i> {{ $project->vendedor->nombre }}</span>
                    </div>
                    @if($project->vendedor->telefono)
                        <div class="info-item" style="border-left-color: #059669;">
                            <span class="info-item-label">Teléfono</span>
                            <span class="info-item-value">{{ $project->vendedor->telefono }}</span>
                        </div>
                    @endif
                    @if($project->vendedor->email)
                        <div class="info-item" style="border-left-color: #059669;">
                            <span class="info-item-label">Email</span>
                            <span class="info-item-value"><a href="mailto:{{ $project->vendedor->email }}">{{ $project->vendedor->email }}</a></span>
                        </div>
                    @endif
                    <div class="info-item" style="border-left-color: #059669;">
                        <span class="info-item-label">Comisión pactada</span>
                        <span class="info-item-value">
                            @if($project->comision_tipo === 'porcentaje')
                                {{ $project->comision_valor }}% sobre (precio − pago dev)
                            @elseif($project->comision_tipo === 'monto')
                                Monto fijo: {{ $project->moneda == 'COP' ? '$' : 'US$' }}{{ number_format($project->comision_valor, 0, ',', '.') }}
                            @else
                                <span style="color:#aaa;">Sin comisión definida</span>
                            @endif
                        </span>
                    </div>
                </div>
            @endif

            @if($comCalc > 0)
                <div class="section-summary">
                    <div class="ss-stat">
                        <div class="ss-stat-num" style="color: {{ $colG }};">{{ $pctG }}%</div>
                        <div class="ss-stat-label">Pagado</div>
                    </div>
                    <div class="ss-progress-bar"><div class="ss-progress-fill" style="width:{{ $pctG }}%; background: {{ $colG }};"></div></div>
                    <div class="ss-stat">
                        <div class="ss-stat-num" style="color: #059669;">${{ number_format($comCalc, 0, ',', '.') }}</div>
                        <div class="ss-stat-label">Comisión total</div>
                    </div>
                    <div class="ss-stat">
                        <div class="ss-stat-num" style="color: {{ $saldoGest > 0 ? 'var(--danger)' : 'var(--success)' }};">${{ number_format($saldoGest, 0, ',', '.') }}</div>
                        <div class="ss-stat-label">{{ $saldoGest > 0 ? 'Por pagar' : 'Saldado' }}</div>
                    </div>
                </div>
            @endif

            @if($project->gestionPayments->count() > 0)
                <ul class="item-list">
                    @foreach($project->gestionPayments as $gestionPayment)
                        <li class="item-row">
                            <div class="item-info">
                                <div class="item-primary"><i class="fas fa-calendar-day" style="color:#aaa; font-size:0.8rem;"></i> {{ $gestionPayment->fecha->format('d/m/Y') }}</div>
                                <div class="item-secondary">
                                    {{ $gestionPayment->metodo ?: 'Sin método' }}
                                    @if($gestionPayment->referencia) &middot; Ref: {{ $gestionPayment->referencia }} @endif
                                    @if($gestionPayment->nota) &middot; {{ $gestionPayment->nota }} @endif
                                </div>
                            </div>
                            <div class="item-amount" style="color: #059669;">
                                {{ $gestionPayment->moneda == 'COP' ? '$' : 'US$' }}{{ number_format($gestionPayment->monto, 0, ',', '.') }}<small>{{ $gestionPayment->moneda }}</small>
                            </div>
                            <form action="{{ route('admin.internal-projects.gestion-payments.destroy', [$project, $gestionPayment]) }}" method="POST" onsubmit="return confirm('Eliminar este pago de gestión?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="no-data"><i class="fas fa-handshake"></i> No hay pagos de gestión registrados</div>
            @endif

            @if(!$project->vendedor_id)
                <div class="add-form-card" style="border-color: rgba(247,168,49,0.3); background: linear-gradient(135deg, rgba(247,168,49,0.05) 0%, rgba(247,168,49,0.01) 100%);">
                    <h4><i class="fas fa-info-circle" style="color: var(--warning) !important;"></i> Sin vendedor asignado</h4>
                    <p style="font-size:0.85rem; color:#666; margin:0;">
                        Primero asigna un vendedor al proyecto desde <a href="{{ route('admin.internal-projects.edit', $project) }}">Editar</a> para poder registrar pagos de gestión.
                    </p>
                </div>
            @else
                <div class="add-form-card">
                    <h4><i class="fas fa-plus-circle"></i> Registrar Pago de Gestión
                        <span style="color:#999; font-weight:500;">- {{ $project->vendedor->nombre }}</span>
                    </h4>
                    <form action="{{ route('admin.internal-projects.gestion-payments.store', $project) }}" method="POST">
                        @csrf
                        <div class="add-row">
                            <div class="add-field">
                                <label>Monto *</label>
                                <input type="text" inputmode="decimal" name="monto" required
                                       class="js-money-input"
                                       placeholder="0" value="{{ $saldoGest > 0 ? number_format($saldoGest, 0, '.', '') : '' }}">
                            </div>
                            <div class="add-field">
                                <label>Moneda</label>
                                <select name="moneda">
                                    <option value="COP" {{ $project->moneda == 'COP' ? 'selected' : '' }}>COP</option>
                                    <option value="USD" {{ $project->moneda == 'USD' ? 'selected' : '' }}>USD</option>
                                </select>
                            </div>
                            <div class="add-field"><label>Fecha *</label><input type="date" name="fecha" required value="{{ date('Y-m-d') }}"></div>
                            <div class="add-field">
                                <label>Método</label>
                                <select name="metodo">
                                    <option value="">Seleccionar</option>
                                    <option value="Transferencia">Transferencia</option>
                                    <option value="Nequi">Nequi</option>
                                    <option value="Daviplata">Daviplata</option>
                                    <option value="Bancolombia">Bancolombia</option>
                                    <option value="PayPal">PayPal</option>
                                    <option value="Efectivo">Efectivo</option>
                                </select>
                            </div>
                            <div class="add-field"><label>Referencia</label><input type="text" name="referencia" placeholder="# transacción"></div>
                            <div class="add-field"><label>Nota</label><input type="text" name="nota" placeholder="Opcional"></div>
                            <div class="add-field" style="grid-column: 1 / -1;">
                                <button type="submit" class="btn-add" style="background: linear-gradient(135deg, #34d399 0%, #059669 100%); box-shadow: 0 3px 10px rgba(5,150,105,0.25);">
                                    <i class="fas fa-plus"></i> Registrar Pago de Gestión
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div>

            {{-- OTROS GASTOS --}}
            <div class="money-panel" id="money-gastos">
            <div class="section-summary">
                <div class="ss-stat">
                    <div class="ss-stat-num" style="color: var(--danger);">${{ number_format($project->total_gastos, 0, ',', '.') }}</div>
                    <div class="ss-stat-label">Total Gastos</div>
                </div>
                <div class="ss-stat">
                    <div class="ss-stat-num">{{ $project->expenses->count() }}</div>
                    <div class="ss-stat-label">Items</div>
                </div>
            </div>

            @if($project->expenses->count() > 0)
                <ul class="item-list">
                    @foreach($project->expenses as $expense)
                        <li class="item-row">
                            <div class="item-info">
                                <div class="item-primary">
                                    <i class="fas fa-tag" style="color:#aaa; font-size:0.78rem;"></i> {{ $expense->concepto }}
                                    @if($expense->categoria)
                                        <span style="background:rgba(0,123,255,0.1); color:var(--primary-blue); padding:0.1rem 0.5rem; border-radius:6px; font-size:0.65rem; font-weight:700; text-transform:uppercase;">{{ $expense->categoria }}</span>
                                    @endif
                                </div>
                                <div class="item-secondary">
                                    {{ $expense->fecha->format('d/m/Y') }}
                                    @if($expense->descripcion) &middot; {{ $expense->descripcion }} @endif
                                </div>
                            </div>
                            <div class="item-amount" style="color: var(--danger);">
                                &minus;{{ $expense->moneda == 'COP' ? '$' : 'US$' }}{{ number_format($expense->monto, 0, ',', '.') }}<small>{{ $expense->moneda }}</small>
                            </div>
                            <form action="{{ route('admin.internal-projects.expenses.destroy', [$project, $expense]) }}" method="POST" onsubmit="return confirm('Eliminar este gasto?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="no-data"><i class="fas fa-receipt"></i> No hay otros gastos registrados</div>
            @endif

            <div class="add-form-card">
                <h4><i class="fas fa-plus-circle"></i> Registrar Otro Gasto</h4>
                <form action="{{ route('admin.internal-projects.expenses.store', $project) }}" method="POST">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Concepto *</label><input type="text" name="concepto" required placeholder="Ej: Hosting, Dominio, Plugin"></div>
                        <div class="add-field">
                            <label>Categoria</label>
                            <select name="categoria">
                                <option value="">Sin categoria</option>
                                <option value="Hosting">Hosting</option>
                                <option value="Dominio">Dominio</option>
                                <option value="Licencia">Licencia / Plugin</option>
                                <option value="Diseno">Diseno</option>
                                <option value="Publicidad">Publicidad</option>
                                <option value="Comision">Comision plataforma</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="add-field"><label>Monto *</label><input type="text" inputmode="decimal" name="monto" required class="js-money-input" placeholder="0"></div>
                        <div class="add-field">
                            <label>Moneda</label>
                            <select name="moneda">
                                <option value="COP">COP</option>
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                            </select>
                        </div>
                        <div class="add-field"><label>Fecha *</label><input type="date" name="fecha" required value="{{ date('Y-m-d') }}"></div>
                        <div class="add-field" style="grid-column: 1 / -1;"><label>Descripcion / Para que</label><input type="text" name="descripcion" placeholder="Detalles del gasto..."></div>
                        <div class="add-field" style="grid-column: 1 / -1;"><button type="submit" class="btn-add" style="background: var(--gradient-danger); box-shadow: 0 3px 10px rgba(220,53,69,0.25);"><i class="fas fa-plus"></i> Registrar Gasto</button></div>
                    </div>
                </form>
            </div>
            </div>{{-- /money-gastos --}}
        </div>{{-- /tab-dinero --}}

        {{-- TAB: ARCHIVOS --}}
        <div class="tab-content" id="tab-archivos">
            {{-- Switch: mostrar el seguimiento (avance por modulos) en el portal del cliente --}}
            <div class="add-form-card" style="border-left:4px solid #2563EB; margin-bottom:1rem;">
                <form action="{{ route('admin.internal-projects.seguimiento.toggle', $project) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="mostrar_seguimiento_cliente" value="0">
                    <label style="display:flex; align-items:flex-start; gap:.75rem; cursor:pointer; margin:0;">
                        <input type="checkbox" name="mostrar_seguimiento_cliente" value="1"
                               {{ $project->mostrar_seguimiento_cliente ? 'checked' : '' }}
                               onchange="this.form.submit()"
                               style="width:18px; height:18px; margin-top:.15rem; cursor:pointer; flex-shrink:0;">
                        <span>
                            <strong><i class="fas fa-diagram-project" style="color:#2563EB;"></i> Mostrar seguimiento al cliente</strong>
                            @if($project->mostrar_seguimiento_cliente)
                                <span style="margin-left:.4rem; font-size:.68rem; font-weight:700; color:#166534; background:#DCFCE7; padding:.1rem .5rem; border-radius:999px;">ACTIVO</span>
                            @endif
                            <br>
                            <small style="color:#64748b;">Si está activo, el cliente ve en su portal el avance por módulos (áreas y tareas del tablero) de este proyecto. El % se calcula con las tareas marcadas como «Hecho».</small>
                        </span>
                    </label>
                </form>
            </div>

            @if($project->files->count() > 0)
                <ul class="item-list">
                    @foreach($project->files as $file)
                        <li class="item-row">
                            <i class="fas {{ $file->icono }} file-icon"></i>
                            <div class="item-info">
                                <div class="item-primary">
                                    {{ $file->nombre }}
                                    @if($file->visible_cliente)
                                        <span style="margin-left:.4rem; font-size:.68rem; font-weight:700; color:#166534; background:#DCFCE7; padding:.1rem .5rem; border-radius:999px;"><i class="fas fa-eye"></i> Visible al cliente</span>
                                    @endif
                                </div>
                                <div class="item-secondary">{{ $file->tamano_formateado }} &middot; {{ Str::afterLast($file->archivo, '.') }}</div>
                            </div>
                            <form action="{{ route('admin.internal-projects.files.visible', [$project, $file]) }}" method="POST" style="margin:0;">
                                @csrf @method('PUT')
                                <button type="submit" class="file-download"
                                        style="background:{{ $file->visible_cliente ? '#FEF3C7' : '#EFF6FF' }}; color:{{ $file->visible_cliente ? '#92400E' : '#1D4ED8' }}; border:none; cursor:pointer;"
                                        title="{{ $file->visible_cliente ? 'Ocultar al cliente' : 'Mostrar al cliente' }}">
                                    <i class="fas {{ $file->visible_cliente ? 'fa-eye-slash' : 'fa-eye' }}"></i> {{ $file->visible_cliente ? 'Ocultar' : 'Mostrar' }}
                                </button>
                            </form>
                            <a href="{{ Storage::url($file->archivo) }}" target="_blank" class="file-download"><i class="fas fa-download"></i> Abrir</a>
                            <form action="{{ route('admin.internal-projects.files.destroy', [$project, $file]) }}" method="POST" onsubmit="return confirm('Eliminar este archivo?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="no-data"><i class="fas fa-paperclip"></i> No hay archivos adjuntos</div>
            @endif

            <div class="add-form-card">
                <h4><i class="fas fa-upload"></i> Subir Archivo</h4>
                <form action="{{ route('admin.internal-projects.files.store', $project) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Nombre *</label><input type="text" name="nombre" required placeholder="Ej: Contrato, Plan de trabajo"></div>
                        <div class="add-field" style="grid-column: span 2;"><label>Archivo * (max 20MB)</label><input type="file" name="archivo" required></div>
                        <div class="add-field"><button type="submit" class="btn-add"><i class="fas fa-upload"></i> Subir</button></div>
                    </div>
                    <div class="add-row" style="margin-top:.6rem;">
                        <div class="add-field" style="grid-column: span 4;">
                            <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-weight:500;">
                                <input type="checkbox" name="visible_cliente" value="1" style="width:16px; height:16px;">
                                <span><i class="fas fa-eye" style="color:#16A34A;"></i> Mostrar este archivo al cliente en su portal (ej. el contrato)</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB: ENTREGA / FEEDBACK --}}
        <div class="tab-content" id="tab-entrega">
            @php
                $fbEstados = \App\Models\ProjectFeedback::ESTADOS;
                $avanceProy = $project->avance;
            @endphp

            <div class="add-form-card" style="border-left:4px solid {{ $project->listo_para_entrega ? '#16A34A' : '#2563EB' }}; margin-bottom:1rem;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div>
                        <strong style="font-size:1rem;">
                            <i class="fas fa-clipboard-check" style="color:{{ $project->listo_para_entrega ? '#16A34A' : '#2563EB' }};"></i>
                            Estado de entrega
                        </strong>
                        <div style="font-size:.85rem; color:#64748b; margin-top:.3rem;">
                            Avance: <strong>{{ $avanceProy }}%</strong> &middot; Detalles pendientes: <strong>{{ $project->feedback_pendientes }}</strong>
                        </div>
                    </div>
                    @if($project->estado === 'completado')
                        <span style="font-weight:700; color:#166534; background:#DCFCE7; padding:.4rem .9rem; border-radius:999px;"><i class="fas fa-check-circle"></i> Entregado</span>
                    @elseif($project->listo_para_entrega)
                        <form action="{{ route('admin.internal-projects.entregar', $project) }}" method="POST" onsubmit="return confirm('¿Marcar este proyecto como entregado?');">
                            @csrf @method('PUT')
                            <button type="submit" class="btn-add btn-add-success"><i class="fas fa-flag-checkered"></i> Marcar como entregado</button>
                        </form>
                    @else
                        <span style="font-weight:600; color:#92400E; background:#FEF3C7; padding:.4rem .9rem; border-radius:999px;"><i class="fas fa-hourglass-half"></i> Faltan detalles / avance</span>
                    @endif
                </div>
            </div>

            @if($project->feedbacks->count() > 0)
                <ul class="item-list">
                    @foreach($project->feedbacks as $fb)
                        @php
                            $fe = $fbEstados[$fb->estado] ?? $fbEstados['pendiente'];
                            $ft = \App\Models\ProjectFeedback::TIPOS[$fb->tipo] ?? \App\Models\ProjectFeedback::TIPOS['falta'];
                        @endphp
                        <li class="item-row" style="align-items:flex-start;">
                            <i class="fas {{ $ft['icon'] }}" style="color:{{ $ft['color'] }}; margin-top:.25rem;"></i>
                            <div class="item-info">
                                <div class="item-primary">
                                    <span style="font-size:.64rem; font-weight:800; color:{{ $ft['color'] }}; background:{{ $ft['bg'] }}; padding:.1rem .5rem; border-radius:999px; margin-right:.35rem;">{{ $ft['label'] }}</span>
                                    {{ $fb->texto }}
                                </div>
                                <div class="item-secondary">{{ $fb->autor === 'cliente' ? 'Reportado por el cliente' : 'MyTech' }} &middot; {{ $fb->created_at->format('d/m/Y') }}</div>

                                @if($fb->files->isNotEmpty())
                                    <div style="display:flex; flex-wrap:wrap; gap:.5rem; margin-top:.5rem;">
                                        @foreach($fb->files as $file)
                                            <div style="position:relative;">
                                                @if($file->es_imagen)
                                                    <a href="{{ $file->url }}" target="_blank"><img src="{{ $file->url }}" alt="" style="width:64px; height:64px; object-fit:cover; border-radius:8px; border:1px solid #E5E7EB; display:block;"></a>
                                                @elseif($file->es_video)
                                                    <video src="{{ $file->url }}" controls preload="metadata" style="width:135px; border-radius:8px; background:#000;"></video>
                                                @else
                                                    <a href="{{ $file->url }}" target="_blank" style="display:inline-flex; align-items:center; gap:.35rem; padding:.45rem .6rem; background:#F8FAFC; border:1px solid #E5E7EB; border-radius:8px; font-size:.75rem; color:#334155; text-decoration:none;"><i class="fas {{ $file->icono }}"></i> {{ Str::limit($file->nombre, 18) }}</a>
                                                @endif
                                                <form action="{{ route('admin.internal-projects.feedback.files.destroy', [$project, $fb, $file]) }}" method="POST" onsubmit="return confirm('Eliminar esta evidencia?');" style="position:absolute; top:-7px; right:-7px; margin:0;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" title="Eliminar" style="width:19px; height:19px; border-radius:50%; border:none; background:#DC2626; color:#fff; font-size:.6rem; cursor:pointer; line-height:1; padding:0;"><i class="fas fa-times"></i></button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <details style="margin-top:.5rem;">
                                    <summary style="font-size:.74rem; color:#2563EB; cursor:pointer; font-weight:600;"><i class="fas fa-paperclip"></i> Adjuntar evidencia</summary>
                                    <form action="{{ route('admin.internal-projects.feedback.files.store', [$project, $fb]) }}" method="POST" enctype="multipart/form-data" style="display:flex; gap:.5rem; flex-wrap:wrap; align-items:center; margin-top:.45rem;">
                                        @csrf
                                        <input type="file" name="archivos[]" multiple accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx" style="font-size:.75rem;">
                                        <button type="submit" class="btn-add" style="padding:.35rem .7rem; font-size:.75rem;"><i class="fas fa-upload"></i> Subir</button>
                                    </form>
                                </details>
                            </div>
                            <form action="{{ route('admin.internal-projects.feedback.update', [$project, $fb]) }}" method="POST" style="margin:0;">
                                @csrf @method('PUT')
                                <select name="estado" onchange="this.form.submit()" style="padding:.3rem .5rem; border-radius:8px; border:1px solid #E2E8F0; font-weight:600; color:{{ $fe['color'] }};">
                                    @foreach($fbEstados as $k => $v)
                                        <option value="{{ $k }}" {{ $fb->estado === $k ? 'selected' : '' }}>{{ $v['label'] }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <form action="{{ route('admin.internal-projects.feedback.destroy', [$project, $fb]) }}" method="POST" onsubmit="return confirm('Eliminar este detalle?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="no-data"><i class="fas fa-clipboard-check"></i> Sin detalles de entrega todavía</div>
            @endif

            <div class="add-form-card">
                <h4><i class="fas fa-plus"></i> Agregar detalle de entrega</h4>
                <form action="{{ route('admin.internal-projects.feedback.store', $project) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="add-row">
                        <div class="add-field"><label>Tipo</label>
                            <select name="tipo" style="width:100%; padding:.5rem; border-radius:8px; border:1px solid #E2E8F0;">
                                <option value="falta">Falta algo</option>
                                <option value="error">Algo falla</option>
                                <option value="cambio">Cambio / ajuste</option>
                                <option value="duda">Duda</option>
                            </select>
                        </div>
                        <div class="add-field" style="grid-column: span 2;"><label>Detalle / ajuste *</label><input type="text" name="texto" required maxlength="1000" placeholder="Ej: El cliente pidió cambiar el color del botón de login"></div>
                        <div class="add-field"><label>&nbsp;</label><button type="submit" class="btn-add"><i class="fas fa-plus"></i> Agregar</button></div>
                    </div>
                    <div class="add-row" style="margin-top:.5rem;">
                        <div class="add-field" style="grid-column: span 4;"><label>Evidencia (opcional): foto, PDF o video — máx. 50 MB c/u</label><input type="file" name="archivos[]" multiple accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx"></div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB: NOTAS --}}
        <div class="tab-content" id="tab-notas">
            @if($project->notas)
                <div class="notes-content">{{ $project->notas }}</div>
            @else
                <div class="no-data"><i class="fas fa-sticky-note"></i> Sin notas. Edita el proyecto para agregarlas.</div>
            @endif
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + tab).classList.add('active');
        });
    });

    /* Sub-pestañas dentro de "Dinero" (Cobros / Dev / Gestión / Gastos) */
    document.querySelectorAll('.money-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            const key = pill.dataset.money;
            document.querySelectorAll('.money-pill').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.money-panel').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            const panel = document.getElementById('money-' + key);
            if (panel) { panel.classList.add('active'); }
        });
    });

    /* Bolsa de horas: mostrar/ocultar el formulario inline de edición de un movimiento. */
    function toggleMovEdit(id) {
        const el = document.getElementById('mov-edit-' + id);
        if (el) {
            el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }
    }

    /* ──────────────────────────────────────────────────────────────────
       Bolsa de horas: editar y eliminar SIN recargar la página.
       Se queda en la misma pestaña y actualiza los totales al vuelo.
       ────────────────────────────────────────────────────────────────── */
    (function () {
        const listEl = document.getElementById('bolsa-bitacora-list');
        if (! listEl) { return; }

        const escapeHtml = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        const fmtH = (h) => {
            let s = (Math.round(Number(h) * 100) / 100).toFixed(2).replace('.', ',');
            s = s.replace(/,?0+$/, '');
            return s === '' ? '0' : s;
        };
        const colorFor = (pct) => pct >= 100 ? 'var(--danger)' : (pct >= 75 ? 'var(--warning)' : 'var(--success)');

        function toast(msg, ok) {
            const d = document.createElement('div');
            d.innerHTML = '<i class="fas fa-' + (ok ? 'check-circle' : 'exclamation-circle') + '"></i> ' + msg;
            d.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;padding:0.85rem 1.25rem;border-radius:10px;color:#fff;font-weight:600;font-size:0.85rem;box-shadow:0 8px 25px rgba(0,0,0,0.18);transition:opacity .4s,transform .4s;background:' + (ok ? '#28a745' : '#dc3545');
            document.body.appendChild(d);
            setTimeout(() => { d.style.opacity = '0'; d.style.transform = 'translateY(-8px)'; setTimeout(() => d.remove(), 400); }, 2600);
        }

        function actualizarTotales(t) {
            const color = colorFor(t.pct);
            const cons = document.getElementById('bolsa-consumidas');
            const pctEl = document.getElementById('bolsa-pct');
            const prog = document.getElementById('bolsa-progress');
            const rest = document.getElementById('bolsa-restantes');
            const restLbl = document.getElementById('bolsa-restantes-label');
            if (cons) { cons.textContent = fmtH(t.cons) + ' h'; cons.style.color = color; }
            if (pctEl) { pctEl.textContent = t.pct; }
            if (prog) { prog.style.width = t.pct + '%'; prog.style.background = color; }
            if (rest) { rest.textContent = fmtH(t.rest) + ' h'; rest.style.color = t.rest < 0 ? 'var(--danger)' : 'var(--success)'; }
            if (restLbl) { restLbl.textContent = t.rest < 0 ? 'Excedidas' : 'Restantes'; }
        }

        function actualizarContador() {
            const n = listEl.querySelectorAll(':scope > li').length;
            const badge = document.getElementById('bolsa-tab-count');
            if (badge) { badge.textContent = n; }
            if (n === 0) {
                listEl.style.display = 'none';
                const nd = document.getElementById('bolsa-no-data');
                if (nd) { nd.style.display = ''; }
                const bar = document.getElementById('bolsa-bulk-bar');
                if (bar) { bar.style.display = 'none'; }
            }
            sincronizarSeleccion();
        }

        function sincronizarSeleccion() {
            const checks = [...listEl.querySelectorAll('.bolsa-row-check')];
            const sel = checks.filter((c) => c.checked).length;
            const countEl = document.getElementById('bolsa-sel-count');
            const btn = document.getElementById('bolsa-bulk-delete');
            const all = document.getElementById('bolsa-check-all');
            if (countEl) { countEl.textContent = sel; }
            if (btn) { btn.disabled = sel === 0; }
            if (all) { all.checked = checks.length > 0 && sel === checks.length; }
        }

        async function enviar(form, method) {
            const fd = new FormData(form);
            fd.set('_method', method);
            const r = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: fd,
            });
            if (! r.ok) { return null; }
            return r.json();
        }

        listEl.addEventListener('submit', async (e) => {
            const form = e.target;

            if (form.classList.contains('js-mov-delete')) {
                e.preventDefault();
                if (! confirm('¿Eliminar este registro de horas?')) { return; }
                const li = form.closest('li');
                try {
                    const res = await enviar(form, 'DELETE');
                    if (res && res.ok) {
                        li.remove();
                        actualizarTotales(res.totales);
                        actualizarContador();
                        toast('Registro eliminado', true);
                    } else {
                        toast('No se pudo eliminar el registro', false);
                    }
                } catch (err) {
                    toast('No se pudo eliminar el registro', false);
                }
            } else if (form.classList.contains('js-mov-edit')) {
                e.preventDefault();
                const li = form.closest('li');
                const id = li.dataset.movId;
                try {
                    const res = await enviar(form, 'PUT');
                    if (res && res.ok) {
                        const m = res.movimiento;
                        li.querySelector('.js-mov-fecha').textContent = m.fecha_fmt;
                        li.querySelector('.js-mov-tema').innerHTML = m.tema ? '<span class="mov-tema-chip">' + escapeHtml(m.tema) + '</span>' : '';
                        li.querySelector('.js-mov-desc').textContent = m.descripcion;
                        li.querySelector('.js-mov-horas').textContent = fmtH(m.horas);
                        const trace = li.querySelector('.js-mov-trace');
                        if (trace && m.creado_fmt) {
                            trace.innerHTML = 'Cargado el ' + m.creado_fmt + ' <span class="mt-edit">· editado el ' + m.editado_fmt + '</span>';
                        }
                        const box = document.getElementById('mov-edit-' + id);
                        if (box) { box.style.display = 'none'; }
                        actualizarTotales(res.totales);
                        toast('Registro actualizado', true);
                    } else {
                        toast('No se pudo guardar. Revisa los campos.', false);
                    }
                } catch (err) {
                    toast('No se pudo guardar el registro', false);
                }
            }
        });

        /* Selección múltiple + borrado masivo */
        listEl.addEventListener('change', (e) => {
            if (e.target.classList.contains('bolsa-row-check')) {
                sincronizarSeleccion();
            }
        });

        const checkAll = document.getElementById('bolsa-check-all');
        if (checkAll) {
            checkAll.addEventListener('change', () => {
                listEl.querySelectorAll('.bolsa-row-check').forEach((c) => { c.checked = checkAll.checked; });
                sincronizarSeleccion();
            });
        }

        const bulkBtn = document.getElementById('bolsa-bulk-delete');
        if (bulkBtn) {
            bulkBtn.addEventListener('click', async () => {
                const ids = [...listEl.querySelectorAll('.bolsa-row-check:checked')].map((c) => c.value);
                if (ids.length === 0) { return; }
                if (! confirm('¿Eliminar ' + ids.length + ' registro(s) de horas seleccionados?')) { return; }

                const token = document.querySelector('input[name="_token"]')?.value || '';
                const fd = new FormData();
                fd.append('_token', token);
                ids.forEach((id) => fd.append('ids[]', id));

                try {
                    const r = await fetch('{{ route('admin.internal-projects.movimientos.bulk-destroy', $project) }}', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: fd,
                    });
                    if (! r.ok) { throw new Error('http'); }
                    const res = await r.json();
                    if (res && res.ok) {
                        ids.forEach((id) => { const li = document.getElementById('mov-row-' + id); if (li) { li.remove(); } });
                        actualizarTotales(res.totales);
                        actualizarContador();
                        if (checkAll) { checkAll.checked = false; }
                        toast('Se eliminaron ' + res.eliminados + ' registro(s)', true);
                    } else {
                        toast('No se pudieron eliminar los registros', false);
                    }
                } catch (err) {
                    toast('No se pudieron eliminar los registros', false);
                }
            });
        }
    })();

    @if(session('import_bolsa'))
    /* Tras importar por Excel, abrir la pestaña de Bolsa de horas para ver el resultado. */
    (function () {
        const b = document.querySelector('.tab-btn[data-tab="bolsa"]');
        if (b) { b.click(); }
    })();
    @endif

    /* ──────────────────────────────────────────────────────────────────
       Money input formatting: puntos de miles mientras escribís.
       1.234.567 visual → 1234567 al backend (limpio antes de submit).
       Acepta coma decimal opcional (1.234,50 → 1234.50).
       ────────────────────────────────────────────────────────────────── */
    (function () {
        const nf = new Intl.NumberFormat('es-CO', { maximumFractionDigits: 2 });

        const cleanRaw = (str) => {
            // Quita todo lo que no sea dígito o coma decimal
            return String(str || '').replace(/[^\d,]/g, '');
        };

        const formatVisual = (raw) => {
            if (!raw) return '';
            const parts = raw.split(',');
            const intPart = parts[0].replace(/^0+(?=\d)/, ''); // sin ceros a la izquierda
            const intFormatted = intPart === '' ? '' : nf.format(parseInt(intPart, 10) || 0);
            if (parts.length > 1) {
                return intFormatted + ',' + parts[1].slice(0, 2);
            }
            return intFormatted;
        };

        const toBackendValue = (visual) => {
            // "1.234.567,89" → "1234567.89"
            return String(visual || '').replace(/\./g, '').replace(',', '.');
        };

        const init = (input) => {
            // Si trae value precargado (ej: saldo gestión), formatearlo
            if (input.value) {
                const num = parseFloat(input.value.replace(',', '.'));
                if (!isNaN(num)) {
                    input.value = nf.format(num);
                }
            }
            input.addEventListener('input', (e) => {
                const raw = cleanRaw(e.target.value);
                e.target.value = formatVisual(raw);
            });
            // Limpia antes de submit
            const form = input.closest('form');
            if (form && !form.dataset.moneyHookAttached) {
                form.dataset.moneyHookAttached = '1';
                form.addEventListener('submit', () => {
                    form.querySelectorAll('.js-money-input').forEach(el => {
                        el.value = toBackendValue(el.value);
                    });
                });
            }
        };

        document.querySelectorAll('.js-money-input').forEach(init);
    })();
</script>

{{-- Cobro: sugiere "Recibido COP" = monto x tasa estimada del proyecto (solo USD/EUR) --}}
<script>
    (function () {
        const monto = document.getElementById('cobro-monto');
        const cop = document.getElementById('cobro-cop');
        const hint = document.getElementById('cobro-cop-hint');
        if (!monto || !cop) return;

        const tasa = parseFloat(cop.dataset.tasa || '0') || 0;
        if (tasa <= 0) return;

        let copTocado = false;
        cop.addEventListener('input', () => { copTocado = true; });

        const raw = (v) => parseFloat(String(v || '').replace(/\./g, '').replace(',', '.')) || 0;

        monto.addEventListener('input', () => {
            if (copTocado) return;
            const m = raw(monto.value);
            if (m > 0) {
                cop.value = Math.round(m * tasa).toLocaleString('es-CO');
                if (hint) {
                    hint.style.display = 'block';
                    hint.textContent = 'Sugerido con tasa $' + Math.round(tasa).toLocaleString('es-CO') + '. Ajústalo al valor real que llegó.';
                }
            }
        });
    })();
</script>

{{-- ===== Modal Cuenta de Cobro ===== --}}
@php
    $saldoActual = max((float) $project->precio - (float) $project->payments->sum('monto'), 0);
    $simboloCC = $project->moneda === 'USD' ? 'US$' : ($project->moneda === 'EUR' ? '€' : '$');
    $ccUrl = route('admin.internal-projects.cuenta-cobro', $project);
@endphp
<div class="modal fade" id="modalCuentaCobro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; border:none;">
            <div class="modal-header" style="border-bottom:1px solid #F1F5F9; padding:1.1rem 1.35rem;">
                <h5 class="modal-title" style="font-weight:800; color:#0F172A; font-size:1.05rem;">
                    <i class="fas fa-file-invoice" style="color:#2563EB;"></i> Generar cuenta de cobro
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:1.35rem;">
                <p style="font-size:.85rem; color:#64748B; margin-bottom:1rem;">
                    Proyecto: <strong style="color:#0F172A;">{{ $project->nombre }}</strong><br>
                    Precio: <strong>{{ $simboloCC }}{{ number_format($project->precio,0,',','.') }} {{ $project->moneda }}</strong>
                    · Saldo: <strong style="color:#B45309;">{{ $simboloCC }}{{ number_format($saldoActual,0,',','.') }}</strong>
                </p>

                @if($project->es_recurrente)
                    <div style="margin-bottom:1rem;">
                        <label style="font-size:.72rem; text-transform:uppercase; letter-spacing:.03em; color:#94A3B8; font-weight:700; display:block; margin-bottom:.35rem;">Periodo (mes)</label>
                        <input type="month" id="cc-mes" value="{{ now()->format('Y-m') }}" style="width:100%; padding:.55rem .75rem; border:1px solid #E2E8F0; border-radius:8px; font-size:.9rem;">
                    </div>
                @endif

                <label style="font-size:.72rem; text-transform:uppercase; letter-spacing:.03em; color:#94A3B8; font-weight:700; display:block; margin-bottom:.5rem;">¿Qué monto cobrar?</label>
                <div style="display:flex; flex-direction:column; gap:.55rem;">
                    <label class="cc-opt" style="display:flex; align-items:center; gap:.6rem; padding:.6rem .8rem; border:1.5px solid #E2E8F0; border-radius:10px; cursor:pointer; font-size:.88rem;">
                        <input type="radio" name="cc-tipo" value="saldo" checked style="accent-color:#2563EB;">
                        <span><strong>Saldo pendiente</strong> — {{ $simboloCC }}{{ number_format($saldoActual,0,',','.') }}</span>
                    </label>
                    <label class="cc-opt" style="display:flex; align-items:center; gap:.6rem; padding:.6rem .8rem; border:1.5px solid #E2E8F0; border-radius:10px; cursor:pointer; font-size:.88rem;">
                        <input type="radio" name="cc-tipo" value="total" style="accent-color:#2563EB;">
                        <span><strong>Precio total</strong> — {{ $simboloCC }}{{ number_format($project->precio,0,',','.') }}</span>
                    </label>
                    <label class="cc-opt" style="display:flex; align-items:center; gap:.6rem; padding:.6rem .8rem; border:1.5px solid #E2E8F0; border-radius:10px; cursor:pointer; font-size:.88rem;">
                        <input type="radio" name="cc-tipo" value="porcentaje" style="accent-color:#2563EB;">
                        <span style="display:flex; align-items:center; gap:.4rem; flex-wrap:wrap;"><strong>% del proyecto</strong>
                            <input type="number" id="cc-pct" min="1" max="100" step="1" value="50" style="width:70px; padding:.3rem .5rem; border:1px solid #E2E8F0; border-radius:6px;"> %</span>
                    </label>
                    <label class="cc-opt" style="display:flex; align-items:center; gap:.6rem; padding:.6rem .8rem; border:1.5px solid #E2E8F0; border-radius:10px; cursor:pointer; font-size:.88rem;">
                        <input type="radio" name="cc-tipo" value="valor" style="accent-color:#2563EB;">
                        <span style="display:flex; align-items:center; gap:.4rem; flex-wrap:wrap;"><strong>Valor exacto</strong> {{ $simboloCC }}
                            <input type="number" id="cc-valor" min="1" step="1000" placeholder="0" style="width:130px; padding:.3rem .5rem; border:1px solid #E2E8F0; border-radius:6px;"></span>
                    </label>
                </div>

                <label style="font-size:.72rem; text-transform:uppercase; letter-spacing:.03em; color:#94A3B8; font-weight:700; display:block; margin:1.1rem 0 .5rem;">Estado de pago (sale en el documento)</label>
                <div style="display:flex; gap:.55rem;">
                    <label class="cc-estado-opt" style="flex:1; display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem; border:1.5px solid #E2E8F0; border-radius:10px; cursor:pointer; font-size:.85rem; font-weight:600;">
                        <input type="radio" name="cc-estado" value="pendiente" {{ $saldoActual > 0 ? 'checked' : '' }} style="accent-color:#C2410C;"> Pendiente
                    </label>
                    <label class="cc-estado-opt" style="flex:1; display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem; border:1.5px solid #E2E8F0; border-radius:10px; cursor:pointer; font-size:.85rem; font-weight:600;">
                        <input type="radio" name="cc-estado" value="pagada" {{ $saldoActual <= 0 ? 'checked' : '' }} style="accent-color:#16A34A;"> Pagada
                    </label>
                </div>

                <label style="display:flex; align-items:center; gap:.5rem; margin-top:1.1rem; padding:.7rem .85rem; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:10px; cursor:pointer;">
                    <input type="checkbox" id="cc-visible" style="width:18px; height:18px; accent-color:#2563EB;">
                    <span style="font-size:.85rem; color:#1E40AF; font-weight:600;"><i class="fas fa-eye"></i> Publicar visible para el cliente en su portal</span>
                </label>
            </div>
            <div class="modal-footer" style="border-top:1px solid #F1F5F9; padding:.9rem 1.35rem; gap:.5rem;">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn" style="background:#2563EB; color:#fff; font-weight:700;" onclick="ccVer()">
                    <i class="fas fa-print"></i> Ver / Imprimir
                </button>
                <form method="POST" action="{{ route('admin.internal-projects.cuenta-cobro.publicar', $project) }}" id="cc-publish-form" style="margin:0;">
                    @csrf
                    <input type="hidden" name="tipo" id="cc-f-tipo">
                    <input type="hidden" name="valor" id="cc-f-valor">
                    <input type="hidden" name="mes" id="cc-f-mes">
                    <input type="hidden" name="visible_cliente" id="cc-f-visible" value="0">
                    <button type="button" class="btn" style="background:#16A34A; color:#fff; font-weight:700;" onclick="ccPublicar()">
                        <i class="fas fa-save"></i> Guardar / Publicar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function ccParams() {
        const tipo = document.querySelector('input[name="cc-tipo"]:checked').value;
        let valor = '';
        if (tipo === 'porcentaje') valor = document.getElementById('cc-pct').value || '0';
        if (tipo === 'valor') valor = document.getElementById('cc-valor').value || '0';
        const mesEl = document.getElementById('cc-mes');
        const mes = mesEl ? mesEl.value : '';
        const estadoEl = document.querySelector('input[name="cc-estado"]:checked');
        const estado = estadoEl ? estadoEl.value : 'pendiente';
        return { tipo, valor, mes, estado };
    }
    function ccVer() {
        const { tipo, valor, mes, estado } = ccParams();
        const p = new URLSearchParams({ tipo });
        if (valor) p.set('valor', valor);
        if (mes) p.set('mes', mes);
        if (estado) p.set('estado', estado);
        window.open('{{ $ccUrl }}?' + p.toString(), '_blank');
    }
    function ccPublicar() {
        const { tipo, valor, mes } = ccParams();
        document.getElementById('cc-f-tipo').value = tipo;
        document.getElementById('cc-f-valor').value = valor;
        document.getElementById('cc-f-mes').value = mes;
        document.getElementById('cc-f-visible').value = document.getElementById('cc-visible').checked ? '1' : '0';
        document.getElementById('cc-publish-form').submit();
    }
    // Resalta la opción seleccionada
    document.querySelectorAll('input[name="cc-tipo"]').forEach(r => r.addEventListener('change', () => {
        document.querySelectorAll('.cc-opt').forEach(o => o.style.borderColor = '#E2E8F0');
        r.closest('.cc-opt').style.borderColor = '#2563EB';
    }));
    // Resalta el estado de pago seleccionado (verde Pagada / naranja Pendiente)
    function ccPintarEstado(r) {
        document.querySelectorAll('.cc-estado-opt').forEach(o => o.style.borderColor = '#E2E8F0');
        if (r) r.closest('.cc-estado-opt').style.borderColor = r.value === 'pagada' ? '#16A34A' : '#C2410C';
    }
    document.querySelectorAll('input[name="cc-estado"]').forEach(r => r.addEventListener('change', () => ccPintarEstado(r)));
    ccPintarEstado(document.querySelector('input[name="cc-estado"]:checked'));
</script>
@endsection
