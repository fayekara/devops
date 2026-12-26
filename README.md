# Docker TP PHP/Apache

## 1. Présentation du projet

Ce projet consiste à conteneuriser une application web PHP avec Apache à l'aide de Docker.

Il a pour objectif de mettre en pratique les principales opérations liées à la conteneurisation et à la livraison d'une application :

- Construire une image Docker à partir d'un Dockerfile.
- Exécuter une application PHP dans un conteneur Apache.
- Publier et tester les ports du conteneur.
- Utiliser Docker Compose pour gérer le service.
- Versionner une image Docker.
- Publier des images dans un registre.
- Déployer une nouvelle version et effectuer un rollback.

## 2. Technologies utilisées

- Windows 11
- Docker Desktop
- WSL 2
- Docker Engine
- Docker Compose
- PHP
- Apache
- PowerShell

## 3. Structure du projet

```text
docker-tp-php/
├── index.php
├── info.php
├── health.php
├── Dockerfile
├── .dockerignore
├── compose.yaml
├── .env.example
├── README.md
├── docs/
│   ├── procedure-deploiement.md
│   └── retour-experience.md
└── preuves/
    ├── 01-docker-windows.png
    ├── 02-image-1-0.png
    ├── 03-version-1-1.png
    ├── 04-registre.png
    └── 05-rollback.png
```

## 4. Fonctionnalités

L'application comporte trois pages principales :

| Page | Description |
|---|---|
| `index.php` | Page d'accueil de l'application |
| `info.php` | Informations non sensibles sur l'application |
| `health.php` | Vérification de l'état du service |

## 5. Versions Docker

Deux versions de l'application sont construites :

- `1.0.0` : version initiale.
- `1.1.0` : version enrichie avec une modification visible de l'application.

Les deux versions sont conservées afin de permettre une démonstration de mise à jour et de rollback.

## 6. Installation et lancement

### Prérequis

- Docker Desktop installé et démarré.
- Docker Engine opérationnel.
- Docker Compose disponible.
- Le dépôt du projet récupéré localement.

### Configuration

Copier le fichier d'exemple :

```powershell
Copy-Item .env.example .env
```

Adapter les variables du fichier `.env` si nécessaire.

### Démarrage

```powershell
docker compose config
docker compose up -d --build
```

Vérifier le service :

```powershell
docker compose ps
docker compose logs --tail 30 web
```

## 7. Accès à l'application

Avec le port par défaut `8080`, ouvrir :

- Accueil : http://localhost:8080
- Informations : http://localhost:8080/info.php
- Santé du service : http://localhost:8080/health.php

## 8. Déploiement et rollback

La procédure complète de construction, publication, déploiement de la version `1.1.0` et retour à la version `1.0.0` est décrite dans :

`docs/procedure-deploiement.md`

## 9. Preuves de réalisation

Le dossier `preuves/` contient les captures d'écran permettant de vérifier :

- Le fonctionnement de Docker sous Windows.
- La présence des images versionnées.
- Le déploiement de la version `1.1.0`.
- La publication des images dans le registre.
- Le rollback vers la version `1.0.0`.

## 10. Sécurité

Aucun mot de passe, token ou autre secret ne doit être intégré aux fichiers du projet ou aux captures d'écran.

Le fichier `.env` contenant la configuration locale ne doit pas être publié dans le dépôt. Utiliser `.env.example` pour présenter les variables nécessaires.

## 11. Auteur

- Nom : [Ton nom et prénom]
- Formation : DevOps
- Activité : S3 – Docker
- Projet : Conteneurisation d'une application PHP/Apache