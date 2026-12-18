# Journal de bord individuel

**Nom et prénom :** RAZAFINDRAZAKA Tiana Iavoniaina Nomenjanahary
**Numéro étudiant :** ETU004384
**Binôme avec :** RANDRIANASOLO Andrianaivo Princio (ETU004239)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 11h25 | 1 | Validation des dates du séjour (R1) | `a2cf6f2` | Avec le 18/12/2026 comme date du jour, arrivée le 18 et départ le 19 acceptés. Le 30/02/2027 est refusé. | Une date invalide entraîne un seul refus. |
| 2 | 18/12/2026 11h27 | 1 | Contrôle de la capacité du bungalow (R3) | `a738e39` | Vanille, 2 adultes et 4 enfants acceptés. Avec 5 enfants, la demande est refusée. | Le cinquième enfant occupe une place supplémentaire, soit 5 places pour 4 disponibles. |
| 3 | 18/12/2026 11h30 | 1 | Contrôle de la durée et du nombre d’adultes (R4), regroupement des validations | `b22c5d4` | Avec 1 adulte, du 10/02 au 12/03/2027, 30 nuits acceptées. Jusqu’au 13/03, 31 nuits refusées. | Pour 31 nuits sans adulte, la méthode renvoie les deux refus ensemble. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `3a751fe`| correction sur l'importation du pdo | `c78332c` |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `c2ea369`|
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
