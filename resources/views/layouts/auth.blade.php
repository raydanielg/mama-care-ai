<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MamaCare AI') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="mc-auth-body">
    <div class="mc-auth-shell">
        <div class="mc-auth-card">
            <!-- Column 1: Auth Form -->
            <div class="mc-auth-left">
                <div class="mc-auth-topbar">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                        <i class="bi bi-arrow-left"></i> Home
                    </a>
                </div>

                <div class="mc-auth-form-container">
                    <div class="mc-auth-brand">
                        <img src="{{ asset('logo.jpeg') }}" alt="MamaCare AI" class="mc-auth-logo">
                        <div>
                            <div class="mc-auth-brand-name">{{ config('app.name', 'MamaCare AI') }}</div>
                            <div class="mc-auth-brand-tagline">Saving Mothers, Securing Futures</div>
                        </div>
                    </div>

                    <div class="mc-auth-form-header">
                        <h1 class="mc-auth-form-title">@yield('auth_title')</h1>
                        <p class="mc-auth-form-subtitle">@yield('auth_subtitle')</p>
                    </div>

                    @yield('content')

                    <div class="mt-5 text-center text-muted small">
                        &copy; {{ date('Y') }} MamaCare AI. All Rights Reserved.
                    </div>
                </div>
            </div>

            <!-- Column 2: Branding & Typewriter -->
            @php
                $authImages = [
                    asset('african-pregnant-woman-touching-her-weeks-belly_926199-4370173.jpg'),
                    asset('black-pregnant-women-posing_23-2151446109.jpg'),
                    asset('black-pregnant-women-posing_23-2151446162.jpg'),
                    asset('pregnant-african-american-female-protective-face-mask-gesturing-thumbs-up-sign_181624-35002.jpg'),
                    asset('side-view-woman-wearing-native-attire_23-2150397373.jpg'),
                    asset('young-african-pregnant-woman-having-tender-moment-touching-her-belly-outdoor-city-park-focus-hands-holding_166273-1978.jpg')
                ];
                $randomImage = $authImages[array_rand($authImages)];
            @endphp
            <div class="mc-auth-right" style="background-image: url('{{ $randomImage }}');">
                <div class="lang-switcher">
                    <a href="?lang=en" class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                    <a href="?lang=sw" class="lang-btn {{ app()->getLocale() == 'sw' ? 'active' : '' }}">SW</a>
                </div>

                <div class="mc-auth-right-content">
                    <div id="typewriter" class="mc-auth-typewriter"></div>
                    <div class="opacity-75 small text-white">MamaCare AI Ecosystem</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const texts = [
            "Saving Mothers, Securing Futures.",
            "Kuokoa Mama, Kulinda Kesho.",
            "Maternal Health Support, Anywhere.",
            "Huduma ya Afya ya Uzazi, Popote.",
            "Technology for a Safer Journey.",
            "Teknolojia kwa Safari Salama."
        ];

        let count = 0;
        let index = 0;
        let currentText = "";
        let letter = "";

        (function type() {
            if (count === texts.length) {
                count = 0;
            }
            currentText = texts[count];
            letter = currentText.slice(0, ++index);

            document.getElementById("typewriter").innerHTML = letter + '<span class="typewriter-cursor"></span>';
            
            if (letter.length === currentText.length) {
                setTimeout(() => {
                    index = 0;
                    count++;
                    setTimeout(type, 500);
                }, 2000);
            } else {
                setTimeout(type, 100);
            }
        }());
    </script>
</body>
</html>
