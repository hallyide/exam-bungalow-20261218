# Notes du binôme

**Binôme :** RAZAFINDRAMANANA Idealy et RANDRIAMBOLA Mamisoa
**Groupe / classe :** P18B

## Répartition du travail

| Niveau | Idealy | Mamisoa |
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

## Reponses aux questions

1. Deux sejours [d1, f1) et [d2, f2) se chevauchent si et seulement si
   d1 < f2 ET d2 < f1. Sur une droite, les deux segments se recouvrent
   quand chacun commence avant que l'autre ne finisse. Verification sur les
   4 cas : 10-14 / 14-16 : 10 < 16 mais 14 < 14 est faux, donc non ;
   10-14 / 13-15 : 10 < 15 et 13 < 14, donc oui ; 10-20 / 12-13 : 10 < 13
   et 12 < 20, donc oui ; 10-12 / 10-12 : 10 < 12 et 10 < 12, donc oui.
   Avec <= au lieu de <, le premier cas serait faussement refuse.

2. La nuit du depart n'est pas occupee : le client quitte le bungalow le
   matin et le suivant arrive l'apres-midi. Exemple reel : dans un hotel,
   le menage se fait entre le check-out de 11h et le check-in de 14h. Si on
   refusait l'arrivee le jour d'un depart, le bungalow resterait vide une
   nuit a chaque rotation et la gerante perdrait de l'argent.

3. "Non cumulable" (R10) : les deux remises sont applicables, mais on garde
   seulement la plus forte. Exemple C : 10 % (duree) contre 8 % (fidelite),
   on garde 10 %. "Non applicable" (R9) : la condition n'est pas remplie, la
   remise n'entre meme pas dans la comparaison. Exemple E : une nuit est de
   haute saison, donc la fidelite vaut 0 des le depart, quel que soit le
   nombre de sejours termines.

4. La taxe est comptee sur les 7 premieres nuits seulement :
   2 000 Ar x 2 adultes x 7 nuits = 28 000 Ar. Les 7 nuits suivantes de
   l'exemple F (14 nuits) ne sont pas taxees.

5. Seule la nuit d'arrivee decide de la saison de l'annulation (R14).
   Le 14 juillet est en saison moyenne : 13 jours avant tombe dans le palier
   7 a 13, soit 30 %. Le 15 juillet est en haute saison : les seuils sont
   doubles, et 13 jours tombe dans le palier 4 a 13, soit 70 %. La gerante
   est plus severe en haute saison car elle a moins de chances de revendre
   le bungalow a temps.

6. Un DELETE efface la trace de la reservation. On perdrait par exemple :
   (1) la penalite, le remboursement et la date d'annulation, donc la
   preuve comptable de ce qui a ete facture ou rendu ; (2) l'historique du
   client et l'acompte verse, donc les elements utiles en cas de litige.
   Avec la suppression logique (statut ANNULEE), la ligne reste, ne bloque
   plus le bungalow et reste consultable.

7. Sequence qui produit une double reservation, sans verrou :
   - le client 1 verifie la disponibilite : le bungalow est libre ;
   - le client 2 verifie la disponibilite : il est encore libre, car le
     client 1 n'a pas encore insere ;
   - le client 1 insere sa reservation ;
   - le client 2 insere la sienne : deux reservations sur les memes nuits.
   Avec BEGIN IMMEDIATE, le verrou d'ecriture est pris des le debut de la
   transaction du client 1, avant sa verification. Le client 2 ne peut pas
   commencer sa transaction tant que le client 1 n'a pas fait COMMIT ou
   ROLLBACK. Quand il passe enfin, sa verification voit la ligne du client 1
   et refuse. La verification et l'insertion forment ainsi un seul bloc
   indivisible. concurrence.php le montre : le client 2 recoit "Une autre
   reservation est en cours" pendant la transaction, puis "occupe" apres.


   Sans verrou                        Avec BEGIN IMMEDIATE
-----------                        --------------------
C1 : verifie -> libre              C1 : BEGIN IMMEDIATE (verrou pris)
C2 : verifie -> libre              C2 : BEGIN IMMEDIATE -> attend / refuse
C1 : insere                        C1 : verifie -> libre
C2 : insere  => DOUBLE             C1 : insere, COMMIT (verrou libere)
                                   C2 : BEGIN IMMEDIATE, verifie -> occupe

## Bogue le plus instructif

