@extends('layouts.site-layout')

@section('title', 'Live Counts | Mashal Studio')
@section('meta_description', 'Open Mashal Studio live social counters voor TikTok en YouTube.')

@push('styles')
<style>
    .livehub-page {
        --hub-bg: #07080d;
        --hub-line: rgba(226,230,255,.1);
        --hub-text: #f5f5fb;
        --hub-muted: #a0a4b2;
        --hub-accent: #9b8cff;
        --hub-cyan: #73d7ff;
        position: relative;
        isolation: isolate;
        min-height: calc(100vh - 72px);
        overflow: hidden;
        padding: 34px 0 112px;
        color: var(--hub-text);
        background:
            radial-gradient(ellipse at 77% 2%, rgba(125,110,255,.16), transparent 38rem),
            radial-gradient(ellipse at 3% 35%, rgba(51,168,220,.06), transparent 34rem),
            linear-gradient(180deg, #090a11 0%, var(--hub-bg) 74%);
    }

    .livehub-page::before {
        position: absolute;
        z-index: -1;
        inset: 0;
        background-image:
            linear-gradient(rgba(210,215,255,.025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(210,215,255,.025) 1px, transparent 1px);
        background-size: 64px 64px;
        content: "";
        mask-image: linear-gradient(180deg, #000 0%, transparent 78%);
        pointer-events: none;
    }

    .livehub-shell {
        position: relative;
        width: min(calc(100% - 64px), 1320px);
        margin: 0 auto;
    }

    .livehub-hero {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(360px, .95fr);
        align-items: center;
        gap: clamp(32px, 6vw, 90px);
        min-height: 440px;
        margin: 0;
        padding: 36px 0 50px;
        border-bottom: 1px solid var(--hub-line);
    }

    .livehub-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 11px;
        border: 1px solid rgba(155,140,255,.24);
        border-radius: 999px;
        background: rgba(155,140,255,.055);
        color: #c4bcff;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .livehub-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #7ee8b3;
        box-shadow: 0 0 0 4px rgba(126,232,179,.12), 0 0 14px rgba(126,232,179,.55);
    }

    .livehub-title {
        margin: 27px 0 0;
        color: var(--hub-text);
        font-size: clamp(78px, 10.2vw, 142px);
        line-height: .76;
        font-weight: 790;
        letter-spacing: -.105em;
        text-wrap: balance;
    }

    .livehub-title span {
        display: inline-block;
        margin-top: 12px;
        color: transparent;
        background: linear-gradient(100deg, #a89cff 2%, #7a8cff 52%, #75d5ef 100%);
        background-clip: text;
        -webkit-background-clip: text;
    }

    .livehub-copy {
        max-width: 550px;
        margin: 27px 0 0;
        color: var(--hub-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    .livehub-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 22px;
        margin-top: 24px;
    }

    .livehub-hero-actions a {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        gap: 12px;
        color: #e7e6f4;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .livehub-hero-actions a:first-child {
        padding: 0 15px;
        border: 1px solid rgba(160,145,255,.45);
        border-radius: 8px;
        background: linear-gradient(110deg, rgba(132,115,255,.2), rgba(115,215,255,.08));
    }

    .livehub-hero-actions a span {
        color: var(--hub-cyan);
        font-size: 16px;
        transition: transform .18s ease;
    }

    .livehub-hero-actions a:hover span { transform: translate(2px,-2px); }

    .livehub-hero-actions a:focus-visible {
        outline: 2px solid var(--hub-cyan);
        outline-offset: 3px;
    }

    .livehub-hero-aside {
        position: relative;
        display: grid;
        min-height: 314px;
        grid-template-rows: auto minmax(0,1fr) auto;
        overflow: hidden;
        padding: 18px 20px 15px;
        border: 1px solid rgba(179,170,255,.2);
        border-radius: 15px;
        background:
            radial-gradient(ellipse at 52% 56%, rgba(102,88,227,.18), transparent 52%),
            linear-gradient(140deg, rgba(22,24,39,.95), rgba(10,12,19,.94));
        box-shadow: 0 25px 80px rgba(0,0,0,.24), inset 0 1px rgba(255,255,255,.035);
    }

    .livehub-console-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: #9fa4b5;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .14em;
    }

    .livehub-console-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #a8f0ca;
    }

    .livehub-console-status::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #7ee8b3;
        box-shadow: 0 0 12px rgba(126,232,179,.7);
        content: "";
    }

    .livehub-console-art {
        position: relative;
        display: grid;
        min-height: 220px;
        place-items: center;
        background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px);
        background-size: 100% 42px;
    }

    .livehub-console-art::before {
        position: absolute;
        top: 50%;
        right: 0;
        left: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(148,136,255,.35), transparent);
        content: "";
    }

    .livehub-console-art svg {
        position: relative;
        width: 100%;
        height: 100%;
        max-height: 185px;
        overflow: visible;
    }

    .livehub-console-art .signal-glow {
        fill: none;
        stroke: url(#livehub-signal-gradient);
        stroke-width: 2.5;
        stroke-linecap: round;
        stroke-linejoin: round;
        filter: drop-shadow(0 0 8px rgba(148,136,255,.7));
    }

    .livehub-console-art .signal-trace {
        fill: none;
        stroke: rgba(161,151,255,.24);
        stroke-width: 1;
        stroke-dasharray: 4 7;
    }

    .livehub-console-label {
        position: absolute;
        right: 8px;
        bottom: 8px;
        padding: 6px 8px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 5px;
        background: rgba(9,10,17,.75);
        color: #d4d0ff;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .14em;
    }

    .livehub-platforms {
        position: relative;
        display: flex;
        justify-content: space-between;
        padding-top: 13px;
        border-top: 1px solid rgba(255,255,255,.08);
        color: #8d92a3;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .16em;
    }

    .livehub-features {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        margin: 0 0 12px;
        border-top: 1px solid var(--hub-line);
        border-bottom: 1px solid var(--hub-line);
    }

    .livehub-feature {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 17px 24px;
        border-right: 1px solid var(--hub-line);
    }

    .livehub-feature:last-child { border-right: 0; }

    .livehub-feature-index {
        color: #c1b9ff;
        font-size: 22px;
        line-height: 1;
        font-weight: 850;
        letter-spacing: -.06em;
    }

    .livehub-feature strong {
        display: block;
        color: #ececf4;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .13em;
    }

    .livehub-feature-copy {
        display: block;
        min-width: 0;
    }

    .livehub-feature-copy > span {
        display: block;
        margin-top: 3px;
        color: #898e9c;
        font-size: 9px;
        line-height: 1.55;
    }

    .livehub-section-kicker {
        display: block;
        margin-bottom: 8px;
        color: var(--hub-accent);
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .livehub-section-head h2 {
        margin: 0;
        color: var(--hub-text);
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 760;
        letter-spacing: -.055em;
    }

    .livehub-section-head p {
        margin: 0;
        color: #8b8982;
        font-size: 10px;
        letter-spacing: .08em;
    }

    .livehub-section { margin-top: 76px; scroll-margin-top: 90px; }

    .livehub-section-head {
        display: grid;
        grid-template-columns: 48px minmax(0,1fr) auto;
        align-items: end;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--hub-line);
    }

    .livehub-section-index {
        padding-bottom: 3px;
        color: var(--hub-cyan);
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .08em;
    }

    .livehub-section-head h2 {
        margin: 0;
        color: var(--hub-text);
        font-size: clamp(25px, 3vw, 36px);
        font-weight: 760;
        letter-spacing: -.055em;
    }

    .livehub-section-head p {
        margin: 0;
        color: #858b9b;
        font-size: 10px;
        letter-spacing: .08em;
        text-align: right;
    }

    .livehub-section-head p::before { color: #d3d5e0; content: "↗ "; }

    .livehub-live-layout {
        display: grid;
        grid-template-columns: minmax(0,1.08fr) minmax(0,.92fr);
        gap: 13px;
    }

    .livehub-featured-tool {
        --tool-accent: #a89cff;
        position: relative;
        display: grid;
        min-height: 340px;
        grid-template-areas: "top top" "copy art" "bottom bottom";
        grid-template-columns: minmax(0,1.05fr) minmax(220px,.95fr);
        grid-template-rows: auto minmax(0,1fr) auto;
        align-items: center;
        gap: 20px;
        overflow: hidden;
        padding: 26px 30px;
        border: 1px solid rgba(168,156,255,.2);
        border-radius: 14px;
        background:
            radial-gradient(ellipse at 79% 49%, rgba(123,112,255,.16), transparent 260px),
            linear-gradient(115deg, #151622 0%, #11131d 58%, #0c1018 100%);
        color: inherit;
        text-decoration: none;
        transition: border-color .2s ease, background .2s ease, transform .2s ease;
    }

    .livehub-featured-tool::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 3px;
        background: var(--tool-accent);
        content: "";
    }

    .livehub-featured-tool:hover { transform: translateY(-2px); border-color: rgba(168,156,255,.55); background-color: #151724; }
    .livehub-featured-tool:focus-visible, .livehub-live-row:focus-visible, .livehub-utility-row:focus-visible, .livehub-insight:focus-visible { outline: 2px solid var(--tool-accent, var(--hub-accent)); outline-offset: 3px; }

    .livehub-featured-top, .livehub-featured-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .livehub-featured-top { grid-area: top; }
    .livehub-featured-bottom { grid-area: bottom; margin-top: 0; }

    .livehub-platform-mark {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #b9bbca;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .15em;
    }

    .livehub-platform-mark span {
        display: grid;
        width: 32px;
        height: 32px;
        place-items: center;
        border-radius: 8px;
        background: var(--tool-accent);
        color: #11121b;
        font-size: 14px;
    }

    .livehub-live-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--tool-accent);
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .livehub-live-label::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .livehub-featured-visual {
        position: relative;
        grid-area: art;
        display: grid;
        min-width: 0;
        min-height: 170px;
        place-items: center;
        border-left: 1px solid rgba(255,255,255,.08);
        color: var(--tool-accent);
    }

    .livehub-featured-visual svg {
        width: 100%;
        max-width: 390px;
        height: auto;
        overflow: visible;
    }

    .livehub-featured-visual .visual-grid { stroke: rgba(255,255,255,.07); stroke-width: 1; }
    .livehub-featured-visual .visual-wave { fill: none; stroke: url(#livehub-feature-gradient); stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; filter: drop-shadow(0 0 8px rgba(139,122,255,.5)); }
    .livehub-featured-visual .visual-area { fill: url(#livehub-feature-area); }

    .livehub-featured-copy {
        position: relative;
        z-index: 1;
        grid-area: copy;
        max-width: 540px;
        margin: 0;
    }

    .livehub-featured-copy small, .livehub-row-copy small, .livehub-utility-copy small, .livehub-insight small {
        display: block;
        margin-bottom: 8px;
        color: var(--tool-accent, var(--hub-accent));
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .15em;
        text-transform: uppercase;
    }

    .livehub-featured-copy h3 {
        margin: 0;
        color: var(--hub-text);
        font-size: clamp(30px, 4vw, 49px);
        font-weight: 780;
        letter-spacing: -.065em;
        line-height: .98;
    }

    .livehub-featured-copy p, .livehub-row-copy p, .livehub-utility-copy p, .livehub-insight p {
        margin: 11px 0 0;
        color: #9ca1b0;
        font-size: 10px;
        line-height: 1.7;
    }

    .livehub-featured-bottom .livehub-metrics { display: flex; flex-wrap: wrap; gap: 6px; }
    .livehub-metrics span {
        padding: 5px 7px;
        border: 1px solid rgba(255,255,255,.11);
        border-radius: 4px;
        color: #b8bbc9;
        font-size: 7px;
        font-weight: 750;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .livehub-arrow {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 8px;
        color: var(--tool-accent, var(--hub-accent));
        font-size: 17px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .livehub-featured-tool:hover .livehub-arrow, .livehub-live-row:hover .livehub-arrow, .livehub-utility-row:hover .livehub-arrow, .livehub-insight:hover .livehub-arrow { transform: translate(2px,-2px); border-color: currentColor; }

    .livehub-live-stack {
        display: grid;
        grid-template-rows: repeat(3,minmax(0,1fr));
        gap: 8px;
    }

    .livehub-live-row {
        --tool-accent: #a99eff;
        display: grid;
        grid-template-columns: 36px minmax(0,1fr) 30px;
        align-items: center;
        gap: 11px;
        min-height: 104px;
        padding: 15px;
        border: 1px solid var(--hub-line);
        border-radius: 9px;
        background: rgba(15,17,25,.72);
        color: inherit;
        text-decoration: none;
        transition: background .2s ease, color .2s ease;
    }

    .livehub-live-row--youtube { --tool-accent: #ff646e; }
    .livehub-live-row--tiktok { --tool-accent: #74d9ed; }
    .livehub-live-row:hover { background: rgba(255,255,255,.035); }
    .livehub-row-icon { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid rgba(255,255,255,.12); border-radius: 9px; color: var(--tool-accent); font-size: 17px; }
    .livehub-row-icon img { width: 23px; height: 23px; object-fit: contain; }
    .livehub-live-row--tiktok .livehub-row-icon img[src*="live-eye"] { filter: invert(1); }
    .livehub-row-copy { min-width: 0; }
    .livehub-row-copy small { margin-bottom: 5px; font-size: 7px; }
    .livehub-row-copy strong { display: block; color: #f0eff7; font-size: 14px; letter-spacing: -.025em; }
    .livehub-row-copy p { margin-top: 4px; font-size: 9px; }
    .livehub-live-row .livehub-arrow, .livehub-utility-row .livehub-arrow, .livehub-insight .livehub-arrow { width: 30px; height: 30px; font-size: 15px; }

    .livehub-utility-list { border-top: 1px solid var(--hub-line); }

    .livehub-utility-row {
        --tool-accent: #a99eff;
        display: grid;
        grid-template-columns: 34px 42px minmax(240px,1.15fr) minmax(220px,1fr) 34px;
        align-items: center;
        gap: 16px;
        min-height: 104px;
        padding: 16px 12px;
        border-bottom: 1px solid var(--hub-line);
        color: inherit;
        text-decoration: none;
        transition: background .18s ease, padding .18s ease;
    }

    .livehub-utility-row:hover { padding-right: 8px; padding-left: 16px; background: rgba(155,140,255,.055); }
    .livehub-utility-row--download { --tool-accent: #78d6ef; }
    .livehub-utility-row--creator { --tool-accent: #e28dda; }
    .livehub-utility-row--video { --tool-accent: #91a1ff; }
    .livehub-utility-row--audio { --tool-accent: #cabaff; }
    .livehub-utility-index { color: #737989; font-size: 10px; font-weight: 800; letter-spacing: .08em; }
    .livehub-utility-row .livehub-icon-wrap { width: 42px; height: 42px; border-color: rgba(255,255,255,.1); border-radius: 11px; color: var(--tool-accent); }
    .livehub-utility-row .livehub-icon-wrap > span { color: var(--tool-accent); font-size: 21px; }
    .livehub-utility-copy { min-width: 0; }
    .livehub-utility-copy small { margin-bottom: 4px; font-size: 7px; }
    .livehub-utility-copy h3 { margin: 0; color: #f0ede6; font-size: 16px; letter-spacing: -.03em; }
    .livehub-utility-copy p { margin-top: 4px; font-size: 9px; }
    .livehub-utility-row .livehub-metrics { display: flex; flex-wrap: wrap; gap: 5px; }
    .livehub-utility-row .livehub-metrics span { padding: 5px 6px; font-size: 7px; }

    .livehub-insights { display: grid; grid-template-columns: minmax(0,1.2fr) minmax(300px,.8fr); gap: 14px; }

    .livehub-insight {
        --tool-accent: #a99eff;
        position: relative;
        display: flex;
        min-height: 300px;
        flex-direction: column;
        overflow: hidden;
        padding: 25px;
        border: 1px solid var(--hub-line);
        border-radius: 12px;
        background:
            radial-gradient(ellipse at 100% 100%, rgba(124,111,255,.1), transparent 55%),
            #11131b;
        color: inherit;
        text-decoration: none;
        transition: border-color .2s ease, background .2s ease, transform .2s ease;
    }

    .livehub-insight > *:not(.livehub-insight-visual):not(.livehub-clock-visual) { position: relative; z-index: 1; }
    .livehub-insight:hover { transform: translateY(-2px); border-color: rgba(155,140,255,.48); background-color: #151725; }
    .livehub-insight--schedule { --tool-accent: #73d7ff; background: linear-gradient(145deg, rgba(47,73,102,.2), transparent 70%), #10151b; }
    .livehub-insight-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .livehub-insight .livehub-icon-wrap { width: 42px; height: 42px; border-color: rgba(255,255,255,.1); color: var(--tool-accent); }
    .livehub-insight .livehub-icon-wrap > span { color: var(--tool-accent); font-size: 22px; }
    .livehub-insight small { margin: 22px 0 7px; }
    .livehub-insight h3 { max-width: 420px; margin: 0; color: #f3f2fa; font-size: clamp(24px,3vw,38px); letter-spacing: -.055em; line-height: 1.02; }
    .livehub-insight p { max-width: 450px; }
    .livehub-insight .livehub-insight-bottom { display: flex; align-items: end; justify-content: space-between; gap: 14px; margin-top: auto; padding-top: 20px; }
    .livehub-insight .livehub-metrics { display: flex; flex-wrap: wrap; gap: 5px; }
    .livehub-insight .livehub-metrics span { font-size: 7px; }

    .livehub-insight-visual {
        position: absolute;
        z-index: 0;
        top: 105px;
        right: 0;
        width: 52%;
        height: 118px;
        opacity: .63;
        pointer-events: none;
    }

    .livehub-insight-visual svg { width: 100%; height: 100%; }
    .livehub-insight-visual path { fill: none; stroke: var(--tool-accent); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    .livehub-clock-visual {
        position: absolute;
        z-index: 0;
        top: 92px;
        right: 26px;
        display: grid;
        width: 132px;
        height: 132px;
        align-content: center;
        justify-items: center;
        border: 1px solid rgba(115,215,255,.2);
        border-radius: 50%;
        color: rgba(115,215,255,.18);
        font-size: 48px;
        font-weight: 850;
        letter-spacing: -.08em;
        pointer-events: none;
    }

    .livehub-clock-visual::before,
    .livehub-clock-visual::after {
        position: absolute;
        inset: 12px;
        border: 1px dashed rgba(115,215,255,.18);
        border-radius: 50%;
        content: "";
    }

    .livehub-clock-visual::after {
        inset: 50% auto auto 50%;
        width: 1px;
        height: 32px;
        border: 0;
        border-radius: 0;
        background: rgba(115,215,255,.36);
        transform: rotate(38deg);
        transform-origin: top;
    }

    .livehub-clock-visual span {
        color: rgba(115,215,255,.45);
        font-size: 6px;
        letter-spacing: .16em;
    }

    @media (max-width: 1020px) {
        .livehub-shell { width: min(calc(100% - 44px), 900px); }
        .livehub-hero { grid-template-columns: minmax(0,1fr) minmax(280px,.8fr); gap: 32px; }
        .livehub-title { font-size: clamp(72px,10vw,112px); }
        .livehub-live-layout { grid-template-columns: 1fr; }
        .livehub-live-stack { grid-template-columns: repeat(3,minmax(0,1fr)); grid-template-rows: auto; }
        .livehub-live-row { grid-template-columns: 34px minmax(0,1fr); align-content: start; gap: 10px; padding: 14px; }
        .livehub-live-row .livehub-arrow { display: none; }
        .livehub-utility-row { grid-template-columns: 28px 38px minmax(0,1.1fr) minmax(170px,.9fr) 30px; gap: 12px; }
        .livehub-utility-row .livehub-metrics { grid-column: 4; }
        .livehub-utility-row .livehub-arrow { grid-column: 5; grid-row: 1; }
        .livehub-insights { grid-template-columns: minmax(0,1fr) minmax(280px,.8fr); }
    }

    @media (max-width: 760px) {
        .livehub-page {
            padding-top: 22px;
        }

        .livehub-shell {
            width: min(calc(100% - 36px), 620px);
        }

        .livehub-hero {
            grid-template-columns: 1fr;
            gap: 28px;
            min-height: 0;
            padding: 30px 0 34px;
        }

        .livehub-hero-aside {
            min-height: 265px;
        }

        .livehub-console-art { min-height: 185px; }

        .livehub-features {
            grid-template-columns: 1fr;
            margin-bottom: 0;
        }

        .livehub-feature {
            padding: 14px 5px;
            border-right: 0;
            border-bottom: 1px solid var(--hub-line);
        }

        .livehub-feature:last-child { border-bottom: 0; }

        .livehub-section { margin-top: 68px; }
        .livehub-section-head { grid-template-columns: 34px minmax(0,1fr); align-items: start; gap: 8px 12px; }
        .livehub-section-head p { grid-column: 2; text-align: left; }
        .livehub-featured-tool { grid-template-areas: "top" "copy" "art" "bottom"; grid-template-columns: 1fr; gap: 16px; padding: 22px; }
        .livehub-featured-visual { min-height: 135px; border-top: 1px solid rgba(255,255,255,.08); border-left: 0; }
        .livehub-featured-visual svg { max-width: 100%; max-height: 140px; }
        .livehub-featured-copy { max-width: 100%; }

        .livehub-live-stack, .livehub-insights { grid-template-columns: 1fr; }
        .livehub-live-row { grid-template-columns: 36px minmax(0,1fr) 30px; border-right: 0; border-bottom: 1px solid var(--hub-line); }
        .livehub-live-row:last-child { border-bottom: 0; }
        .livehub-live-row .livehub-arrow { display: grid; }
        .livehub-utility-row { grid-template-columns: 24px 38px minmax(0,1fr) 30px; gap: 10px; min-height: 0; padding: 16px 3px; }
        .livehub-utility-row .livehub-metrics { grid-column: 3; }
        .livehub-utility-row .livehub-arrow { grid-column: 4; grid-row: 1 / span 3; }
        .livehub-insight { min-height: 270px; }
        .livehub-insight-visual { top: 98px; width: 46%; }
    }

    @media (max-width: 520px) {
        .livehub-shell { width: min(calc(100% - 28px), 440px); }
        .livehub-title { font-size: clamp(66px,17vw,88px); }
        .livehub-copy { font-size: 13px; }
        .livehub-hero-aside { min-height: 225px; padding: 14px; }
        .livehub-console-art { min-height: 150px; }
        .livehub-section { margin-top: 58px; }
        .livehub-section-head { grid-template-columns: 28px minmax(0,1fr); gap: 8px; }
        .livehub-section-head h2 { font-size: 29px; }
        .livehub-section-head p { font-size: 8px; }
        .livehub-featured-tool { min-height: 0; padding: 18px; }
        .livehub-featured-copy h3 { max-width: 100%; font-size: 35px; }
        .livehub-featured-copy p { font-size: 10px; }
        .livehub-featured-bottom { align-items: flex-start; }
        .livehub-featured-bottom .livehub-metrics { gap: 4px; }
        .livehub-featured-bottom .livehub-metrics span { font-size: 6px; }
        .livehub-live-row { grid-template-columns: 34px minmax(0,1fr) 28px; padding: 14px 4px; }
        .livehub-row-copy p { max-width: 290px; }
        .livehub-utility-row { grid-template-columns: 20px 34px minmax(0,1fr) 28px; gap: 8px; padding-right: 1px; padding-left: 1px; }
        .livehub-utility-row .livehub-icon-wrap { width: 34px; height: 34px; }
        .livehub-utility-copy h3 { font-size: 14px; }
        .livehub-utility-copy p { font-size: 8px; }
        .livehub-utility-row .livehub-metrics { gap: 4px; }
        .livehub-utility-row .livehub-metrics span { font-size: 6px; }
        .livehub-insight { padding: 20px; }
        .livehub-insight-visual { right: -14px; width: 50%; opacity: .38; }
        .livehub-clock-visual { right: 18px; width: 112px; height: 112px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .livehub-featured-tool, .livehub-live-row, .livehub-utility-row, .livehub-insight, .livehub-arrow, .livehub-hero-actions a span { transition: none; }
    }
</style>
@endpush

@section('content')
<section class="livehub-page">
    <div class="livehub-shell">
        <header class="livehub-hero">
            <div class="livehub-hero-copy">
                <div class="livehub-eyebrow">
                    <span class="livehub-dot"></span>
                    <span>Mashal Studio</span>
                    <span aria-hidden="true">/</span>
                    <span>Creator signals</span>
                </div>

                <h1 class="livehub-title">{{ __('Live') }}<br><span>{{ __('Counts.') }}</span></h1>

                <p class="livehub-copy">
                    {{ __('Volg publieke TikTok- en YouTube-cijfers automatisch en analyseer je video’s of beste uploadtijden met Mashal Studio.') }}
                </p>

                <nav class="livehub-hero-actions" aria-label="{{ __('Live Counts-secties') }}">
                    <a href="#live-tools">{{ __('Bekijk live tools') }} <span aria-hidden="true">↓</span></a>
                    <a href="#creator-tools">{{ __('Creator tools') }} <span aria-hidden="true">↗</span></a>
                </nav>
            </div>

            <div class="livehub-hero-aside" aria-hidden="true">
                <div class="livehub-console-top">
                    <span>MS / SIGNAL DESK</span>
                    <span class="livehub-console-status">10 TOOLS</span>
                </div>
                <div class="livehub-console-art">
                    <svg viewBox="0 0 540 190" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="livehub-signal-gradient" x1="0" x2="1">
                                <stop offset="0" stop-color="#73d7ff"/>
                                <stop offset=".52" stop-color="#9b8cff"/>
                                <stop offset="1" stop-color="#df8cff"/>
                            </linearGradient>
                        </defs>
                        <path class="signal-trace" d="M0 94H540M0 48H540M0 142H540"/>
                        <path class="signal-glow" d="M0 97h64l18-2 12-10 10 20 18-56 17 89 19-44 12 4h39l20-2 12-11 13 24 12-42 17 60 17-28 15-2h49l16-1 14-13 12 21 15-39 16 62 14-28 13-2h43"/>
                        <circle cx="426" cy="107" r="4" fill="#d2c8ff"/>
                    </svg>
                    <span class="livehub-console-label">PUBLIC SIGNAL / 01</span>
                </div>
                <div class="livehub-platforms"><span>01 / TIKTOK</span><span>02 / YOUTUBE</span></div>
            </div>
        </header>

        <div class="livehub-features">
            <div class="livehub-feature">
                <span class="livehub-feature-index">10</span>
                <div class="livehub-feature-copy">
                    <strong>{{ __('10 TOOLS') }}</strong>
                    <span>{{ __('Eén plek voor je social workflow.') }}</span>
                </div>
            </div>
            <div class="livehub-feature">
                <span class="livehub-feature-index">02</span>
                <div class="livehub-feature-copy">
                    <strong>{{ __('2 PLATFORMS') }}</strong>
                    <span>{{ __('TikTok en YouTube naast elkaar.') }}</span>
                </div>
            </div>
            <div class="livehub-feature">
                <span class="livehub-feature-index">03</span>
                <div class="livehub-feature-copy">
                    <strong>{{ __('3 WORKFLOWS') }}</strong>
                    <span>{{ __('Volgen, maken en verbeteren.') }}</span>
                </div>
            </div>
        </div>

        <section class="livehub-section" id="live-tools" aria-labelledby="livehub-audience-title">
            <header class="livehub-section-head">
                <span class="livehub-section-index">01</span>
                <div>
                    <span class="livehub-section-kicker">Public metrics / TikTok + YouTube</span>
                    <h2 id="livehub-audience-title">Volg elk signaal.</h2>
                </div>
                <p>04 LIVE COUNTERS</p>
            </header>

            <div class="livehub-live-layout">
                <a class="livehub-featured-tool" href="{{ route('youtube-subscribers.index') }}">
                    <div class="livehub-featured-top">
                        <div class="livehub-platform-mark"><span aria-hidden="true">▶</span> YOUTUBE / LIVE</div>
                        <span class="livehub-live-label">Live counter</span>
                    </div>
                    <div class="livehub-featured-copy">
                        <small>01 / PUBLIC CHANNEL</small>
                        <h3>YouTube Live<br>Subscribers</h3>
                        <p>{{ __('Zoek een YouTube-kanaal en volg abonnees, weergaven en video\'s met een automatisch vernieuwende teller.') }}</p>
                    </div>
                    <div class="livehub-featured-visual" aria-hidden="true">
                        <svg viewBox="0 0 420 180" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="livehub-feature-gradient" x1="0" x2="1">
                                    <stop offset="0" stop-color="#73d7ff"/>
                                    <stop offset=".55" stop-color="#9b8cff"/>
                                    <stop offset="1" stop-color="#ff6878"/>
                                </linearGradient>
                                <linearGradient id="livehub-feature-area" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0" stop-color="#9b8cff" stop-opacity=".24"/>
                                    <stop offset="1" stop-color="#9b8cff" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <path class="visual-grid" d="M0 30H420M0 75H420M0 120H420M70 0V180M140 0V180M210 0V180M280 0V180M350 0V180"/>
                            <path class="visual-area" d="M0 128L38 122L70 128L103 85L133 108L166 47L194 78L229 91L260 39L291 70L323 55L352 88L386 46L420 58V180H0Z"/>
                            <path class="visual-wave" d="M0 128L38 122L70 128L103 85L133 108L166 47L194 78L229 91L260 39L291 70L323 55L352 88L386 46L420 58"/>
                            <circle cx="386" cy="46" r="4" fill="#e1d9ff"/>
                        </svg>
                    </div>
                    <div class="livehub-featured-bottom">
                        <div class="livehub-metrics">
                            <span>{{ __('Subscribers') }}</span>
                            <span>{{ __('Views') }}</span>
                            <span>{{ __('Videos') }}</span>
                            <span>{{ __('Goal') }}</span>
                        </div>
                        <span class="livehub-arrow" aria-hidden="true">↗</span>
                    </div>
                </a>

                <div class="livehub-live-stack">
                    <a class="livehub-live-row livehub-live-row--youtube" href="{{ route('youtube-views.index') }}">
                        <span class="livehub-row-icon" aria-hidden="true">▶</span>
                        <span class="livehub-row-copy">
                            <small>YouTube · Live video</small>
                            <strong>{{ __('YouTube Live Views') }}</strong>
                            <p>{{ __('Volg views, likes, dislikes en comments live.') }}</p>
                        </span>
                        <span class="livehub-arrow" aria-hidden="true">↗</span>
                    </a>

                    <a class="livehub-live-row livehub-live-row--tiktok" href="{{ route('tiktok-follower-counter.index') }}">
                        <span class="livehub-row-icon"><img src="/icons/follower-followers.svg?v=1" alt=""></span>
                        <span class="livehub-row-copy">
                            <small>TikTok · Account</small>
                            <strong>{{ __('TikTok Live Followers') }}</strong>
                            <p>{{ __('Volg followers, likes, following en video’s.') }}</p>
                        </span>
                        <span class="livehub-arrow" aria-hidden="true">↗</span>
                    </a>

                    <a class="livehub-live-row livehub-live-row--tiktok" href="{{ route('tiktok-counter.index') }}">
                        <span class="livehub-row-icon"><img src="/icons/live-eye.svg?v=20261007-5" alt=""></span>
                        <span class="livehub-row-copy">
                            <small>TikTok · Video</small>
                            <strong>{{ __('TikTok Video Live Views') }}</strong>
                            <p>{{ __('Volg views, likes, comments en shares.') }}</p>
                        </span>
                        <span class="livehub-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="livehub-section" id="creator-tools" aria-labelledby="livehub-create-title">
            <header class="livehub-section-head">
                <span class="livehub-section-index">02</span>
                <div>
                    <span class="livehub-section-kicker">Creator workflow</span>
                    <h2 id="livehub-create-title">Maak iets dat opvalt.</h2>
                </div>
                <p>04 CREATOR TOOLS</p>
            </header>

            <div class="livehub-utility-list">
                <a class="livehub-utility-row livehub-utility-row--audio" href="{{ route('vocal-remover.index') }}">
                    <span class="livehub-utility-index">01</span>
                    <span class="livehub-icon-wrap"><span aria-hidden="true">♫</span></span>
                    <span class="livehub-utility-copy">
                        <small>Audio tool</small>
                        <h3>Vocal Remover</h3>
                        <p>{{ __('Haal zang uit muziek of isoleer vocals voor je eigen covers en remixes.') }}</p>
                    </span>
                    <span class="livehub-metrics"><span>Instrumental</span><span>Acapella</span><span>Audio Splitter</span></span>
                    <span class="livehub-arrow" aria-hidden="true">↗</span>
                </a>

                <a class="livehub-utility-row livehub-utility-row--download" href="{{ route('tiktok-downloader.index') }}">
                    <span class="livehub-utility-index">02</span>
                    <span class="livehub-icon-wrap"><span aria-hidden="true">↓</span></span>
                    <span class="livehub-utility-copy">
                        <small>Download tool</small>
                        <h3>TikTok Downloader</h3>
                        <p>{{ __('Download openbare video’s, audio of fotoposts wanneer beschikbaar.') }}</p>
                    </span>
                    <span class="livehub-metrics"><span>MP4</span><span>HD</span><span>MP3</span><span>Photos</span></span>
                    <span class="livehub-arrow" aria-hidden="true">↗</span>
                </a>

                <a class="livehub-utility-row livehub-utility-row--creator" href="{{ route('tiktok-studio.index') }}">
                    <span class="livehub-utility-index">03</span>
                    <span class="livehub-icon-wrap"><span aria-hidden="true">♫</span></span>
                    <span class="livehub-utility-copy">
                        <small>Creator tool</small>
                        <h3>TikTok Upload Studio</h3>
                        <p>{{ __('Werk je videoconcept uit met eigen muziek, TikTok-geluiden en hashtags.') }}</p>
                    </span>
                    <span class="livehub-metrics"><span>Video</span><span>Audio</span><span>Hashtags</span><span>TikTok inbox</span></span>
                    <span class="livehub-arrow" aria-hidden="true">↗</span>
                </a>

                <a class="livehub-utility-row livehub-utility-row--video" href="{{ route('video-optimizer.index') }}">
                    <span class="livehub-utility-index">04</span>
                    <span class="livehub-icon-wrap"><span aria-hidden="true">⚡</span></span>
                    <span class="livehub-utility-copy">
                        <small>Video tool</small>
                        <h3>{{ __('TikTok Video Optimizer') }}</h3>
                        <p>{{ __('Optimaliseer MP4/MOV met originele frames of exporteer compatibele H.264-video.') }}</p>
                    </span>
                    <span class="livehub-metrics"><span>MP4 / MOV</span><span>H.264 / HEVC</span><span>FFmpeg</span></span>
                    <span class="livehub-arrow" aria-hidden="true">↗</span>
                </a>
            </div>
        </section>

        <section class="livehub-section" aria-labelledby="livehub-insights-title">
            <header class="livehub-section-head">
                <span class="livehub-section-index">03</span>
                <div>
                    <span class="livehub-section-kicker">Insights / timing</span>
                    <h2 id="livehub-insights-title">Vind je volgende groeikans.</h2>
                </div>
                <p>02 ANALYTICS TOOLS</p>
            </header>

            <div class="livehub-insights">
                <a class="livehub-insight" href="{{ route('tiktok-analytics.video') }}">
                    <div class="livehub-insight-top">
                        <span class="livehub-icon-wrap"><span aria-hidden="true">▤</span></span>
                        <span class="livehub-live-label">Video analytics</span>
                    </div>
                    <div class="livehub-insight-visual" aria-hidden="true">
                        <svg viewBox="0 0 280 120" preserveAspectRatio="none">
                            <path d="M0 100H28L40 82L51 105L70 43L84 91L103 73L120 81L139 26L153 74L174 61L192 87L209 39L225 73L244 53L260 65L280 31"/>
                        </svg>
                    </div>
                    <small>01 / Performance</small>
                    <h3>{{ __('TikTok Video Analyzer') }}</h3>
                    <p>{{ __('Bekijk openbare views, likes, reacties en metadata zoals resolutie en FPS.') }}</p>
                    <div class="livehub-insight-bottom">
                        <div class="livehub-metrics"><span>Views</span><span>Engagement</span><span>Resolution</span><span>FPS</span></div>
                        <span class="livehub-arrow" aria-hidden="true">↗</span>
                    </div>
                </a>

                <a class="livehub-insight livehub-insight--schedule" href="{{ route('tiktok-analytics.times') }}">
                    <div class="livehub-insight-top">
                        <span class="livehub-icon-wrap"><span aria-hidden="true">◷</span></span>
                        <span class="livehub-live-label">Publishing strategy</span>
                    </div>
                    <div class="livehub-clock-visual" aria-hidden="true">24<span>HOUR CYCLE</span></div>
                    <small>02 / Timing</small>
                    <h3>{{ __('Best Upload Times') }}</h3>
                    <p>{{ __('Ontdek wanneer jouw openbare TikTok-video’s de meeste weergaven haalden.') }}</p>
                    <div class="livehub-insight-bottom">
                        <div class="livehub-metrics"><span>TikTok Username</span><span>Best Hours</span><span>7-Day Heatmap</span></div>
                        <span class="livehub-arrow" aria-hidden="true">↗</span>
                    </div>
                </a>
            </div>
        </section>
    </div>
</section>
@endsection
