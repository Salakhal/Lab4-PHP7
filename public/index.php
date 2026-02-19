<?php
declare(strict_types=1);

// 1. Un Autoloader réécrit avec des variables différentes
spl_autoload_register(function (string $nomClasse) {
    $namespacePrefix = 'App\\';
    $dossierSource = __DIR__ . '/../src/';

    $taillePrefix = strlen($namespacePrefix);
    
    // Vérifie si la classe utilise bien notre namespace "App\"
    if (strncmp($namespacePrefix, $nomClasse, $taillePrefix) !== 0) {
        return;
    }

    // Construit le chemin final du fichier
    $finChemin = substr($nomClasse, $taillePrefix);
    $cheminComplet = $dossierSource . str_replace('\\', '/', $finChemin) . '.php';

    if (file_exists($cheminComplet)) {
        require_once $cheminComplet;
    }
});

// Importation de tes classes
use App\Entity\Filiere;
use App\Entity\Etudiant;
use App\Entity\Enseignant;
use App\Service\PrinterService;

// --- DÉBUT DU SCÉNARIO DE TEST ---

echo "<h2>Résultats du LAB 3 - Héritage & Polymorphisme</h2>";
echo "<hr>";

// Création de données d'exemple complètement différentes
$filiereDev = new Filiere(5, "Ingénierie Logicielle");

$etudiant1 = new Etudiant(null, "Amina", "amina.etu@ecole.ma", $filiereDev);
$etudiant2 = new Etudiant(null, "Yassine", "yassine.etu@ecole.ma", $filiereDev);

$professeur = new Enseignant(null, "Prof. Alami", "alami@ecole.ma", "Professeur Habilité");

// Regroupement pour tester le polymorphisme
$groupePersonnes = [$etudiant1, $etudiant2, $professeur];

echo "<h3>1. Affichage via PrinterService :</h3>";
$serviceImpression = new PrinterService();
// Ajout de balises <pre> directement dans index.php pour un affichage web propre
echo "<pre>";
$serviceImpression->printLabels($groupePersonnes);
echo "</pre>";


echo "<h3>2. Test de l'interface Exportable (Format JSON) :</h3>";

echo "<strong>Export de l'étudiant 1 :</strong>";
echo "<pre style='background:#f4f4f4; padding:10px;'>";
echo json_encode($etudiant1->toArray(), JSON_PRETTY_PRINT);
echo "</pre>";

echo "<strong>Export du professeur :</strong>";
echo "<pre style='background:#f4f4f4; padding:10px;'>";
echo json_encode($professeur->toArray(), JSON_PRETTY_PRINT);
echo "</pre>";