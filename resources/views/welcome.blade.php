<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Instrument Sans', sans-serif;
                background-color: #fdfdfc;
                color: #1b1b18;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
                flex-direction: column;
            }

            @media (prefers-color-scheme: dark) {
                body {
                    background-color: #0a0a0a;
                    color: #ededec;
                }
            }

            /* Header */
            .header {
                width: 100%;
                max-width: 335px;
                margin-bottom: 1.5rem;
                font-size: 0.875rem;
            }

            @media (min-width: 1024px) {
                .header {
                    max-width: 896px;
                }
            }

            .nav {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 1rem;
            }

            .nav-link {
                display: inline-block;
                padding: 0.375rem 1.25rem;
                border: 1px solid transparent;
                border-radius: 0.25rem;
                font-size: 0.875rem;
                line-height: 1.5;
                text-decoration: none;
                color: #1b1b18;
            }

            .nav-link:hover {
                border-color: rgba(25, 20, 0, 0.21);
            }

            .nav-link-outline {
                border-color: rgba(25, 20, 0, 0.21);
            }

            .nav-link-outline:hover {
                border-color: rgba(25, 21, 1, 0.29);
            }

            @media (prefers-color-scheme: dark) {
                .nav-link {
                    color: #ededec;
                }
                .nav-link:hover {
                    border-color: #3e3e3a;
                }
                .nav-link-outline {
                    border-color: #3e3e3a;
                }
                .nav-link-outline:hover {
                    border-color: #62605b;
                }
            }

            /* Main wrapper */
            .main-wrapper {
                display: flex;
                flex-direction: column-reverse;
                width: 100%;
                max-width: 335px;
            }

            @media (min-width: 1024px) {
                .main-wrapper {
                    flex-direction: row;
                    max-width: 896px;
                }
            }

            /* Content panel */
            .content-panel {
                flex: 1;
                padding: 1.5rem 1.5rem 3rem;
                background: #ffffff;
                border-radius: 0 0 0.5rem 0.5rem;
                box-shadow: inset 0 0 0 1px rgba(26, 26, 0, 0.16);
                font-size: 13px;
                line-height: 20px;
            }

            @media (min-width: 1024px) {
                .content-panel {
                    padding: 3rem 5rem;
                    border-radius: 0.5rem 0 0 0.5rem;
                }
            }

            @media (prefers-color-scheme: dark) {
                .content-panel {
                    background: #161615;
                    color: #ededec;
                    box-shadow: inset 0 0 0 1px rgba(255, 250, 237, 0.18);
                }
            }

            .content-panel h1 {
                font-weight: 500;
                margin-bottom: 0.25rem;
                font-size: inherit;
            }

            .content-panel .subtitle {
                color: #706f6c;
                margin-bottom: 0.5rem;
            }

            @media (prefers-color-scheme: dark) {
                .content-panel .subtitle {
                    color: #a1a09a;
                }
            }

            /* Feature list */
            .feature-list {
                display: flex;
                flex-direction: column;
                margin-bottom: 1rem;
                list-style: none;
            }

            @media (min-width: 1024px) {
                .feature-list {
                    margin-bottom: 1.5rem;
                }
            }

            .feature-item {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 0.5rem 0;
                position: relative;
            }

            .feature-item::before {
                content: '';
                position: absolute;
                top: 0;
                bottom: 0;
                left: 0.4rem;
                border-left: 1px solid #e3e3e0;
            }

            .feature-item:last-child::before {
                top: 0;
                bottom: 50%;
            }

            .feature-item:first-child::before {
                top: 50%;
                bottom: 0;
            }

            @media (prefers-color-scheme: dark) {
                .feature-item::before {
                    border-color: #3e3e3a;
                }
            }

            .bullet-wrapper {
                position: relative;
                padding: 0.25rem 0;
                background: #ffffff;
            }

            @media (prefers-color-scheme: dark) {
                .bullet-wrapper {
                    background: #161615;
                }
            }

            .bullet {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 0.875rem;
                height: 0.875rem;
                border-radius: 50%;
                background: #fdfdfc;
                border: 1px solid #e3e3e0;
                box-shadow: 0 0 1px rgba(0,0,0,0.03), 0 1px 2px rgba(0,0,0,0.06);
            }

            @media (prefers-color-scheme: dark) {
                .bullet {
                    background: #161615;
                    border-color: #3e3e3a;
                }
            }

            .bullet-dot {
                width: 0.375rem;
                height: 0.375rem;
                border-radius: 50%;
                background: #dbdbd7;
            }

            @media (prefers-color-scheme: dark) {
                .bullet-dot {
                    background: #3e3e3a;
                }
            }

            .feature-link {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                font-weight: 500;
                text-decoration: underline;
                text-underline-offset: 4px;
                color: #f53003;
                margin-left: 0.25rem;
            }

            @media (prefers-color-scheme: dark) {
                .feature-link {
                    color: #ff4433;
                }
            }

            .feature-link svg {
                width: 0.625rem;
                height: 0.625rem;
            }

            /* Button */
            .btn {
                display: inline-block;
                padding: 0.375rem 1.25rem;
                background: #1b1b18;
                border: 1px solid #000000;
                border-radius: 0.25rem;
                color: #ffffff;
                font-size: 0.875rem;
                line-height: 1.5;
                text-decoration: none;
            }

            .btn:hover {
                background: #000000;
                border-color: #000000;
            }

            @media (prefers-color-scheme: dark) {
                .btn {
                    background: #eeeeec;
                    border-color: #eeeeec;
                    color: #1c1c1a;
                }
                .btn:hover {
                    background: #ffffff;
                    border-color: #ffffff;
                }
            }

            .btn-group {
                display: flex;
                gap: 0.75rem;
            }

            /* Image panel - using CSS shapes instead of SVG */
            .image-panel {
                background: #fff2f2;
                position: relative;
                border-radius: 0.5rem 0.5rem 0 0;
                aspect-ratio: 335/376;
                width: 100%;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            @media (min-width: 1024px) {
                .image-panel {
                    border-radius: 0 0.5rem 0.5rem 0;
                    aspect-ratio: auto;
                    width: 438px;
                    flex-shrink: 0;
                }
            }

            @media (prefers-color-scheme: dark) {
                .image-panel {
                    background: #1d0002;
                }
            }

            /* Simple Laravel-inspired logo using CSS */
            .logo {
                width: 80%;
                max-width: 300px;
                display: flex;
                flex-direction: column;
                align-items: center;
                padding: 2rem;
                opacity: 0.9;
                transition: all 0.75s ease;
            }

            .logo-text {
                font-size: 3.5rem;
                font-weight: 700;
                color: #f53003;
                letter-spacing: -0.02em;
                line-height: 1;
            }

            .logo-text span {
                display: inline-block;
            }

            .logo-text .highlight {
                color: #1b1b18;
            }

            @media (prefers-color-scheme: dark) {
                .logo-text {
                    color: #f61500;
                }
                .logo-text .highlight {
                    color: #ededec;
                }
            }

            .logo-subtitle {
                font-size: 0.75rem;
                color: #706f6c;
                margin-top: 0.5rem;
                letter-spacing: 0.2em;
                text-transform: uppercase;
            }

            @media (prefers-color-scheme: dark) {
                .logo-subtitle {
                    color: #a1a09a;
                }
            }

            /* Decorative shape behind logo */
            .logo-shape {
                width: 120px;
                height: 120px;
                border: 3px solid rgba(245, 48, 3, 0.15);
                border-radius: 50%;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                animation: pulse 3s ease-in-out infinite;
            }

            .logo-shape::after {
                content: '';
                position: absolute;
                top: -20px;
                left: -20px;
                right: -20px;
                bottom: -20px;
                border: 2px solid rgba(245, 48, 3, 0.08);
                border-radius: 50%;
            }

            @media (prefers-color-scheme: dark) {
                .logo-shape {
                    border-color: rgba(246, 21, 0, 0.2);
                }
                .logo-shape::after {
                    border-color: rgba(246, 21, 0, 0.1);
                }
            }

            @keyframes pulse {
                0%, 100% { transform: translate(-50%, -50%) scale(1); }
                50% { transform: translate(-50%, -50%) scale(1.05); }
            }

            /* Simple decorative dots */
            .dot-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 0.5rem;
                position: absolute;
                bottom: 2rem;
                right: 2rem;
                opacity: 0.3;
            }

            .dot-grid span {
                width: 6px;
                height: 6px;
                background: #f53003;
                border-radius: 50%;
            }

            @media (prefers-color-scheme: dark) {
                .dot-grid span {
                    background: #f61500;
                }
            }

            .image-overlay {
                position: absolute;
                inset: 0;
                border-radius: 0.5rem 0.5rem 0 0;
                box-shadow: inset 0 0 0 1px rgba(26, 26, 0, 0.16);
                pointer-events: none;
            }

            @media (min-width: 1024px) {
                .image-overlay {
                    border-radius: 0 0.5rem 0.5rem 0;
                }
            }

            @media (prefers-color-scheme: dark) {
                .image-overlay {
                    box-shadow: inset 0 0 0 1px rgba(255, 250, 237, 0.18);
                }
            }

            .hidden {
                display: none;
            }

            @media (min-width: 1024px) {
                .lg-block {
                    display: block;
                }
            }
        </style>
    @endif
</head>
<body>
    <!-- Header -->
    <header class="header">
        @if (Route::has('login'))
            <nav class="nav">
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link nav-link-outline">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link nav-link-outline">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- Main content -->
    <div class="main-wrapper">
        <!-- Content panel -->
        <div class="content-panel">
            <h1>Let's get started</h1>
            <p class="subtitle">Laravel has an incredibly rich ecosystem.<br>We suggest starting with the following.</p>

            <ul class="feature-list">
                <li class="feature-item">
                    <span class="bullet-wrapper">
                        <span class="bullet">
                            <span class="bullet-dot"></span>
                        </span>
                    </span>
                    <span>
                        Read the
                        <a href="https://laravel.com/docs" target="_blank" class="feature-link">
                            <span>Documentation</span>
                            <svg viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001" stroke="currentColor" stroke-linecap="square"/>
                            </svg>
                        </a>
                    </span>
                </li>
                <li class="feature-item">
                    <span class="bullet-wrapper">
                        <span class="bullet">
                            <span class="bullet-dot"></span>
                        </span>
                    </span>
                    <span>
                        Watch video tutorials at
                        <a href="https://laracasts.com" target="_blank" class="feature-link">
                            <span>Laracasts</span>
                            <svg viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001" stroke="currentColor" stroke-linecap="square"/>
                            </svg>
                        </a>
                    </span>
                </li>
            </ul>

            <div class="btn-group">
                <a href="https://cloud.laravel.com" target="_blank" class="btn">
                    Deploy now
                </a>
            </div>
        </div>

        <!-- Image panel - using CSS design instead of complex SVG -->
        <div class="image-panel">
            <!-- Decorative shape -->
            <div class="logo-shape"></div>

            <!-- Simple logo -->
            <div class="logo">
                <div class="logo-text">
                    <span class="highlight">L</span>aravel
                </div>
                <div class="logo-subtitle">PHP Framework</div>
            </div>

            <!-- Decorative dots -->
            <div class="dot-grid">
                <span></span><span></span><span></span>
                <span></span><span></span><span></span>
                <span></span><span></span><span></span>
            </div>

            <div class="image-overlay"></div>
        </div>
    </div>

    @if (Route::has('login'))
        <div style="height:3.625rem; display:none;" class="lg-block"></div>
    @endif
</body>
</html>