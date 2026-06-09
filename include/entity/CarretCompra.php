<?php 
class CarretCompra {
    private string $idUsuari;
    private array $animals;

    public function __construct(string $idUsuari) {
        $this->idUsuari = $idUsuari;
        $this->animals = [];
    }

    // GETTERS
    public function getIdUsuari(): string { return $this->idUsuari; }
    public function getAnimals(): array { return $this->animals; }

    // SETTERS

    public function setIdUsuari(string $idUsuari): void { $this->idUsuari = $idUsuari; }
    public function setAnimals(array $animals): void { $this->animals = $animals; }

    // MÉTODES

    public function afegirAnimal(Animal $animal): void {
        if ($this->getAnimal($animal->getId()) !== null) {
            $this->acumularQuantitatAnimal($animal->getId(), $animal->getQuantitat());
        } else {
            $this->animals[] = $animal;
        }
    }

    public function eliminarAnimal(int $idAnimal): void {
        foreach ($this->animals as $i => $animal) {
            if ($animal->getId() === $idAnimal) {
                unset($this->animals[$i]);
                return;
            }
        }
    }

    public function getAnimal(int $idAnimal): ?Animal {
        foreach ($this->animals as $animal) {
            if ($animal->getId() === $idAnimal) {
                return $animal;
            }
        } 
        return null; 
    }

    public function canviarQuantitatAnimal(int $idAnimal, int $quantitat): void {
        foreach ($this->animals as &$animal) {
            if ($animal->getId() === $idAnimal) {
                $animal->setQuantitat($quantitat);
                return;
            } 
        }
    }

    public function acumularQuantitatAnimal( int $idAnimal, int $quantitat): void {
        foreach ($this->animals as &$animal) {
            if ($animal->getId() === $idAnimal) {
                $novaQuantitat = $animal->getQuantitat() + $quantitat;
                $animal->setQuantitat($novaQuantitat);
            }
        }
    }

    public function mostrarCarret(): void {}

    public function buidarCarret(): void {
        $this->animals = []; 
    }
    
}
?>