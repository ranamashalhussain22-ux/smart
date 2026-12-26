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

    .livehub-section-head {
        margin-bottom: 22px;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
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

    .livehub-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 13px;
    }

    .livehub-tool {
        --tool-accent: #d3b18a;
        min-width: 0;
        min-height: 280px;
        padding: 22px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--hub-line);
        border-radius: 16px;
        color: inherit;
        background: linear-gradient(145deg, #141616, #0f1111 75%);
        text-decoration: none;
        transition: transform .22s ease, border-color .22s ease, background .22s ease;
    }

    .livehub-tool::before {
        position: absolute;
        top: 16px;
        bottom: 16px;
        left: 0;
        width: 2px;
        background: var(--tool-accent);
        opacity: .7;
        content: "";
        transition: opacity .2s ease, width .2s ease;
    }

    .livehub-tool--audio { --tool-accent: #d3b18a; }
    .livehub-tool--download { --tool-accent: #85d4cd; }
    .livehub-tool--creator { --tool-accent: #b6dce0; }
    .livehub-tool--youtube { --tool-accent: #ff666b; }
    .livehub-tool--tiktok { --tool-accent: #8fd7c5; }
    .livehub-tool--video { --tool-accent: #e2b875; }
    .livehub-tool--analytics { --tool-accent: #b9c9a4; }

    .livehub-tool:hover {
        transform: translateY(-4px);
        border-color: rgba(211,177,138,.35);
        background: linear-gradient(145deg, #191b1a, #111313 78%);
    }

    .livehub-tool:hover::before { width: 3px; opacity: 1; }

    .livehub-tool:focus-visible {
        outline: 2px solid var(--tool-accent);
        outline-offset: 3px;
    }

    .livehub-tool-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .livehub-icon-wrap {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        color: var(--tool-accent);
        background: rgba(255,255,255,.025);
        border: 1px solid rgba(255,255,255,.08);
    }

    .livehub-icon-wrap > span {
        color: var(--tool-accent);
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    .livehub-icon-wrap img {
        width: 27px;
        height: 27px;
        display: block;
        object-fit: contain;
    }

    .livehub-tool--tiktok .livehub-icon-wrap img[src*="live-eye"] { filter: invert(1); }

    .livehub-live {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--tool-accent);
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .livehub-live i {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--tool-accent);
    }

    .livehub-tool h3 {
        margin: 22px 0 0;
        color: #f3efe8;
        font-size: clamp(19px, 2vw, 23px);
        line-height: 1.12;
        font-weight: 780;
        letter-spacing: -.045em;
    }

    .livehub-tool p {
        margin: 9px 0 0;
        max-width: 460px;
        color: #97958e;
        font-size: 10px;
        line-height: 1.75;
    }

    .livehub-metrics {
        margin-top: auto;
        padding-top: 20px;
        padding-right: 40px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .livehub-metrics span {
        padding: 5px 7px;
        border: 1px solid rgba(255,255,255,.075);
        border-radius: 6px;
        color: #aaa79f;
        background: rgba(255,255,255,.02);
        font-size: 7px;
        font-weight: 750;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .livehub-arrow {
        position: absolute;
        right: 20px;
        bottom: 19px;
        display: grid;
        width: 32px;
        height: 32px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        color: var(--tool-accent);
        font-size: 16px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .livehub-tool:hover .livehub-arrow {
        transform: translate(2px, -2px);
        border-color: var(--tool-accent);
    }

    @media (max-width: 1050px) {
        .livehub-grid {
            grid-template-columns: repeat(2, minmax(0,1fr));
        }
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

        .livehub-section-head {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }

        .livehub-grid {
            grid-template-columns: 1fr;
        }

        .livehub-tool {
            min-height: 252px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .livehub-tool, .livehub-arrow { transition: none; }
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

        <div class="livehub-section-head">
            <div>
                <span class="livehub-section-kicker">SOCIAL TOOLKIT · 10 TOOLS</span>
                <h2>{{ __('Choose a social tool') }}</h2>
            </div>
            <p>{{ __('TikTok & YouTube tools') }}</p>
        </div>

        <div class="livehub-grid">
            <a class="livehub-tool livehub-tool--audio" href="{{ route('vocal-remover.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap"><span aria-hidden="true">♫</span></div>
                    <div class="livehub-live"><i></i> {{ __('Audio Tool') }}</div>
                </div>
                <h3>Vocal Remover</h3>
                <p>{{ __('Haal zang uit muziek voor een karaoke/instrumentale versie of isoleer de vocals voor je eigen covers en remixes.') }}</p>
                <div class="livehub-metrics"><span>Instrumental</span><span>Acapella</span><span>Audio Splitter</span><span>Free tool</span></div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>
            <a class="livehub-tool livehub-tool--download" href="{{ route('tiktok-downloader.index') }}">
                <div class="livehub-tool-top"><div class="livehub-icon-wrap"><span aria-hidden="true">↓</span></div><div class="livehub-live"><i></i> {{ __('Download tool') }}</div></div>
                <h3>TikTok Downloader</h3>
                <p>{{ __('Plak een openbare TikTok-link en download MP4-video, MP3-audio of fotoposts wanneer beschikbaar.') }}</p>
                <div class="livehub-metrics"><span>MP4</span><span>HD</span><span>MP3</span><span>Photos</span></div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>
            <a class="livehub-tool livehub-tool--creator" href="{{ route('tiktok-studio.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap"><span aria-hidden="true">♫</span></div>
                    <div class="livehub-live"><i></i> {{ __('Creator tool') }}</div>
                </div>
                <h3>TikTok Upload Studio</h3>
                <p>{{ __('Upload een videoconcept, voeg je eigen muziek toe en ga verder met favoriete TikTok-geluiden en publiceren in TikTok.') }}</p>
                <div class="livehub-metrics"><span>Video</span><span>Audio</span><span>Hashtags</span><span>TikTok inbox</span></div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>

            <a class="livehub-tool livehub-tool--youtube" href="{{ route('youtube-subscribers.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <span aria-hidden="true">▶</span>
                    </div>
                    <div class="livehub-live"><i></i> {{ __('Live') }}</div>
                </div>
                <h3>{{ __('YouTube Live Subscribers') }}</h3>
                <p>{{ __('Zoek een YouTube-kanaal en volg abonnees, weergaven en video\'s met een automatisch vernieuwende teller.') }}</p>
                <div class="livehub-metrics">
                    <span>{{ __('Subscribers') }}</span>
                    <span>{{ __('Views') }}</span>
                    <span>{{ __('Videos') }}</span>
                    <span>{{ __('Goal') }}</span>
                </div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>

            <a class="livehub-tool livehub-tool--youtube" href="{{ route('youtube-views.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <span aria-hidden="true">▶</span>
                    </div>
                    <div class="livehub-live"><i></i> {{ __('Live') }}</div>
                </div>
                <h3>{{ __('YouTube Live Views') }}</h3>
                <p>
                    {{ __('Zoek een YouTube-video of plak de URL en volg views, likes, dislikes en comments met een automatisch vernieuwende teller.') }}
                </p>
                <div class="livehub-metrics">
                    <span>{{ __('Views') }}</span>
                    <span>{{ __('Likes') }}</span>
                    <span>{{ __('Dislikes') }}</span>
                    <span>{{ __('Comments') }}</span>
                </div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>

            <a class="livehub-tool livehub-tool--tiktok" href="{{ route('tiktok-follower-counter.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <img src="/icons/follower-followers.svg?v=1" alt="">
                    </div>
                    <div class="livehub-live"><i></i> {{ __('Live') }}</div>
                </div>

                <h3>{{ __("TikTok Live Followers") }}</h3>
                <p>
                    {{ __('Volg de follower count van een publiek TikTok-account samen met likes, following en het aantal videos.') }}
                </p>

                <div class="livehub-metrics">
                    <span>{{ __('Followers') }}</span>
                    <span>{{ __('Likes') }}</span>
                    <span>{{ __('Following') }}</span>
                    <span>{{ __('Videos') }}</span>
                </div>

                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>

            <a class="livehub-tool livehub-tool--tiktok" href="{{ route('tiktok-counter.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <img src="/icons/live-eye.svg?v=20261007-5" alt="">
                    </div>
                    <div class="livehub-live"><i></i> {{ __('Live') }}</div>
                </div>

                <h3>{{ __('TikTok Video Live Views') }}</h3>
                <p>
                    {{ __('Open een publieke TikTok-video en volg views, likes, comments en shares met de live odometer.') }}
                </p>

                <div class="livehub-metrics">
                    <span>{{ __('Views') }}</span>
                    <span>{{ __('Likes') }}</span>
                    <span>{{ __('Comments') }}</span>
                    <span>{{ __('Shares') }}</span>
                </div>

                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>



            <a class="livehub-tool livehub-tool--video" href="{{ route('video-optimizer.index') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <span aria-hidden="true">⚡</span>
                    </div>
                    <div class="livehub-live"><i></i> {{ __('Video Tool') }}</div>
                </div>
                <h3>{{ __('TikTok Video Optimizer') }}</h3>
                <p>{{ __('Optimaliseer je eigen MP4/MOV-video met behoud van de originele frames, of gebruik FFmpeg voor een compatibele H.264-export.') }}</p>
                <div class="livehub-metrics">
                    <span>MP4 / MOV</span>
                    <span>H.264 / HEVC</span>
                    <span>{{ __('Original') }} / FFmpeg</span>
                    <span>{{ __('Download') }}</span>
                </div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>

            <a class="livehub-tool livehub-tool--analytics" href="{{ route('tiktok-analytics.video') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <span aria-hidden="true">▤</span>
                    </div>
                    <div class="livehub-live"><i></i> Analytics</div>
                </div>
                <h3>{{ __('TikTok Video Analyzer') }}</h3>
                <p>{{ __('Plak een TikTok-videolink en bekijk openbare views, likes, reacties en beschikbare videometadata zoals resolutie en FPS.') }}</p>
                <div class="livehub-metrics">
                    <span>{{ __('Views') }}</span>
                    <span>{{ __('Engagement') }}</span>
                    <span>{{ __('Resolution') }}</span>
                    <span>{{ __("FPS") }}</span>
                </div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>

            <a class="livehub-tool livehub-tool--analytics" href="{{ route('tiktok-analytics.times') }}">
                <div class="livehub-tool-top">
                    <div class="livehub-icon-wrap">
                        <span aria-hidden="true">◷</span>
                    </div>
                    <div class="livehub-live"><i></i> v2.0</div>
                </div>
                <h3>{{ __('Best Upload Times') }}</h3>
                <p>{{ __('Voer je TikTok-gebruikersnaam in en ontdek op welke dagen en tijden jouw openbare video’s de meeste weergaven haalden.') }}</p>
                <div class="livehub-metrics">
                    <span>{{ __('TikTok Username') }}</span>
                    <span>{{ __('Best Hours') }}</span>
                    <span>{{ __('7-Day Heatmap') }}</span>
                </div>
                <span class="livehub-arrow" aria-hidden="true">→</span>
            </a>


        </div>
    </div>
</section>
@endsection
