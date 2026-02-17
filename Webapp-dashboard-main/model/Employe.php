<?php

class Employe {
    private ?int $id_employes = null;
    private string $nom = '';
    private string $prenom = '';
    private string $email = '';

    // Getters
    public function getIdEmployes(): ?int {
        return $this->id_employes;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    // Setters (avec validation / nettoyage)
    public function setIdEmployes(?int $id_employes): self {
        $this->id_employes = $id_employes;
        return $this;
    }

    public function setNom(string $nom): self {
        $this->nom = trim($nom);
        return $this;
    }

    public function setPrenom(string $prenom): self {
        $this->prenom = trim($prenom);
        return $this;
    }

    public function setEmail(string $email): self {
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Email invalide.');
        }
        $this->email = $email;
        return $this;
    }

    /**
     * Crée une instance Employe à partir d'un tableau (ex: ligne BDD).
     */
    public static function fromArray(array $data): self {
        $employe = new self();
        if (isset($data['id_employes'])) {
            $employe->setIdEmployes((int) $data['id_employes']);
        }
        if (!empty($data['nom'])) {
            $employe->setNom($data['nom']);
        }
        if (!empty($data['prenom'])) {
            $employe->setPrenom($data['prenom']);
        }
        if (!empty($data['email'])) {
            $employe->setEmail($data['email']);
        }
        return $employe;
    }
}
