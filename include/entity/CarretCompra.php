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
        usort($this->animals, function($a, $b){
            return $a->getId() > $b->getId();
        });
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

    public function mostrarCarret(): void {
        foreach ($this->animals as $animal) {
            echo "<div class='contenedor-carret'>";
                echo "<div class='animal-carret'>";
                    echo "<div class='fila-carret'><span class='etiqueta-carret'>ID:</span><span>" . $animal->getId() . "</span><a href='./include/eliminaAnimalCarret.php?id=" . $animal->getId() . "'>🗑️</a></div>";
                    echo "<div class='fila-carret'><span class='etiqueta-carret'>Nom:</span><span>" . $animal->getNomComu() . "</span></div>";
                    echo "<div class='fila-carret'><span class='etiqueta-carret'>Quantitat:</span><span>" . $animal->getQuantitat() . "</span></div>";
                    echo "<div class='fila-carret'><span class='etiqueta-carret'>Donació:</span><span>" . $animal->getDonacio() . "</span></div>";
                    echo "<form action='./include/canviaQuantitatAnimal.php?id=" . $animal->getId() . "' method='post'>";
                        echo "<span class='etiqueta-carret'>Quantitat:</span>";
                        echo "<input type='number' name='quantitatAnimal' value='" . $animal->getQuantitat() . "' min='1'>";
                        echo "<button type='submit'>Canvia</button>";
                    echo "</form>";
                echo "</div>";
            echo "</div>";
        }
    }

    public function mostrarApadrina(): void {
    $totalGeneral = 0;
    $totalEspecies = count($this->animals);

    echo "<div class='contenedor-carret'>";
        foreach ($this->animals as $animal) {
            $subtotal = $animal->getQuantitat() * $animal->getDonacio();
            $totalGeneral += $subtotal;
            echo "<div class='animal-carret'>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>ID:</span><span>" . $animal->getId() . "</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Nom:</span><span>" . $animal->getNomComu() . "</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Quantitat:</span><span>" . $animal->getQuantitat() . "</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Donació:</span><span>" . $animal->getDonacio() . "</span></div>";
            echo "</div>";
        }
    echo "</div>";
    echo "<div class='contenedor-total'>";
        echo "<span class='total-general'>Quantitat d'espècies: " . $totalEspecies . "</span>";
        echo "<span class='total-general'>Donació total: " . $totalGeneral . "€</span>";
    echo "</div>";
}

    public function buidarCarret(): void {
        $this->animals = []; 
    }
    
}
?>