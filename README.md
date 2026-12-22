# Site de gestion d'auto-école

Petit site web en HTML, CSS et PHP pour gérer les élèves, les thèmes de conduite et les séances.

Projet réalisé en équipe avec trois autres collègues.

## Fonctionnalités

- Ajouter et consulter des élèves.
- Inscrire ou désinscrire un élève à une séance.
- Consulter le planning et les statistiques d'un élève.
- Ajouter et désactiver des thèmes.
- Ajouter, supprimer et valider des séances.

## Prérequis

- Un serveur web capable d'exécuter PHP, par exemple Apache avec PHP.
- PHP avec l'extension `mysqli`.
- Une base de données MySQL ou MariaDB configurée avec les tables utilisées par le site.

## Démarrage

1. Récupérer le projet et le placer dans le répertoire servi par le serveur web.
2. Définir les variables d'environnement de la base de données dans la configuration du serveur :
   `DB_HOST`, `DB_USER`, `DB_PASSWORD` et `DB_NAME`.
3. Ouvrir `autoecole.html` depuis le serveur web.

Pour un test local, le serveur intégré de PHP peut servir les fichiers :

```bash
php -S 127.0.0.1:8000
```

Puis ouvrir <http://127.0.0.1:8000/autoecole.html>.

## Configuration de la base de données

La connexion est centralisée dans `config/database.php` et lit les paramètres depuis les variables d'environnement `DB_HOST`, `DB_USER`, `DB_PASSWORD` et `DB_NAME`. Elles doivent être définies dans l'environnement du serveur PHP ; le dépôt ne contient pas de fichier d'identifiants.

Aucun schéma SQL ni jeu de données n'est fourni dans ce dépôt. Il faut obtenir ou créer la base et les tables attendues par l'application avant de pouvoir utiliser ces pages.

Ne publie jamais de mot de passe ou d'identifiant réel dans le dépôt. En cas de configuration incomplète ou d'échec de connexion, le site affiche un message générique et consigne le détail côté serveur.

## Structure

```text
.
├── accueil.html
├── autoecole.html
├── menu.html
├── GestionEleve/   # Opérations liées aux élèves
├── GestionSeance/  # Opérations liées aux séances
├── GestionTheme/   # Opérations liées aux thèmes
└── css/            # Feuilles de style et images
```
