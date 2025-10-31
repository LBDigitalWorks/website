<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Elvarg Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&display=swap" rel="stylesheet">

        <!-- Elvarg Styles -->
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="auth-page">
            <!-- Background -->
            <div class="auth-page__background"></div>

            <!-- Content -->
            <div class="auth-page__content">
                <div class="auth-card">
                    <!-- Logo -->
                    <div class="auth-card__logo">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('images/logo.webp') }}" alt="{{ config('app.name', 'Elvarg') }}" class="logo-large"/>
                        </a>
                        <h1 class="auth-card__title">{{ config('app.name', 'Elvarg') }}</h1>
                    </div>

                    <!-- Form Content -->
                    <div class="auth-card__body">
                        {{ $slot }}
                    </div>

                    <!-- Footer Link -->
                    <div class="auth-card__footer">
                        <a href="{{ url('/') }}" class="auth-link">← Back to Home</a>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .auth-page {
                min-height: 100vh;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }

            .auth-page__background {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, #0f0a1e 0%, #1a0f2e 50%, #2d1b4e 100%);
                z-index: 0;
            }

            .auth-page__background::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background:
                    radial-gradient(circle at 20% 30%, rgba(155, 92, 255, 0.15) 0%, transparent 50%),
                    radial-gradient(circle at 80% 70%, rgba(155, 92, 255, 0.1) 0%, transparent 50%);
            }

            .auth-page__content {
                position: relative;
                z-index: 1;
                width: 100%;
                max-width: 480px;
            }

            .auth-card {
                background: var(--panel);
                border: 1px solid var(--border);
                border-radius: 20px;
                padding: 3rem;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5),
                            0 0 0 1px rgba(155, 92, 255, 0.2);
                backdrop-filter: blur(10px);
            }

            .auth-card__logo {
                text-align: center;
                margin-bottom: 2.5rem;
            }

            .logo-large {
                width: 80px;
                height: 80px;
                margin: 0 auto 1rem auto;
                display: block;
            }

            .auth-card__title {
                font-family: 'Cinzel', serif;
                font-size: 2rem;
                font-weight: 700;
                color: var(--text);
                margin: 0;
                background: linear-gradient(135deg, #ffffff 0%, var(--brand) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .auth-card__body {
                margin-bottom: 2rem;
            }

            .auth-card__footer {
                text-align: center;
                padding-top: 1.5rem;
                border-top: 1px solid var(--border);
            }

            .auth-link {
                color: var(--brand);
                text-decoration: none;
                font-weight: 600;
                transition: color 0.2s ease;
            }

            .auth-link:hover {
                color: #b87fff;
            }

            /* Form Styling */
            .auth-card__body label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 600;
                color: var(--text);
                font-size: 0.95rem;
            }

            .auth-card__body input[type="email"],
            .auth-card__body input[type="password"],
            .auth-card__body input[type="text"] {
                width: 100%;
                padding: 0.875rem 1rem;
                background: var(--panel-2);
                border: 1px solid var(--border);
                border-radius: 10px;
                color: var(--text);
                font-size: 1rem;
                transition: all 0.2s ease;
            }

            .auth-card__body input:focus {
                outline: none;
                border-color: var(--brand);
                box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
            }

            .auth-card__body .form-group {
                margin-bottom: 1.5rem;
            }

            .auth-card__body .checkbox-group {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1.5rem;
            }

            .auth-card__body input[type="checkbox"] {
                width: 18px;
                height: 18px;
                accent-color: var(--brand);
                cursor: pointer;
            }

            .auth-card__body .checkbox-label {
                color: var(--muted);
                font-size: 0.95rem;
                cursor: pointer;
            }

            .auth-card__body .error-message {
                color: #ff4444;
                font-size: 0.875rem;
                margin-top: 0.5rem;
            }

            .auth-card__body .status-message {
                background: rgba(76, 175, 80, 0.1);
                border: 1px solid #4caf50;
                color: #4caf50;
                padding: 0.875rem;
                border-radius: 8px;
                margin-bottom: 1.5rem;
                font-size: 0.95rem;
            }

            .form-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 1.5rem;
            }

            .forgot-link {
                color: var(--brand);
                text-decoration: none;
                font-size: 0.9rem;
                transition: color 0.2s ease;
            }

            .forgot-link:hover {
                color: #b87fff;
            }

            @media (max-width: 640px) {
                .auth-page {
                    padding: 1rem;
                }

                .auth-card {
                    padding: 2rem 1.5rem;
                }

                .logo-large {
                    width: 64px;
                    height: 64px;
                }

                .auth-card__title {
                    font-size: 1.5rem;
                }
            }
        </style>
    </body>
</html>
