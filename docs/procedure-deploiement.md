# Procédure de déploiement – tp-docker-php

Toutes les commandes se lancent dans **PowerShell**, depuis le dossier du projet (`C:\docker-tp-php`).
Prérequis : Docker Desktop démarré (moteur Linux, backend WSL 2).

---

## 1. Lancement

Le tag Git détermine le code construit : `v1.0.0` (APP_VERSION=1.0.0 dans `.env.example`)
ou `v1.1.0` / `main` (APP_VERSION=1.1.0).

```powershell
Copy-Item .env.example .env          # une seule fois
docker compose config                # vérifier la configuration résolue
docker compose up -d --build         # construit mon-app-php:<APP_VERSION> et démarre le service
docker compose ps                    # le service web doit être "running (healthy)"
Invoke-RestMethod http://localhost:8080/health.php   # status = ok
```

Pages disponibles :

| URL | Rôle |
|---|---|
| http://localhost:8080/ | Accueil (version, conteneur, PHP) |
| http://localhost:8080/info.php | Informations non sensibles sur l'application |
| http://localhost:8080/health.php | Endpoint de santé JSON utilisé par le HEALTHCHECK |

Sans Compose (équivalent manuel) :

```powershell
docker build -t mon-app-php:1.0.0 --build-arg APP_VERSION=1.0.0 .
docker run -d --name serveur_php -p 8080:80 mon-app-php:1.0.0
```

## 2. Diagnostic

```powershell
docker compose ps                                        # état et santé
docker compose logs --tail 30 web                        # journaux Apache
docker inspect tp-php-web-1 --format "{{json .State.Health}}"   # détail du healthcheck
docker inspect tp-php-web-1 --format "{{.Config.Image}}"        # image réellement exécutée
docker exec tp-php-web-1 php -v
docker exec tp-php-web-1 ls -la /var/www/html
docker port tp-php-web-1
```

| Symptôme | Vérification |
|---|---|
| `localhost:8080` ne répond pas | `docker compose ps`, mapping de port, `docker compose logs` |
| `Port is already allocated` | changer `APP_PORT` dans `.env` (ex. 8081) |
| État `unhealthy` | `docker inspect ... .State.Health`, tester `curl -fsS http://localhost/health.php` dans le conteneur |
| `Cannot connect to the Docker daemon` | démarrer Docker Desktop, `docker context ls` |

## 3. Mise à jour vers 1.1.0

```powershell
git checkout v1.1.0                                     # code de la version 1.1.0
docker build -t mon-app-php:1.1.0 --build-arg APP_VERSION=1.1.0 .
$env:APP_VERSION = "1.1.0"
docker compose up -d                                    # remplace le conteneur par l'image 1.1.0
docker compose ps
docker inspect tp-php-web-1 --format "{{.Config.Image}}"   # -> mon-app-php:1.1.0
Invoke-RestMethod http://localhost:8080/health.php
```

L'image `mon-app-php:1.0.0` est **conservée** pour permettre le rollback.

## 4. Rollback vers 1.0.0

```powershell
$env:APP_VERSION = "1.0.0"
docker compose up -d                                    # pas de --build : on réutilise l'image 1.0.0 existante
docker compose ps
docker inspect tp-php-web-1 --format "{{.Config.Image}}"   # -> mon-app-php:1.0.0
Invoke-WebRequest http://localhost:8080 -UseBasicParsing   # la page affiche 1.0.0
```

Depuis le registre (autre machine) : `docker pull <utilisateur>/mon-app-php:1.0.0`.

> Ne jamais faire `docker compose up --build` pendant un rollback : cela reconstruirait le tag 1.0.0 avec le code courant.

## 5. Publication dans le registre (Docker Hub)

```powershell
$DockerUser = "<utilisateur>"
docker tag mon-app-php:1.0.0 "$DockerUser/mon-app-php:1.0.0"
docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"
docker login --username $DockerUser      # saisie interactive, jamais de mot de passe dans un fichier
docker push "$DockerUser/mon-app-php:1.0.0"
docker push "$DockerUser/mon-app-php:1.1.0"
docker logout
```

## 6. Nettoyage

```powershell
docker compose down
Remove-Item Env:APP_VERSION -ErrorAction SilentlyContinue
docker rm -f serveur_php serveur_php_dev 2>$null
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
docker image prune -f
docker system df
```

Ne pas utiliser `docker system prune -a` ni `docker volume prune` sur un poste partagé sans vérifier ce qui sera supprimé.
