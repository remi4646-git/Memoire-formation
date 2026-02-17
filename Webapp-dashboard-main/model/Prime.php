<?php

class Prime {
    private ?int $id_primes = null;
    private float $montant = 0.0;
    private string $description = '';

    // Getters
    public function getIdPrimes(): ?int {
        return $this->id_primes;
    }

    public function getMontant(): float {
        return $this->montant;
    }

    public function getDescription(): string {
        return $this->description;
    }

    // Setters
    public function setIdPrimes(?int $id_primes): self {
        $this->id_primes = $id_primes;
        return $this;
    }

    public function setMontant(float $montant): self {
        $this->montant = $montant;
        return $this;
    }

    public function setDescription(string $description): self {
        $this->description = trim($description);
        return $this;
    }

    /**
     * Crée une instance Prime à partir d'un tableau (ex: ligne BDD).
     */
    public static function fromArray(array $data): self {
        $prime = new self();

        if (isset($data['id_primes'])) {
            $prime->setIdPrimes((int) $data['id_primes']);
        }

        if (isset($data['montant'])) {
            $prime->setMontant((float) $data['montant']);
        }

        if (!empty($data['description'])) {
            $prime->setDescription($data['description']);
        }

        return $prime;
    }
}

