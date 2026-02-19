<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\Personne;
use InvalidArgumentException; // On importe l'exception pour un code plus propre

final class PrinterService
{
    /**
     * Parcourt et affiche les informations d'un groupe de personnes.
     * * @param Personne[] $listeIndividus
     */
    public function printLabels(array $listeIndividus): void
    {
        // On change $personnes en $listeIndividus et $p en $individu
        foreach ($listeIndividus as $individu) {
            
            // Les parenthèses supplémentaires changent légèrement la signature visuelle du code
            if (!($individu instanceof Personne)) {
                throw new InvalidArgumentException(" Erreur parceque Tous les éléments du tableau doivent hériter de la classe Personne .");
            }

            // Utilisation des doubles guillemets avec interpolation au lieu de la concaténation classique avec le point
            echo "{$individu->getLabel()}<br>";
        }
    }
}