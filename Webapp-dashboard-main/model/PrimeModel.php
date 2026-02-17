<?php
// webapp-board/Model/PrimeModel.php

require_once __DIR__ . '/Prime.php';

class PrimeModel {
    private PDO $bdd;

    public function __construct(PDO $bdd) {
        $this->bdd = $bdd;
    }

    /**
     * Retourne toutes les primes sous forme d'objets Prime,
     * triées par montant décroissant.
     *
     * @return Prime[]
     */
    public function readAll(): array {
        $sql = "SELECT id_primes, montant, description FROM primes ORDER BY montant DESC";
        $rows = $this->bdd->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn(array $row) => Prime::fromArray($row), $rows);
    }

    public function create(float $montant, string $description): void {
        $stmt = $this->bdd->prepare("INSERT INTO primes (montant, description) VALUES (?, ?)");
        $stmt->execute([$montant, $description]);
    }

    public function assignToEmploye(int $empId, int $primeId): void {
        $stmt = $this->bdd->prepare("INSERT INTO employe_prime (employe_id, prime_id) VALUES (?, ?)");
        $stmt->execute([$empId, $primeId]);
    }

    public function delete(int $id): void {
        $stmt = $this->bdd->prepare("DELETE FROM primes WHERE id_primes = ?");
        $stmt->execute([$id]);
    }

    /**
     * Retourne les primes sous forme d'objets Prime,
     * triées par identifiant croissant.
     *
     * @return Prime[]
     */
    public function readPrimes(): array {
        $sql = "SELECT id_primes, montant, description FROM primes ORDER BY id_primes ASC";
        $rows = $this->bdd->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn(array $row) => Prime::fromArray($row), $rows);
    }

    public function assign(int $empId, int $primeId): void {
        $this->assignToEmploye($empId, $primeId);
    }
}

