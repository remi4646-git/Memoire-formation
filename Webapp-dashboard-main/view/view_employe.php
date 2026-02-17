<section class="space-y-12" aria-labelledby="employes-title">
    <header class="pl-4 theme-title-accent">
        <h1 id="employes-title" class="theme-text-primary text-3xl font-bold tracking-tight">
            Gestion des employés
        </h1>
        <p class="theme-text-muted mt-2 text-base leading-relaxed max-w-xl">
            Ajoutez, consultez et supprimez des collaborateurs. Interface à fort contraste et accessible.
        </p>
    </header>

    <!-- Formulaire d'ajout -->
    <section aria-labelledby="ajout-employe-title" class="theme-card rounded-3xl overflow-hidden">
        <div class="flex items-center gap-3 px-8 py-5 theme-card-header">
            <span class="theme-card-icon flex h-11 w-11 items-center justify-center rounded-xl" aria-hidden="true"><i class="fas fa-user-plus"></i></span>
            <h2 id="ajout-employe-title" class="theme-text-primary text-lg font-semibold">Ajouter un employé</h2>
        </div>
        <form method="POST" class="p-8 pt-6 grid gap-6 md:grid-cols-3" novalidate>
            <div class="flex flex-col gap-2">
                <label for="nom" class="theme-text-secondary text-sm font-medium">Nom</label>
                <input id="nom" name="nom" type="text" required autocomplete="family-name"
                       class="theme-input rounded-xl border px-4 py-3 text-sm"
                       placeholder="Dupont">
            </div>
            <div class="flex flex-col gap-2">
                <label for="prenom" class="theme-text-secondary text-sm font-medium">Prénom</label>
                <input id="prenom" name="prenom" type="text" required autocomplete="given-name"
                       class="theme-input rounded-xl border px-4 py-3 text-sm"
                       placeholder="Camille">
            </div>
            <div class="flex flex-col gap-2">
                <label for="email" class="theme-text-secondary text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required autocomplete="email"
                       class="theme-input rounded-xl border px-4 py-3 text-sm"
                       placeholder="prenom.nom@entreprise.fr">
            </div>
            <div class="md:col-span-3 flex justify-end">
                <button type="submit" name="addEmploye"
                        class="theme-btn-primary inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold">
                    <i class="fas fa-plus text-sm" aria-hidden="true"></i>
                    <span>Ajouter</span>
                </button>
            </div>
        </form>
    </section>

    <!-- Tableau des employés -->
    <section aria-labelledby="liste-employes-title" class="theme-card rounded-3xl overflow-hidden">
        <div class="flex items-center gap-3 px-8 py-5 theme-card-header">
            <span class="theme-card-icon flex h-11 w-11 items-center justify-center rounded-xl" aria-hidden="true"><i class="fas fa-list"></i></span>
            <h2 id="liste-employes-title" class="theme-text-primary text-lg font-semibold">Liste des employés</h2>
        </div>
        <div class="overflow-x-auto rounded-b-3xl">
            <table class="theme-divide min-w-full divide-y text-left text-sm" role="grid">
                <thead class="theme-thead-bg">
                    <tr>
                        <th scope="col" class="theme-text-secondary px-8 py-4 font-semibold">Nom</th>
                        <th scope="col" class="theme-text-secondary px-8 py-4 font-semibold">Prénom</th>
                        <th scope="col" class="theme-text-secondary px-8 py-4 font-semibold">Email</th>
                        <th scope="col" class="theme-text-secondary px-8 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="theme-divide divide-y">
                    <?php foreach ($employes as $e): ?>
                    <tr class="theme-row-hover">
                        <td class="theme-text-primary px-8 py-4 font-medium"><?= htmlspecialchars($e->getNom()) ?></td>
                        <td class="theme-text-primary px-8 py-4"><?= htmlspecialchars($e->getPrenom()) ?></td>
                        <td class="theme-text-primary px-8 py-4"><?= htmlspecialchars($e->getEmail()) ?></td>
                        <td class="px-8 py-4 text-right">
                            <a href="?delete=<?= $e->getIdEmployes() ?>"
                               class="theme-btn-danger inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-medium theme-link"
                               onclick="return confirm('Supprimer cet employé ?');">
                                <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                <span>Supprimer</span>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>