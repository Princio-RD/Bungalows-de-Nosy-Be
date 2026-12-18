# Journal de bord individuel

**Nom et prénom :** RANDRIANASOLO Andrianaivo Princio
**Numéro étudiant :** ETU4239
**Binôme avec :** RAZAFINDRAZAKA Tiana Iavoniaina Nomenjanahary (ETU4384)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

Les jeux d’essai cités ci-dessous ont été revérifiés sur la version actuelle de `dev`. Les hash identifient les commits des tâches d’origine.

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h43  | 1 | disponibilite des sejour (R2) |`3a751fe` | Ylang du 13 au 15/01/2027 refuse pour chevauchement, du 16 au 18/01 accepte. Vanille du 02 au 04/03 refuse, du 08 au 10/03 accepté. | Les séjours qui se touchent à la date du départ ne se chevauchent pas. |
| 2 | 18/12 13h22 | 2 | remise (R8,R9 et R10) | `d6c8bd5`|  Remise longue durée de 10 % en C, fidélité de 8 % (74 880 Ar) en D et aucune remise en E. | le courriel est compare sans casse ni espaces |
| 3 | 18/12 13h33 | 2 | Taxe (R11)| `bdcd87` | Taxe de 30 000 Ar pour 3 adultes et 1 enfant sur 5 nuits. Pour Baobab, 28 000 Ar sur les 7 premières nuits. | il n'y a pas de taxe pour les enfants |
| 4 | 18/12 13h59 | 2 | Acompte(R12) | `3999c41` |  Acomptes de 184 000 Ar et 944 000 Ar. En G, arrivee à moins de 7 jours et acompte égal au net de 2 340 000 Ar. | Acompte verifie sur la version actuelle, après correction de l’arrondi au millier supérieur. |
| 5 | 18/12 15h08 | 3 | reservation (R9) | `d7baee7` |  |  |
| 6 | 18/12 15h13 | 3 | route reservation| `0010917` |  |  |
| 7 |  |  | |  |  |  |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `a738e39` | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `a37771c` |
| 2 | `niveau-2` | `d5a4bb0` |
| 3 | `niveau-3` |`7154bb6` |
