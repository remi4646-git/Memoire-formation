<?php

class DashboardController {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function displayDashboard(): void {
        $title = "Tableau de Bord RH";
        $loadChart = true;

        try {
            $stats = [];
            $stats['employes'] = (int) $this->pdo->query("SELECT COUNT(*) FROM employes")->fetchColumn();

            $employes = $this->pdo->query("SELECT id_employes, nom, prenom, email FROM employes ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
            $stats['primes'] = (int) $this->pdo->query("SELECT COUNT(*) FROM primes")->fetchColumn();
            $stats['attributions'] = (int) $this->pdo->query("SELECT COUNT(*) FROM employe_prime")->fetchColumn();
            $stmt = $this->pdo->query("SELECT COALESCE(SUM(p.montant), 0) FROM employe_prime ep JOIN primes p ON ep.prime_id = p.id_primes");
            $stats['montant_total'] = (float) $stmt->fetchColumn();

            $stmt = $this->pdo->query("
                SELECT nom, prenom, email, montant, description, date_attribution
                FROM v_dashboard_rh
                WHERE date_attribution IS NOT NULL
                ORDER BY date_attribution DESC
                LIMIT 50
            ");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt = $this->pdo->query("
                SELECT e.prenom, e.nom, SUM(p.montant) AS total
                FROM employe_prime ep
                JOIN employes e ON ep.employe_id = e.id_employes
                JOIN primes p ON ep.prime_id = p.id_primes
                GROUP BY e.id_employes
                ORDER BY total DESC
            ");
            $chart_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erreur SQL : " . $e->getMessage());
        }

        include __DIR__ . '/../view/header.php';
        include __DIR__ . '/../view/view_dashboard.php';
        include __DIR__ . '/../view/footer.php';
    }
}
