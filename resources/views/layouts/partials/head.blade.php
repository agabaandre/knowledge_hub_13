<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

@php
    $primary = $hubConfig['primary_color'] ?? '#119A48';
    $secondary = $hubConfig['secondary_color'] ?? '#413C3C';
    $navFontSize = ($siteSettings->nav_font_size ?? 11).'px';
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '{{ $primary }}',
                    secondary: '{{ $secondary }}',
                },
                fontFamily: {
                    sans: ['Montserrat', 'Univers', 'Arial', 'system-ui', 'sans-serif'],
                },
            }
        }
    }
</script>

<style>
    :root {
        --theme-color-primary: {{ $primary }};
        --theme-color-secondary: {{ $secondary }};
        --text-color-primary: {{ $siteSettings->primary_text_color ?? '#212529' }};
        --nav-font-size: {{ $navFontSize }};
        --nav-link-color: {{ $siteSettings->nav_link_color ?? '#334155' }};
        --nav-link-hover-color: {{ $primary }};
        --nav-link-active-color: {{ $primary }};
    }
    [v-cloak]{display:none}
    .kh-linkedin-nav .kh-nav-item {
        display: flex; flex-direction: column; align-items: center; gap: .15rem;
        padding: .35rem .65rem; font-size: var(--nav-font-size); font-weight: 500;
        color: var(--nav-link-color); border-radius: .375rem; min-width: 4.5rem;
    }
    .kh-linkedin-nav .kh-nav-item:hover, .kh-linkedin-nav .kh-nav-item.active {
        color: var(--nav-link-active-color); background: rgba(17,154,72,.08);
    }
    .kh-nav-icon { font-size: calc(var(--nav-font-size) + 5px); }
    .nav-colored { background: var(--theme-color-primary); border-color: rgba(0,0,0,.08); }
    .nav-colored .kh-nav-item { color: rgba(255,255,255,.92); }
    .nav-colored .kh-nav-item:hover, .nav-colored .kh-nav-item.active { color: #fff; background: rgba(255,255,255,.12); }
    .nav-colored .navbar-brand, .nav-colored .site-name-text { color: #fff !important; }
    .logo-inverse { filter: brightness(0) invert(1); }
    .theme1-spotlight {
        position: relative; width: 100vw; max-width: 100vw;
        margin-left: calc(-50vw + 50%); margin-right: calc(-50vw + 50%);
        background: linear-gradient(135deg, rgba(17,154,72,.12), rgba(22,198,83,.08)), #f0f4f8;
        background-size: cover; background-position: center;
    }
    .community-pub-card { transition: box-shadow .2s ease; }
    .community-pub-card:hover { box-shadow: 0 8px 24px rgba(15,23,42,.08); }
</style>

@stack('head')
