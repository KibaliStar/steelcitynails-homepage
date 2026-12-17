<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Nageldesign Studio') - Steelcitynails Eisenhüttenstadt</title>
    <meta name="description" content="@yield('description', 'Steelcitynails dein Nagelstudio in Eisenhüttenstadt - professionelles Nageldesign und faire Preise.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Nageldesign Studio') - Steelcitynails Eisenhüttenstadt">
    <meta property="og:description" content="@yield('description', 'Steelcitynails dein Nagelstudio in Eisenhüttenstadt - professionelles Nageldesign und faire Preise.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#000000">
    @yield('styles')
    <script type="application/ld+json">
        {
        "@@context": "https://schema.org",
        "@@type": ["NailSalon", "LocalBusiness"],
        "name": "Steelcitynails Eisenhüttenstadt",
        "address": {
            "@@type": "PostalAddress",
            "addressLocality": "Eisenhüttenstadt",
            "addressCountry": "DE"
        },
        "url": "{{ url('/') }}"
        }
    </script>
    <script>
        function trackPageView() {
            const trackingData = {
                website: 'nageldesign',
                url: window.location.pathname + window.location.search,
                referrer: document.referrer || 'direct',
                device: window.innerWidth < 768 ? 'mobile' : (window.innerWidth < 1024 ? 'tablet' : 'desktop')
            };
            const endpoint = 'https://seoexpert.trinkbecherdepot.de/track.php';
            const params = new URLSearchParams(trackingData);
            if (navigator.sendBeacon) {
                navigator.sendBeacon(endpoint, params);
            } else {
                fetch(endpoint, {
                    method: 'POST',
                    body: params
                });
            }
        }

        // 1. Normales Laden der Seite
        document.addEventListener('DOMContentLoaded', trackPageView);

        // 2. Rückkehr aus dem bfcache (Browser-Zurück-Button)
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                trackPageView();
            }
        });
    </script>
    @cookieconsentscripts
</head>

<body>
    <nav>
        @include('partials.nav')
    </nav>
    <main>
        @yield('content')
    </main>
    <footer>
        @include('partials.footer')
    </footer>
    @cookieconsentview
    @spamprotectKey
    @spamprotectJs

    @yield('scripts')
    {{-- APARTE Chatbot --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/@aparte/n8n-chat@1.1.11/dist/style.css" rel="stylesheet" />
    <script type="module">
        import {
            createChat
        } from 'https://cdn.jsdelivr.net/npm/@aparte/n8n-chat@1.1.11/dist/cdn/n8n-chat.js';

        createChat({
            webhookUrl: 'https://n8n.trinkbecherdepot.de/webhook/ae127411-aaa5-45d8-8400-3ea8f2f2e525/chat',
            defaultLanguage: 'de',
            showWelcomeScreen: false,
            initialMessages: ['Hallo! Wie kann ich dir helfen?'],
        });
    </script> --}}

    {{-- CHATBOT --}}
    <link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
    <script type="module">
        import {
            createChat
        } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

        createChat({
            webhookUrl: 'https://n8n.trinkbecherdepot.de/webhook/ae127411-aaa5-45d8-8400-3ea8f2f2e525/chat',
            showWelcomeScreen: false,
            initialMessages: ['Hallo! Wie kann ich dir helfen?'],
            i18n: {
                de: {
                    title: 'Steelcitynails',
                    subtitle: 'Frag uns alles',
                    footer: 'Text test',
                    getStarted: 'Neue Konversation',
                    inputPlaceholder: 'Deine Frage...',
                },
            },
        });
    </script>


    <!-- EIGENES ANALYTICS TRACKING -->
    <!-- Fallback, falls JavaScript deaktiviert ist -->
    <noscript>
        <img src="https://seoexpert.trinkbecherdepot.de/track.php?site=nageldesign&amp;url={{ request()->path() }}"
            width="1" height="1" alt="" style="display:none;">
    </noscript>
    <!-- ENDE EIGENES ANALYTICS TRACKING -->
</body>

</html>
