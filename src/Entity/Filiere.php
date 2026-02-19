<?php
declare(strict_types=1);

namespace App\Entity;

use App\Contract\IdentifiableInterface;
use InvalidArgumentException; // On importe l'exception directement

final class Filiere implements IdentifiableInterface
{
    private ?int $id;
    private string $libelle;

    // Changement des noms des paramètres du constructeur
    public function __construct(?int $idFiliere, string $nomLibelle)
    {
        $this->setId($idFiliere);
        $this->setLibelle($nomLibelle);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        // Différence logique : is_null() et < 1 au lieu de !== null et <= 0
        if (!is_null($id) && $id < 1) {
            throw new InvalidArgumentException("L'identifiant de la filière doit être strictement positif.");
        }
        
        $this->id = $id;
    }

    public function getLibelle(): string
    {
        return $this->libelle;
    }

    public function setLibelle(string $nouveauLibelle): void
    {
        // Utilisation d'une variable intermédiaire et de empty()
        $texteNettoye = trim($nouveauLibelle);
        
        if (empty($texteNettoye)) {
            throw new InvalidArgumentException("Le nom de la filière ne peut pas être vide.");
        }
        
        $this->libelle = $texteNettoye;
    }
}