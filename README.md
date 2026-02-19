# LAB 3 — Héritage, Classes Abstraites et Interfaces en PHP

Ce dépôt contient ma solution pour le **LAB 3** du cours *Ingénierie Logicielle Web avec PHP 7*. L'objectif de ce projet est de mettre en pratique les concepts avancés de la Programmation Orientée Objet (POO) en construisant une architecture multicouche solide.



## 🎯 Objectifs Pédagogiques
- **Héritage** (`extends`) : Mutualisation des propriétés et méthodes communes pour respecter le principe DRY (Don't Repeat Yourself).
- **Classes Abstraites** (`abstract`) : Création de la classe de base `Personne` qui force l'implémentation de certaines méthodes par ses enfants.
- **Interfaces** (`implements`) : Définition de contrats stricts via `IdentifiableInterface` et `ExportableInterface`.
- **Polymorphisme** : Manipulation dynamique d'objets différents (`Etudiant`, `Enseignant`) via un type commun dans un service dédié.
- **Autoloading personnalisé** : Chargement automatique des classes basé sur l'organisation des namespaces (style PSR-4).

## 📂 Architecture du Projet

La structure sépare clairement la logique métier, les contrats et les services :

```text
project/
├── public/
│   └── index.php         
└── src/
    ├── Contract/          
    │   ├── ExportableInterface.php
    │   └── IdentifiableInterface.php
    ├── Entity/            
    │   ├── Enseignant.php
    │   ├── Etudiant.php
    │   ├── Filiere.php
    │   └── Personne.php
    └── Service/           
        └── PrinterService.php

```
 ## Exemple de sortie 
<img width="885" height="887" alt="image" src="https://github.com/user-attachments/assets/885721fa-d4f3-4dbd-92b4-d74f5cd61b34" />
