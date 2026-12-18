# Journal de bord individuel

**Nom et prénom :** RANDRIAMBOLA Mamisoa
**Numéro étudiant :** ETU003339
**Binôme avec :** RAZAFINDRAMANANA Idealy ETU004269

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure             | Niveau | Tâche réalisée                                | Hash du commit | Jeu d'essai vérifié            | Remarque                                         |
| --- | ------------------------- | ------ | ------------------------------------------------ | -------------- | -------------------------------- | ------------------------------------------------ |
| 0   | *(exemple)* 18/12 10h50 | 1      | Contrôle de capacité (R3)                      | `a1b2c3d`    | Vanille 2/5 : refus              | Oubli de l'arrondi supérieur, corrigé          |
| 1   | 18/12 12h48               | 1      | Disponibilite : estlibre                         | e0e4f19        |                                  |                                                  |
| 2   | 18/12 15 h 00             | 2      | Remise de longue durée (R8)                     | 6384cdd        | Vanille, 8 → 15 février : 10 % | Seuil de 7 nuits atteint                         |
| 3   | 18/12 15h38               | 3      | Réservation sûre et route POST /reserver (R15) | c4ad1e0        | Ylang, 10 → 14 janvier 2027     | Contrôle de disponibilité dans une transaction |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu   | Remarque faite à l'autre                                                                                                                                | Suite donnée (hash) |
| ------ | ----------- | -------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------- |
| 1      | `25a68d1` | Relecture statique : dates contrôlées avant les comparaisons, capacité arrondie à l'entier supérieur ; aucune correction demandée.                 | —                   |
| 2      | `db56c2f` | Relecture statique : bornes de saison inclusives, majoration du vendredi/samedi et séjour minimal vérifiés ; aucune correction demandée.             | —                   |
| 3      | `b5d4e4b` | Relecture statique : seuils d'annulation doublés en haute saison et calcul pénalité/remboursement conforme aux règles ; aucune correction demandée. | —                   |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash    |
| ------ | -------------- | ------- |
| 1      | `niveau-1`   | e0e4f19 |
| 2      | `niveau-2`   | 6384cdd |
| 3      | `niveau-3`   | c4ad1e0 |
