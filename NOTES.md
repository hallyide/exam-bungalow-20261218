# Notes du binôme

**Binôme :** RAZAFINDRAMANANA Idealy et RANDRIAMBOLA Mamisoa
**Groupe / classe :** P18B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15), concurrence.php |


## Architecture choisie

- `Base` (fournie) : connexion SQLite.
- `Dates` (fournie) : lecture, écart, ajout de jours, liste des nuits.
- `Validation` : contrôle des dates, de la durée, de l'adulte et de la capacité.
- `Disponibilite` : compte en SQL les séjours et fermetures en conflit.
- `Saison` : coefficient d'une nuit, haute saison, période de Noël.
- `Tarif` : prix d'une nuit et séjour minimal.
- `Remises` : remises de durée et de fidélité, choix de la plus forte.
- `Devis` : assemble le calcul complet (sous-total, net, taxe, total, acompte).
- `Reservation` : contrôles, transaction BEGIN IMMEDIATE, insertion.
- `Annulation` : pénalité, remboursement, reste dû, suppression logique.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Départ et arrivée le même jour (Ylang 16 → 18 janvier après le séjour 14 → 16) | Pas de chevauchement : on compare avec `<` strict | Jeu d'essai Ylang 16 → 18 : accepté |
| 2 | R2 | Fermeture de Vanille du 1er au 8 mars : départ le 1er, arrivée le 8 | Même bornes que les réservations (début inclus, fin exclue) | Jeux 27 février → 1er mars et 8 → 10 mars : acceptés |
| 3 | R3 | 1 enfant, 3 enfants : arrondi supérieur de enfants/2 | Places enfants = (enfants + 1) / 2 en division entière | Ylang 2/1 refus ; Vanille 2/4 accepté, 2/5 refus |
| 4 | R1 | Date de forme `2027-2-5` ou `2027-02-30`, arrivée aujourd'hui | Refus si `Dates::lire` renvoie null ; arrivée du jour acceptée | `curl` avec date invalide ; jour = arrivée |
| 5 | R7 | 14 → 16 juillet : seule la nuit du 15 est de haute saison | « Au moins une nuit » testé sur toutes les nuits | Séjour 14 → 16 juillet : refus (3 nuits minimum) |
| 6 | R9 | Courriel en majuscules ou avec espaces ; séjour dont le départ est le jour même ; séjour annulé ou futur | Normalisation du courriel ; départ <= jour compte ; statut CONFIRMEE seulement | Exemples C, D, D2 ; base neuve |
| 7 | R12 | Arrivée dans exactement 7 jours, acompte supérieur au net | Net entier seulement si < 7 jours ; acompte plafonné au net | Exemple G (2027-02-26) et exemple A |
| 8 | R11 | Séjour de plus de 7 nuits | Taxe limitée à 7 nuits | Exemple F : 28 000 Ar |
| 9 | R14 | Arrivée le 14 juillet (moyenne) et 15 juillet (haute), séjour finissant en haute saison | Seule la nuit d'arrivée décide des seuils | Annulations à 13 jours : 30 % puis 70 % |
| 10 | R13 | Annulation à la date d'arrivée ou après, réservation déjà annulée | Arrivée dépassée = 100 % ; date >= départ ou statut ANNULEE = refus | Essais « autres cas » du niveau 3 |


## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27) | 30 % | 30 % |
| 2 à 6 (4 à 13) | 70 % | 70 % |
| 0 ou 1 (0 à 3), ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
