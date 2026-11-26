# Session 13 - Défi

/api/posts/3 affiche tags avec des noms : oui
/api/posts ne contient aucun body, /api/posts/3 en contient un : oui
Aucune LazyLoadingViolationException : oui

Pourquoi ne pas envoyer body dans la liste, et qui en profite ?

La liste reste légère et rapide à transférer, notamment sur un téléphone. Le client ne télécharge le contenu complet que lorsqu'une personne ouvre un article.

Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?

Un 404 ne révèle pas qu'un brouillon existe sous cet identifiant, alors qu'un 403 confirme son existence. La règle actuelle reste cohérente avec le site et sa PostPolicy.
