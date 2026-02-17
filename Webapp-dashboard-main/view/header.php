<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'RH Manager' ?></title>
    <meta name="color-scheme" content="light dark">
    <!-- Thème (contraste + clair/sombre) : appliqué immédiatement pour éviter le flash -->
    <script>
(function() {
    var stored = localStorage.getItem('theme');
    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-theme', stored || (prefersDark ? 'dark' : 'light'));
})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <!-- Tailwind CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
    <!-- Icônes -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <?php if (!empty($loadChart)): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <?php endif; ?>
</head>
<body class="theme-page-bg theme-font min-h-screen flex flex-col antialiased transition-colors duration-200">
    <!-- Barre de navigation principale (épurée) -->
    <header class="theme-nav-bg sticky top-0 z-50 shrink-0 border-b border-white/5">
        <nav class="flex w-full items-center justify-between gap-4 px-4 py-2.5 sm:px-6 lg:px-8" aria-label="Navigation principale">
            <a href="/Webapp-dashboard-main/dashboard" class="theme-nav-text flex items-center gap-2.5 rounded-lg py-1.5 pr-1.5 theme-link focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0f172a] focus-visible:ring-emerald-400 transition-opacity hover:opacity-90">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/90 text-white text-sm font-semibold" aria-hidden="true">RH</span>
                <span class="text-lg font-semibold tracking-tight">RH Manager</span>
            </a>
            <div class="flex items-center gap-1">
                <ul class="flex items-center gap-0.5 rounded-lg p-0.5">
                    <li>
                        <a href="/Webapp-dashboard-main/dashboard"
                           class="theme-nav-text theme-nav-hover inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium theme-link focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0f172a] focus-visible:ring-emerald-400 <?= (isset($title) && str_starts_with($title, 'Dashboard')) ? 'theme-nav-link-active' : '' ?>"
                           aria-current="<?= (isset($title) && str_starts_with($title, 'Dashboard')) ? 'page' : 'false' ?>">
                            <i class="fas fa-chart-line text-emerald-400/90" aria-hidden="true"></i>
                            <span class="hidden sm:inline">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Webapp-dashboard-main/employes"
                           class="theme-nav-text theme-nav-hover inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium theme-link focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0f172a] focus-visible:ring-emerald-400 <?= (isset($title) && str_contains($title ?? '', 'Employ')) ? 'theme-nav-link-active' : '' ?>"
                           aria-current="<?= (isset($title) && str_contains($title ?? '', 'Employ')) ? 'page' : 'false' ?>">
                            <i class="fas fa-users text-emerald-400/90" aria-hidden="true"></i>
                            <span class="hidden sm:inline">Employés</span>
                        </a>
                    </li>
                    <li>
                        <a href="/Webapp-dashboard-main/primes"
                           class="theme-nav-text theme-nav-hover inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium theme-link focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0f172a] focus-visible:ring-emerald-400 <?= (isset($title) && str_contains($title ?? '', 'Primes')) ? 'theme-nav-link-active' : '' ?>"
                           aria-current="<?= (isset($title) && str_contains($title ?? '', 'Primes')) ? 'page' : 'false' ?>">
                            <i class="fas fa-coins text-emerald-400/90" aria-hidden="true"></i>
                            <span class="hidden sm:inline">Primes</span>
                        </a>
                    </li>
                </ul>
                <button type="button" id="theme-toggle"
                        class="theme-nav-text theme-nav-hover inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg theme-link focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0f172a] focus-visible:ring-emerald-400"
                        aria-label="Basculer entre le mode clair et le mode sombre">
                    <span id="theme-icon-dark" aria-hidden="true"><i class="fas fa-moon"></i></span>
                    <span id="theme-icon-light" class="hidden" aria-hidden="true"><i class="fas fa-sun"></i></span>
                </button>
            </div>
        </nav>
    </header>

    <!-- Contenu principal (plein écran) -->
    <div class="flex-1 flex flex-col w-full min-h-0">
        <main class="flex-1 w-full max-w-[1600px] mx-auto px-4 py-8 sm:px-6 lg:px-8 space-y-10" aria-label="Contenu principal">