# GreenUp — Coach perso avec champ libre : décisions du S6

Décisions prises au S6, à respecter pendant le S7.

## Fonctionnement

1. L'utilisateur choisit une catégorie : Eau, Nature, Transports, Énergie ou Alimentation.
2. Il peut ajouter une précision dans un champ libre facultatif de 200 caractères maximum.
3. Le site propose ensuite 2 défis de la catégorie choisie.

## Fiches

- 12 fiches au total.
- 10 fiches actives, soit 2 par catégorie.
- 2 fiches de réserve inactives : **TRA-03** et **ALI-03**.

## Règles de sélection

| Situation | Ce que fait le site |
|---|---|
| Sans précision dans le champ libre | Sélection automatique des 2 premières fiches actives de la catégorie, selon leur ID. |
| Avec une précision | L'IA peut personnaliser ou ordonner les propositions, en utilisant uniquement les fiches actives de la catégorie choisie. |
| L'IA ne fonctionne pas (plan B) | Le site propose les 2 premières fiches actives et affiche « Version simulée : sans IA ». |

## Données transmises à l'IA

- La feuille 2 contient 13 champs.
- Seuls 4 champs sont transmis à l'IA : **ID**, **geste**, **durée/objectif** et **« pensé pour »**.
- La catégorie n'est pas transmise à l'IA.

Précision : le site filtre d'abord les fiches actives en fonction de la catégorie choisie par l'utilisateur. Il transmet ensuite à l'IA uniquement les champs autorisés des fiches correspondant à cette catégorie. La valeur du champ « Catégorie » n'est jamais transmise à l'IA.
