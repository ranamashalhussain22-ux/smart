@extends('layouts.site-layout')

@section('title', 'Live Counts | Mashal Studio')
@section('meta_description', 'Open Mashal Studio live social counters voor TikTok en YouTube.')

@push('styles')
<style>
    .livehub-page {
        --hub-bg: #090a0a;
        --hub-panel: #111313;
        --hub-line: rgba(255,255,255,.09);
        --hub-text: #f4f0e9;
        --hub-muted: #9b9891;
        --hub-bronze: #d3b18a;
        position: relative;
        isolation: isolate;
        min-height: calc(100vh - 72px);
        overflow: hidden;
        padding: clamp(44px, 7vw, 88px) 0 104px;
        color: var(--hub-text);
        background:
            radial-gradient(ellipse at 82% 4%, rgba(211,177,138,.09), transparent 34rem),
            linear-gradient(180deg, #0b0c0c 0%, var(--hub-bg) 100%);
    }

    .livehub-shell {
        width: min(calc(100% - 48px), 1260px);
        margin: 0 auto;
    }

    .livehub-hero {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(240px, .8fr);
        align-items: center;
        gap: clamp(32px, 6vw, 84px);
        margin: 0 0 54px;
    }

    .livehub-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--hub-bronze);
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .livehub-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #75d7a2;
        box-shadow: 0 0 0 4px rgba(117,215,162,.1);
    }

    .livehub-title {
        margin: 22px 0 0;
        color: var(--hub-text);
        font-size: clamp(58px, 9vw, 108px);
        line-height: .88;
        font-weight: 780;
        letter-spacing: -.085em;
    }

    .livehub-title span {
        color: var(--hub-bronze);
    }

    .livehub-copy {
        max-width: 630px;
        margin: 24px 0 0;
        color: var(--hub-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .livehub-hero-aside {
        position: relative;
        display: grid;
        min-height: 270px;
        place-items: center;
        border-left: 1px solid var(--hub-line);
        background: linear-gradient(135deg, transparent 47%, rgba(255,255,255,.018) 47.2%, transparent 47.5%);
    }

    .livehub-hero-aside::before,
    .livehub-hero-aside::after {
        position: absolute;
        width: 210px;
        height: 210px;
        border: 1px solid rgba(211,177,138,.16);
        border-radius: 50%;
        content: "";
    }

    .livehub-hero-aside::after {
        width: 154px;
        height: 154px;
        border-style: dashed;
        border-color: rgba(211,177,138,.24);
        transform: rotate(-24deg);
    }

    .livehub-orbit-label {
        position: relative;
        z-index: 1;
        display: grid;
        width: 96px;
        height: 96px;
        place-items: center;
        border: 1px solid rgba(211,177,138,.38);
        border-radius: 50%;
        background: #111313;
        color: var(--hub-bronze);
        font-size: 17px;
        font-weight: 850;
        letter-spacing: .12em;
    }

    .livehub-platforms {
        position: absolute;
        right: 12%;
        bottom: 20px;
        left: 12%;
        display: flex;
        justify-content: space-between;
        color: #88877f;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .16em;
    }

    .livehub-features {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        margin: 0 0 68px;
        border-top: 1px solid var(--hub-line);
        border-bottom: 1px solid var(--hub-line);
    }

    .livehub-feature {
        display: grid;
        grid-template-columns: 30px 1fr;
        column-gap: 13px;
        padding: 20px 24px;
        border-right: 1px solid var(--hub-line);
    }

    .livehub-feature:last-child { border-right: 0; }

    .livehub-feature-index {
        grid-row: 1 / span 2;
        padding-top: 1px;
        color: var(--hub-bronze);
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .08em;
    }

    .livehub-feature strong {
        display: block;
        color: #ece8df;
        font-size: 12px;
        font-weight: 800;
    }

    .livehub-feature > span:not(.livehub-feature-index) {
        display: block;
        margin-top: 4px;
        color: #8d8a83;
        font-size: 10px;
        line-height: 1.55;
    }

    .livehub-section-kicker {
        display: block;
        margin-bottom: 8px;
        color: var(--hub-bronze);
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

    .livehub-section { margin-top: 74px; }

    .livehub-section-head {
        display: grid;
        grid-template-columns: 42px minmax(0,1fr) auto;
        align-items: end;
        gap: 14px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--hub-line);
    }

    .livehub-section-index {
        padding-bottom: 3px;
        color: var(--hub-bronze);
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
        color: #8b8982;
        font-size: 10px;
        letter-spacing: .08em;
    }

    .livehub-live-layout {
        display: grid;
        grid-template-columns: minmax(0,1.08fr) minmax(0,.92fr);
        gap: 13px;
    }

    .livehub-featured-tool {
        --tool-accent: #ff686d;
        position: relative;
        display: flex;
        min-height: 424px;
        flex-direction: column;
        overflow: hidden;
        padding: 27px;
        border: 1px solid var(--hub-line);
        border-radius: 18px;
        background:
            radial-gradient(circle at 83% 30%, rgba(255,104,109,.11), transparent 180px),
            linear-gradient(145deg, #171817, #101212 72%);
        color: inherit;
        text-decoration: none;
        transition: border-color .2s ease, transform .2s ease;
    }

    .livehub-featured-tool::before {
        position: absolute;
        inset: 18px auto 18px 0;
        width: 2px;
        background: var(--tool-accent);
        content: "";
    }

    .livehub-featured-tool:hover { transform: translateY(-3px); border-color: rgba(255,104,109,.4); }
    .livehub-featured-tool:focus-visible, .livehub-live-row:focus-visible, .livehub-utility-row:focus-visible, .livehub-insight:focus-visible { outline: 2px solid var(--tool-accent, var(--hub-bronze)); outline-offset: 3px; }

    .livehub-featured-top, .livehub-featured-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .livehub-platform-mark {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #b8b4ac;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .15em;
    }

    .livehub-platform-mark span {
        display: grid;
        width: 32px;
        height: 32px;
        place-items: center;
        border-radius: 9px;
        background: var(--tool-accent);
        color: #17120f;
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
        position: absolute;
        top: 70px;
        right: 28px;
        display: grid;
        width: min(42%, 190px);
        aspect-ratio: 1;
        place-items: center;
        border: 1px solid rgba(255,104,109,.3);
        border-radius: 50%;
        color: var(--tool-accent);
    }

    .livehub-featured-visual::before, .livehub-featured-visual::after {
        position: absolute;
        border: 1px solid rgba(255,104,109,.16);
        border-radius: 50%;
        content: "";
    }

    .livehub-featured-visual::before { inset: 12%; }
    .livehub-featured-visual::after { inset: 25%; border-style: dashed; }
    .livehub-featured-visual span { z-index: 1; font-size: clamp(32px, 5vw, 54px); }

    .livehub-featured-copy {
        position: relative;
        z-index: 1;
        max-width: 72%;
        margin-top: auto;
    }

    .livehub-featured-copy small, .livehub-row-copy small, .livehub-utility-copy small, .livehub-insight small {
        display: block;
        margin-bottom: 8px;
        color: var(--tool-accent, var(--hub-bronze));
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
        color: #9c9991;
        font-size: 10px;
        line-height: 1.7;
    }

    .livehub-featured-bottom { margin-top: 24px; }
    .livehub-featured-bottom .livehub-metrics { display: flex; flex-wrap: wrap; gap: 6px; }
    .livehub-metrics span {
        padding: 5px 7px;
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 5px;
        color: #b1aea6;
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
        border-radius: 50%;
        color: var(--tool-accent, var(--hub-bronze));
        font-size: 17px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .livehub-featured-tool:hover .livehub-arrow, .livehub-live-row:hover .livehub-arrow, .livehub-utility-row:hover .livehub-arrow, .livehub-insight:hover .livehub-arrow { transform: translate(2px,-2px); border-color: currentColor; }

    .livehub-live-stack { display: grid; grid-template-rows: repeat(3,minmax(0,1fr)); gap: 10px; }

    .livehub-live-row {
        --tool-accent: #8fd7c5;
        display: grid;
        grid-template-columns: 42px minmax(0,1fr) 34px;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid var(--hub-line);
        border-radius: 13px;
        background: #111313;
        color: inherit;
        text-decoration: none;
        transition: border-color .2s ease, background .2s ease, transform .2s ease;
    }

    .livehub-live-row--youtube { --tool-accent: #ff686d; }
    .livehub-live-row--tiktok { --tool-accent: #8fd7c5; }
    .livehub-live-row:hover { transform: translateX(3px); border-color: rgba(255,255,255,.2); background: #151817; }
    .livehub-row-icon { display: grid; width: 40px; height: 40px; place-items: center; border: 1px solid rgba(255,255,255,.1); border-radius: 11px; color: var(--tool-accent); font-size: 18px; }
    .livehub-row-icon img { width: 23px; height: 23px; object-fit: contain; }
    .livehub-live-row--tiktok .livehub-row-icon img[src*="live-eye"] { filter: invert(1); }
    .livehub-row-copy { min-width: 0; }
    .livehub-row-copy small { margin-bottom: 5px; font-size: 7px; }
    .livehub-row-copy strong { display: block; color: #f0ede6; font-size: 15px; letter-spacing: -.025em; }
    .livehub-row-copy p { margin-top: 4px; font-size: 9px; }
    .livehub-live-row .livehub-arrow, .livehub-utility-row .livehub-arrow, .livehub-insight .livehub-arrow { width: 30px; height: 30px; font-size: 15px; }

    .livehub-utility-list { border-top: 1px solid var(--hub-line); }

    .livehub-utility-row {
        --tool-accent: #d3b18a;
        display: grid;
        grid-template-columns: 44px minmax(200px,1.15fr) minmax(200px,1fr) 34px;
        align-items: center;
        gap: 18px;
        padding: 17px 12px;
        border-bottom: 1px solid var(--hub-line);
        color: inherit;
        text-decoration: none;
        transition: background .18s ease, padding .18s ease;
    }

    .livehub-utility-row:hover { padding-right: 8px; padding-left: 16px; background: rgba(255,255,255,.025); }
    .livehub-utility-row--download { --tool-accent: #85d4cd; }
    .livehub-utility-row--creator { --tool-accent: #b6dce0; }
    .livehub-utility-row--video { --tool-accent: #e2b875; }
    .livehub-utility-row--audio { --tool-accent: #d3b18a; }
    .livehub-utility-row .livehub-icon-wrap { width: 42px; height: 42px; border-color: rgba(255,255,255,.1); border-radius: 11px; color: var(--tool-accent); }
    .livehub-utility-row .livehub-icon-wrap > span { color: var(--tool-accent); font-size: 21px; }
    .livehub-utility-copy { min-width: 0; }
    .livehub-utility-copy small { margin-bottom: 4px; font-size: 7px; }
    .livehub-utility-copy h3 { margin: 0; color: #f0ede6; font-size: 16px; letter-spacing: -.03em; }
    .livehub-utility-copy p { margin-top: 4px; font-size: 9px; }
    .livehub-utility-row .livehub-metrics { display: flex; flex-wrap: wrap; gap: 5px; }
    .livehub-utility-row .livehub-metrics span { padding: 5px 6px; font-size: 7px; }

    .livehub-insights { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 13px; }

    .livehub-insight {
        --tool-accent: #b9c9a4;
        position: relative;
        display: flex;
        min-height: 255px;
        flex-direction: column;
        overflow: hidden;
        padding: 23px;
        border: 1px solid var(--hub-line);
        border-radius: 15px;
        background: #121414;
        color: inherit;
        text-decoration: none;
        transition: border-color .2s ease, background .2s ease;
    }

    .livehub-insight:hover { border-color: rgba(211,177,138,.36); background: #161817; }
    .livehub-insight--schedule { --tool-accent: #d3b18a; }
    .livehub-insight-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .livehub-insight .livehub-icon-wrap { width: 42px; height: 42px; border-color: rgba(255,255,255,.1); color: var(--tool-accent); }
    .livehub-insight .livehub-icon-wrap > span { color: var(--tool-accent); font-size: 22px; }
    .livehub-insight small { margin: 18px 0 7px; }
    .livehub-insight h3 { margin: 0; color: #f3efe8; font-size: clamp(21px,2.4vw,29px); letter-spacing: -.045em; }
    .livehub-insight p { max-width: 450px; }
    .livehub-insight .livehub-insight-bottom { display: flex; align-items: end; justify-content: space-between; gap: 14px; margin-top: auto; padding-top: 20px; }
    .livehub-insight .livehub-metrics { display: flex; flex-wrap: wrap; gap: 5px; }
    .livehub-insight .livehub-metrics span { font-size: 7px; }

    @media (max-width: 1020px) {
        .livehub-live-layout { grid-template-columns: 1fr; }
        .livehub-live-stack { grid-template-columns: repeat(3,minmax(0,1fr)); grid-template-rows: auto; }
        .livehub-live-row { grid-template-columns: 38px minmax(0,1fr); align-content: start; gap: 10px; padding: 14px; }
        .livehub-live-row .livehub-arrow { display: none; }
        .livehub-row-icon { width: 36px; height: 36px; }
        .livehub-row-copy p { min-height: 30px; }
    }

    @media (max-width: 760px) {
        .livehub-page {
            padding-top: 42px;
        }

        .livehub-shell {
            width: min(calc(100% - 32px), 620px);
        }

        .livehub-hero {
            grid-template-columns: 1fr;
            gap: 28px;
            margin-bottom: 38px;
        }

        .livehub-hero-aside {
            min-height: 170px;
            border: 1px solid var(--hub-line);
            border-radius: 14px;
        }

        .livehub-hero-aside::before {
            width: 138px;
            height: 138px;
        }

        .livehub-hero-aside::after {
            width: 100px;
            height: 100px;
        }

        .livehub-orbit-label {
            width: 70px;
            height: 70px;
            font-size: 13px;
        }

        .livehub-platforms { bottom: 12px; }

        .livehub-features {
            grid-template-columns: 1fr;
            margin-bottom: 48px;
        }

        .livehub-feature {
            border-right: 0;
            border-bottom: 1px solid var(--hub-line);
        }

        .livehub-feature:last-child { border-bottom: 0; }

        .livehub-section-head { grid-template-columns: 36px minmax(0,1fr); align-items: start; gap: 8px 12px; }
        .livehub-section-head p { grid-column: 2; }

        .livehub-live-stack, .livehub-insights { grid-template-columns: 1fr; }
        .livehub-live-row { grid-template-columns: 40px minmax(0,1fr) 30px; }
        .livehub-live-row .livehub-arrow { display: grid; }
        .livehub-utility-row { grid-template-columns: 42px minmax(0,1fr) 32px; gap: 12px; }
        .livehub-utility-row .livehub-metrics { grid-column: 2; }
        .livehub-utility-row .livehub-arrow { grid-column: 3; grid-row: 1 / span 2; }
        .livehub-insight { min-height: 230px; }
    }

    @media (max-width: 520px) {
        .livehub-section { margin-top: 56px; }
        .livehub-section-head { grid-template-columns: 30px minmax(0,1fr); }
        .livehub-section-head p { grid-column: 2; }
        .livehub-featured-tool { min-height: 390px; padding: 20px; }
        .livehub-featured-visual { top: 64px; right: 18px; width: 125px; }
        .livehub-featured-copy { max-width: 100%; }
        .livehub-featured-copy h3 { max-width: 90%; font-size: 35px; }
        .livehub-featured-bottom { align-items: flex-start; }
        .livehub-live-stack { grid-template-columns: 1fr; }
        .livehub-live-row { grid-template-columns: 40px minmax(0,1fr) 30px; }
        .livehub-live-row .livehub-arrow { display: grid; }
        .livehub-row-copy p { min-height: 0; }
        .livehub-utility-row { grid-template-columns: 38px minmax(0,1fr) 28px; gap: 10px; padding-right: 2px; padding-left: 2px; }
        .livehub-utility-row .livehub-icon-wrap { width: 36px; height: 36px; }
        .livehub-utility-copy h3 { font-size: 14px; }
        .livehub-utility-copy p { font-size: 8px; }
        .livehub-utility-row .livehub-metrics { gap: 4px; }
        .livehub-utility-row .livehub-metrics span { font-size: 6px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .livehub-featured-tool, .livehub-live-row, .livehub-utility-row, .livehub-insight, .livehub-arrow { transition: none; }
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
                    Mashal Studio · Live Social Analytics
                </div>

                <h1 class="livehub-title">{{ __('Live') }} <span>{{ __('Counts.') }}</span></h1>

                <p class="livehub-copy">
                    {{ __('Volg publieke TikTok- en YouTube-cijfers automatisch en analyseer je video’s of beste uploadtijden met Mashal Studio.') }}
                </p>
            </div>

            <div class="livehub-hero-aside" aria-hidden="true">
                <span class="livehub-orbit-label">LIVE</span>
                <div class="livehub-platforms"><span>TIKTOK</span><span>YOUTUBE</span></div>
            </div>
        </header>

        <div class="livehub-features">
            <div class="livehub-feature">
                <span class="livehub-feature-index">01</span>
                <strong>{{ __('Exacte cijfers') }}</strong>
                <span>{{ __('Volledige publieke waarden in plaats van afgeronde miljoenen.') }}</span>
            </div>
            <div class="livehub-feature">
                <span class="livehub-feature-index">02</span>
                <strong>{{ __('Automatisch live') }}</strong>
                <span>{{ __('Nieuwe snapshots worden vanzelf opgehaald en geanimeerd.') }}</span>
            </div>
            <div class="livehub-feature">
                <span class="livehub-feature-index">03</span>
                <strong>{{ __('Rustige interface') }}</strong>
                <span>{{ __('Donkere Mashal UI met de belangrijkste statistieken voorop.') }}</span>
            </div>
        </div>

        <section class="livehub-section" aria-labelledby="livehub-audience-title">
            <header class="livehub-section-head">
                <span class="livehub-section-index">01</span>
                <div>
                    <span class="livehub-section-kicker">Real-time audience</span>
                    <h2 id="livehub-audience-title">Volg je publiek live</h2>
                </div>
                <p>04 LIVE COUNTERS</p>
            </header>

            <div class="livehub-live-layout">
                <a class="livehub-featured-tool" href="{{ route('youtube-subscribers.index') }}">
                    <div class="livehub-featured-top">
                        <div class="livehub-platform-mark"><span aria-hidden="true">▶</span> YOUTUBE · LIVE</div>
                        <span class="livehub-live-label">Live counter</span>
                    </div>
                    <div class="livehub-featured-visual" aria-hidden="true"><span>▶</span></div>
                    <div class="livehub-featured-copy">
                        <small>01 / Audience growth</small>
                        <h3>{{ __('YouTube Live Subscribers') }}</h3>
                        <p>{{ __('Zoek een YouTube-kanaal en volg abonnees, weergaven en video\'s met een automatisch vernieuwende teller.') }}</p>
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

        <section class="livehub-section" aria-labelledby="livehub-create-title">
            <header class="livehub-section-head">
                <span class="livehub-section-index">02</span>
                <div>
                    <span class="livehub-section-kicker">Creator workflow</span>
                    <h2 id="livehub-create-title">Maak. Bewerk. Publiceer.</h2>
                </div>
                <p>04 CREATOR TOOLS</p>
            </header>

            <div class="livehub-utility-list">
                <a class="livehub-utility-row livehub-utility-row--audio" href="{{ route('vocal-remover.index') }}">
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
                    <span class="livehub-section-kicker">Insights & timing</span>
                    <h2 id="livehub-insights-title">Vind je volgende groeikans</h2>
                </div>
                <p>02 ANALYTICS TOOLS</p>
            </header>

            <div class="livehub-insights">
                <a class="livehub-insight" href="{{ route('tiktok-analytics.video') }}">
                    <div class="livehub-insight-top">
                        <span class="livehub-icon-wrap"><span aria-hidden="true">▤</span></span>
                        <span class="livehub-live-label">Video analytics</span>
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
