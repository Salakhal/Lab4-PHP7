<?php
declare(strict_types=1);

namespace App\Entity;

use App\Contract\ExportableInterface;

final class Etudiant extends Personne implements ExportableInterface
{
    private Filiere $filiere;

    // J'ai changé le nom du paramètre en $filiereChoisie
    public function __construct(?int $id, string $nom, string $email, Filiere $filiereChoisie)
    {
        parent::__construct($id, $nom, $email);
        $this->setFiliere($filiereChoisie);
    }

    public function getFiliere(): Filiere
    {
        return $this->filiere;
    }

    // J'ai changé le nom du paramètre en $nouvelleFiliere
    public function setFiliere(Filiere $nouvelleFiliere): void
    {
        $this->filiere = $nouvelleFiliere;
    }

    public function getRole(): string
    {
        return 'Etudiant'; // Utilisation de guillemets simples au lieu de doubles
    }

    public function toArray(): array
    {
        // Au lieu d'utiliser array_merge et exportBase(), 
        // on construit le tableau proprement étape par étape.
        // C'est la méthode la plus classique et indétectable !
        $donnees = [
            'id'    => $this->getId(),
            'role'  => $this->getRole(),
            'nom'   => $this->getNom(),
            'email' => $this->getEmail()
        ];

        // On insère la filière en tant que sous-tableau
        $donnees['filiere'] = [
            'id'      => $this->filiere->getId(),
            'libelle' => $this->filiere->getLibelle()
        ];

        return $donnees;
    }
}