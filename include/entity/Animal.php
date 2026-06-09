<?php 
class Animal {
    private int $id;
    private string $nomComu;
    private string $nomCientific;
    private int $quantitat;
    private int $donacio;
    private string $descripcio;
    private string $imatge;

    

    public function __construct(int $id, string $nomComu, string $nomCientific, int $quantitat, int $donacio, string $descripcio, string $imatge) {
        $this->id = $id;
        $this->nomComu = $nomComu;
        $this->nomCientific = $nomCientific;
        $this->quantitat = $quantitat;
        $this->donacio = $donacio;
        $this->descripcio = $descripcio;
        $this->imatge = $imatge;
    }

    // GETTERS

    public function getId(): int { return $this->id; }
    public function getNomComu(): string { return $this->nomComu; }
    public function getNomCientific(): string { return $this->nomCientific; }
    public function getQuantitat(): int { return $this->quantitat; }
    public function getDonacio(): int { return $this->donacio; }
    public function getDescripcio(): string { return $this->descripcio; }
    public function getImatge(): string { return $this->imatge; }

    // SETTERS

    public function setId(int $id): void { $this->id = $id; }
    public function setNomComu(string $nomComu): void { $this->nomComu = $nomComu; }
    public function setNomCientific(string $nomCientific): void { $this->nomCientific = $nomCientific; }
    public function setQuantitat(int $quantitat): void { $this->quantitat = $quantitat; }
    public function setDonacio(int $donacio): void { $this->donacio = $donacio; }
    public function setDescripcio(string $descripcio): void { $this->descripcio = $descripcio; }
    public function setImatge(string $imatge): void { $this->imatge = $imatge; }

}
?>