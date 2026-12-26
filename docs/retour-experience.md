# Retour d'expérience – Activité S3 Docker

La réalisation de cette activité m'a permis de mieux comprendre le fonctionnement de Docker et son importance dans le processus de déploiement des applications.

Au début du travail, j'ai procédé à la vérification de mon environnement Windows et à la configuration de Docker Desktop avec WSL 2. Cette étape m'a permis de comprendre le rôle de Docker Engine et l'importance de disposer d'un environnement correctement configuré avant de manipuler les conteneurs.

Ensuite, j'ai travaillé sur la conteneurisation d'une application PHP/Apache. La création du Dockerfile m'a permis de comprendre comment construire une image contenant l'application et son environnement d'exécution. J'ai également appris à manipuler les images, les conteneurs, les ports et les journaux à travers les commandes Docker.

L'utilisation de Docker Compose a constitué une étape importante, car elle permet de décrire la configuration du service dans un fichier unique et de simplifier son lancement. L'ajout des pages `info.php` et `health.php` a également permis de mieux comprendre l'intérêt de séparer les fonctionnalités de l'application et de vérifier la disponibilité du service.

La gestion des versions `1.0.0` et `1.1.0` m'a particulièrement intéressé. J'ai pu mettre en pratique le principe de versionnement, la publication des images dans un registre et le déploiement d'une nouvelle version. Le scénario de rollback m'a montré l'importance de conserver les versions précédentes afin de pouvoir revenir rapidement à un état fonctionnel.

Cette activité a renforcé mes compétences en conteneurisation et m'a permis de mieux comprendre les bases de la livraison et de l'exploitation d'une application dans un environnement DevOps.