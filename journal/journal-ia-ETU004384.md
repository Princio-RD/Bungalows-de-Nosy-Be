# Journal d'usage de l'IA individuel

**Nom et prénom :** RAZAFINDRAZAKA Tiana Iavoniaina Nomenjanahary

**Numéro étudiant :** ETU004384

**Binôme avec :** RANDRIANASOLO Andrianaivo Princio (ETU004239)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

Les heures et les hash proviennent des commits du 18 décembre 2026. J’ai demandé d’avancer règle par règle et j’ai enregistré les changements dans Git. Codex a aidé à développer les méthodes et exécuté les essais indiqués.

| N° | Heure | Outil | Ma demande | Réponse retenue | Mes choix | Vérification | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h25 à 11h30 | Codex(GPT6) | Développer la validation des dates, de la capacité, de la durée et du nombre d’adultes (R1, R3 et R4). | J’ai retenu les contrôles proposés dans `Validation.php`. | J’ai choisi d’avancer règle par règle et fait un commit par règle. | Exemples testés en PHP : 30 février refusé, 2 adultes et 5 enfants refusés pour 4 places, 31 nuits refusées. | `a2cf6f2`, `a738e39`, `b22c5d4` |
| 2 | 11h38 | Codex(GPT6) | M’aider à renseigner mes journaux à partir des commits. | J’ai retenu un résumé des tâches et des essais. | J’ai demandé de limiter le journal IA aux principaux usages. | Références vérifiées dans Git. | `4f6b01c` (journal de bord) |
| 3 | 12h50 à 13h22 | Codex(GPT6) | Avancer sur R5 à R7, puis intégrer le prix des nuits et le séjour minimal au devis. | J’ai retenu le calcul par nuit et les seuils de 1, 3 et 5 nuits. | J’ai fait un commit par règle, puis un commit séparé pour l’intégration. | Essais PHP aux bornes des saisons et requêtes HTTP sur `POST /devis`. | `11649eb`, `00999ab`, `7e6547c`, `73959b6` |
| 4 | 13h34 | Codex(GPT6) | Ajouter le calcul des montants d’annulation (R13). | J’ai retenu le calcul de la pénalité sur le net et le calcul du remboursement ou du reste dû. | J’ai consacré un commit à R13 avant de passer à R14. | 10 tests PHP exécutés par Codex, dont les trois exemples de Rakoto et un cas d’arrondi. | `29b0aa6` |
| 5 | 13h46 à 14h06 | Codex(GPT6) | Ajouter le barème de haute saison (R14) et intégrer l’annulation au formulaire. | J’ai retenu le doublement des seuils selon la nuit d’arrivée et la conservation de la réservation avec le statut `ANNULEE`. | J’ai fait un commit pour le barème puis un autre pour l’intégration. | Codex a testé les seuils en PHP, la mise à jour en SQLite et le refus d’un identifiant inconnu via HTTP. | `c60c907`, `373ba33` |
| 6 | Après l’intégration dans `dev` | Codex(GPT6) | Revérifier les niveaux 1 à 3 et mettre les journaux à jour. | J’ai demandé une vérification de l’ensemble après la fusion. | Résultats ajoutés au journal de bord. | Codex a rejoué les tests HTTP sur une copie isolée. Les réservations et la concurrence restent bloquées au niveau 3. | `4498f75` (version testée) |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
