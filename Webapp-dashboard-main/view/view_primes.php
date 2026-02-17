<section class="space-y-12" aria-labelledby="primes-title">
    <header class="pl-4 theme-title-accent">
        <h1 id="primes-title" class="theme-text-primary text-3xl font-bold tracking-tight">
            Primes
        </h1>
        <p class="theme-text-muted mt-2 text-base leading-relaxed max-w-xl">
            Créez des primes et attribuez-les aux employés. Interface claire et lisible.
        </p>
    </header>

    <div class="grid gap-10 md:grid-cols-2">
        <!-- Création d'une prime -->
        <section aria-labelledby="create-prime-title" class="theme-card rounded-3xl overflow-hidden">
            <div class="flex items-center gap-3 px-8 py-5 theme-card-header">
                <span class="theme-card-icon-amber flex h-11 w-11 items-center justify-center rounded-xl" aria-hidden="true"><i class="fas fa-plus-circle"></i></span>
                <h2 id="create-prime-title" class="theme-text-primary text-lg font-semibold">Créer une prime</h2>
            </div>
            <form method="POST" class="p-8 pt-6 space-y-6">
                <div class="flex flex-col gap-2">
                    <label for="montant" class="theme-text-secondary text-sm font-medium">Montant (en €)</label>
                    <input id="montant" name="montant" type="number" step="0.01" min="0" required
                           class="theme-input rounded-xl border px-4 py-3 text-sm" placeholder="500">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="description" class="theme-text-secondary text-sm font-medium">Description</label>
                    <input id="description" name="description" type="text"
                           class="theme-input rounded-xl border px-4 py-3 text-sm" placeholder="Prime exceptionnelle">
                </div>
                <div class="flex justify-end pt-2">
                    <button type="submit" name="create_prime"
                            class="theme-btn-primary inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold">
                        <i class="fas fa-plus text-sm" aria-hidden="true"></i>
                        <span>Créer</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Attribution d'une prime -->
        <section aria-labelledby="assign-prime-title" class="theme-card rounded-3xl overflow-hidden">
            <div class="flex items-center gap-3 px-8 py-5 theme-card-header">
                <span class="theme-card-icon-amber flex h-11 w-11 items-center justify-center rounded-xl" aria-hidden="true"><i class="fas fa-hand-holding-usd"></i></span>
                <h2 id="assign-prime-title" class="theme-text-primary text-lg font-semibold">Attribuer une prime</h2>
            </div>
            <form method="POST" class="p-8 pt-6 space-y-6">
                <div class="flex flex-col gap-2">
                    <label for="employe_id" class="theme-text-secondary text-sm font-medium">Employé</label>
                    <select id="employe_id" name="employe_id" class="theme-input rounded-xl border px-4 py-3 text-sm">
                        <?php foreach($employes as $e): ?>
                            <option value="<?= $e->getIdEmployes() ?>"><?= htmlspecialchars($e->getNom() . ' ' . $e->getPrenom()) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="prime_id" class="theme-text-secondary text-sm font-medium">Prime</label>
                    <select id="prime_id" name="prime_id" class="theme-input rounded-xl border px-4 py-3 text-sm">
                        <?php foreach($primes as $p): ?>
                            <option value="<?= $p->getIdPrimes() ?>"><?= htmlspecialchars((string) $p->getMontant()) ?> €</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="submit" name="assign_prime"
                            class="theme-btn-warning inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span>Attribuer</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</section>