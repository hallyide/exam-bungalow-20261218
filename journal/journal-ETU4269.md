# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAZAFINDRAMANANA Idealy
**Numéro étudiant :** ETU4269
**Binôme avec :** RANDRIAMBOLA Mamisoa (ETU3339)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h30 | 1 | Validation des dates (R1) | 639dd69697c1648deb9aad417d4acdbda7792bc2 | Départ = arrivée : refus | les testes sont a faire en 1.4 car il y a pas encore de route |
| 2 | 18/12 12h33 | 1 | Durée maximale et adulte (R4) | 0c704c18b27bb534ed17fc4beffd39657fc9afab | Vanille 10 fév → 13 mars : refus ; 0/1 : refus | les testes sont a faire en 1.4 car il y a pas encore de route |
| 3 | 18/12 12h41 | 1 | Contrôle de capacité (R3) | 84630c5c5ff2a1d12ab967962a3aa6c7853f9176 | Ylang 2/1 refus, Vanille 2/4 ok, 2/5 refus | (arrondi supérieur : intdiv(enfants+1, 2)) |
| 4 | 18/12 13h09 | 1 | Route POST /devis, affichage des refus | 25a68d1f36b04b096d20221729ce4cf59183dcc7 | 15 essais du niveau 1, date invalide avec curl | tous a ete tester tout est correte |
| 5 | 18/12 13h20 | 2 | Saison de chaque nuit (R5) | 9949509c2765bc35dd59f7b2ea127dd35999f7a7 | 1er mai, 14/15 juillet, 14/15 décembre, 5/6 janvier | Haute saison de fin d'année : « ou », pas « et » |
| 6 | 18/12 13h32 | 2 | Prix d'une nuit, week-end, arrondi entier (R6) | fed8919f8e2cb0b8401b31bf3dc1805c96fd2df9 | 4 fév : 180 000 ; 5 fév : 216 000 ; 16 juil : 324 000 | Calcul en entiers, aucun float |
| 7 | 18/12 14h02 | 2 | Séjour minimal (R7) | 4e4bbb673646cc71383d23baa895876d9c3143ec | 24→27 déc : refus ; 14→16 juil : refus ; 20→23 déc : ok | « Au moins une nuit » testé sur toutes les nuits |
| 8 | 18/12 15h05 | 3 | Table de décision et pourcentage de pénalité | ae3154d65260cc651687a05700b76a4c4919e7fa | 9 cas ci-dessus (7 de l'énoncé + 14/15 juillet) | Seuils haute saison : 28 / 14 / 4 |
| 9 | 18/12 15h15 | 3 | Pénalité, remboursement, reste dû (R13) | 34be4ab415e18621828b35149c0ceb91f8180228 | Rakoto 3 et 5 janvier ; Vanille 7 août | Arrondi entier : intdiv(net*pct + 50, 100) |
| 10 | 18/12 15h16 | 3 | Annulation en base + route (R13, R14) | ada4649896f0cae097c3d41198661fdb0a7d1e0e | 3 cas hors haute saison, 4 en haute saison, 2 refus |  |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `511d2e29f94a99cd0e726d129ad1bc825570c9e6` | rien continue comme ca | `511d2e29f94a99cd0e726d129ad1bc825570c9e6` |
| 2 | `41d7ea03ceeb32d189cbd469a2ac3acc90d04151` | Remises, taxe et acompte relus : a verifier que les pourcentages sont definis une seule fois et qu'aucun float ni date() n'est utilise |  |
| 3 | `6ea223d85d7a04f20786ae77a810091744486a79` | Reservation : BEGIN IMMEDIATE, COMMIT, ROLLBACK dans finally, Devis::calculer appele apres le verrou |  |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `25a68d1f36b04b096d20221729ce4cf59183dcc7` |
| 2 | `niveau-2` | `4e4bbb673646cc71383d23baa895876d9c3143ec` |
| 3 | `niveau-3` | `ada4649896f0cae097c3d41198661fdb0a7d1e0e` |
