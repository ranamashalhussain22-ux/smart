@extends('layouts.site-layout')

@section('title', 'Live Count | Mashal Studio')
@section('meta_description', 'Volg publieke TikTok-statistieken live met Mashal Studio Live Count.')

@push('styles')
<link rel="stylesheet" href="/vendor/odometer/odometer-theme-minimal.css?v=20261007-2">
<style>
    .ttc-page {
        --bg: #050608;
        --panel: rgba(13, 16, 22, .86);
        --panel-soft: rgba(255, 255, 255, .025);
        --panel-hover: rgba(255, 255, 255, .045);
        --line: rgba(255, 255, 255, .075);
        --line-strong: rgba(255, 255, 255, .13);
        --text: #f4f6f8;
        --muted: #798291;
        --muted-2: #555e6b;
        --purple: #7b70ff;
        --purple-2: #958cff;
        --green: #6ee7a8;
        --red: #ff8095;
        --blue: #67b7ff;

        min-height: calc(100vh - 72px);
        padding: 46px 0 96px;
        color: var(--text);
        background:
            radial-gradient(circle at 50% -160px, rgba(123, 112, 255, .17), transparent 460px),
            radial-gradient(circle at 92% 25%, rgba(103, 183, 255, .055), transparent 420px),
            linear-gradient(180deg, #06070a 0%, #050608 100%);
        position: relative;
        overflow: hidden;
    }

    .ttc-page::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: .16;
        background-image:
            linear-gradient(rgba(255,255,255,.028) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.028) 1px, transparent 1px);
        background-size: 56px 56px;
        mask-image: linear-gradient(to bottom, black 0%, transparent 70%);
    }

    .ttc-shell {
        width: min(calc(100% - 32px), 1220px);
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .ttc-hero {
        max-width: 780px;
        margin: 0 auto 32px;
        text-align: center;
    }

    .ttc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 7px 11px;
        border: 1px solid rgba(123,112,255,.2);
        border-radius: 999px;
        color: #aaa3ff;
        background: rgba(123,112,255,.055);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .ttc-eyebrow-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--green);
        box-shadow: 0 0 14px rgba(110,231,168,.75);
    }

    .ttc-title {
        margin: 18px 0 0;
        font-size: clamp(42px, 6vw, 72px);
        line-height: .98;
        letter-spacing: -.055em;
        font-weight: 680;
        color: #fff;
    }

    .ttc-title span {
        color: #737b88;
    }

    .ttc-subtitle {
        max-width: 620px;
        margin: 17px auto 0;
        color: #7f8896;
        font-size: 13px;
        line-height: 1.75;
    }

    .ttc-search-wrap {
        max-width: 930px;
        margin: 0 auto 28px;
        position: relative;
    }

    .ttc-search-wrap::before {
        content: "";
        position: absolute;
        inset: -1px;
        border-radius: 19px;
        padding: 1px;
        background: linear-gradient(110deg, rgba(123,112,255,.42), rgba(255,255,255,.06), rgba(103,183,255,.18));
        -webkit-mask:
            linear-gradient(#000 0 0) content-box,
            linear-gradient(#000 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
    }

    .ttc-search {
        margin: 0;
        padding: 8px;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
        border: 1px solid rgba(255,255,255,.045);
        border-radius: 18px;
        background: rgba(10,12,17,.9);
        box-shadow:
            0 26px 70px rgba(0,0,0,.32),
            inset 0 1px 0 rgba(255,255,255,.035);
        backdrop-filter: blur(20px);
    }

    .ttc-input-shell {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0 14px;
    }

    .ttc-input-icon {
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        display: grid;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 8px;
        color: #8c95a2;
        background: rgba(255,255,255,.025);
        font-size: 12px;
    }

    .ttc-search input {
        min-width: 0;
        width: 100%;
        height: 54px;
        border: 0;
        outline: 0;
        color: #e9edf2;
        background: transparent;
        font: inherit;
        font-size: 13px;
    }

    .ttc-search input::placeholder {
        color: #525b68;
    }

    .ttc-button {
        min-height: 54px;
        padding: 0 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border: 1px solid rgba(148,140,255,.44);
        border-radius: 12px;
        color: #fff;
        background: linear-gradient(135deg, #7c70ff, #675cf2);
        box-shadow:
            0 12px 28px rgba(89,74,225,.22),
            inset 0 1px 0 rgba(255,255,255,.18);
        font: inherit;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .02em;
        cursor: pointer;
        transition: transform .18s ease, filter .18s ease;
    }

    .ttc-button:hover {
        transform: translateY(-1px);
        filter: brightness(1.06);
    }

    .ttc-error {
        max-width: 930px;
        margin: -14px auto 24px;
        padding: 12px 14px;
        border: 1px solid rgba(255,128,149,.2);
        border-radius: 12px;
        color: #ffb8c4;
        background: rgba(255,128,149,.055);
        font-size: 12px;
    }

    .ttc-result {
        display: grid;
        grid-template-columns: 300px minmax(0,1fr);
        gap: 16px;
        align-items: stretch;
    }

    .ttc-card {
        border: 1px solid var(--line);
        border-radius: 20px;
        background:
            linear-gradient(180deg, rgba(17,20,27,.9), rgba(9,11,15,.92));
        box-shadow:
            0 26px 70px rgba(0,0,0,.22),
            inset 0 1px 0 rgba(255,255,255,.025);
        backdrop-filter: blur(18px);
    }

    .ttc-preview {
        padding: 12px;
        display: flex;
        flex-direction: column;
    }

    .ttc-thumb {
        position: relative;
        min-height: 440px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.055);
        border-radius: 14px;
        background:
            radial-gradient(circle at 50% 20%, rgba(123,112,255,.2), transparent 34%),
            linear-gradient(150deg, #171a22, #090a0e 62%);
    }

    .ttc-thumb img {
        width: 100%;
        height: 100%;
        position: absolute;
        inset: 0;
        object-fit: cover;
    }

    .ttc-thumb::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background:
            linear-gradient(to top, rgba(4,5,8,.76), transparent 42%),
            linear-gradient(to bottom, rgba(4,5,8,.18), transparent 28%);
        pointer-events: none;
    }

    .ttc-live-chip {
        position: absolute;
        top: 11px;
        left: 11px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 9px;
        border: 1px solid rgba(255,255,255,.11);
        border-radius: 9px;
        color: #e8ebef;
        background: rgba(5,7,10,.58);
        backdrop-filter: blur(12px);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .ttc-live-chip i {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--green);
        box-shadow: 0 0 10px rgba(110,231,168,.75);
    }

    .ttc-play {
        width: 52px;
        height: 52px;
        position: absolute;
        left: 50%;
        top: 50%;
        z-index: 3;
        transform: translate(-50%,-50%);
        display: grid;
        place-items: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        color: #fff;
        background: rgba(7,8,12,.56);
        backdrop-filter: blur(12px);
        text-decoration: none;
        transition: transform .18s ease, background .18s ease;
    }

    .ttc-play:hover {
        transform: translate(-50%,-50%) scale(1.05);
        background: rgba(12,14,20,.72);
    }

    .ttc-video-meta {
        padding: 14px 5px 3px;
    }

    .ttc-author {
        color: #a8a1ff;
        font-size: 11px;
        font-weight: 800;
    }

    .ttc-video-title {
        margin: 6px 0 0;
        color: #b7bdc7;
        font-size: 12px;
        line-height: 1.55;
    }

    .ttc-dashboard {
        padding: 18px;
        min-width: 0;
    }

    .ttc-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 10px;
    }

    .ttc-stat {
        min-width: 0;
        min-height: 138px;
        padding: 17px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.065);
        border-radius: 15px;
        background:
            linear-gradient(145deg, rgba(255,255,255,.026), rgba(255,255,255,.012));
        transition: border-color .18s ease, background .18s ease;
    }

    .ttc-stat:hover {
        border-color: rgba(255,255,255,.1);
        background: rgba(255,255,255,.035);
    }

    .ttc-stat::after {
        content: "";
        width: 100px;
        height: 100px;
        position: absolute;
        right: -34px;
        top: -36px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(123,112,255,.12), transparent 68%);
        pointer-events: none;
    }

    .ttc-stat-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .ttc-stat-label {
        color: #727b88;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .ttc-stat-badge {
        width: 26px;
        height: 26px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(255,255,255,.06);
        border-radius: 8px;
        color: #777f8b;
        background: rgba(255,255,255,.02);
        font-size: 10px;
    }

    .ttc-stat-value {
        margin-top: 14px;
        color: #fff;
        font-size: clamp(33px, 4vw, 52px);
        line-height: .95;
        font-weight: 690;
        letter-spacing: -.055em;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .ttc-stat-delta {
        margin-top: 11px;
        color: var(--green);
        font-size: 10px;
        font-weight: 780;
    }

    .ttc-chart-wrap {
        margin-top: 10px;
        padding: 14px 14px 10px;
        border: 1px solid rgba(255,255,255,.065);
        border-radius: 15px;
        background: rgba(255,255,255,.014);
    }

    .ttc-chart-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 9px;
    }

    .ttc-chart-title {
        color: #d7dbe2;
        font-size: 11px;
        font-weight: 800;
    }

    .ttc-chart-note {
        color: #596270;
        font-size: 9px;
    }

    .ttc-chart {
        width: 100%;
        height: 140px;
        display: block;
    }

    .ttc-empty {
        max-width: 930px;
        margin: 28px auto 0;
        padding: 40px 28px;
        text-align: center;
        border: 1px solid var(--line);
        border-radius: 20px;
        background: rgba(255,255,255,.015);
    }

    .ttc-empty-icon {
        width: 44px;
        height: 44px;
        margin: 0 auto 14px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(123,112,255,.17);
        border-radius: 13px;
        color: #aaa4ff;
        background: rgba(123,112,255,.055);
        font-size: 15px;
    }

    .ttc-empty strong {
        display: block;
        color: #dfe3e9;
        font-size: 14px;
    }

    .ttc-empty span {
        display: block;
        max-width: 520px;
        margin: 8px auto 0;
        color: #6f7885;
        font-size: 11px;
        line-height: 1.7;
    }

    .ttc-loading {
        animation: ttcPulse 1.2s ease-in-out infinite;
    }

    @keyframes ttcPulse {
        50% { opacity: .42; }
    }

    @media (prefers-reduced-motion: reduce) {
        .ttc-loading,
        .ttc-button,
        .ttc-play,
        .ttc-action,
        .ttc-stat {
            animation: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 900px) {
        .ttc-result {
            grid-template-columns: 1fr;
        }

        .ttc-preview {
            display: grid;
            grid-template-columns: 180px minmax(0,1fr);
            gap: 16px;
        }

        .ttc-thumb {
            min-height: 270px;
        }

        .ttc-video-meta {
            align-self: end;
            padding: 0 6px 12px 0;
        }
    }

    @media (max-width: 640px) {
        .ttc-page {
            padding-top: 34px;
        }

        .ttc-hero {
            margin-bottom: 24px;
        }

        .ttc-title {
            font-size: 44px;
        }

        .ttc-search {
            grid-template-columns: 1fr;
        }

        .ttc-button {
            width: 100%;
        }

        .ttc-preview {
            display: block;
        }

        .ttc-thumb {
            min-height: 430px;
        }

        .ttc-stats {
            grid-template-columns: 1fr;
        }

        .ttc-stat {
            min-height: 120px;
        }

        .ttc-stat-value {
            font-size: 38px;
        }
    }


    /* Photo-2 dashboard styling */
    .ttc-result {
        grid-template-columns: 340px minmax(0, 1fr);
        gap: 20px;
    }

    .ttc-preview {
        padding: 14px;
        border-radius: 24px;
    }

    .ttc-thumb {
        min-height: 560px;
        border-radius: 18px;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.035);
    }

    .ttc-dashboard {
        padding: 20px;
        border-radius: 24px;
    }

    .ttc-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .ttc-stat {
        min-height: 170px;
        padding: 22px;
        border-radius: 18px;
        background:
            radial-gradient(circle at 92% 10%, rgba(123,112,255,.13), transparent 35%),
            linear-gradient(145deg, rgba(255,255,255,.03), rgba(255,255,255,.012));
        box-shadow: inset 0 1px 0 rgba(255,255,255,.025);
    }

    .ttc-stat-label {
        font-size: 11px;
        letter-spacing: .12em;
    }

    .ttc-stat-badge {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        font-size: 15px;
        color: #9b91ff;
        background: rgba(123,112,255,.08);
    }

    .ttc-stat-value {
        margin-top: 18px;
        font-size: clamp(42px, 5vw, 64px);
        line-height: .92;
        font-weight: 760;
        letter-spacing: -.055em;
    }

    .ttc-stat-delta {
        margin-top: 14px;
        font-size: 11px;
        color: #69e6a5;
    }

    .ttc-chart-wrap {
        margin-top: 16px;
        padding: 18px;
        border-radius: 18px;
        min-height: 230px;
        background:
            linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,.008));
    }

    .ttc-chart {
        height: 170px;
    }

    .ttc-chart-title {
        font-size: 13px;
    }

    #ttc-refresh {
        display: none !important;
    }

    @media (max-width: 980px) {
        .ttc-result {
            grid-template-columns: 1fr;
        }

        .ttc-preview {
            display: grid;
            grid-template-columns: 240px minmax(0,1fr);
            gap: 18px;
        }

        .ttc-thumb {
            min-height: 360px;
        }
    }

    @media (max-width: 640px) {
        .ttc-preview {
            display: block;
        }

        .ttc-thumb {
            min-height: 460px;
        }

        .ttc-stats {
            grid-template-columns: 1fr;
        }

        .ttc-stat-value {
            font-size: 44px;
        }
    }

    .ttc-advanced {
        margin-top: 14px;
        border: 1px solid rgba(255,255,255,.065);
        border-radius: 15px;
        overflow: hidden;
        background: rgba(255,255,255,.012);
    }

    .ttc-advanced-toggle {
        width: 100%;
        min-height: 46px;
        padding: 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 0;
        color: #cfd4dc;
        background: transparent;
        font: inherit;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .ttc-advanced-body {
        display: none;
        padding: 0 14px 14px;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 10px;
    }

    .ttc-advanced.is-open .ttc-advanced-body {
        display: grid;
    }

    .ttc-advanced-metric {
        padding: 13px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: rgba(255,255,255,.014);
    }

    .ttc-advanced-label {
        color: #626d7b;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .ttc-advanced-value {
        margin-top: 7px;
        color: #f4f6f8;
        font-size: 22px;
        font-weight: 720;
        font-variant-numeric: tabular-nums;
    }

    .ttc-settings-panel {
        display: none;
        margin-top: 10px;
        padding: 12px 14px;
        border: 1px solid rgba(123,112,255,.16);
        border-radius: 12px;
        background: rgba(123,112,255,.035);
    }

    .ttc-settings-panel.is-open {
        display: block;
    }

    .ttc-setting {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: #8e98a6;
        font-size: 10px;
    }

    .ttc-setting + .ttc-setting {
        margin-top: 9px;
    }

    .ttc-setting input {
        accent-color: #7b70ff;
    }

    @media (max-width: 900px) {
    }

    @media (max-width: 560px) {

        .ttc-advanced-body {
            grid-template-columns: 1fr;
        }
    }


    .ttc-direct-livecounts {
        margin-top: 14px;
        min-height: 760px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 18px;
        background:
            radial-gradient(circle at 50% 0%, rgba(123,112,255,.08), transparent 38%),
            #090c12;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.025);
    }

    .ttc-direct-livecounts iframe {
        display: block;
        width: 100%;
        height: 760px;
        border: 0;
        background: transparent;
        color-scheme: dark;
    }

    .ttc-preview-player {
        width: 100%;
        min-height: 560px;
        border: 0;
        border-radius: 18px;
        background: #05070b;
    }

    @media (max-width: 980px) {
        .ttc-direct-livecounts,
        .ttc-direct-livecounts iframe {
            min-height: 680px;
            height: 680px;
        }

        .ttc-preview-player {
            min-height: 420px;
        }
    }

    .ttc-livecounts-fields {
        margin-top: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .ttc-livecounts-field {
        padding: 6px 9px;
        border: 1px solid rgba(110,231,168,.13);
        border-radius: 999px;
        color: #7f8b98;
        background: rgba(110,231,168,.025);
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    /* Livecounts-style rolling number animation. */
    .ttc-odometer {
        display: inline-flex;
        align-items: baseline;
        white-space: nowrap;
        font: inherit;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .ttc-odo-digit {
        width: .62em;
        height: 1em;
        position: relative;
        display: inline-block;
        overflow: hidden;
        vertical-align: top;
    }

    .ttc-odo-reel {
        position: absolute;
        inset: 0 0 auto;
        display: flex;
        flex-direction: column;
        will-change: transform;
        transform: translate3d(0, 0, 0);
        transition-property: transform;
        transition-duration: var(--odo-duration, 620ms);
        transition-timing-function: cubic-bezier(.22, .61, .36, 1);
    }

    .ttc-odo-number {
        width: 100%;
        height: 1em;
        flex: 0 0 1em;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .ttc-odo-separator {
        width: .34em;
        height: 1em;
        display: inline-flex;
        align-items: flex-end;
        justify-content: center;
        line-height: 1;
        opacity: .82;
    }

    .ttc-odo-flash {
        animation: ttcOdoFlash .72s ease-out;
    }

    @keyframes ttcOdoFlash {
        0% {
            text-shadow: 0 0 0 rgba(149,140,255,0);
        }
        35% {
            text-shadow: 0 0 18px rgba(149,140,255,.38);
        }
        100% {
            text-shadow: 0 0 0 rgba(149,140,255,0);
        }
    }

    /* Keep the requested rolling-digit motion active on mobile too.
       Only suppress the decorative flash for reduced-motion preferences. */
    @media (prefers-reduced-motion: reduce) {
        .ttc-odo-flash {
            animation: none !important;
        }
    }


    /* Final counter sizing: deliberately larger, Live Count-like. */
    .ttc-stat {
        min-height: 210px;
        padding: 26px 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .ttc-stat-head {
        margin-bottom: 12px;
    }

    .ttc-stat-label {
        font-size: 12px;
        letter-spacing: .14em;
    }

    .ttc-stat-value {
        margin-top: 12px;
        font-size: clamp(60px, 6.2vw, 82px) !important;
        line-height: .9;
        font-weight: 800;
        letter-spacing: -.075em;
        white-space: nowrap;
        overflow: visible;
    }

    .ttc-odometer {
        line-height: .9;
        letter-spacing: -.075em;
    }

    .ttc-odo-digit {
        width: .52em;
        height: 1em;
        overflow: hidden;
        -webkit-mask-image: linear-gradient(
            to bottom,
            transparent 0%,
            #000 10%,
            #000 90%,
            transparent 100%
        );
        mask-image: linear-gradient(
            to bottom,
            transparent 0%,
            #000 10%,
            #000 90%,
            transparent 100%
        );
    }

    .ttc-odo-separator {
        width: .20em;
        opacity: .72;
        transform: translateY(-.01em);
    }

    .ttc-odo-reel {
        transition-timing-function: cubic-bezier(.12,.78,.18,1);
        backface-visibility: hidden;
    }

    @media (max-width: 980px) {
        .ttc-stat-value {
            font-size: clamp(58px, 8vw, 78px) !important;
        }
    }

    @media (max-width: 640px) {
        .ttc-stat {
            min-height: 180px;
            padding: 22px 20px;
        }

        .ttc-stat-value {
            font-size: clamp(54px, 15vw, 72px) !important;
        }
    }

    /* Final polished counter layout */
    .ttc-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .ttc-stat {
        min-width: 0;
        min-height: 184px;
        padding: 22px 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 22px;
        background:
            radial-gradient(circle at 88% 8%, rgba(123,112,255,.14), transparent 32%),
            linear-gradient(180deg, rgba(255,255,255,.027), rgba(255,255,255,.011));
        box-shadow:
            inset 0 1px 0 rgba(255,255,255,.025),
            0 12px 34px rgba(0,0,0,.18);
    }

    .ttc-stat-head {
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .ttc-stat-label {
        color: #89919e;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .ttc-stat-badge {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        color: #9c8cff;
        border: 1px solid rgba(156,140,255,.18);
        background: rgba(132,116,255,.08);
        box-shadow: inset 0 0 22px rgba(150,136,255,.035);
    }

    .ttc-stat-badge img {
        width: 22px;
        height: 22px;
        display: block;
    }

    .ttc-stat-value {
        width: 100%;
        margin: 4px 0 0;
        color: #fff;
        font-size: clamp(46px, 5.2vw, 70px) !important;
        line-height: .94;
        font-weight: 800;
        letter-spacing: -.045em;
        white-space: nowrap;
        overflow: hidden;
        font-variant-numeric: tabular-nums;
    }

    .ttc-odometer {
        max-width: 100%;
        display: inline-flex;
        align-items: baseline;
        white-space: nowrap;
        line-height: .94;
        letter-spacing: -.045em;
        font: inherit;
    }

    .ttc-odo-digit {
        width: .56em;
        height: 1em;
        position: relative;
        display: inline-block;
        overflow: hidden;
        vertical-align: top;
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 8%, #000 92%, transparent 100%);
        mask-image: linear-gradient(to bottom, transparent 0%, #000 8%, #000 92%, transparent 100%);
    }

    .ttc-odo-reel {
        position: absolute;
        inset: 0 0 auto;
        display: flex;
        flex-direction: column;
        will-change: transform;
        backface-visibility: hidden;
        transition-property: transform;
        transition-duration: var(--odo-duration, 480ms);
        transition-timing-function: cubic-bezier(.15,.82,.22,1);
    }

    .ttc-odo-number {
        width: 100%;
        height: 1em;
        flex: 0 0 1em;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .ttc-odo-separator {
        width: .24em;
        height: 1em;
        display: inline-flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: .10em;
        font-size: .52em;
        line-height: 1;
        font-weight: 800;
        letter-spacing: 0;
        opacity: .72;
    }

    @media (max-width: 900px) {
        .ttc-stats {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .ttc-stat {
            min-height: 156px;
            padding: 18px 18px;
            border-radius: 20px;
        }

        .ttc-stat-head {
            margin-bottom: 12px;
        }

        .ttc-stat-value {
            font-size: clamp(38px, 10.5vw, 58px) !important;
            letter-spacing: -.035em;
        }

        .ttc-odometer {
            letter-spacing: -.035em;
        }

        .ttc-stat-badge {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
            border-radius: 13px;
        }

        .ttc-stat-badge img {
            width: 20px;
            height: 20px;
        }
    }

    @media (max-width: 420px) {
        .ttc-stat {
            min-height: 148px;
            padding: 17px 16px;
        }

        .ttc-stat-value {
            font-size: clamp(36px, 10vw, 52px) !important;
        }
    }


    /* Stable Livecounts-style vertical digit reels for the four public video metrics. */
    #ttc-livecounts-cards .ttc-stat-value.ttc-odometer {
        display: inline-flex;
        align-items: flex-start;
        max-width: 100%;
        overflow: visible;
        white-space: nowrap;
        line-height: .94;
        letter-spacing: -.015em;
        font-variant-numeric: tabular-nums;
    }

    #ttc-livecounts-cards .ttc-odo-digit {
        width: .66em;
        height: 1em;
        flex: 0 0 .66em;
        position: relative;
        display: inline-block;
        overflow: hidden;
        vertical-align: top;
        letter-spacing: 0;
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 8%, #000 92%, transparent 100%);
        mask-image: linear-gradient(to bottom, transparent 0%, #000 8%, #000 92%, transparent 100%);
    }

    #ttc-livecounts-cards .ttc-odo-reel {
        position: absolute;
        inset: 0 0 auto;
        display: flex;
        flex-direction: column;
        will-change: transform;
        backface-visibility: hidden;
        transition: transform var(--odo-duration, 900ms) cubic-bezier(.16, 1, .3, 1);
    }

    #ttc-livecounts-cards .ttc-odo-number {
        width: 100%;
        height: 1em;
        flex: 0 0 1em;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    #ttc-livecounts-cards .ttc-odo-separator {
        width: .30em;
        height: 1em;
        flex: 0 0 .30em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    /* HubSpot Odometer integration: same ribbon/slide engine used for the live counter feel. */
    .ttc-stat-value.odometer {
        display: block;
        width: 100%;
        position: relative;
        vertical-align: baseline;
        overflow: visible;
        font-family: inherit;
        line-height: .94;
    }

    .ttc-stat-value.odometer .odometer-inside {
        display: inline-block;
        white-space: nowrap;
        font: inherit;
        line-height: inherit;
    }

    .ttc-stat-value.odometer .odometer-digit {
        vertical-align: baseline;
    }

    .ttc-stat-value.odometer .odometer-digit-spacer {
        vertical-align: baseline;
    }

    .ttc-stat-value.odometer .odometer-value {
        font: inherit;
        line-height: inherit;
        text-align: center;
    }

    .ttc-stat-value.odometer .odometer-formatting-mark {
        display: inline-block;
        margin: 0 .015em;
        color: rgba(255,255,255,.72);
        font-size: .72em;
        font-weight: 800;
        line-height: 1;
        transform: translateY(.06em);
    }

    .ttc-stat-value.odometer.odometer-animating-up .odometer-ribbon-inner,
    .ttc-stat-value.odometer.odometer-animating-down.odometer-animating .odometer-ribbon-inner {
        transition-duration: 2s;
        transition-timing-function: ease;
    }

    @media (prefers-reduced-motion: reduce) {
        .ttc-stat-value.odometer .odometer-ribbon-inner {
            transition-duration: 0s !important;
        }
    }


    /* Force the real local image icons to be unmistakably visible. */
    .ttc-stat-badge {
        width: 54px !important;
        height: 54px !important;
        flex: 0 0 54px !important;
        border-radius: 16px !important;
        display: grid !important;
        place-items: center !important;
        overflow: visible !important;
        color: transparent !important;
        font-size: 0 !important;
        background: linear-gradient(145deg, rgba(169,149,255,.13), rgba(112,91,235,.06)) !important;
        border: 1px solid rgba(169,149,255,.24) !important;
        box-shadow:
            inset 0 1px 0 rgba(255,255,255,.04),
            0 8px 28px rgba(88,68,190,.12) !important;
    }

    .ttc-stat-badge img {
        display: block !important;
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        min-height: 32px !important;
        max-width: none !important;
        max-height: none !important;
        object-fit: contain !important;
        opacity: 1 !important;
        visibility: visible !important;
        position: static !important;
        transform: none !important;
        filter: drop-shadow(0 0 8px rgba(169,149,255,.22));
    }

    @media (max-width: 640px) {
        .ttc-stat-badge {
            width: 50px !important;
            height: 50px !important;
            flex-basis: 50px !important;
        }

        .ttc-stat-badge img {
            width: 29px !important;
            height: 29px !important;
            min-width: 29px !important;
            min-height: 29px !important;
        }
    }


    /* True-color social counter icons: no purple defaults. */
    .ttc-stat-badge {
        width: 52px !important;
        height: 52px !important;
        flex: 0 0 52px !important;
        border-radius: 14px !important;
        display: grid !important;
        place-items: center !important;
        overflow: visible !important;
        border: 1px solid rgba(255,255,255,.10) !important;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.04) !important;
    }

    .ttc-stat--views .ttc-stat-badge,
    .ttc-stat--comments .ttc-stat-badge,
    .ttc-stat--shares .ttc-stat-badge {
        background: #F3F4F6 !important;
    }

    .ttc-stat--likes .ttc-stat-badge {
        background: rgba(255,59,79,.10) !important;
        border-color: rgba(255,59,79,.22) !important;
    }

    .ttc-stat-badge img {
        display: block !important;
        width: 30px !important;
        height: 30px !important;
        min-width: 30px !important;
        min-height: 30px !important;
        object-fit: contain !important;
        opacity: 1 !important;
        visibility: visible !important;
        filter: none !important;
    }

    @media (max-width: 640px) {
        .ttc-stat-badge {
            width: 48px !important;
            height: 48px !important;
            flex-basis: 48px !important;
        }

        .ttc-stat-badge img {
            width: 28px !important;
            height: 28px !important;
            min-width: 28px !important;
            min-height: 28px !important;
        }
    }


    /* Requested icon color refinements. */
    .ttc-stat--views .ttc-stat-badge {
        background: transparent !important;
        border-color: transparent !important;
        box-shadow: none !important;
    }

    .ttc-stat--comments .ttc-stat-badge {
        background: rgba(47,128,237,.10) !important;
        border-color: rgba(47,128,237,.22) !important;
    }

    .ttc-stat--shares .ttc-stat-badge {
        background: rgba(34,197,94,.10) !important;
        border-color: rgba(34,197,94,.22) !important;
    }


    /* Remove all metric icon badge backgrounds; keep only the colored icons. */
    .ttc-stat--views .ttc-stat-badge,
    .ttc-stat--likes .ttc-stat-badge,
    .ttc-stat--comments .ttc-stat-badge,
    .ttc-stat--shares .ttc-stat-badge {
        background: transparent !important;
        border-color: transparent !important;
        box-shadow: none !important;
    }

    .ttc-page {
        --ttc-accent: #9c8cff;
        --ttc-cyan: #74d8f2;
        --ttc-line: rgba(224,228,255,.1);
        padding: 34px 0 100px;
        background:
            radial-gradient(ellipse at 82% 4%, rgba(116,103,255,.17), transparent 40rem),
            radial-gradient(ellipse at 6% 34%, rgba(66,171,222,.07), transparent 34rem),
            linear-gradient(180deg, #090a11 0%, #06070b 72%);
    }

    .ttc-page::before {
        opacity: .8;
        background-size: 68px 68px;
        mask-image: linear-gradient(to bottom, black 0%, transparent 76%);
    }

    .ttc-shell {
        width: min(calc(100% - 56px), 1280px);
    }

    .ttc-hero {
        display: grid;
        max-width: none;
        min-height: 392px;
        grid-template-columns: minmax(0,1.02fr) minmax(320px,.98fr);
        align-items: center;
        gap: clamp(32px,6vw,84px);
        margin: 0 auto 34px;
        text-align: left;
    }

    .ttc-hero-copy { position: relative; z-index: 1; }

    .ttc-eyebrow {
        gap: 10px;
        padding: 8px 12px;
        border-color: rgba(156,140,255,.25);
        border-radius: 6px;
        color: #c8c0ff;
        background: rgba(156,140,255,.06);
        font-size: 9px;
        letter-spacing: .15em;
    }

    .ttc-eyebrow-dot {
        width: 7px;
        height: 7px;
        background: #7de6b2;
        box-shadow: 0 0 0 4px rgba(125,230,178,.1), 0 0 12px rgba(125,230,178,.55);
    }

    .ttc-title {
        margin-top: 28px;
        font-size: clamp(76px,9vw,126px);
        line-height: .78;
        font-weight: 790;
        letter-spacing: -.105em;
        text-wrap: balance;
    }

    .ttc-title span {
        display: inline-block;
        margin-top: 12px;
        color: transparent;
        background: linear-gradient(105deg,#b2a7ff 0%,#8d8cff 52%,#6fd7ed 100%);
        background-clip: text;
        -webkit-background-clip: text;
    }

    .ttc-subtitle {
        max-width: 530px;
        margin: 25px 0 0;
        color: #a0a5b4;
        font-size: 14px;
        line-height: 1.8;
    }

    .ttc-hero-art {
        position: relative;
        display: grid;
        min-height: 306px;
        grid-template-rows: auto minmax(0,1fr) auto;
        overflow: hidden;
        padding: 17px 19px 14px;
        border: 1px solid rgba(164,151,255,.2);
        border-radius: 13px;
        background:
            radial-gradient(ellipse at 50% 48%,rgba(113,99,231,.19),transparent 58%),
            linear-gradient(145deg,rgba(23,24,40,.96),rgba(9,11,18,.96));
        box-shadow: 0 28px 80px rgba(0,0,0,.26),inset 0 1px rgba(255,255,255,.04);
    }

    .ttc-hero-art-top,
    .ttc-hero-art-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: #9ea3b3;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .15em;
    }

    .ttc-art-live {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #a8edc8;
    }

    .ttc-art-live::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #7de6b2;
        box-shadow: 0 0 10px rgba(125,230,178,.6);
        content: "";
    }

    .ttc-hero-art-field {
        position: relative;
        display: grid;
        min-height: 214px;
        place-items: center;
        overflow: hidden;
        background:
            linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
            linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
        background-size: 100% 42px, 52px 100%;
    }

    .ttc-art-frame {
        position: absolute;
        inset: 20px 13%;
        border: 1px solid rgba(180,170,255,.14);
        border-radius: 9px;
        transform: skewY(-5deg);
    }

    .ttc-art-frame::before,
    .ttc-art-frame::after {
        position: absolute;
        inset: 12px;
        border: 1px solid rgba(255,255,255,.045);
        border-radius: 5px;
        content: "";
    }

    .ttc-art-frame::after {
        inset: 24px;
        border-style: dashed;
        border-color: rgba(115,215,255,.11);
    }

    .ttc-hero-art-field svg {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        max-height: 168px;
        overflow: visible;
    }

    .ttc-art-trace {
        fill: none;
        stroke: rgba(172,162,255,.22);
        stroke-width: 1;
        stroke-dasharray: 4 7;
    }

    .ttc-art-wave {
        fill: none;
        stroke: url(#ttc-wave-gradient);
        stroke-width: 2.5;
        stroke-linecap: round;
        filter: drop-shadow(0 0 8px rgba(147,131,255,.68));
        stroke-dasharray: 8 10;
        animation: ttcSignalTravel 14s linear infinite;
    }

    @keyframes ttcSignalTravel {
        to { stroke-dashoffset: -180; }
    }

    .ttc-art-play {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 50%;
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        padding-left: 2px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 50%;
        background: rgba(11,12,22,.72);
        color: #f3f1ff;
        font-size: 13px;
        box-shadow: 0 0 28px rgba(138,121,255,.25);
        transform: translate(-50%,-50%);
    }

    .ttc-art-index {
        position: absolute;
        z-index: 2;
        right: 3px;
        bottom: 8px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 8px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 4px;
        background: rgba(8,9,16,.85);
        color: #c5bfff;
        font-size: 7px;
        font-weight: 850;
        letter-spacing: .12em;
    }

    .ttc-art-index i {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: var(--ttc-cyan);
        box-shadow: 0 0 8px var(--ttc-cyan);
    }

    .ttc-hero-art-bottom {
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 7px;
        padding-top: 12px;
        border-top: 1px solid rgba(255,255,255,.08);
    }

    .ttc-hero-art-bottom span {
        padding: 6px 8px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 4px;
        color: #b6bbca;
        background: rgba(255,255,255,.025);
        font-size: 7px;
    }

    .ttc-search-wrap {
        position: relative;
        max-width: 1040px;
        margin: 0 auto 25px;
        padding: 15px;
        border: 1px solid rgba(164,151,255,.2);
        border-radius: 13px;
        background:
            linear-gradient(110deg,rgba(24,25,42,.92),rgba(12,14,22,.95));
        box-shadow: 0 24px 64px rgba(0,0,0,.2),inset 0 1px rgba(255,255,255,.035);
    }

    .ttc-search-wrap::before { content: none; }

    .ttc-search-wrap::after {
        position: absolute;
        top: -1px;
        left: 24px;
        width: 76px;
        height: 2px;
        border-radius: 2px;
        background: linear-gradient(90deg,#9b8cff,#74d8f2);
        content: "";
    }

    .ttc-search-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 0 5px 13px;
    }

    .ttc-search-index {
        color: #a89cff;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.08em;
        font-variant-numeric: tabular-nums;
    }

    .ttc-search-heading strong,
    .ttc-search-heading span:not(.ttc-search-index) { display: block; }

    .ttc-search-heading strong {
        color: #f1f0f8;
        font-size: 11px;
        font-weight: 800;
    }

    .ttc-search-heading div > span {
        margin-top: 3px;
        color: #8d93a2;
        font-size: 9px;
    }

    .ttc-search {
        gap: 10px;
        padding: 7px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 9px;
        background: rgba(5,7,12,.72);
        box-shadow: none;
    }

    .ttc-input-shell {
        min-height: 54px;
        border: 1px solid transparent;
        border-radius: 7px;
        transition: border-color .18s ease,background .18s ease;
    }

    .ttc-input-shell:focus-within {
        border-color: rgba(156,140,255,.48);
        background: rgba(156,140,255,.045);
    }

    .ttc-input-icon {
        border-color: rgba(156,140,255,.15);
        color: #b6adff;
        background: rgba(156,140,255,.07);
    }

    .ttc-search input {
        height: 52px;
        color: #f1f0f8;
        font-size: 12px;
    }

    .ttc-search input::placeholder { color: #72798a; }

    .ttc-button {
        min-height: 52px;
        padding: 0 20px;
        border: 1px solid rgba(190,180,255,.4);
        border-radius: 7px;
        background: linear-gradient(110deg,#897aff,#685be8);
        box-shadow: 0 8px 24px rgba(111,92,235,.24),inset 0 1px rgba(255,255,255,.2);
        font-size: 11px;
        letter-spacing: .015em;
    }

    .ttc-button:hover {
        transform: translateY(-2px);
        filter: brightness(1.12);
        box-shadow: 0 12px 30px rgba(111,92,235,.34),inset 0 1px rgba(255,255,255,.25);
    }

    .ttc-button:focus-visible,
    .ttc-play:focus-visible {
        outline: 2px solid var(--ttc-cyan);
        outline-offset: 3px;
    }

    .ttc-error {
        max-width: 1040px;
        margin: -10px auto 22px;
        border-color: rgba(255,128,149,.28);
        border-radius: 8px;
        background: rgba(255,128,149,.07);
    }

    .ttc-empty {
        position: relative;
        display: grid;
        max-width: 1040px;
        min-height: 150px;
        grid-template-columns: 58px minmax(0,1fr);
        align-content: center;
        align-items: center;
        column-gap: 18px;
        margin: 0 auto;
        padding: 25px 28px;
        border: 1px solid var(--ttc-line);
        border-radius: 12px;
        background:
            radial-gradient(ellipse at 0% 50%,rgba(123,112,255,.08),transparent 45%),
            rgba(14,16,24,.76);
        text-align: left;
    }

    .ttc-empty::after {
        position: absolute;
        right: 24px;
        bottom: 0;
        width: 120px;
        height: 1px;
        background: linear-gradient(90deg,transparent,rgba(156,140,255,.48));
        content: "";
    }

    .ttc-empty-icon {
        grid-row: 1 / span 2;
        width: 54px;
        height: 54px;
        margin: 0;
        border-color: rgba(156,140,255,.26);
        border-radius: 12px;
        color: #c2b9ff;
        background: linear-gradient(145deg,rgba(156,140,255,.13),rgba(116,216,242,.045));
        font-size: 20px;
    }

    .ttc-empty strong {
        color: #f0eff7;
        font-size: 16px;
        letter-spacing: -.02em;
    }

    .ttc-empty span {
        max-width: 660px;
        margin: 6px 0 0;
        color: #9298a7;
        font-size: 10px;
        line-height: 1.65;
    }

    .ttc-result {
        grid-template-columns: minmax(270px,.68fr) minmax(0,1.32fr);
        align-items: start;
        gap: 14px;
    }

    .ttc-card {
        border-color: var(--ttc-line);
        border-radius: 13px;
        background: linear-gradient(155deg,rgba(19,21,31,.96),rgba(9,11,17,.97));
        box-shadow: 0 24px 68px rgba(0,0,0,.22),inset 0 1px rgba(255,255,255,.03);
    }

    .ttc-preview { padding: 11px; }

    .ttc-preview-player {
        width: 100%;
        height: min(72vh,720px);
        min-height: 530px;
        border-radius: 9px;
    }

    .ttc-video-meta { padding: 13px 5px 3px; }
    .ttc-author { color: #b4aaff; font-size: 10px; letter-spacing: .08em; text-transform: uppercase; }
    .ttc-video-title { color: #a7adba; font-size: 10px; }
    .ttc-dashboard { min-width: 0; padding: 15px; }

    .ttc-dashboard-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 13px;
        padding: 2px 3px 14px;
        border-bottom: 1px solid var(--ttc-line);
    }

    .ttc-dashboard-label > span {
        display: block;
        margin-bottom: 5px;
        color: #a89cff;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .16em;
    }

    .ttc-dashboard-label strong {
        color: #f0eff7;
        font-size: 14px;
        font-weight: 760;
        letter-spacing: -.025em;
    }

    .ttc-dashboard-meta {
        display: grid;
        justify-items: end;
        gap: 5px;
        max-width: 52%;
        color: #8c93a2;
        font-size: 8px;
        text-align: right;
    }

    .ttc-dashboard-sync {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #c4c7d2;
        font-size: 9px;
        font-weight: 750;
    }

    .ttc-dashboard-sync i {
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: #e6bd67;
        box-shadow: 0 0 10px rgba(230,189,103,.42);
    }

    .ttc-dashboard-meta > span { color: #7d8492; }

    .ttc-stats {
        grid-template-columns: minmax(0,1.2fr) minmax(0,.8fr);
        grid-template-rows: repeat(3,minmax(0,1fr));
        gap: 10px;
    }

    .ttc-stat {
        --metric-accent: #9c8cff;
        position: relative;
        min-width: 0;
        min-height: 130px;
        padding: 17px;
        border: 1px solid rgba(255,255,255,.085);
        border-radius: 10px;
        background: linear-gradient(145deg,rgba(255,255,255,.035),rgba(255,255,255,.012));
        box-shadow: inset 0 1px rgba(255,255,255,.025);
        transition: border-color .2s ease,transform .2s ease,background .2s ease;
    }

    .ttc-stat::before {
        position: absolute;
        top: 0;
        left: 17px;
        width: 35px;
        height: 2px;
        border-radius: 2px;
        background: var(--metric-accent);
        box-shadow: 0 0 12px color-mix(in srgb,var(--metric-accent) 48%,transparent);
        content: "";
    }

    .ttc-stat:hover {
        transform: translateY(-2px);
        border-color: color-mix(in srgb,var(--metric-accent) 42%,rgba(255,255,255,.12));
    }

    .ttc-stat--views { --metric-accent: #a99bff; }
    .ttc-stat--likes { --metric-accent: #ff6d8b; }
    .ttc-stat--comments { --metric-accent: #69c5ff; }
    .ttc-stat--shares { --metric-accent: #70dfb0; }

    .ttc-stat--views {
        display: flex;
        flex-direction: column;
        grid-column: 1;
        grid-row: 1 / span 3;
        min-height: 412px;
        justify-content: flex-start;
        background:
            radial-gradient(ellipse at 100% 0%,rgba(132,116,255,.2),transparent 50%),
            linear-gradient(155deg,rgba(30,29,53,.96),rgba(13,15,23,.98));
    }

    .ttc-stat--likes { grid-column: 2; grid-row: 1; }
    .ttc-stat--comments { grid-column: 2; grid-row: 2; }
    .ttc-stat--shares { grid-column: 2; grid-row: 3; }

    .ttc-stat--likes {
        background:
            radial-gradient(ellipse at 100% 0%,rgba(255,91,126,.13),transparent 58%),
            linear-gradient(145deg,rgba(31,18,29,.94),rgba(14,12,18,.98));
    }

    .ttc-stat--comments {
        background:
            radial-gradient(ellipse at 100% 0%,rgba(84,181,255,.14),transparent 58%),
            linear-gradient(145deg,rgba(17,26,38,.96),rgba(11,14,20,.98));
    }

    .ttc-stat--shares {
        background:
            radial-gradient(ellipse at 100% 0%,rgba(83,220,165,.13),transparent 58%),
            linear-gradient(145deg,rgba(17,30,30,.96),rgba(10,15,17,.98));
    }

    .ttc-view-motif {
        display: grid;
        gap: 12px;
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,.09);
    }

    .ttc-view-motif > div {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #8d93a7;
        font-size: 7px;
        font-weight: 850;
        letter-spacing: .15em;
    }

    .ttc-view-motif > div span:last-child { color: #c4bdff; }
    .ttc-view-motif svg { width: 100%; height: 94px; overflow: visible; opacity: .8; }
    .ttc-view-motif path { fill: none; stroke: url(#ttc-view-gradient); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; filter: drop-shadow(0 0 7px rgba(151,133,255,.48)); }

    .ttc-stat-head { margin: 0 0 12px; }

    .ttc-stat-label {
        color: #a4a9b7;
        font-size: 9px;
        letter-spacing: .16em;
    }

    .ttc-stat--views .ttc-stat-label { color: #c0b9ff; }

    .ttc-stat-value {
        margin: 0;
        color: #f7f6fc;
        font-size: clamp(32px,3.8vw,46px) !important;
        line-height: 1;
        font-weight: 790;
        letter-spacing: -.055em;
        white-space: nowrap;
        overflow: visible;
    }

    .ttc-stat--views .ttc-stat-value {
        margin-top: 38px;
        font-size: clamp(36px,4.2vw,52px) !important;
    }

    .ttc-stat--likes .ttc-stat-value,
    .ttc-stat--comments .ttc-stat-value,
    .ttc-stat--shares .ttc-stat-value { font-size: clamp(26px,2.8vw,34px) !important; }

    .ttc-stat--views .ttc-stat-badge img { filter: brightness(0) invert(1) !important; }

    .ttc-stat-value.odometer {
        height: 1em;
        line-height: 1;
        overflow: visible;
    }

    .ttc-stat-value.odometer .odometer-inside {
        display: inline-block;
        height: 1em;
        line-height: 1;
        white-space: nowrap;
    }

    .ttc-stat-value.odometer .odometer-digit,
    .ttc-stat-value.odometer .odometer-digit-spacer {
        height: 1em;
        line-height: 1;
        vertical-align: middle;
    }

    .ttc-stat-value.odometer .odometer-ribbon,
    .ttc-stat-value.odometer .odometer-ribbon-inner,
    .ttc-stat-value.odometer .odometer-value {
        line-height: 1;
    }

    .ttc-stat-value.odometer .odometer-formatting-mark {
        margin: 0 .025em;
        font-size: .64em;
        line-height: 1;
        vertical-align: middle;
        transform: translateY(.02em);
    }

    .ttc-stat-value.odometer.odometer-animating-up .odometer-ribbon-inner,
    .ttc-stat-value.odometer.odometer-animating-down.odometer-animating .odometer-ribbon-inner {
        transition-duration: 550ms !important;
        transition-timing-function: cubic-bezier(.16,1,.3,1);
    }

    @media (max-width: 980px) {
        .ttc-shell { width: min(calc(100% - 40px), 860px); }
        .ttc-hero { grid-template-columns: minmax(0,1fr) minmax(280px,.8fr); gap: 30px; min-height: 350px; }
        .ttc-title { font-size: clamp(70px,9.5vw,104px); }
        .ttc-result { grid-template-columns: 1fr; }
        .ttc-preview { display: grid; grid-template-columns: minmax(220px,.58fr) minmax(0,1fr); align-items: center; gap: 16px; }
        .ttc-preview-player { height: min(62vh,560px); min-height: 420px; }
        .ttc-video-meta { align-self: center; padding: 12px; }
        .ttc-stats { grid-template-columns: minmax(0,1.2fr) minmax(0,.8fr); }
    }

    @media (max-width: 680px) {
        .ttc-page { padding: 24px 0 70px; }
        .ttc-shell { width: min(calc(100% - 30px), 540px); }
        .ttc-hero { grid-template-columns: 1fr; gap: 24px; min-height: 0; margin-bottom: 24px; }
        .ttc-title { margin-top: 23px; font-size: clamp(68px,15vw,94px); }
        .ttc-subtitle { margin-top: 20px; font-size: 12px; }
        .ttc-hero-art { min-height: 250px; padding: 14px; }
        .ttc-hero-art-field { min-height: 170px; }
        .ttc-hero-art-field svg { max-height: 140px; }
        .ttc-search-wrap { margin-bottom: 18px; padding: 11px; }
        .ttc-search-heading { padding-bottom: 10px; }
        .ttc-search { grid-template-columns: 1fr; padding: 6px; }
        .ttc-input-shell { min-height: 50px; padding: 0 10px; }
        .ttc-search input { height: 48px; font-size: 11px; }
        .ttc-button { width: 100%; min-height: 48px; }
        .ttc-empty { min-height: 130px; grid-template-columns: 46px minmax(0,1fr); gap: 12px; padding: 20px 16px; }
        .ttc-empty-icon { width: 44px; height: 44px; font-size: 17px; }
        .ttc-empty strong { font-size: 14px; }
        .ttc-empty span { font-size: 9px; }
        .ttc-preview { display: block; }
        .ttc-preview-player { height: min(72vh,600px); min-height: 430px; }
        .ttc-video-meta { padding: 12px 5px 4px; }
        .ttc-dashboard { padding: 11px; }
        .ttc-dashboard-header { align-items: flex-start; flex-direction: column; gap: 10px; }
        .ttc-dashboard-meta { justify-items: start; max-width: 100%; text-align: left; }
        .ttc-stats { grid-template-columns: 1fr; grid-template-rows: auto; gap: 9px; }
        .ttc-stat--views,
        .ttc-stat--likes,
        .ttc-stat--comments,
        .ttc-stat--shares { grid-column: 1; grid-row: auto; min-height: 138px; }
        .ttc-stat--views { min-height: 170px; }
        .ttc-stat--views .ttc-stat-value { margin-top: 18px; font-size: clamp(36px,9vw,50px) !important; }
        .ttc-view-motif { gap: 8px; padding-top: 14px; }
        .ttc-view-motif svg { height: 48px; }
        .ttc-stat--likes .ttc-stat-value,
        .ttc-stat--comments .ttc-stat-value,
        .ttc-stat--shares .ttc-stat-value { font-size: clamp(26px,7vw,34px) !important; }
        .ttc-empty::after { right: 14px; width: 72px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .ttc-art-wave { animation: none; }
        .ttc-button,
        .ttc-stat { transition: none; }
    }

</style>
@endpush

@section('content')
<section class="ttc-page">
    <div class="ttc-shell">
        <header class="ttc-hero">
            <div class="ttc-hero-copy">
                <div class="ttc-eyebrow">
                    <span class="ttc-eyebrow-dot"></span>
                    Mashal Studio · Social Intelligence
                </div>

                <h1 class="ttc-title">
                    {{ __('Live') }}<br><span>{{ __('Count.') }}</span>
                </h1>

                <p class="ttc-subtitle">
                    {{ __('Volg publieke TikTok views, likes, comments en shares in één realtime dashboard. Nieuwe data wordt automatisch opnieuw opgehaald.') }}
                </p>
            </div>

            <div class="ttc-hero-art" aria-hidden="true">
                <div class="ttc-hero-art-top">
                    <span>PUBLIC VIDEO SIGNAL</span>
                    <span class="ttc-art-live">LIVE COUNT</span>
                </div>
                <div class="ttc-hero-art-field">
                    <div class="ttc-art-frame"></div>
                    <svg viewBox="0 0 520 210" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="ttc-wave-gradient" x1="0" x2="1">
                                <stop offset="0" stop-color="#75d9f2"/>
                                <stop offset=".52" stop-color="#9b8cff"/>
                                <stop offset="1" stop-color="#e78bef"/>
                            </linearGradient>
                        </defs>
                        <path class="ttc-art-trace" d="M0 105H520"/>
                        <path class="ttc-art-wave" d="M0 105C20 105 27 68 48 68S76 142 96 142 124 68 144 68 172 142 192 142 220 68 240 68 268 142 288 142 316 68 336 68 364 142 384 142 412 68 432 68 460 142 480 142 500 105 520 105"/>
                    </svg>
                    <span class="ttc-art-play">▶</span>
                    <span class="ttc-art-index">01 <i></i> SIGNAL</span>
                </div>
                <div class="ttc-hero-art-bottom">
                    <span>VIEWS</span><span>LIKES</span><span>COMMENTS</span><span>SHARES</span>
                </div>
            </div>
        </header>

        <div class="ttc-search-wrap">
            <div class="ttc-search-heading">
                <span class="ttc-search-index">01</span>
                <div>
                    <strong>{{ __('Start met een openbare video') }}</strong>
                    <span>{{ __('Plak de TikTok-link en open je live dashboard.') }}</span>
                </div>
            </div>
            <form class="ttc-search" method="POST" action="{{ route('tiktok-counter.lookup') }}">
                @csrf

                <label class="ttc-input-shell">
                    <span class="ttc-input-icon" aria-hidden="true">↗</span>
                    <input
                        type="url"
                        name="url"
                        value="{{ old('url', $videoUrl ?? '') }}"
                        placeholder="Plak een TikTok-video URL…"
                        autocomplete="off"
                        required
                        aria-label="TikTok video URL"
                    >
                </label>

                <button class="ttc-button" type="submit">
                    {{ __('Start Live Count') }}
                    <span>→</span>
                </button>
            </form>
        </div>

        @error('url')
            <div class="ttc-error">{{ $message }}</div>
        @enderror

        @isset($videoId)
            <script>
                window.__ttcInitialStatsPromise = fetch(
                    @json(route('tiktok-counter.livecounts-cards', ['videoId' => $videoId]))
                        + '?_=' + encodeURIComponent(String(Date.now())),
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Cache-Control': 'no-cache'
                        },
                        cache: 'no-store',
                        credentials: 'same-origin'
                    }
                ).then(function (response) {
                    if (!response.ok) {
                        throw new Error('Initial stats request failed');
                    }
                    return response.json();
                });
            </script>

            <div
                class="ttc-result"
                id="ttc-result"
                data-ui-build="20261007-earliest-stats-fetch-v11"
                data-video-id="{{ $videoId }}"
                data-video-url="{{ $videoUrl }}"
                data-direct-livecounts="1"
                data-livecounts-endpoint="{{ route('tiktok-counter.livecounts-cards', ['videoId' => $videoId]) }}"
            >
                <aside class="ttc-card ttc-preview">
                    <iframe
                        class="ttc-preview-player"
                        src="https://www.tiktok.com/player/v1/{{ $videoId }}"
                        title="TikTok video"
                        loading="eager"
                        allow="autoplay; encrypted-media; picture-in-picture"
                        allowfullscreen
                    ></iframe>

                    <div class="ttc-video-meta">
                        <div class="ttc-author">{{ __('TikTok video') }}</div>
                        <p class="ttc-video-title">
                            Video ID {{ $videoId }}
                        </p>
                    </div>
                </aside>

                <div class="ttc-card ttc-dashboard">
                                                            <header class="ttc-dashboard-header">
                                                                <div class="ttc-dashboard-label">
                                                                    <span>LIVE SESSION / 01</span>
                                                                    <strong>{{ __('Public video metrics') }}</strong>
                                                                </div>
                                                                <div class="ttc-dashboard-meta">
                                                                    <div class="ttc-dashboard-sync" aria-label="{{ __('Live Count status') }}">
                                                                        <i id="ttc-status-dot"></i>
                                                                        <span id="ttc-status-text">{{ __('Gegevens ophalen…') }}</span>
                                                                    </div>
                                                                    <span id="ttc-updated">{{ __('Wachten op eerste update') }}</span>
                                                                </div>
                                                            </header>
                                                            <div class="ttc-stats" id="ttc-livecounts-cards">
                        <div class="ttc-stat ttc-stat--views">
                            <div class="ttc-stat-head">
                                <div class="ttc-stat-label">{{ __('Views') }}</div>
                                <div class="ttc-stat-badge" aria-hidden="true">
                                    <img src="/icons/live-eye.svg?v=20261007-5" width="32" height="32" alt="">
                                </div>
                            </div>
                            <div class="ttc-stat-value ttc-loading" data-livecounts-stat="views">0</div>
                            <div class="ttc-view-motif" aria-hidden="true">
                                <div><span>COUNTER PULSE</span><span>LIVE SIGNAL</span></div>
                                <svg viewBox="0 0 420 90" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="ttc-view-gradient" x1="0" x2="1">
                                            <stop offset="0" stop-color="#75d9f2"/>
                                            <stop offset=".52" stop-color="#9b8cff"/>
                                            <stop offset="1" stop-color="#e78bef"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M0 45h28l12-1 9-12 9 25 12-36 13 48 11-25 12 1h34l12-1 9-10 9 19 11-31 13 43 12-20 12 1h34l12-1 9-13 9 22 12-35 13 48 11-24 13 1h28l12-1 9-11 9 20 11-30 13 40 11-18 12 1h18"/>
                                </svg>
                            </div>
                        </div>

                        <div class="ttc-stat ttc-stat--likes">
                            <div class="ttc-stat-head">
                                <div class="ttc-stat-label">{{ __('Likes') }}</div>
                                <div class="ttc-stat-badge" aria-hidden="true">
                                    <img src="/icons/live-heart.svg?v=20261007-4" width="32" height="32" alt="">
                                </div>
                            </div>
                            <div class="ttc-stat-value ttc-loading" data-livecounts-stat="likes">0</div>
                        </div>

                        <div class="ttc-stat ttc-stat--comments">
                            <div class="ttc-stat-head">
                                <div class="ttc-stat-label">{{ __('Comments') }}</div>
                                <div class="ttc-stat-badge" aria-hidden="true">
                                    <img src="/icons/live-comment.svg?v=20261007-5" width="32" height="32" alt="">
                                </div>
                            </div>
                            <div class="ttc-stat-value ttc-loading" data-livecounts-stat="comments">0</div>
                        </div>

                        <div class="ttc-stat ttc-stat--shares">
                            <div class="ttc-stat-head">
                                <div class="ttc-stat-label">{{ __('Shares') }}</div>
                                <div class="ttc-stat-badge" aria-hidden="true">
                                    <img src="/icons/live-share.svg?v=20261007-5" width="32" height="32" alt="">
                                </div>
                            </div>
                            <div class="ttc-stat-value ttc-loading" data-livecounts-stat="shares">0</div>
                        </div>
</div>

                                                                            </div>
            </div>
        @else
            <div class="ttc-empty">
                <div class="ttc-empty-icon" aria-hidden="true">◉</div>
                <strong>{{ __('Start een nieuwe Live Count') }}</strong>
                <span>
                    {{ __('Plak hierboven een openbare TikTok-video. Mashal Studio opent daarna automatisch het live dashboard.') }}
                </span>
            </div>
        @endisset
    </div>
</section>
@endsection

@isset($videoId)
@push('scripts')
<script>window.odometerOptions = { auto: false };</script>
<script src="/vendor/odometer/odometer.min.js?v=20261007-2"></script>
<script>
(function () {
    'use strict';

    var root = document.getElementById('ttc-result');
    if (!root) {
        return;
    }

    var statusText = document.getElementById('ttc-status-text');
    var statusDot = document.getElementById('ttc-status-dot');
    var updatedElement = document.getElementById('ttc-updated');
    var livecountsEndpoint = root.getAttribute('data-livecounts-endpoint') || '';
    var videoUrl = root.getAttribute('data-video-url') || '';
    var livecountsElements = {
        views: document.querySelector('[data-livecounts-stat="views"]'),
        likes: document.querySelector('[data-livecounts-stat="likes"]'),
        comments: document.querySelector('[data-livecounts-stat="comments"]'),
        shares: document.querySelector('[data-livecounts-stat="shares"]')
    };
    var livecountsTimer = null;
    var livecountsRequestInFlight = false;


    function odometerFormatted(value) {
        var number = Number(value);

        if (!isFinite(number)) {
            return null;
        }

        try {
            return Math.max(0, Math.round(number)).toLocaleString('nl-NL');
        } catch (error) {
            return String(Math.max(0, Math.round(number)));
        }
    }

    function buildOdometer(element, formatted, numericValue, animateInitial) {
        var chars = formatted.split('');
        var digitCount = 0;
        var fragment = document.createDocumentFragment();
        var digitSlots = [];
        var i;
        var ch;
        var slot;
        var reel;
        var n;
        var startDigit;
        var totalDigitCount = formatted.replace(/\D/g, '').length;

        element.textContent = '';
        element.classList.add('ttc-odometer');
        element.setAttribute('aria-label', formatted);

        for (i = 0; i < chars.length; i += 1) {
            ch = chars[i];

            if (/\d/.test(ch)) {
                slot = document.createElement('span');
                slot.className = 'ttc-odo-digit';
                slot.setAttribute('aria-hidden', 'true');

                reel = document.createElement('span');
                reel.className = 'ttc-odo-reel';

                for (n = 0; n < 40; n += 1) {
                    var digit = document.createElement('span');
                    digit.className = 'ttc-odo-number';
                    digit.textContent = String(n % 10);
                    reel.appendChild(digit);
                }

                slot.appendChild(reel);
                fragment.appendChild(slot);

                startDigit = Number(ch);
                var shouldRollInitially = animateInitial && digitCount >= totalDigitCount - 3;
                slot._odoIndex = shouldRollInitially ? 10 : 10 + startDigit;
                slot._odoDigit = shouldRollInitially ? 0 : startDigit;
                slot._odoReel = reel;
                slot._odoPlace = chars.length - i - 1;
                reel.style.setProperty(
                    '--odo-duration',
                    '1100ms'
                );
                reel.style.transform = 'translate3d(0,' + (-slot._odoIndex) + 'em,0)';

                digitSlots.push({
                    slot: slot,
                    target: startDigit
                });
                digitCount += 1;
            } else {
                var separator = document.createElement('span');
                separator.className = 'ttc-odo-separator';
                separator.setAttribute('aria-hidden', 'true');
                separator.textContent = ch;
                fragment.appendChild(separator);
            }
        }

        element.appendChild(fragment);
        element._odoFormatted = formatted;
        element._odoValue = numericValue;
        element._odoSlots = digitSlots.map(function (item) {
            return item.slot;
        });

        if (animateInitial) {
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    for (var j = Math.max(0, digitSlots.length - 3); j < digitSlots.length; j += 1) {
                        moveOdometerDigit(
                            digitSlots[j].slot,
                            digitSlots[j].target,
                            true,
                            j
                        );
                    }
                });
            });
        }
    }

    function moveOdometerDigit(slot, newDigit, goingUp, order) {
        var currentIndex = Number(slot._odoIndex);
        var currentDigit = Number(slot._odoDigit);
        var delta;
        var targetIndex;
        var reel = slot._odoReel;

        if (!reel || !isFinite(currentIndex)) {
            return;
        }

        if (goingUp) {
            delta = (newDigit - currentDigit + 10) % 10;
            targetIndex = currentIndex + delta;
        } else {
            delta = (currentDigit - newDigit + 10) % 10;
            targetIndex = currentIndex - delta;
        }

        if (targetIndex < 2 || targetIndex > 37) {
            reel.style.transition = 'none';
            currentIndex = 10 + currentDigit;
            slot._odoIndex = currentIndex;
            reel.style.transform = 'translate3d(0,' + (-currentIndex) + 'em,0)';
            reel.offsetHeight;
            reel.style.transition = '';
            targetIndex = goingUp
                ? currentIndex + ((newDigit - currentDigit + 10) % 10)
                : currentIndex - ((currentDigit - newDigit + 10) % 10);
        }

        reel.style.transitionDelay = String(Math.min(170, order * 85)) + 'ms';
        reel.style.transform = 'translate3d(0,' + (-targetIndex) + 'em,0)';

        slot._odoIndex = targetIndex;
        slot._odoDigit = newDigit;
    }

    function animateOdometer(element, value) {
        var numericValue = Number(value);
        var formatted;
        var oldFormatted;
        var oldValue;
        var oldDigits;
        var newDigits;
        var goingUp;
        var slots;
        var i;

        if (!element || !isFinite(numericValue)) {
            return;
        }

        numericValue = Math.max(0, Math.round(numericValue));
        formatted = odometerFormatted(numericValue);

        if (formatted === null) {
            return;
        }

        oldFormatted = element._odoFormatted;
        oldValue = Number(element._odoValue);

        if (!oldFormatted || !Array.isArray(element._odoSlots)) {
            buildOdometer(element, formatted, numericValue, true);
            element.classList.remove('ttc-loading');
            return;
        }

        if (oldValue === numericValue) {
            element.classList.remove('ttc-loading');
            return;
        }

        oldDigits = oldFormatted.replace(/\D/g, '');
        newDigits = formatted.replace(/\D/g, '');

        if (oldDigits.length !== newDigits.length) {
            buildOdometer(element, formatted, numericValue, true);
            element.classList.remove('ttc-loading');
            element.classList.remove('ttc-odo-flash');
            element.offsetHeight;
            element.classList.add('ttc-odo-flash');
            return;
        }

        slots = element._odoSlots;
        goingUp = !isFinite(oldValue) || numericValue >= oldValue;

        for (i = Math.max(0, slots.length - 3); i < slots.length && i < newDigits.length; i += 1) {
            moveOdometerDigit(
                slots[i],
                Number(newDigits.charAt(i)),
                goingUp,
                i
            );
        }

        element._odoFormatted = formatted;
        element._odoValue = numericValue;
        element.setAttribute('aria-label', formatted);
        element.classList.remove('ttc-loading');
        element.classList.remove('ttc-odo-flash');
        element.offsetHeight;
        element.classList.add('ttc-odo-flash');
    }

    function formatCount(value) {
        var number = Number(value);
        if (!isFinite(number)) {
            return '0';
        }
        try {
            return number.toLocaleString('en-US');
        } catch (error) {
            return String(number);
        }
    }
    function scheduleLivecounts() {
        if (livecountsTimer !== null) {
            window.clearTimeout(livecountsTimer);
        }
        livecountsTimer = window.setTimeout(loadLivecountsCards, 8000);
    }

    function applyLivecountsPayload(data) {
        var stats;
        var keys = ['views', 'likes', 'comments', 'shares'];
        var i;
        var key;
        var element;

        if (!data || data.success === false || !data.stats) {
            return false;
        }

        stats = data.stats;

        for (i = 0; i < keys.length; i += 1) {
            key = keys[i];
            element = livecountsElements[key];

            if (!element) {
                continue;
            }

            animateOdometer(element, stats[key]);
        }

        setStatus('Livecounts actief · Views, Likes, Comments en Shares', true);

        if (updatedElement) {
            updatedElement.textContent = 'Bijgewerkt ' + new Date().toLocaleTimeString('nl-NL');
        }

        return true;
    }

    function loadLivecountsCards() {
        var xhr;

        if (!livecountsEndpoint || livecountsRequestInFlight) {
            return;
        }

        livecountsRequestInFlight = true;

        xhr = new XMLHttpRequest();
        xhr.open(
            'GET',
            livecountsEndpoint
                + (livecountsEndpoint.indexOf('?') === -1 ? '?' : '&')
                + '_=' + encodeURIComponent(String(new Date().getTime())),
            true
        );
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('Cache-Control', 'no-cache');
        xhr.timeout = 40000;

        xhr.onreadystatechange = function () {
            var data;
            var stats;
            var keys = ['views', 'likes', 'comments', 'shares'];
            var i;
            var key;
            var element;

            if (xhr.readyState !== 4) {
                return;
            }

            livecountsRequestInFlight = false;

            if (xhr.status < 200 || xhr.status >= 300) {
                setStatus('Livecounts-data kon niet worden opgehaald', false);
                scheduleLivecounts();
                return;
            }

            try {
                data = JSON.parse(xhr.responseText || '{}');
            } catch (error) {
                setStatus('Ongeldige Livecounts-response', false);
                scheduleLivecounts();
                return;
            }

            if (!applyLivecountsPayload(data)) {
                setStatus(data && data.message ? data.message : 'Livecounts gaf geen stats terug', false);
            }

            scheduleLivecounts();
        };

        xhr.onerror = function () {
            livecountsRequestInFlight = false;
            setStatus('Netwerkfout bij Livecounts', false);
            scheduleLivecounts();
        };

        xhr.ontimeout = function () {
            livecountsRequestInFlight = false;
            setStatus('Livecounts ophalen duurde te lang', false);
            scheduleLivecounts();
        };

        xhr.send(null);
    }

    function setStatus(text, ok) {
        if (statusText) {
            statusText.textContent = text;
        }

        if (statusDot) {
            statusDot.style.background = ok === false ? '#ff8095' : '#6ee7a8';
            statusDot.style.boxShadow = ok === false
                ? '0 0 13px rgba(255,128,149,.55)'
                : '0 0 13px rgba(110,231,168,.62)';
        }
    }

    if (
        window.__ttcInitialStatsPromise
        && typeof window.__ttcInitialStatsPromise.then === 'function'
    ) {
        window.__ttcInitialStatsPromise
            .then(function (data) {
                if (applyLivecountsPayload(data)) {
                    scheduleLivecounts();
                    return;
                }

                loadLivecountsCards();
            })
            .catch(function () {
                loadLivecountsCards();
            });
    } else {
        loadLivecountsCards();
    }

    window.addEventListener('beforeunload', function () {
        if (livecountsTimer !== null) {
            window.clearTimeout(livecountsTimer);
        }
    });
}());
</script>
@endpush
@endisset
