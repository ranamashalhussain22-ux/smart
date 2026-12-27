@extends('layouts.admin-layout')
@section('title', 'SmartDesk | Privé livestreamopnames')
@section('page-title', 'Live-opnames')
@section('page-subtitle', 'Volg recorderstatus en beheer je privéopnames.')

@section('content')
<div class="live-library">
    <style>
        .live-library { color: #f6f7fa; max-width: 1400px; margin: 0 auto; }
        .live-library * { box-sizing: border-box; }
        .live-head { padding: 28px; background: #11151d; border: 1px solid #303542; border-radius: 22px; margin-bottom: 24px; }
        .live-head h1 { margin: 0 0 7px; font-size: clamp(24px, 3vw, 38px); }
        .live-head p { color: #afb7c6; margin: 0; line-height: 1.65; }
        .live-react-root { margin: 18px 0 25px; }
        .live-status-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 14px; margin: 0 0 25px; }
        .live-status-box { position: relative; min-height: 245px; display: flex; flex-direction: column; border: 1px solid rgba(129, 140, 161, .2); border-radius: 17px; padding: 17px; background: radial-gradient(ellipse at 100% 0%, rgba(52, 67, 94, .2), transparent 48%), linear-gradient(145deg, rgba(27, 33, 46, .98), rgba(15, 19, 28, .99)); box-shadow: 0 14px 34px rgba(2, 6, 23, .16), inset 0 1px rgba(255, 255, 255, .025); overflow: hidden; transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease; }
        .live-status-box::before { content: ""; position: absolute; inset: 0 0 auto; height: 2px; background: linear-gradient(90deg, transparent, rgba(148, 163, 184, .54), transparent); opacity: .65; }
        .live-status-box:hover { transform: translateY(-3px); border-color: rgba(129, 140, 161, .42); box-shadow: 0 20px 42px rgba(2, 6, 23, .28), inset 0 1px rgba(255, 255, 255, .04); }
        .live-status-box[data-status="live"]::before, .live-status-box[data-status="recording"]::before { background: linear-gradient(90deg, transparent, #55d59a, transparent); }
        .live-status-box[data-status="live"], .live-status-box[data-status="recording"] { border-color: rgba(85, 213, 154, .34); }
        .live-status-box[data-status="uploading"]::before { background: linear-gradient(90deg, transparent, #82b8ff, transparent); }
        .live-status-box[data-status="uploading"] { border-color: rgba(130, 184, 255, .32); }
        .live-status-box[data-status="error"]::before, .live-status-box[data-status="needs_setup"]::before { background: linear-gradient(90deg, transparent, #ef9a8a, transparent); }
        .live-status-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; min-height: 40px; margin-bottom: 17px; }
        .live-avatar { width: 40px; height: 40px; flex: 0 0 40px; display: inline-flex; align-items: center; justify-content: center; border-radius: 13px; background: linear-gradient(145deg, #35435c, #1a2030); border: 1px solid rgba(164, 174, 194, .2); color: #eef4ff; font-size: 13px; font-weight: 850; letter-spacing: -.02em; box-shadow: inset 0 1px rgba(255, 255, 255, .06), 0 5px 14px rgba(0, 0, 0, .14); }
        .live-status-box strong { display: block; margin: 0; font-size: 17px; line-height: 1.25; letter-spacing: -.01em; }
        .live-account-title { min-width: 0; }
        .live-account-caption { display: block; margin-top: 4px; color: #748198; font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .live-status-message { display: -webkit-box; min-height: 39px; margin: 12px 0; overflow: hidden; color: #aab4c4; font-size: 12px; line-height: 1.6; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .live-card-details { display: grid; gap: 9px; margin-top: auto; padding: 11px 0; border-top: 1px solid rgba(129, 140, 161, .12); }
        .live-card-detail { display: flex; min-width: 0; align-items: center; gap: 9px; }
        .live-detail-icon { display: inline-flex; width: 24px; height: 24px; flex: 0 0 24px; align-items: center; justify-content: center; border-radius: 8px; background: rgba(148, 163, 184, .08); color: #9caac0; font-size: 14px; font-weight: 800; }
        .live-card-detail > span:last-child { display: block; min-width: 0; }
        .live-card-detail small { display: block; color: #748198; font-size: 10px; line-height: 1.35; }
        .live-card-detail strong { display: block; overflow: hidden; margin-top: 2px; color: #cbd5e1; font-size: 11px; font-weight: 650; text-overflow: ellipsis; white-space: nowrap; }
        .live-recording-detail .live-detail-icon { background: rgba(92, 214, 158, .1); color: #77dfaa; }
        .live-status-footer { margin-top: 0; padding-top: 10px; border-top: 1px solid rgba(129, 140, 161, .12); }
        .live-status-footer .live-muted { display: inline-flex; align-items: center; gap: 5px; min-height: 28px; color: #aab7ca; font-size: 12px; font-weight: 700; text-decoration: none; transition: color .16s ease; }
        .live-status-footer .live-muted:hover { color: #dbeafe; }
        .live-pill { font-size: 9px; line-height: 1; font-weight: 850; letter-spacing: .08em; padding: 7px 9px; border: 1px solid rgba(156, 163, 175, .38); border-radius: 999px; color: #cbd2df; background: rgba(148, 163, 184, .08); display: inline-flex; align-items: center; gap: 6px; margin: 0; white-space: nowrap; }
        .live-pill::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: #9aa3b2; box-shadow: 0 0 0 3px rgba(154, 163, 178, .08); }
        .live-pill.recording, .live-pill.live { border-color: rgba(92, 214, 158, .42); color: #86efbd; background: rgba(92, 214, 158, .08); }
        .live-pill.recording::before, .live-pill.live::before { background: #5cd69e; box-shadow: 0 0 0 3px rgba(92, 214, 158, .12); }
        .live-pill.uploading { border-color: rgba(130, 184, 255, .38); color: #a9ccff; background: rgba(130, 184, 255, .08); }
        .live-pill.uploading::before { background: #82b8ff; box-shadow: 0 0 0 3px rgba(130, 184, 255, .11); }
        .live-pill.offline { border-color: rgba(138, 146, 163, .38); }
        .live-pill.error, .live-pill.needs_setup { border-color: rgba(241, 156, 145, .42); color: #ffb5a8; background: rgba(241, 156, 145, .08); }
        .live-pill.error::before, .live-pill.needs_setup::before { background: #f19c91; box-shadow: 0 0 0 3px rgba(241, 156, 145, .10); }
        .live-overview { margin: 0 0 16px; padding: 20px; border: 1px solid rgba(129, 140, 161, .18); border-radius: 19px; background: linear-gradient(145deg, rgba(22, 28, 40, .97), rgba(14, 18, 27, .98)); box-shadow: 0 16px 38px rgba(2, 6, 23, .16); }
        .live-overview-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .live-section-kicker { color: #7d8ba2; font-size: 10px; font-weight: 850; letter-spacing: .16em; }
        .live-overview-heading h2 { margin: 4px 0 0; color: #f1f5fb; font-size: 21px; letter-spacing: -.02em; }
        .live-connection { display: inline-flex; align-items: center; gap: 8px; color: #8e9bb0; font-size: 11px; font-weight: 700; }
        .live-connection-dot { width: 7px; height: 7px; border-radius: 50%; background: #9aa3b2; }
        .live-connection.connected { color: #9bdfba; }
        .live-connection.connected .live-connection-dot { background: #5cd69e; box-shadow: 0 0 0 4px rgba(92, 214, 158, .1); }
        .live-connection.error { color: #f2a99d; }
        .live-connection.error .live-connection-dot { background: #f19c91; }
        .live-overview-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-top: 17px; }
        .live-stat-card { position: relative; display: grid; grid-template-columns: 1fr auto; align-items: center; column-gap: 8px; padding: 12px 14px; border: 1px solid rgba(129, 140, 161, .15); border-radius: 13px; background: rgba(255, 255, 255, .025); }
        .live-stat-card > span { color: #9aa7ba; font-size: 11px; font-weight: 700; }
        .live-stat-card > strong { grid-column: 2; grid-row: 1 / span 2; color: #ecf2fb; font-size: 24px; line-height: 1; }
        .live-stat-card > .live-stat-number.odometer { display: block; width: auto; position: relative; vertical-align: baseline; overflow: visible; font-variant-numeric: tabular-nums; }
        .live-stat-card > .live-stat-number.odometer .odometer-inside { display: inline-block; white-space: nowrap; font: inherit; line-height: inherit; }
        .live-stat-card > .live-stat-number.odometer .odometer-digit,
        .live-stat-card > .live-stat-number.odometer .odometer-digit-spacer { vertical-align: middle; }
        .live-stat-card > .live-stat-number.odometer .odometer-value { font: inherit; line-height: inherit; text-align: center; }
        .live-stat-card > .live-stat-number.odometer .odometer-formatting-mark { margin: 0 .025em; color: rgba(255,255,255,.72); font-size: .72em; font-weight: 800; }
        .live-stat-card > .live-stat-number.odometer.odometer-animating-up .odometer-ribbon-inner,
        .live-stat-card > .live-stat-number.odometer.odometer-animating-down.odometer-animating .odometer-ribbon-inner { transition-duration: 550ms !important; transition-timing-function: cubic-bezier(.16,1,.3,1); }
        @media (prefers-reduced-motion: reduce) { .live-stat-card > .live-stat-number.odometer .odometer-ribbon-inner { transition-duration: 0s !important; } }
        .live-stat-card > small { margin-top: 3px; color: #657187; font-size: 10px; }
        .live-stat-live { border-color: rgba(92, 214, 158, .2); }
        .live-stat-live > strong { color: #80e6b1; }
        .live-stat-attention > strong { color: #f1aa9d; }
        .live-card-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; }
        .live-search { display: flex; min-width: min(100%, 260px); align-items: center; gap: 8px; padding: 0 11px; border: 1px solid rgba(129, 140, 161, .2); border-radius: 11px; background: rgba(7, 11, 18, .4); }
        .live-search:focus-within { border-color: rgba(106, 190, 160, .6); box-shadow: 0 0 0 3px rgba(106, 190, 160, .08); }
        .live-search-icon { color: #8694a9; font-size: 20px; line-height: 1; }
        .live-search input { width: 100%; min-width: 0; height: 40px; border: 0; outline: 0; background: transparent; color: #eef3fb; font: inherit; font-size: 12px; }
        .live-search input::placeholder { color: #6f7b8e; }
        .live-search-clear { padding: 2px 5px; border: 0; background: transparent; color: #9eabc0; font-size: 19px; cursor: pointer; }
        .live-filter-list { display: flex; flex-wrap: wrap; gap: 6px; }
        .live-filter-button { min-height: 34px; padding: 0 10px; border: 1px solid transparent; border-radius: 9px; background: transparent; color: #8d99ad; font: inherit; font-size: 11px; font-weight: 750; cursor: pointer; transition: color .16s ease, background .16s ease, border-color .16s ease; }
        .live-filter-button:hover { color: #e2e8f0; background: rgba(255, 255, 255, .04); }
        .live-filter-button.active { border-color: rgba(134, 239, 189, .2); background: rgba(92, 214, 158, .09); color: #a2edc5; }
        .live-result-label { margin: 0 0 10px 2px; color: #8290a5; font-size: 11px; font-weight: 700; }
        .live-filter-empty { margin-bottom: 25px; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .live-items { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: 16px; }
        .live-item { border: 1px solid #303542; border-radius: 18px; background: #11151d; overflow: hidden; }
        .live-item video { display: block; width: 100%; aspect-ratio: 16 / 9; background: #080b10; }
        .live-body { padding: 18px; }
        .live-body h3 { overflow-wrap: anywhere; margin: 0 0 8px; font-size: 16px; }
        .live-muted { font-size: 13px; color: #aeb8c5; }
        .live-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; align-items: center; }
        .live-btn { display: inline-flex; align-items: center; justify-content: center; background: #c4a27c; border-radius: 999px; border: 1px solid rgba(211, 177, 138, .28); padding: 10px 14px; text-decoration: none; color: #191510; font: inherit; font-size: 13px; font-weight: 800; cursor: pointer; }
        .live-btn.danger { background: rgba(220, 126, 112, .1); color: #f0aaa0; }
        .live-item video { min-height: 180px; }
        .live-video-error { display: none; padding: 10px 0; font-size: 13px; color: #ffb3a7; }
        .live-video-error[data-visible="true"] { display: block; }
        @media (max-width: 640px) {
            .live-head { padding: 18px; }
            .live-overview { padding: 15px; }
            .live-overview-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .live-card-toolbar { align-items: stretch; flex-direction: column; }
            .live-search { min-width: 100%; }
            .live-filter-list { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 2px; }
            .live-filter-button { flex: 0 0 auto; }
            .live-status-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .live-status-box { min-height: 236px; padding: 13px; }
            .live-status-head { gap: 6px; }
            .live-avatar { width: 32px; height: 32px; flex-basis: 32px; border-radius: 9px; }
            .live-pill { font-size: 9px; padding: 6px 7px; }
            .live-status-box strong { font-size: 15px; }
            .live-account-caption { font-size: 9px; }
            .live-body { padding: 14px; }
            .live-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
            .live-actions .live-btn { width: 100%; min-height: 48px; text-align: center; }
            .live-actions form { grid-column: 1 / -1; }
            .live-actions form button { width: 100%; }
        }
        @media (max-width: 420px) {
            .live-status-grid { grid-template-columns: 1fr; }
            .live-status-box { min-height: 218px; }
            .live-overview-heading { align-items: flex-start; flex-direction: column; gap: 8px; }
        }
        .live-empty { padding: 28px; border: 1px dashed #3d4350; border-radius: 18px; color: #b9c2cf; }
        .live-upload { border: 1px solid #303542; background: #11151d; border-radius: 18px; padding: 20px; margin-bottom: 24px; }
        .live-upload h2 { margin: 0 0 8px; font-size: 20px; }
        .live-upload p { color: #b0b9c8; margin: 0 0 14px; }
        .live-upload form { display: flex; gap: 12px; flex-wrap: wrap; align-items: end; }
        .live-upload label { display: grid; gap: 6px; font-size: 13px; color: #cbd2de; }
        .live-upload input, .live-upload select { max-width: 100%; background: #202633; color: #f6f7fa; border: 1px solid #505869; border-radius: 9px; padding: 10px; font: inherit; }
        .live-upload progress { width: 100%; max-width: 440px; height: 12px; margin-top: 12px; }
        .live-upload .live-upload-message { margin-top: 9px; font-size: 13px; color: #cbd2de; }
        .live-capture { border: 1px solid #45506a; background: #141a26; border-radius: 18px; padding: 20px; margin-bottom: 24px; }
        .live-capture h2 { margin: 0 0 8px; font-size: 20px; }
        .live-capture p { color: #c2cad7; margin: 0 0 12px; line-height: 1.55; }
        .live-capture progress { width: 100%; max-width: 440px; height: 12px; margin-top: 10px; }
        .live-capture .live-capture-message { margin: 12px 0 0; font-size: 14px; color: #cbd2de; }
        .live-capture button:disabled, .live-upload button:disabled { opacity: .55; cursor: wait; }
        .live-automatic { padding: 20px 24px; background: #141e1b; border: 1px solid #3d7562; border-radius: 18px; margin: 0 0 24px; }
        .live-automatic h2 { margin: 0 0 10px; font-size: 20px; color: #a5f0c9; }
        .live-automatic p { margin: 0; color: #d1e0d9; line-height: 1.6; }
        .live-automatic .live-automatic-facts { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
        .live-automatic-facts span { padding: 7px 11px; background: #233b32; border-radius: 9px; font-size: 13px; color: #d7f5e5; }
        .live-last-check { display: block; margin-top: 8px; color: #8c9bad; font-size: 12px; }
        .live-last-saved { display: block; margin-top: 6px; color: #a5f0c9; font-size: 12px; overflow-wrap: anywhere; }
        .live-capture summary { cursor: pointer; color: #e2c6a2; font-weight: 750; }
        .live-capture .live-capture-inner { padding-top: 14px; }

        .live-library {
            --live-bg: #0a0b0c;
            --live-panel: #111315;
            --live-panel-raised: #17191b;
            --live-line: rgba(255, 255, 255, .09);
            --live-line-accent: rgba(196, 157, 111, .34);
            --live-text: #f3efe9;
            --live-muted: #a19b93;
            --live-bronze: #d3b18a;
            color: var(--live-text);
            max-width: 1480px;
        }
        .live-library a { color: inherit; }
        .live-library button { font: inherit; }
        .live-head {
            position: relative;
            overflow: hidden;
            padding: clamp(24px, 4vw, 38px);
            border: 1px solid var(--live-line);
            border-left: 3px solid var(--live-bronze);
            border-radius: 14px;
            background: #111313;
            box-shadow: none;
        }
        .live-head::after {
            content: none;
        }
        .live-eyebrow, .live-section-eyebrow {
            color: var(--live-bronze);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: .17em;
            text-transform: uppercase;
        }
        .live-head h2 {
            position: relative;
            z-index: 1;
            margin: 11px 0 9px;
            color: var(--live-text);
            font-size: clamp(28px, 4vw, 42px);
            letter-spacing: -.05em;
            line-height: 1.05;
        }
        .live-head p {
            position: relative;
            z-index: 1;
            max-width: 720px;
            color: var(--live-muted);
            font-size: 13px;
        }
        .live-feature-grid {
            display: grid;
            grid-template-columns: minmax(250px, .7fr) minmax(0, 1.3fr);
            gap: 10px;
            margin-bottom: 24px;
        }
        .live-pinned, .live-automatic {
            min-width: 0;
            margin: 0;
            padding: 24px;
            border: 1px solid var(--live-line);
            border-radius: 14px;
            background: #121414;
            box-shadow: none;
        }
        .live-pinned {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            border-left: 3px solid var(--live-bronze);
        }
        .live-automatic { border-left: 3px solid #917353; }
        .live-pinned-label {
            display: block;
            margin-bottom: 8px;
            color: var(--live-bronze);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .live-pinned-name {
            color: var(--live-text);
            font-size: 21px;
            font-weight: 850;
            letter-spacing: -.03em;
        }
        .live-pinned-note {
            margin-top: 5px;
            color: var(--live-muted);
            font-size: 11px;
            line-height: 1.5;
        }
        .live-library .live-pinned-link {
            flex: 0 0 auto;
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            padding: 0 14px;
            border: 1px solid rgba(211, 177, 138, .35);
            border-radius: 8px;
            background: transparent;
            color: #ead4b9;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: background .18s ease, transform .18s ease;
        }
        .live-library .live-pinned-link:hover { transform: translateY(-1px); background: rgba(211, 177, 138, .08); }
        .live-automatic h2 { margin: 0 0 8px; color: #e6c494; font-size: 16px; letter-spacing: -.02em; }
        .live-automatic p { margin: 0; color: #b6b0a7; font-size: 11px; line-height: 1.7; }
        .live-automatic-facts { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 14px; }
        .live-automatic-facts span {
            padding: 7px 10px;
            border: 1px solid rgba(211, 177, 138, .15);
            border-radius: 999px;
            background: rgba(211, 177, 138, .055);
            color: #d4c2aa;
            font-size: 9px;
            font-weight: 700;
        }
        .live-overview {
            padding: 22px;
            border-color: var(--live-line);
            border-radius: 14px;
            background: #111313;
            box-shadow: none;
        }
        .live-react-root { margin: 0 0 20px; }
        .live-section-kicker { color: var(--live-bronze); }
        .live-overview-heading h2 { color: var(--live-text); font-size: 23px; }
        .live-stat-card { border-color: var(--live-line); border-radius: 10px; background: #171918; }
        .live-stat-card > span { color: #b5afa7; }
        .live-stat-card > strong { color: var(--live-text); }
        .live-stat-total > strong, .live-stat-offline > strong { color: #e3c9a7; }
        .live-search { border-color: var(--live-line); border-radius: 12px; background: rgba(0, 0, 0, .2); }
        .live-search:focus-within { border-color: rgba(211, 177, 138, .55); box-shadow: 0 0 0 3px rgba(211, 177, 138, .08); }
        .live-filter-button.active { border-color: rgba(211, 177, 138, .25); background: rgba(211, 177, 138, .1); color: #ead4b9; }
        .live-status-grid { grid-template-columns: repeat(auto-fill, minmax(min(100%, 210px), 1fr)); gap: 13px; }
        .live-status-box {
            min-height: 218px;
            padding: 17px;
            border-color: var(--live-line);
            border-radius: 14px;
            background: #121414;
            box-shadow: none;
        }
        .live-status-box:hover { transform: none; border-color: var(--live-line-accent); box-shadow: none; }
        .live-status-box::before { inset: 12px auto 12px 0; width: 2px; height: auto; background: #7d684f; opacity: 1; }
        .live-status-box[data-status="live"]::before, .live-status-box[data-status="recording"]::before { background: #55d59a; }
        .live-status-box[data-status="uploading"]::before { background: #82b8ff; }
        .live-status-box[data-status="error"]::before, .live-status-box[data-status="needs_setup"]::before { background: #ef9a8a; }
        .live-avatar { width: 36px; height: 36px; flex-basis: 36px; border-radius: 10px; border-color: rgba(211, 177, 138, .23); background: #29241d; color: #f0dfc8; box-shadow: none; }
        .live-status-box strong { color: var(--live-text); }
        .live-account-caption, .live-card-detail small { color: #89847d; }
        .live-status-message { color: #b4aea6; }
        .live-card-details, .live-status-footer { border-color: rgba(255, 255, 255, .075); }
        .live-detail-icon { background: rgba(255, 255, 255, .045); color: #c1b19b; }
        .live-status-footer .live-muted { color: #c8b394; }
        .live-status-footer .live-muted:hover { color: #f2dfc5; }
        .live-pill { border-color: rgba(255, 255, 255, .13); background: rgba(255, 255, 255, .035); color: #c7c0b7; }
        .live-pill.offline { border-color: rgba(255, 255, 255, .11); color: #c4beb5; }
        .live-pill.unknown, .live-pill.needs_setup { border-color: rgba(211, 177, 138, .28); background: rgba(211, 177, 138, .08); color: #e0c49f; }
        .live-pill.unknown::before, .live-pill.needs_setup::before { background: #d3b18a; box-shadow: 0 0 0 3px rgba(211, 177, 138, .1); }
        .live-library .live-btn {
            min-height: 40px;
            padding: 0 15px;
            border: 1px solid rgba(211, 177, 138, .28);
            border-radius: 8px;
            background: #c4a27c;
            color: #191510;
            font-size: 11px;
            font-weight: 850;
            transition: transform .18s ease, background .18s ease, border-color .18s ease;
        }
        .live-library .live-btn:hover { transform: translateY(-1px); background: #d4b48e; }
        .live-library .live-btn:focus-visible, .live-filter-button:focus-visible, .live-library .live-pinned-link:focus-visible, .live-capture summary:focus-visible {
            outline: 2px solid #e3c9a7;
            outline-offset: 3px;
        }
        .live-library .live-btn.danger { border-color: rgba(220, 126, 112, .25); background: rgba(220, 126, 112, .1); color: #f0aaa0; }
        .live-library .live-btn.danger:hover { background: rgba(220, 126, 112, .17); }
        .live-capture, .live-upload {
            padding: 22px;
            border: 1px solid var(--live-line);
            border-radius: 14px;
            background: #111313;
        }
        .live-capture { margin-bottom: 16px; }
        .live-capture summary { display: flex; align-items: center; gap: 12px; color: #e2c6a2; font-size: 12px; }
        .live-capture summary::-webkit-details-marker { display: none; }
        .live-capture summary::after { margin-left: auto; color: #c4a27c; content: "+"; font-size: 20px; line-height: 1; }
        .live-capture[open] summary::after { content: "−"; }
        .live-capture p, .live-upload p { color: var(--live-muted); font-size: 11px; line-height: 1.7; }
        .live-capture a { color: #e0c49f; }
        .live-upload { margin-bottom: 22px; }
        .live-upload h2, .live-section-heading h2 { margin: 0; color: var(--live-text); font-size: 21px; letter-spacing: -.035em; }
        .live-upload form {
            display: grid;
            grid-template-columns: minmax(150px, .65fr) minmax(220px, 1.4fr) auto;
            align-items: end;
            gap: 12px;
        }
        .live-upload label { gap: 7px; color: #c9c1b7; font-size: 10px; font-weight: 750; }
        .live-upload input, .live-upload select {
            width: 100%;
            min-height: 42px;
            border-color: rgba(255, 255, 255, .12);
            border-radius: 11px;
            background: #1b1d1e;
            color: var(--live-text);
            font-size: 11px;
        }
        .live-upload input:focus, .live-upload select:focus { outline: 2px solid rgba(211, 177, 138, .55); outline-offset: 1px; }
        .live-upload input[type="file"] { padding: 8px; }
        .live-upload input[type="file"]::file-selector-button {
            margin-right: 10px;
            padding: 6px 10px;
            border: 1px solid var(--live-line-accent);
            border-radius: 8px;
            background: rgba(211, 177, 138, .1);
            color: #ead4b9;
            cursor: pointer;
        }
        .live-section-heading { display: flex; align-items: end; justify-content: space-between; gap: 14px; margin: 28px 0 14px; }
        .live-archive-count { color: var(--live-muted); font-size: 10px; font-weight: 750; }
        .live-items { grid-template-columns: repeat(auto-fill, minmax(min(100%, 330px), 1fr)); gap: 14px; }
        .live-item { border-color: var(--live-line); border-radius: 14px; background: #121414; box-shadow: none; }
        .live-item video { aspect-ratio: 16 / 9; background: #080909; }
        .live-body { padding: 17px; }
        .live-body h3 { color: #e9e3da; font-size: 13px; line-height: 1.5; }
        .live-muted { color: #a39d94; font-size: 10px; line-height: 1.6; }
        .live-actions { gap: 8px; }
        .live-empty { border-color: rgba(211, 177, 138, .2); background: rgba(211, 177, 138, .035); color: #b9b1a6; }
        .live-video-error[data-visible="true"] { color: #f0aaa0; }
        .live-success { color: #a8d7b8; }
        .live-error { margin: 0 0 20px; padding: 12px; border: 1px solid rgba(220, 126, 112, .25); border-radius: 12px; color: #f0aaa0; }
        @media (max-width: 780px) {
            .live-feature-grid { grid-template-columns: 1fr; }
            .live-upload form { grid-template-columns: 1fr 1fr; }
            .live-upload form .live-btn { grid-column: 1 / -1; }
        }
        @media (max-width: 640px) {
            .live-head { padding: 22px 18px; }
            .live-feature-grid { gap: 10px; }
            .live-pinned, .live-automatic, .live-overview, .live-capture, .live-upload { padding: 17px; }
            .live-pinned { align-items: flex-start; flex-direction: column; }
            .live-library .live-pinned-link { width: 100%; }
            .live-status-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
            .live-status-box { min-height: 220px; padding: 12px; }
            .live-upload form { grid-template-columns: 1fr; }
            .live-upload form .live-btn { grid-column: auto; width: 100%; }
            .live-section-heading { align-items: flex-start; flex-direction: column; gap: 5px; }
            .live-actions { display: grid; grid-template-columns: 1fr 1fr; }
            .live-actions .live-btn { width: 100%; min-height: 42px; }
            .live-actions form { grid-column: 1 / -1; }
            .live-actions form button { width: 100%; }
        }
        @media (max-width: 420px) {
            .live-status-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="live-head">
        <span class="live-eyebrow">SmartDesk Live · Privéarchief</span>
        <h2>{{ __("Privé livestreamarchief") }}</h2>
        <p>Monitor accountstatus en beheer je opgeslagen MP4-opnames. Automatisch opnemen vereist een afzonderlijke, actieve recorderworker.</p>
    </div>

    <div class="live-feature-grid">
        <section class="live-pinned" aria-label="Vast account">
            <div>
                <span class="live-pinned-label">Vast gevolgd account</span>
                <div class="live-pinned-name">@villanelle_l</div>
                <div class="live-pinned-note">Blijft zichtbaar in SmartDesk Live, ook wanneer offline.</div>
            </div>
            <a class="live-pinned-link" href="https://chaturbate.com/villanelle_l/" target="_blank" rel="noopener noreferrer">Open Chaturbate <span aria-hidden="true">&nbsp;↗</span></a>
        </section>

        <section class="live-automatic" aria-label="Status automatische opname">
            <span class="live-section-eyebrow">Opnamestatus</span>
            <h2>{{ __("Automatische opname: worker niet bevestigd") }}</h2>
            <p>Een accountkaart toont alleen de gecontroleerde streamstatus. Automatische opname wordt pas bevestigd wanneer een actieve recorderworker een MP4 opslaat.</p>
            <div class="live-automatic-facts">
                <span>{{ __("Status ververst elke 15 sec.") }}</span>
                <span>{{ __("Worker niet bevestigd") }}</span>
                <span>{{ __("Archief: bestaande MP4's") }}</span>
            </div>
        </section>
    </div>

    @if(!empty($archiveError))
        <p class="live-error" role="alert">{{ $archiveError }}</p>
    @endif

    @php
        $liveVisibleAccounts = array_values(array_diff($accounts, ['leo_kitty', 'villanelle_l']));
        $liveUploadAccounts = array_values(array_diff($accounts, ['leo_kitty']));
        $liveStatusInitialData = [
            'accounts' => array_values(array_unique(array_merge(
                ['villanelle_l'],
                array_diff($accounts, ['leo_kitty', 'villanelle_l'])
            ))),
            'statuses' => $statuses,
        ];
    @endphp

    <div class="live-react-root" id="live-status-react" data-status-url="{{ route('live.status') }}">
        <div class="live-status-grid">
            {{-- Pinned account card: keep villanelle_l visible even if the monitored list is changed later. --}}
            <div class="live-status-box" data-live-account="villanelle_l">
                <div class="live-status-head">
                    <span class="live-avatar" aria-hidden="true">VL</span>
                    <span class="live-pill unknown" data-live-state>ONBEKEND</span>
                </div>
                <strong>@villanelle_l</strong>
                <small class="live-status-message" data-live-message>Account toegevoegd aan SmartDesk Live.</small>
                <small class="live-last-check" data-live-checked>Nog geen actuele controle</small>
                <small class="live-last-saved" data-live-saved></small>
                <div class="live-status-footer">
                    <a href="https://chaturbate.com/villanelle_l/" target="_blank" rel="noopener noreferrer" class="live-muted">Bekijk bronpagina ↗</a>
                </div>
            </div>
            @foreach($liveVisibleAccounts as $account)
                <div class="live-status-box" data-live-account="{{ $account }}">
                    <div class="live-status-head">
                        <span class="live-avatar" aria-hidden="true">{{ strtoupper(substr(str_replace(['_', '-'], '', $account), 0, 2)) }}</span>
                        <span class="live-pill {{ $statuses[$account]['status'] ?? 'unknown' }}" data-live-state>
                            {{ strtoupper($statuses[$account]['status'] ?? 'unknown') }}
                        </span>
                    </div>
                    <strong>{{ '@' . $account }}</strong>
                    <small class="live-status-message" data-live-message>{{ $statuses[$account]['message'] ?? '' }}</small>
                    <small class="live-last-check" data-live-checked>@if(!empty($statuses[$account]['checked_at']))Laatst gecontroleerd: {{ $statuses[$account]['checked_at'] }}@else Nog geen actuele controle @endif</small>
                    <small class="live-last-saved" data-live-saved>@if(!empty($statuses[$account]['last_saved']))Laatst opgeslagen: {{ $statuses[$account]['last_saved'] }}@endif</small>
                    <div class="live-status-footer">
                        <a href="https://chaturbate.com/{{ $account }}/" target="_blank" rel="noopener noreferrer" class="live-muted">{{ __("Bekijk bronpagina ↗") }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script type="application/json" id="live-status-initial-data">@json($liveStatusInitialData)</script>

    <section class="live-capture" aria-labelledby="live-capture-title">
        <div class="live-capture-inner">
            <span class="live-section-eyebrow">Handmatige opname</span>
            <h2 id="live-capture-title">Jij bepaalt wanneer de opname stopt</h2>
            <p>Open de livestream in een Chrome-tab. Kies hieronder het account en klik op Start opname. Deel de Chrome-tab met tabgeluid. Klik zelf op Stoppen en opslaan wanneer je klaar bent. De tabdeling blijft actief, zodat je daarna direct een nieuw opnamefragment kunt starten.</p>
            <label for="live-capture-account">Account</label>
            <select id="live-capture-account">
                @foreach($liveUploadAccounts as $account)
                    <option value="{{ $account }}" @selected($account === 'knock1knock')>{{ '@' . $account }}</option>
                @endforeach
            </select>
            <div class="live-actions">
                <button id="live-capture-start" class="live-btn" type="button">Start opname</button>
                <button id="live-capture-stop" class="live-btn danger" type="button" disabled>Stoppen en opslaan</button>
            </div>
            <progress id="live-capture-progress" value="0" max="100" hidden aria-label="Opname-uploadvoortgang"></progress>
            <p id="live-capture-message" class="live-capture-message" role="status" aria-live="polite">Nog geen opname actief. Een opname wordt pas opgeslagen als je op Stoppen en opslaan drukt.</p>
        </div>
    </section>

    <section class="live-upload" aria-labelledby="live-upload-title">
        <h2 id="live-upload-title">{{ __("MP4 privé toevoegen") }}</h2>
        <p>Heb je zelf een opname gemaakt? Upload het MP4-bestand rechtstreeks naar jouw privéarchief. Maximaal 250 MB. Dit start geen nieuwe livestreamopname.</p>
        <form id="live-manual-upload">
            <label>Account
                <select id="live-upload-account" required>
                    @foreach($liveUploadAccounts as $account)
                        <option value="{{ $account }}" @selected($account === 'knock1knock')>{{ '@' . $account }}</option>
                    @endforeach
                </select>
            </label>
            <label>MP4-bestand
                <input id="live-upload-file" type="file" accept=".mp4,video/mp4" required>
            </label>
            <button id="live-upload-button" type="submit" class="live-btn">{{ __("Privé opslaan") }}</button>
        </form>
        <progress id="live-upload-progress" value="0" max="100" hidden aria-label="Uploadvoortgang"></progress>
        <p id="live-upload-message" class="live-upload-message" role="status" aria-live="polite"></p>
    </section>

    <div class="live-section-heading">
        <div>
            <span class="live-section-eyebrow">Privéarchief</span>
            <h2>Opgeslagen video's</h2>
        </div>
        <span class="live-archive-count">{{ count($recordings) }} {{ count($recordings) === 1 ? 'video' : 'video’s' }}</span>
    </div>
    @if(session('success'))
        <p class="live-success" role="status">{{ session('success') }}</p>
    @endif

    @forelse($recordings as $recording)
        @if($loop->first)<div class="live-items">@endif
        <article class="live-item">
            <video controls preload="none" playsinline webkit-playsinline controlslist="nodownload"
                src="{{ route('live.play', ['account' => $recording['account'], 'filename' => $recording['filename'], 'object_key' => rtrim(strtr(base64_encode($recording['key'] ?? ''), '+/', '-_'), '=')]) }}"
                aria-label="Privéopname van {{ $recording['account'] }}"></video>
            <div class="live-body">
                <h3>{{ $recording['filename'] }}</h3>
                <div class="live-muted">{{ '@' . $recording['account'] }} · 
                    {{ date('d-m-Y H:i', $recording['created_at']) }} ·
                    {{ number_format($recording['bytes'] / (1024 * 1024), 1, ',', '.') }} MB
                </div>
                <p class="live-video-error" data-video-error role="status">{{ __("De videospeler kon dit bestand niet laden. Probeer ‘Open video’ of ‘Download MP4’.") }}</p>
                <div class="live-actions">
                    <a class="live-btn" href="{{ route('live.play', ['account' => $recording['account'], 'filename' => $recording['filename'], 'object_key' => rtrim(strtr(base64_encode($recording['key'] ?? ''), '+/', '-_'), '=')]) }}" target="_blank" rel="noopener">Open video</a>
                    <a class="live-btn" href="{{ route('live.download', ['account' => $recording['account'], 'filename' => $recording['filename'], 'object_key' => rtrim(strtr(base64_encode($recording['key'] ?? ''), '+/', '-_'), '=')]) }}" download="{{ $recording['filename'] }}">Download MP4</a>
                    <form action="{{ route('live.destroy', ['account' => $recording['account'], 'filename' => $recording['filename'], 'object_key' => rtrim(strtr(base64_encode($recording['key'] ?? ''), '+/', '-_'), '=')]) }}" method="POST" onsubmit="return confirm('Deze privéopname definitief verwijderen?');">
                        @csrf
                        @method('DELETE')
                        <button class="live-btn danger" type="submit">{{ __("Verwijderen") }}</button>
                    </form>
                </div>
            </div>
        </article>
        @if($loop->last)</div>@endif
    @empty
        <div class="live-empty">{{ __("Nog geen voltooide MP4-opnames. Controleer de recorderstatus en of de livestream toegankelijk is.") }}</div>
    @endforelse
</div>
<link rel="stylesheet" href="/vendor/odometer/odometer-theme-minimal.css?v=20261007-2">
<script>window.odometerOptions = { auto: false };</script>
<script src="/vendor/odometer/odometer.min.js?v=20261007-2"></script>
@vite('resources/js/live-recording-cards-react.js')
<script>
    (() => {
        const base = @json(route('live.upload.begin'));
        const csrf = @json(csrf_token());
        const headers = { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' };
        const form = document.getElementById('live-manual-upload');
        const fileInput = document.getElementById('live-upload-file');
        const accountInput = document.getElementById('live-upload-account');
        const button = document.getElementById('live-upload-button');
        const progress = document.getElementById('live-upload-progress');
        const message = document.getElementById('live-upload-message');
        const captureProgress = document.getElementById('live-capture-progress');
        const captureMessage = document.getElementById('live-capture-message');

        async function checked(response) {
            if (response.ok) return response.json();
            let detail = '';
            try { detail = (await response.json()).message || ''; } catch (_) {}
            throw new Error(detail || 'Upload mislukt (HTTP ' + response.status + ')');
        }

        async function uploadPrivate(file, account, format, onProgress) {
            if (file.size < 1024 || file.size > 250 * 1024 * 1024) {
                throw new Error('Opname moet tussen 1 KB en 250 MB zijn.');
            }
            let uploadId = null;
            try {
                const begin = await checked(await fetch(base, {
                    method: 'POST', credentials: 'same-origin',
                    headers: { ...headers, 'Content-Type': 'application/json' },
                    body: JSON.stringify({ account, bytes: file.size, format }),
                }));
                uploadId = begin.id;
                const chunkSize = begin.chunk_bytes;
                for (let i = 0; i < begin.parts; i++) {
                    const chunk = file.slice(i * chunkSize, Math.min(file.size, (i + 1) * chunkSize));
                    await checked(await fetch(base + '/' + encodeURIComponent(uploadId) + '/parts/' + i, {
                        method: 'PUT', credentials: 'same-origin',
                        headers: { ...headers, 'Content-Type': 'application/octet-stream' },
                        body: chunk,
                    }));
                    onProgress(Math.round((i + 1) / begin.parts * 95), 'Uploaden');
                }
                onProgress(96, format === 'webm' ? 'Omzetten naar MP4 en privé opslaan' : 'Privé opslaan en controleren');
                await checked(await fetch(base + '/' + encodeURIComponent(uploadId) + '/complete', {
                    method: 'POST', credentials: 'same-origin', headers,
                }));
                onProgress(100, 'MP4 veilig opgeslagen');
            } catch (error) {
                if (uploadId) {
                    await fetch(base + '/' + encodeURIComponent(uploadId), {
                        method: 'DELETE', credentials: 'same-origin', headers,
                    }).catch(() => {});
                }
                throw error;
            }
        }

        form?.addEventListener('submit', async (event) => {
            event.preventDefault();
            const file = fileInput.files?.[0];
            if (!file || !/\.mp4$/i.test(file.name)) {
                message.textContent = 'Kies een MP4-bestand.';
                return;
            }
            button.disabled = true;
            progress.hidden = false;
            progress.value = 0;
            message.textContent = 'Privé-upload voorbereiden…';
            try {
                await uploadPrivate(file, accountInput.value, 'mp4', (percent, stage) => {
                    progress.value = percent;
                    message.textContent = stage + ': ' + percent + '%';
                });
                message.textContent = 'MP4 veilig opgeslagen. Archief wordt vernieuwd…';
                window.location.reload();
            } catch (error) {
                message.textContent = 'Upload niet opgeslagen: ' + (error?.message || 'onbekende fout');
            } finally {
                button.disabled = false;
            }
        });

        const captureStartButton = document.getElementById('live-capture-start');
        const captureStopButton = document.getElementById('live-capture-stop');
        const captureAccount = document.getElementById('live-capture-account');
        let captureStream = null;
        let captureRecorder = null;
        let captureChunks = [];
        let captureStopped = null;
        let captureSaving = false;
        let captureBytes = 0;
        const maxCaptureBytes = 230 * 1024 * 1024;

        function updateCaptureControls() {
            const recording = captureRecorder?.state === 'recording';
            const hasPendingRecording = Boolean(captureRecorder && captureChunks.length);
            captureStartButton.disabled = captureSaving || recording || hasPendingRecording;
            captureStopButton.disabled = captureSaving || !hasPendingRecording;
            captureAccount.disabled = captureSaving || Boolean(captureStream?.active);
        }

        async function finishCapture(sharingEnded = false, sizeLimitReached = false) {
            if (captureSaving || !captureRecorder || !captureChunks.length) {
                if (sharingEnded && !captureRecorder) {
                    captureStream?.getTracks().forEach(track => track.stop());
                    captureStream = null;
                    updateCaptureControls();
                }
                return;
            }

            captureSaving = true;
            updateCaptureControls();
            try {
                const recorder = captureRecorder;
                if (recorder.state !== 'inactive') recorder.stop();
                await captureStopped;
                const recordedMime = recorder.mimeType || 'video/webm';
                const format = recordedMime.startsWith('video/mp4') ? 'mp4' : 'webm';
                const blob = new Blob(captureChunks, { type: recordedMime });
                if (blob.size < 1024) throw new Error('De opname bevat te weinig gegevens om op te slaan.');
                if (blob.size > 250 * 1024 * 1024) {
                    throw new Error('Dit opnamefragment is groter dan 250 MB. Start een nieuw fragment en sla vaker op.');
                }

                captureProgress.hidden = false;
                captureProgress.value = 0;
                captureMessage.textContent = 'Opname gestopt. Fragment wordt als MP4 privé opgeslagen…';
                await uploadPrivate(blob, captureAccount.value, format, (percent, stage) => {
                    captureProgress.value = percent;
                    captureMessage.textContent = stage + ': ' + percent + '%';
                });

                captureRecorder = null;
                captureStopped = null;
                captureChunks = [];
                captureBytes = 0;
                captureProgress.value = 100;
                captureMessage.textContent = sizeLimitReached
                    ? 'Fragment opgeslagen. Start opnieuw om verder op te nemen in een nieuw fragment.'
                    : 'Opname opgeslagen in het privéarchief. Je kunt direct opnieuw starten.';
                if (sharingEnded) {
                    captureStream?.getTracks().forEach(track => track.stop());
                    captureStream = null;
                }
            } catch (error) {
                captureMessage.textContent = 'Opslaan niet gelukt: ' + (error?.message || 'onbekende fout') + ' Je opname blijft klaarstaan; druk opnieuw op Stoppen en opslaan om het nogmaals te proberen.';
            } finally {
                captureSaving = false;
                updateCaptureControls();
            }
        }

        captureStartButton?.addEventListener('click', async () => {
            if (!navigator.mediaDevices?.getDisplayMedia || typeof MediaRecorder === 'undefined') {
                captureMessage.textContent = 'Gebruik Chrome op een computer: deze browser ondersteunt geen tab-opname.';
                return;
            }
            captureStartButton.disabled = true;
            try {
                if (!captureStream || !captureStream.active) {
                    captureStream = await navigator.mediaDevices.getDisplayMedia({
                        video: { frameRate: 25 },
                        audio: { echoCancellation: false, noiseSuppression: false },
                        systemAudio: 'include',
                        preferCurrentTab: false,
                        selfBrowserSurface: 'exclude',
                    });
                    const videoTrack = captureStream.getVideoTracks()[0];
                    if (!videoTrack) throw new Error('Geen videotab geselecteerd.');
                    const surface = videoTrack.getSettings()?.displaySurface;
                    if (surface && surface !== 'browser') {
                        throw new Error('Kies de Chrome-tab met de livestream, niet je hele scherm of venster.');
                    }
                    if (!captureStream.getAudioTracks().length) {
                        throw new Error('Tabgeluid ontbreekt. Selecteer Chrome-tab en vink Tabgeluid delen aan.');
                    }
                    videoTrack.addEventListener('ended', () => {
                        if (captureRecorder?.state === 'recording') {
                            void finishCapture(true);
                        } else {
                            captureStream = null;
                            updateCaptureControls();
                        }
                    }, { once: true });
                }

                const mime = [
                    'video/webm;codecs=vp8,opus',
                    'video/webm;codecs=vp9,opus',
                    'video/webm',
                    'video/mp4;codecs=avc1.42E01E,mp4a.40.2',
                    'video/mp4',
                ].find(type => MediaRecorder.isTypeSupported(type));
                if (!mime) throw new Error('Deze browser kan geen opnamebestand maken. Gebruik Chrome.');

                captureChunks = [];
                captureBytes = 0;
                captureRecorder = new MediaRecorder(captureStream, {
                    mimeType: mime, videoBitsPerSecond: 2500000, audioBitsPerSecond: 128000,
                });
                captureStopped = new Promise((resolve, reject) => {
                    captureRecorder.addEventListener('dataavailable', event => {
                        if (event.data?.size) {
                            captureChunks.push(event.data);
                            captureBytes += event.data.size;
                            if (captureBytes >= maxCaptureBytes && captureRecorder?.state === 'recording') {
                                captureMessage.textContent = 'Dit fragment nadert de veilige bestandsgrootte en wordt automatisch opgeslagen. Daarna kun je direct opnieuw starten.';
                                void finishCapture(false, true);
                            }
                        }
                    });
                    captureRecorder.addEventListener('error', event => {
                        reject(event.error || new Error('Opname gestopt door browserfout.'));
                    }, { once: true });
                    captureRecorder.addEventListener('stop', resolve, { once: true });
                });
                captureRecorder.start(1000);
                captureProgress.hidden = true;
                captureProgress.value = 0;
                captureMessage.textContent = 'Opname loopt. Klik op Stoppen en opslaan wanneer je klaar bent. Daarna kun je opnieuw starten.';
                updateCaptureControls();
            } catch (error) {
                captureMessage.textContent = error?.name === 'NotAllowedError'
                    ? 'Geen tab gedeeld. Klik opnieuw en geef Chrome toestemming om de livestream-tab op te nemen.'
                    : 'Opname niet gestart: ' + (error?.message || 'onbekende fout');
                if (captureStream && !captureStream.active) {
                    captureStream.getTracks().forEach(track => track.stop());
                    captureStream = null;
                }
                captureStartButton.disabled = false;
                updateCaptureControls();
            }
        });

        captureStopButton?.addEventListener('click', () => {
            void finishCapture(false);
        });

        updateCaptureControls();
    })();
</script>
@endsection
