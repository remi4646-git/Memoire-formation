<?php
require_once __DIR__ . '/../model/EmployeModel.php';

class EmployeController {
    private EmployeModel $model;

    public function __construct(PDO $pdo) {
        $this->model = new EmployeModel($pdo);
    }

    public function displayEmployes() {
        if (isset($_POST['addEmploye'])) {
            $this->model->create(sanitize($_POST['nom']), sanitize($_POST['prenom']), sanitize($_POST['email']));
            header("Location: /Webapp-dashboard-main/employes");
            exit;
        }

        if (isset($_GET['delete'])) {
            $this->model->delete((int)$_GET['delete']);
            header("Location: /Webapp-dashboard-main/employes");
            exit;
        }

        $employes = $this->model->readAll();
        $title = "Gestion Employés";
        include __DIR__ . '/../view/header.php';
        include __DIR__ . '/../view/view_employe.php';
        include __DIR__ . '/../view/footer.php';
    }
}