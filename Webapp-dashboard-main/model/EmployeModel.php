<?php
require_once __DIR__ . '/Employe.php';

class EmployeModel {
    private PDO $bdd;

    public function __construct(PDO $bdd) {
        $this->bdd = $bdd;
    }

    /**
     * @return Employe[]
     */
    public function readAll(): array {
        $rows = $this->bdd->query("SELECT * FROM employes ORDER BY nom ASC")->fetchAll();
        return array_map(fn(array $row) => Employe::fromArray($row), $rows);
    }

    public function create(string $nom, string $prenom, string $email): void {
        $employe = new Employe();
        $employe->setNom($nom)->setPrenom($prenom)->setEmail($email);
        $stmt = $this->bdd->prepare("INSERT INTO employes (nom, prenom, email) VALUES (?, ?, ?)");
        $stmt->execute([$employe->getNom(), $employe->getPrenom(), $employe->getEmail()]);
    }

    public function delete(int $id): void {
        $stmt = $this->bdd->prepare("DELETE FROM employes WHERE id_employes = ?");
        $stmt->execute([$id]);
    }
}