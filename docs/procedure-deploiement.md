# Procédure de déploiement Docker

## 1. Objectif

Ce document décrit les opérations nécessaires pour construire, publier, déployer et mettre à jour une application PHP/Apache conteneurisée avec Docker.

Il présente également la procédure de rollback permettant de revenir à une version antérieure en cas de problème.

## 2. Prérequis

Avant de commencer, vérifier que les outils suivants sont disponibles :

- Docker Desktop.
- Docker Engine.
- Docker Compose.
- PowerShell.
- Un compte sur un registre Docker autorisé.

Vérifier le fonctionnement de Docker :

```powershell
docker version
docker info
```

## 3. Préparation du projet

Se placer dans le répertoire du projet :

```powershell
cd chemin/vers/docker-tp-php
```

Vérifier la présence des fichiers :

```powershell
Get-ChildItem
```

Créer le fichier `.env` à partir du modèle :

```powershell
Copy-Item .env.example .env
```

Vérifier la configuration Compose :

```powershell
docker compose config
```

## 4. Construction de la version 1.0.0

Construire l'image initiale :

```powershell
docker build -t mon-app-php:1.0.0 .
```

Vérifier la présence de l'image :

```powershell
docker image ls
```

Cette première version constitue la version de référence pour le scénario de rollback.

## 5. Construction de la version 1.1.0

Modifier la page `index.php` afin d'ajouter une amélioration visible à l'application.

Construire ensuite la nouvelle image :

```powershell
docker build -t mon-app-php:1.1.0 .
```

Vérifier les deux versions :

```powershell
docker image ls
```

Les images `mon-app-php:1.0.0` et `mon-app-php:1.1.0` doivent être disponibles localement.

## 6. Publication dans le registre Docker

Remplacer `VOTRE_UTILISATEUR` par le nom d'utilisateur réel du registre.

Se connecter :

```powershell
docker login
```

Associer les tags du registre aux images locales :

```powershell
docker tag mon-app-php:1.0.0 VOTRE_UTILISATEUR/mon-app-php:1.0.0

docker tag mon-app-php:1.1.0 VOTRE_UTILISATEUR/mon-app-php:1.1.0
```

Publier les deux versions :

```powershell
docker push VOTRE_UTILISATEUR/mon-app-php:1.0.0

docker push VOTRE_UTILISATEUR/mon-app-php:1.1.0
```

Vérifier sur le registre que les deux tags sont disponibles.

## 7. Déploiement de la version 1.1.0

Dans le fichier `.env`, définir :

```env
APP_VERSION=1.1.0
APP_PORT=8080
```

Le fichier `compose.yaml` doit référencer la version définie par `APP_VERSION`.

Pour déployer l'application :

```powershell
docker compose pull
docker compose up -d
```

Vérifier l'état du conteneur :

```powershell
docker compose ps
```

Consulter les journaux :

```powershell
docker compose logs --tail 30 web
```

Identifier l'image réellement exécutée :

```powershell
docker compose images
```

Ou :

```powershell
docker inspect $(docker compose ps -q web) --format '{{.Config.Image}}'
```

## 8. Vérification de l'application

Tester les trois pages depuis PowerShell :

```powershell
Invoke-WebRequest http://localhost:8080 -UseBasicParsing

Invoke-WebRequest http://localhost:8080/info.php -UseBasicParsing

Invoke-RestMethod http://localhost:8080/health.php
```

Vérifier également leur affichage dans un navigateur :

- http://localhost:8080
- http://localhost:8080/info.php
- http://localhost:8080/health.php

La page d'accueil doit afficher la version `1.1.0` et le point de santé doit indiquer que le service fonctionne.

## 9. Procédure de rollback vers 1.0.0

En cas de problème avec la version `1.1.0`, modifier le fichier `.env` :

```env
APP_VERSION=1.0.0
APP_PORT=8080
```

Redéployer la version précédente :

```powershell
docker compose pull
docker compose up -d
```

Vérifier le service :

```powershell
docker compose ps
docker compose logs --tail 30 web
```

Identifier l'image exécutée :

```powershell
docker compose images
```

Tester l'application :

```powershell
Invoke-WebRequest http://localhost:8080 -UseBasicParsing

Invoke-RestMethod http://localhost:8080/health.php
```

La page d'accueil doit maintenant afficher la version `1.0.0`.

Ce retour à une version antérieure constitue le rollback.

## 10. Nettoyage

Après les tests, arrêter et supprimer les ressources créées par Compose :

```powershell
docker compose down
```

Si nécessaire, supprimer les images locales :

```powershell
docker image rm mon-app-php:1.0.0

docker image rm mon-app-php:1.1.0
```

Ne supprimer que les ressources qui ne sont plus nécessaires.

## 11. Diagnostic en cas de problème

### Docker ne démarre pas

Vérifier Docker Desktop et WSL 2 :

```powershell
wsl --status
wsl --update
```

### Le port 8080 est déjà utilisé

Modifier `APP_PORT` dans `.env`, par exemple :

```env
APP_PORT=8081
```

Puis relancer :

```powershell
docker compose up -d
```

### Le conteneur ne démarre pas

Consulter les journaux :

```powershell
docker compose logs web
```

### Le healthcheck échoue

Inspecter l'état du conteneur :

```powershell
docker inspect $(docker compose ps -q web)
```

### La publication dans le registre échoue

Vérifier :

- Le nom d'utilisateur du registre.
- Le nom du dépôt.
- Le tag de l'image.
- L'authentification.
- Les droits de publication.

## 12. Conclusion

Cette procédure permet de reproduire les opérations de livraison de l'application PHP/Apache : construction des images, publication, déploiement, vérification du service et rollback.

Elle permet également de conserver des versions précises afin de faciliter la maintenance et la gestion des mises à jour.