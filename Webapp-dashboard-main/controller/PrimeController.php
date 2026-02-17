<?php

require_once __DIR__ . '/../model/PrimeModel.php';
require_once __DIR__ . '/../model/EmployeModel.php';

class PrimeController {
    private PrimeModel $model;
    private EmployeModel $empModel;

    public function __construct(PDO $pdo) {
        $this->model = new PrimeModel($pdo);
        $this->empModel = new EmployeModel($pdo);
    }

    public function displayPrimes() {
        if (isset($_POST['create_prime'])) {
            $this->model->create($_POST['montant'], sanitize($_POST['description']));
            header("Location: /Webapp-dashboard-main/primes");
            exit;
        }

        if (isset($_POST['assign_prime'])) {
            $this->model->assign($_POST['employe_id'], $_POST['prime_id']);
            header("Location: /Webapp-dashboard-main/primes");
            exit;
        }

        if (isset($_GET['delete_prime'])) {
            $this->model->delete((int)$_GET['delete_prime']);
            header("Location: /Webapp-dashboard-main/primes");
            exit;
        }

        $primes = $this->model->readPrimes();
        $employes = $this->empModel->readAll();
        $title = "Gestion des Primes";
        include __DIR__ . '/../view/header.php';
        include __DIR__ . '/../view/view_primes.php';
        include __DIR__ . '/../view/footer.php';
    }
}