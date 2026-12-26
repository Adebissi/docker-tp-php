# tp-docker-php – Activité S3 (Docker / livraison continue)

**Auteur :** Abdel Nawal Adebissi IMOROU

Mini-application PHP servie par Apache, conteneurisée avec Docker, décrite avec Docker Compose,
versionnée (1.0.0 et 1.1.0), publiée dans un registre, avec un scénario de mise à jour et de rollback.

## Contenu

| Fichier | Rôle |
|---|---|
| `index.php` | Page d'accueil : version applicative, nom du conteneur, date, version PHP |
| `info.php` | Informations **non sensibles** sur l'application |
| `health.php` | Endpoint de santé JSON (`{"status":"ok"}`) |
| `Dockerfile` | Image `php:8.2-apache`, version figée par `ARG/ENV APP_VERSION`, `HEALTHCHECK` |
| `.dockerignore` | Exclut Git, docs, preuves, `.env`… du contexte de build |
| `compose.yaml` | Service `web`, image `mon-app-php:${APP_VERSION}`, port `${APP_PORT}` |
| `.env.example` | Valeurs par défaut (à copier en `.env`, jamais de secret) |
| `docs/procedure-deploiement.md` | Lancement, diagnostic, mise à jour, rollback, nettoyage |
| `docs/retour-experience.md` | Retour d'expérience |
| `preuves/` | Captures d'écran |

## Démarrage rapide

```powershell
Copy-Item .env.example .env
docker compose up -d --build
docker compose ps
Invoke-RestMethod http://localhost:8080/health.php
```

Puis ouvrir http://localhost:8080, http://localhost:8080/info.php et http://localhost:8080/health.php.

## Versions

| Tag Git | Image | Changements |
|---|---|---|
| `v1.0.0` | `mon-app-php:1.0.0` | Accueil, `info.php`, `health.php`, healthcheck |
| `v1.1.0` | `mon-app-php:1.1.0` | Nouveau bandeau « Nouveautés » sur l'accueil, journal des versions dans `info.php` |

Images publiées : `<utilisateur>/mon-app-php:1.0.0` et `<utilisateur>/mon-app-php:1.1.0` sur Docker Hub.

La version est **inscrite dans l'image** au build (`--build-arg APP_VERSION=…`) : la version affichée
correspond toujours à l'image réellement exécutée, ce qui rend le rollback vérifiable.

## Mise à jour et rollback (résumé)

```powershell
# Mise à jour
$env:APP_VERSION = "1.1.0"; docker compose up -d
# Rollback
$env:APP_VERSION = "1.0.0"; docker compose up -d
# Image réellement exécutée
docker inspect tp-php-web-1 --format "{{.Config.Image}}"
```

Détail complet : [docs/procedure-deploiement.md](docs/procedure-deploiement.md).

## Sécurité

- Aucun mot de passe, token ou secret dans le dépôt, le Dockerfile, `compose.yaml` ou les captures.
- `.env` est ignoré par Git ; seul `.env.example` (valeurs non sensibles) est versionné.
- La connexion au registre se fait par `docker login` interactif.
- `info.php` n'affiche que des informations publiques (pas de `phpinfo()`, pas de variables d'environnement).
