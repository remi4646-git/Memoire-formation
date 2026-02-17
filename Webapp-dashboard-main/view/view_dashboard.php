<section class="space-y-10" aria-labelledby="dashboard-title">
    <header class="pl-4 theme-title-accent">
        <h1 id="dashboard-title" class="theme-text-primary text-3xl font-bold tracking-tight">
            Tableau de bord RH
        </h1>
        <p class="theme-text-muted mt-2 text-base leading-relaxed max-w-xl">
            Vue synthétique des effectifs, des primes et des dernières attributions.
        </p>
    </header>

    <!-- Cartes KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="theme-card rounded-2xl p-6 flex items-center gap-4">
            <span class="theme-card-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl" aria-hidden="true">
                <i class="fas fa-users text-lg"></i>
            </span>
            <div class="min-w-0">
                <p class="theme-text-muted text-sm font-medium">Employés</p>
                <p class="theme-text-primary text-2xl font-bold tabular-nums"><?= (int) ($stats['employes'] ?? 0) ?></p>
            </div>
        </div>
        <div class="theme-card rounded-2xl p-6 flex items-center gap-4">
            <span class="theme-card-icon theme-card-icon-amber flex h-12 w-12 shrink-0 items-center justify-center rounded-xl" aria-hidden="true">
                <i class="fas fa-award text-lg"></i>
            </span>
            <div class="min-w-0">
                <p class="theme-text-muted text-sm font-medium">Primes</p>
                <p class="theme-text-primary text-2xl font-bold tabular-nums"><?= (int) ($stats['primes'] ?? 0) ?></p>
            </div>
        </div>
        <div class="theme-card rounded-2xl p-6 flex items-center gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-500/15 text-blue-600 dark:text-blue-400" aria-hidden="true">
                <i class="fas fa-link text-lg"></i>
            </span>
            <div class="min-w-0">
                <p class="theme-text-muted text-sm font-medium">Attributions</p>
                <p class="theme-text-primary text-2xl font-bold tabular-nums"><?= (int) ($stats['attributions'] ?? 0) ?></p>
            </div>
        </div>
        <div class="theme-card rounded-2xl p-6 flex items-center gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400" aria-hidden="true">
                <i class="fas fa-coins text-lg"></i>
            </span>
            <div class="min-w-0">
                <p class="theme-text-muted text-sm font-medium">Montant total</p>
                <p class="theme-text-primary text-2xl font-bold tabular-nums"><?= number_format($stats['montant_total'] ?? 0, 0, ',', ' ') ?> €</p>
            </div>
        </div>
    </div>

    <!-- Graphique + Dernières attributions côte à côte sur grand écran -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 theme-card rounded-2xl overflow-hidden">
            <div class="flex items-center gap-3 px-6 py-4 theme-card-header">
                <span class="theme-card-icon flex h-10 w-10 items-center justify-center rounded-lg" aria-hidden="true">
                    <i class="fas fa-chart-area"></i>
                </span>
                <h2 class="theme-text-primary text-lg font-semibold">Répartition des primes attribuées</h2>
            </div>
            <div class="p-6">
                <div class="h-64 flex items-center justify-center" id="chart-primes-container">
                    <canvas id="chartPrimes" height="200" aria-label="Graphique montant des primes"></canvas>
                </div>
                <?php
                $chartLabels = array_map(function ($r) { return $r['prenom'] . ' ' . $r['nom']; }, $chart_data ?? []);
                $chartValues = array_map(function ($r) { return (float) $r['total']; }, $chart_data ?? []);
                ?>
                <script>
                (function() {
                    if (typeof Chart === 'undefined') return;
                    var ctx = document.getElementById('chartPrimes');
                    if (!ctx) return;
                    var labels = <?= json_encode(array_values($chartLabels)) ?>;
                    var values = <?= json_encode(array_values($chartValues)) ?>;
                    if (labels.length === 0) {
                        ctx.parentElement.innerHTML = '<p class="theme-text-muted text-sm">Aucune donnée à afficher.</p>';
                        return;
                    }
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Montant (€)',
                                data: values,
                                backgroundColor: 'rgba(16, 185, 129, 0.6)',
                                borderColor: 'rgb(16, 185, 129)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                })();
                </script>
            </div>
        </div>

        <div class="theme-card rounded-2xl overflow-hidden">
            <div class="flex items-center gap-3 px-6 py-4 theme-card-header">
                <span class="theme-card-icon-amber theme-card-icon flex h-10 w-10 items-center justify-center rounded-lg" aria-hidden="true">
                    <i class="fas fa-clock"></i>
                </span>
                <h2 class="theme-text-primary text-lg font-semibold">Dernières attributions</h2>
            </div>
            <div class="overflow-y-auto max-h-80">
                <?php if (empty($data)): ?>
                    <p class="theme-text-muted text-sm px-6 py-4">Aucune attribution pour le moment.</p>
                <?php else: ?>
                    <ul class="theme-divide divide-y">
                        <?php foreach (array_slice($data, 0, 8) as $row): ?>
                        <li class="px-6 py-3 theme-row-hover">
                            <p class="theme-text-primary font-medium text-sm"><?= htmlspecialchars($row['prenom'] . ' ' . $row['nom']) ?></p>
                            <p class="theme-text-muted text-xs mt-0.5">
                                <?= $row['montant'] ? number_format((float) $row['montant'], 0, ',', ' ') . ' €' : '—' ?>
                                <?= !empty($row['description']) ? ' · ' . htmlspecialchars($row['description']) : '' ?>
                            </p>
                            <?php if (!empty($row['date_attribution'])): ?>
                            <p class="theme-text-muted text-xs mt-1">
                                <?= date('d/m/Y', strtotime($row['date_attribution'])) ?>
                            </p>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Liste des employés -->
    <section aria-label="Liste des employés" class="theme-card rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between gap-3 px-6 py-4 theme-card-header">
            <div class="flex items-center gap-3">
                <span class="theme-card-icon flex h-10 w-10 items-center justify-center rounded-lg" aria-hidden="true">
                    <i class="fas fa-users"></i>
                </span>
                <h2 class="theme-text-primary text-lg font-semibold">Liste des employés</h2>
            </div>
            <a href="/Webapp-dashboard-main/employes" class="theme-btn-primary inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium">
                <i class="fas fa-external-link-alt text-xs"></i>
                <span>Gestion complète</span>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="theme-divide min-w-full divide-y text-left text-sm" role="grid">
                <thead class="theme-thead-bg">
                    <tr>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Nom</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Prénom</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Email</th>
                    </tr>
                </thead>
                <tbody class="theme-divide divide-y">
                    <?php if (empty($employes ?? [])): ?>
                    <tr>
                        <td colspan="3" class="theme-text-muted px-6 py-8 text-center">Aucun employé.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($employes ?? [] as $emp): ?>
                    <tr class="theme-row-hover">
                        <td class="theme-text-primary px-6 py-3 font-medium"><?= htmlspecialchars($emp['nom']) ?></td>
                        <td class="theme-text-primary px-6 py-3"><?= htmlspecialchars($emp['prenom']) ?></td>
                        <td class="theme-text-primary px-6 py-3"><?= htmlspecialchars($emp['email']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tableau récapitulatif complet -->
    <section aria-label="Tableau récapitulatif" class="theme-card rounded-2xl overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 theme-card-header">
            <span class="theme-card-icon flex h-10 w-10 items-center justify-center rounded-lg" aria-hidden="true">
                <i class="fas fa-table"></i>
            </span>
            <h2 class="theme-text-primary text-lg font-semibold">Récapitulatif des attributions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="theme-divide min-w-full divide-y text-left text-sm" role="grid">
                <thead class="theme-thead-bg">
                    <tr>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Nom</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Prénom</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Email</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Montant</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Description</th>
                        <th scope="col" class="theme-text-secondary px-6 py-3 font-semibold">Date</th>
                    </tr>
                </thead>
                <tbody class="theme-divide divide-y">
                    <?php if (empty($data)): ?>
                    <tr>
                        <td colspan="6" class="theme-text-muted px-6 py-8 text-center">Aucune donnée.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($data as $row): ?>
                    <tr class="theme-row-hover">
                        <td class="theme-text-primary px-6 py-3 font-medium"><?= htmlspecialchars($row['nom']) ?></td>
                        <td class="theme-text-primary px-6 py-3"><?= htmlspecialchars($row['prenom']) ?></td>
                        <td class="theme-text-primary px-6 py-3"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="theme-text-primary px-6 py-3"><?= $row['montant'] ? number_format((float) $row['montant'], 0, ',', ' ') . ' €' : '—' ?></td>
                        <td class="theme-text-primary px-6 py-3"><?= htmlspecialchars($row['description'] ?? '—') ?></td>
                        <td class="theme-text-muted px-6 py-3"><?= !empty($row['date_attribution']) ? date('d/m/Y', strtotime($row['date_attribution'])) : '—' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
