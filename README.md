# Projet libre : LeBonVerre

## Présentation du projet

LeBonVerre est une application web développée dans le cadre de notre projet libre. Elle permet de découvrir, de rechercher et de partager des accords entre des plats et des boissons, avec ou sans alcool.

Notre objectif est de faciliter le choix d'une boisson adaptée à un plat grâce à une base de données qui peut être enrichie par les utilisateurs. Ceux-ci peuvent également partager leurs avis à l'aide de notes et de commentaires.

## Accéder au site

**[Découvrir LeBonVerre](https://lebonverre.alwaysdata.net/index.php)**

Le site est hébergé sur Alwaysdata.

## Fonctionnalités

- Rechercher les accords associés à un plat.
- Ajouter et consulter des plats et leurs descriptions.
- Ajouter et consulter des boissons (type, origine, description et degré d'alcool).
- Créer des accords entre les plats et les boissons.
- Attribuer une note sur 5 et un commentaire à une boisson.
- Attribuer une note sur 5 et un commentaire à un accord.
- Consulter les notes et les commentaires enregistrés.

## Technologies utilisées

| Technologie | Utilisation |
| --- | --- |
| HTML / CSS | Structure et présentation des pages web |
| PHP | Traitement des formulaires et interactions avec la base de données |
| SQLite | Stockage des plats, boissons, accords et évaluations |
| Git / GitHub | Gestion des versions et travail collaboratif |
| Alwaysdata | Hébergement de l'application web |

## Organisation du projet

- `Conception/` : éléments de conception du projet.
- `Base de données/` : fichiers relatifs à la base de données.
- `src/` : code source de l'application web.
- `README.md` : présentation et documentation du projet.

## Installation en local

1. Installer un environnement PHP, par exemple WampServer, avec la prise en charge de SQLite.
2. Cloner le dépôt : `git clone https://github.com/Novah974-8/LeBonVerre.git`.
3. Placer le projet dans le dossier web du serveur local (par exemple `www` pour WampServer).
4. Vérifier le chemin de la base SQLite dans `src/config.php` et les droits d'écriture nécessaires.
5. Démarrer le serveur web et accéder à `http://localhost/LeBonVerre/src/index.php` si le dossier a conservé ce nom.

## Objectifs pédagogiques

- Concevoir et exploiter une base de données relationnelle.
- Développer une application web dynamique en PHP.
- Gérer les interactions entre les formulaires et la base de données.
- Travailler en équipe avec Git et GitHub.
- Déployer une application web sur un hébergeur.

## Auteurs

- TECHER Noah - TECN05120500
- DAMAGEUX Lucas - DAML25070400

---

**LeBonVerre — À chaque plat, son accord !**
