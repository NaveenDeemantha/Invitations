<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Harmonic Grace 2026 — Harmonious Academy') }}</title>

        <!-- Social Media & WhatsApp Link Preview (Open Graph) -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Harmonious Academy of Music, Dance &amp; Art">
        <meta property="og:title" content="HARMONIC GRACE 2026 — Harmonious Academy of Music, Dance &amp; Art">
        <meta property="og:description" content="“Artistry in every note &amp; gesture” — Join us on Sunday, 27th December 2026 from 2.00 P.M onwards at Hall De Galle.">
        <meta property="og:image" content="{{ asset('images/concert/og_whatsapp.jpg') }}">
        <meta property="og:image:secure_url" content="{{ asset('images/concert/og_whatsapp.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Harmonic Grace 2026 — Harmonious Academy of Music, Dance &amp; Art">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="HARMONIC GRACE 2026 — Harmonious Academy of Music, Dance &amp; Art">
        <meta name="twitter:description" content="“Artistry in every note &amp; gesture” — 27th December 2026 · 2.00 P.M Onwards · Hall De Galle.">
        <meta name="twitter:image" content="{{ asset('images/concert/og_whatsapp.jpg') }}">

        <!-- Harmonious Academy Logo Favicons -->
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}?v=5">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=5">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=5">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=5">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=5">

        <!-- Concert Typography: Playfair Display, Cormorant Garamond, Montserrat, Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-[#f5f0e6] text-[#1f242d]">
        @inertia
    </body>
</html>
