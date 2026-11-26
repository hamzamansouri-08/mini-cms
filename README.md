# Mini-CMS

Projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+), 3e année MDW, ISET Sidi Bouzid.

Auteur : hamza mansouri, groupe MDW32.

Mini-CMS évoluera au fil du semestre vers une petite plateforme de publication : pages publiques, back-office authentifié, API JSON et tests Pest. Chaque session se termine par un tag Git (`lab-01`, `lab-01b`, puis un tag par session).

## État actuel (session 14, tag lab-08)

- API JSON avec lectures publiques, filtres, authentification Sanctum et opérations protégées sur les articles.
- `GET /api/posts` : articles publiés, paginés (`?per_page=` de 1 à 50, 5 par défaut), filtrables par slug de catégorie (`?category=`) ou de tag (`?tag=`).
- `GET /api/posts/{post}` : un article publié ; un brouillon renvoie 403 et un numéro inconnu 404, en JSON.
- `GET /api/categories` et `GET /api/categories/{category}` : catégories et nombre d'articles publiés.
- `POST /api/login` crée un jeton Sanctum ; `POST /api/logout` révoque uniquement le jeton courant.
- `POST`, `PUT` et `DELETE /api/posts[/{post}]` requièrent un jeton et réutilisent les Form Requests et la `PostPolicy`.
- Réponses mises en forme par `PostResource` et `CategoryResource` : ni e-mail ni rôle des auteurs, dates ISO 8601.
- 92 tests Pest passent. Les scénarios API ont aussi été vérifiés avec `curl.exe` ; Postman n'étant pas installé, une collection importable est fournie dans `postman/`.

## Données de démonstration

Après un clone, reconstruire la base avec `php artisan migrate:fresh --seed`. Attention : cette commande vide la base avant de la remplir.

## Prérequis

- PHP et Composer (PHP 8.3 ou plus depuis https://www.php.net/downloads, avec les extensions curl, fileinfo, mbstring, openssl, pdo_sqlite, sqlite3 et zip activées dans php.ini, et Composer depuis https://getcomposer.org).
- Node.js LTS et npm.
- Git.

## Installation

### Bash (Git Bash, macOS, Linux)

```bash
git clone https://github.com/hamzamansouri-08/mini-cms.git
cd mini-cms
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
composer run dev
```

### PowerShell (Windows)

```powershell
git clone https://github.com/VOTRE-UTILISATEUR/mini-cms.git
cd mini-cms
composer install
npm install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate
composer run dev
```

Ouvrir ensuite http://localhost:8000 (adresse de l'application, différente de l'adresse de Vite sur le port 5173).

## Captures d'écran

### Page À propos

![Page A propos](screenshots/s02-a-propos.png)

### Accueil avec le layout

![Page d'accueil avec le layout](screenshots/s03-accueil.png)

### Liste des articles

![Liste des articles](screenshots/s03-articles.png)

### Détail d'un article

![Détail d'un article](screenshots/s03-article.png)

### Session 04

![Liste des articles](screenshots/s04-articles.png)

### Session 05

![Liste paginée des articles](screenshots/s05-articles.png)

![Formulaire avec erreurs de validation](screenshots/s05-formulaire.png)

### Session 06

![Formulaire de modification prérempli](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)

### Session 07

![Liste des articles avec leur catégorie, leur auteur et leurs tags](screenshots/s07-liste-relations.png)

![Page d'un article avec ses tags et les articles de la même catégorie](screenshots/s07-detail-tags.png)

### Session 08

![Formulaire de modification avec la catégorie et les tags](screenshots/s08-formulaire-relations.png)

![Page des articles d'une catégorie](screenshots/s08-page-categorie.png)

### Session 09

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable pour un identifiant inexistant](screenshots/s09-article-introuvable.png)

### Session 10

![Validation en français du back-office](screenshots/s10-validation-fr.png)

![Pages d'erreur intégrées au layout](screenshots/s10-pages-erreur.png)

### Session 12

![Page 403 « Réservé aux administrateurs. » pour un compte auteur sur /admin/tags](screenshots/s12-admin-interdit.png)

![Barre de navigation d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

### Session 13

![Navigateur : réponse JSON de GET /api/posts?per_page=2, avec data, links et meta](screenshots/s13-api-liste.png)

![Navigateur : réponse 422 de GET /api/posts?per_page=500, avec le message en français](screenshots/s13-api-422.png)

### Session 14

La collection Postman et les notes du défi sont dans `postman/` et `notes/s14-defi.md`. La collection n'a pas été exécutée dans Postman sur ce poste ; les tests fonctionnels et appels API ont été faits avec Pest et `curl.exe`.

## Routes disponibles

| Méthode | URI | Nom | Action |
|---|---|---|---|
| GET | `/` | `home` | `PageController@home` |
| GET | `/a-propos` | `about` | `PageController@about` |
| GET | `/heure` | `time` | `PageController@time` |
| GET | `/posts` | `posts.index` | `PostController@index` |
| GET | `/posts/archive/{year}` | `posts.archive` | `PostController@archive` |
| GET | `/posts/categorie/{category:slug}` | `posts.category` | `PostController@byCategory` |
| GET | `/posts/tag/{tag:slug}` | `posts.tag` | `PostController@byTag` |
| GET | `/posts/create` | `posts.create` | `PostController@create` |
| POST | `/posts` | `posts.store` | `PostController@store` |
| GET | `/posts/{post}` | `posts.show` | `PostController@show` |
| GET | `/posts/{post}/edit` | `posts.edit` | `PostController@edit` |
| PUT | `/posts/{post}` | `posts.update` | `PostController@update` |
| DELETE | `/posts/{post}` | `posts.destroy` | `PostController@destroy` |
| PATCH | `/posts/{post}/publication` | `posts.publication` | `PostController@togglePublication` |
| GET | `/admin/utilisateurs` | `admin.users.index` | `UserRoleController@index` |
| PATCH | `/admin/utilisateurs/{user}/role` | `admin.users.role` | `UserRoleController@updateRole` |
| GET | `/inscription` | `register` | `Auth\RegisterController@create` |
| POST | `/inscription` | `register.store` | `Auth\RegisterController@store` |
| GET | `/connexion` | `login` | `Auth\LoginController@create` |
| POST | `/connexion` | `login.store` | `Auth\LoginController@store` |
| POST | `/deconnexion` | `logout` | `Auth\LoginController@destroy` |
| GET | `/mes-articles` | `my-posts` | `PostController@mine` |
| GET | `/api/posts` | `api.posts.index` | `Api\PostController@index` |
| GET | `/api/posts/{post}` | `api.posts.show` | `Api\PostController@show` |
| GET | `/api/user` | — | Closure protégée par `auth:sanctum` |
| POST | `/api/login` | `api.login` | `Api\AuthController@login` |
| POST | `/api/logout` | `api.logout` | `Api\AuthController@logout` |
| GET | `/api/categories` | `api.categories.index` | `Api\CategoryController@index` |
| GET | `/api/categories/{category}` | `api.categories.show` | `Api\CategoryController@show` |
| POST | `/api/posts` | `api.posts.store` | `Api\PostController@store` |
| PUT/PATCH | `/api/posts/{post}` | `api.posts.update` | `Api\PostController@update` |
| DELETE | `/api/posts/{post}` | `api.posts.destroy` | `Api\PostController@destroy` |
## 6. Historique depuis lab-01

Nombre de commits depuis lab-01 :

Fichiers modifiés depuis lab-01 :

Ce que git tag -n affiche pour lab-01 :

## Comparaison avec le starter kit Livewire

| Critère | Mini-CMS (authentification manuelle) | Starter kit Livewire |
|---|---|---|
| Routes d'authentification | `/inscription`, `/connexion` et `/deconnexion` sont définies dans `routes/web.php` | Laravel Fortify fournit les routes sous-jacentes ; les écrans Livewire sont dans `resources/views/pages/auth` |
| Inscription | `Auth\RegisterController`, `RegisterRequest` et `Hash::make` | `app/Actions/Fortify/CreateNewUser.php` utilise `Validator::make` puis `User::create` |
| Connexion | `Auth\LoginController::store` utilise `Auth::attempt`, `regenerate()` et l'option remember | Contrôleur Fortify et composant Livewire de connexion |
| Déconnexion | `Auth\LoginController::destroy` appelle `logout`, `invalidate` et `regenerateToken` | Route Fortify et `app/Livewire/Actions/Logout.php` |
| Limitation des tentatives | Absente dans Mini-CMS | 5 tentatives par minute par adresse e-mail et adresse IP |
| Mot de passe oublié | Non implémenté | Fonctionnalité de réinitialisation gérée par Fortify |
| Vérification de l'e-mail | Non implémentée | `MustVerifyEmail`, middleware `verified` et écrans associés |
| Double authentification | Non implémentée | Fonctionnalité Fortify disponible |
| Rôles et autorisations | Colonne `role`, Gates, `PostPolicy` et middleware `admin` | Aucun rôle applicatif fourni par défaut ; les autorisations restent à écrire |
| Tests | `AuthTest`, `AuthorizationTest`, `AdminAccessTest` et `PostVisibilityTest` | Suite officielle PHPUnit couvrant l'authentification, les réglages et le tableau de bord |

Le kit Livewire est plus adapté à un nouveau projet qui a besoin rapidement de fonctionnalités d'authentification complètes, notamment la vérification de l'e-mail, la réinitialisation du mot de passe et la limitation des tentatives. L'authentification manuelle reste utile pour comprendre chaque étape de sécurité : hachage du mot de passe, régénération de session à la connexion et invalidation à la déconnexion. Ni Mini-CMS ni le kit ne fournissent automatiquement les règles métier propres à une application ; les rôles, Gates, Policies et middleware restent à concevoir.