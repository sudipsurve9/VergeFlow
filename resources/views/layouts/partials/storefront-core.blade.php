{{-- Shared production assets for all storefront themes --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<style>
    :root {
        --primary-bg: #181818;
        --secondary-bg: #232323;
        --card-bg: #232323;
        --text-primary: #fff;
        --text-secondary: #bbb;
        --text-muted: #b3b3b3;
        --accent-color: #ffb300;
        --accent-secondary: #ff6a00;
        --accent-glow: #ff6a00;
        --border-color: #333;
        --danger-color: #ef4444;
    }

    [data-theme="light"] {
        --primary-bg: #fff;
        --secondary-bg: #f8f9fa;
        --card-bg: #fff;
        --text-primary: #181818;
        --text-secondary: #444;
        --text-muted: #555;
        --accent-color: #ff6a00;
        --accent-secondary: #ffb300;
        --accent-glow: #ffb300;
        --border-color: #dee2e6;
    }

    body {
        background: var(--primary-bg, #181818);
        color: var(--text-primary, #fff);
    }

    .btn-accent {
        background: linear-gradient(135deg, var(--accent-color, #ffb300), var(--accent-secondary, #ff6a00));
        border: none;
        color: #fff;
        font-weight: 600;
    }

    .btn-outline-accent {
        border: 2px solid var(--accent-color, #ffb300);
        color: var(--accent-color, #ffb300);
        background: transparent;
    }
</style>
