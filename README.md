# BriefLab – starter Laravel / React

BriefLab est une application destinée à l'équipe pédagogique d'un bootcamp : on y centralise les **documents pédagogiques** (référentiel, fiches sprint, briefs, guides…) et les **briefs projet** structurés (contexte, user stories, livrables, critères de performance, compétences visées…).

Ce dépôt est le **starter** du test technique : toute la base « CRUD » est fournie et fonctionnelle, pour que tu puisses te concentrer sur ce que demande le brief du test.

| Partie | Technologies |
|---|---|
| `backend/` | Laravel 13 (API JSON pure), Sanctum (tokens Bearer), Pest |
| `frontend/` | React 19 + Vite (JavaScript/JSX), React Router, `fetch`, CSS simple |
| Base de données | PostgreSQL 17 + pgvector (Docker) – repli possible sur SQLite |
| Queue | Laravel queue, driver `database` |

---

## Prérequis

- **PHP 8.3+** avec les extensions `pdo_sqlite` (tests) et, pour PostgreSQL en local, `pdo_pgsql`
- **Composer** 2
- **Node.js 22** et npm
- **Docker Desktop** (recommandé) pour PostgreSQL/pgvector, l'API et le worker de queue

---

## Installation

### 1. Backend – option A : avec Docker (recommandé)

Docker lance trois services : `db` (PostgreSQL 17 + pgvector), `api` (`php artisan serve` sur le port 8000) et `queue` (`php artisan queue:work`).

```bash
# depuis la racine du dépôt
cp backend/.env.example backend/.env            # PowerShell : Copy-Item backend/.env.example backend/.env

docker compose build
docker compose up -d db
docker compose run --rm api composer install
docker compose run --rm api php artisan key:generate
docker compose run --rm api php artisan migrate --seed
docker compose up -d
```

L'API répond sur <http://localhost:8000/api/health> → `{"status":"ok"}`.

> Dans les conteneurs, `DB_HOST` vaut `db` (surchargé par `docker-compose.yml`) ; le fichier `.env` garde `127.0.0.1` pour un PHP lancé sur ta machine.

Commandes utiles : `docker compose logs -f api queue`, `docker compose exec api php artisan tinker`, `docker compose down` (ajoute `-v` pour supprimer les données PostgreSQL).

### 1. Backend – option B : PHP en local

```bash
cd backend
cp .env.example .env                             # PowerShell : Copy-Item .env.example .env
composer install
php artisan key:generate
```

Choisis ensuite ta base :

- **PostgreSQL via Docker** (extension `pdo_pgsql` requise) : `docker compose up -d db` depuis la racine, puis garde la configuration par défaut du `.env`.
- **SQLite (repli sans Docker)** : dans `backend/.env`, mets `DB_CONNECTION=sqlite` et commente les lignes `DB_HOST` à `DB_PASSWORD`, puis crée le fichier de base :

  ```bash
  touch database/database.sqlite                 # PowerShell : New-Item database/database.sqlite
  ```

  ⚠️ SQLite suffit pour tout ce qui est fourni dans le starter, mais **les fonctionnalités vectorielles nécessiteront PostgreSQL + pgvector**.

Puis :

```bash
php artisan migrate --seed
php artisan serve                                # http://localhost:8000
php artisan queue:work --tries=3                 # dans un second terminal
```

### 2. Frontend

```bash
cd frontend
cp .env.example .env                             # PowerShell : Copy-Item .env.example .env
npm install
npm run dev                                      # http://localhost:5173
```

`VITE_API_URL` (dans `frontend/.env`) pointe par défaut sur `http://localhost:8000/api`. Le CORS de Laravel autorise `http://localhost:5173` (variable `FRONTEND_URL` du `.env` backend).

---

## Comptes de démo

| E-mail | Mot de passe | Nom |
|---|---|---|
| `formateur@brieflab.test` | `password` | Formateur Démo (auteur des documents et du brief seedés) |
| `coordination@brieflab.test` | `password` | Coordination Pédagogique |

Le seed (`php artisan db:seed`) est relançable : il met à jour les données existantes sans les dupliquer. Pour repartir de zéro : `php artisan migrate:fresh --seed`.

Données seedées : les compétences de `corpus/competences.json`, un document par fichier `.md` de `corpus/` (front matter YAML `titre`, `type`, `source` ; statut `not_indexed`) et un brief humain validé reprenant `corpus/exemple-brief-reservations-laravel.md`.

---

## Tests

```bash
cd backend
php artisan test
```

Les tests (Pest) tournent sur SQLite en mémoire (`phpunit.xml`) : ni Docker ni PostgreSQL ne sont nécessaires. Ils couvrent la santé, l'authentification (login OK/KO, 401 sans token), le CRUD des documents (201, 422, 403, 404), les briefs (compétence inexistante → 422, validation, droits), les endpoints stub (501) et le seed.

Côté frontend : `npm run build` et `npm run lint`.

---

## API

Préfixe `/api`, JSON uniquement. Toutes les routes sauf `health`, `auth/register` et `auth/login` exigent l'en-tête `Authorization: Bearer <token>` (sinon 401).

| Méthode | Route | Description |
|---|---|---|
| GET | `/health` | `{ status: "ok" }` |
| POST | `/auth/register` | `name`, `email`, `password` (≥ 8) → `{ token, user }` |
| POST | `/auth/login` | → `{ token, user }` ; 401 si identifiants invalides |
| GET | `/auth/me` | utilisateur courant |
| POST | `/auth/logout` | révoque le token courant (204) |
| GET | `/competences` | liste, filtre `?type=technique\|transversale` |
| GET | `/documents` | pagination `?page=` `?perPage=` (défaut 20, max 100), filtres `?type=` `?q=` |
| POST | `/documents` | création (201) |
| GET | `/documents/{id}` | détail |
| PUT | `/documents/{id}` | modification (auteur uniquement, sinon 403) |
| DELETE | `/documents/{id}` | suppression (auteur uniquement) → 204 |
| POST | `/documents/{id}/index` | **stub → 501** |
| GET | `/briefs` | pagination, filtres `?status=` `?origin=` |
| POST | `/briefs` | création manuelle (`origin=human`, `status=draft`) |
| GET | `/briefs/{id}` | détail |
| PUT | `/briefs/{id}` | modification (auteur uniquement) |
| PATCH | `/briefs/{id}/validate` | passe le statut à `validated` |
| DELETE | `/briefs/{id}` | suppression (auteur uniquement) → 204 |
| POST | `/briefs/generate` | **stub → 501** |
| POST | `/ask` | **stub → 501** |

Formats :

- Les ressources sont renvoyées dans une clé `data` (API Resources Laravel), en camelCase (`indexStatus`, `userStories`, `criteresPerformance`, `createdBy`…). Les listes paginées ajoutent `links` et `meta` (`current_page`, `last_page`, `per_page`, `total`).
- Erreur de validation : **422** `{ "message": "...", "errors": { "champ": ["message en français"] } }`.
- Erreurs : `{ "message": "..." }` avec 401, 403, 404, 501… Une erreur 500 ne renvoie jamais de trace technique au client : le détail est dans `backend/storage/logs/laravel.log`.

Exemple de corps pour `POST /api/briefs` :

```json
{
  "title": "Gestion d'une médiathèque",
  "context": "Une médiathèque veut informatiser ses prêts.",
  "userStories": ["En tant que lecteur, je veux emprunter un livre afin de le lire chez moi."],
  "modalites": { "mode": "groupe", "dureeJours": 5 },
  "livrables": ["Dépôt GitHub"],
  "criteresPerformance": ["Les prêts en retard sont signalés."],
  "modalitesEvaluation": "Soutenance de 30 minutes.",
  "competences": [{ "code": "C5", "niveau": "N2" }]
}
```

---

## Structure du code

```
brieflab-laravel-react/
├── backend/
│   ├── app/
│   │   ├── Enums/                 # DocumentType, IndexStatus, BriefStatus, BriefOrigin, CompetenceLevel, WorkMode…
│   │   ├── Http/
│   │   │   ├── Controllers/       # Auth, Competence, Document, Brief + stubs (DocumentIndex, BriefGeneration, Ask)
│   │   │   ├── Middleware/        # ForceJsonResponse
│   │   │   ├── Requests/          # Form Requests (validation, messages en français)
│   │   │   └── Resources/         # API Resources (format JSON camelCase)
│   │   ├── Models/                # User, Competence, Document, Brief
│   │   ├── Policies/              # DocumentPolicy, BriefPolicy (droits de l'auteur)
│   │   └── Support/MarkdownFile.php  # lecture front matter YAML + corps markdown
│   ├── bootstrap/app.php          # middlewares et rendu JSON des erreurs de l'API
│   ├── config/brieflab.php        # chemin du corpus (CORPUS_PATH)
│   ├── database/                  # migrations, factories, seeders
│   ├── lang/fr/                   # traductions de la validation
│   ├── routes/api.php
│   ├── tests/                     # tests Pest (Feature + Unit)
│   └── Dockerfile
├── frontend/
│   └── src/
│       ├── api/                   # client fetch (token, erreurs) + un module par ressource
│       ├── auth/                  # AuthProvider, useAuth, RequireAuth
│       ├── components/            # Layout, Alert, Badge, Pagination, Placeholder…
│       ├── constants/labels.js    # libellés français des valeurs de l'API
│       ├── hooks/                 # useApi, useAsyncAction
│       └── pages/                 # une page par écran
├── corpus/                        # documents markdown + competences.json (source du seed)
├── docs/                          # DECISIONS.md, AI_USAGE.md, FEEDBACK.md (à compléter)
└── docker-compose.yml
```

---

## Ce qui est fourni

- API Laravel complète pour l'authentification (Sanctum), les compétences (lecture), les documents et les briefs : validation par Form Requests, API Resources, policies (403 si tu n'es pas l'auteur), pagination et filtres, erreurs JSON en français.
- Enums PHP, relations Eloquent, factories et seeders relançables alimentés par `corpus/`.
- Les endpoints `POST /api/documents/{id}/index`, `POST /api/briefs/generate` et `POST /api/ask`, **déclarés et protégés par l'authentification**, qui renvoient pour l'instant 501.
- Une queue Laravel configurée (driver `database`, table `jobs`, service `queue` dans Docker) – aucun job n'est encore écrit.
- PostgreSQL 17 avec l'image pgvector via Docker.
- Front React : connexion, documents (liste filtrable, badge de statut d'indexation, bouton « Indexer », détail, création/modification), référentiel de compétences, briefs (liste, détail structuré, validation, suppression), et deux pages déjà routées : **« Générer un brief »** (`/briefs/generate`) et **« Assistant référentiel »** (`/assistant`).
- Des tests Pest qui passent, à utiliser comme modèles.
- Les modèles `docs/DECISIONS.md`, `docs/AI_USAGE.md` et `docs/FEEDBACK.md`.

## Ce qui n'est PAS fourni

- **Aucune fonctionnalité d'IA** : pas de SDK ni de clé, pas de schéma ni de code pour l'indexation, la recherche, la génération de briefs ou l'assistant. Les trois endpoints stub et les deux pages placeholder sont à implémenter.
- Aucun job de queue.

👉 Le détail de ce qui est attendu se trouve dans **le brief du test** qui t'a été remis. Documente tes choix dans `docs/DECISIONS.md` et ton usage des outils d'IA dans `docs/AI_USAGE.md`.
