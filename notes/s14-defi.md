# Session 14 - Défi

## Collection Postman

La collection `postman/mini-cms-session-14.postman_collection.json` est au format Postman v2.1. Elle couvre les lectures publiques, la connexion/déconnexion et les opérations d'écriture sur les articles.

1. Importer le fichier dans Postman.
2. Garder `base_url` sur `http://127.0.0.1:8000` lorsque l'application locale tourne.
3. Renseigner les variables `email` et `password` dans l'environnement local Postman.
4. Exécuter `Login` : le script conserve le jeton dans la variable de collection `api_token`.
5. Créer un article avant de le modifier ou de le supprimer ; la réponse de création renseigne `post_id`.
6. Exécuter `Logout` pour révoquer le jeton courant.
7. Avant tout export ou partage après un test, vider `api_token` dans les variables de collection et ne pas exporter de mot de passe.

La collection ne contient aucun identifiant de connexion ni jeton réel. Postman n'étant pas installé sur la machine de développement, les routes ont été validées avec les tests Pest et `curl.exe`, et non avec l'interface Postman.

## Vérifications et sécurité

- `GET /api/categories` et `GET /api/categories/{category}` comptent uniquement les articles publiés.
- Les filtres `category` et `tag` attendent des slugs existants ; les slugs inconnus renvoient 422 en JSON.
- `POST /api/login` retourne un jeton Sanctum dont seule l'empreinte est enregistrée en base.
- `POST /api/logout` révoque le jeton utilisé, sans supprimer les autres jetons de l'utilisateur.
- Les écritures reprennent les Form Requests et la `PostPolicy` du site : seuls les propriétaires peuvent modifier ou supprimer leurs articles.
- Une requête invalide renvoie 422, une requête sans jeton renvoie 401, et une action interdite renvoie 403.
