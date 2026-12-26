# Retour d'expérience – Activité S3 Docker

**Auteur :** Abdel Nawal Adebissi IMOROU

## Ce qui a été réalisé

J'ai conteneurisé une petite application PHP/Apache à partir de l'image officielle `php:8.2-apache`, avec trois pages : l'accueil, une page `info.php` qui n'affiche que des informations non sensibles (pas de `phpinfo()`), et un point de santé `health.php` utilisé par le `HEALTHCHECK` du Dockerfile. Deux versions ont été construites depuis les tags Git `v1.0.0` et `v1.1.0`, publiées sur Docker Hub (`adebissi/mon-app-php`), puis déployées avec Docker Compose. Le retour arrière de la 1.1.0 vers la 1.0.0 a été vérifié avec `docker compose ps`, `docker inspect` et le navigateur.

## Difficultés rencontrées

La première difficulté a été l'installation : WSL n'était pas présent sur le poste. Il a fallu l'activer en administrateur, redémarrer, puis installer Docker Desktop avec le moteur WSL 2. Au premier lancement, le moteur est resté plusieurs minutes sans répondre pendant le formatage de son disque virtuel. Les journaux de Docker Desktop m'ont permis de comprendre qu'il ne s'agissait pas d'une panne. Une connexion lente a aussi beaucoup ralenti le téléchargement de l'installateur et de l'image de base.

## Ce que j'en retiens

Le point le plus important est de rendre chaque version identifiable. La version est passée en `--build-arg` et inscrite dans l'image, ce qui permet de savoir exactement ce qui tourne. Le rollback ne doit jamais reconstruire (`--build`) : il réutilise une image déjà testée et publiée. Le healthcheck permet de voir tout de suite si le conteneur fonctionne réellement. Enfin, aucun secret n'est versionné : `.env` est ignoré par Git, et la connexion au registre se fait de façon interactive.
