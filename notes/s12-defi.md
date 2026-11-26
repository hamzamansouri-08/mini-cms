# Session 12 - Défi

1. Pourquoi role n'est-il pas dans #[Fillable], et comment votre contrôleur le modifie-t-il quand même ?

`role` n'est pas dans `#[Fillable]` pour empêcher l'affectation de masse d'un rôle arbitraire, notamment depuis les données d'un formulaire d'inscription. Le contrôleur valide la nouvelle valeur, l'assigne explicitement à `$user->role`, puis appelle `save()`.

2. Pourquoi le callback de Gate::before doit-il renvoyer null, et non false, pour un auteur ?

`null` signifie que le callback ne tranche pas et laisse Laravel vérifier le Gate ou la Policy concernée. `false` serait un refus définitif qui empêcherait aussi un auteur de modifier ses propres articles.
