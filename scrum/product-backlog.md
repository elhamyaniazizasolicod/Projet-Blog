# Product Backlog initial — Blog des Lauréats

- **Projet :** Blog des Lauréats.
- **Product Owner :** rôle à confirmer lors de l'atelier ; l'énoncé de l'exercice désigne le formateur, tandis que la note de cadrage indique « Groupe 1 ».
- **Statut :** proposition initiale à discuter avec le Product Owner ; elle ne prétend pas avoir déjà été validée.
- **Sources :** [Note de cadrage](../docs/cadrage/note-cadrage.md), [Vision Produit](../docs/produit/vision-produit.md), [Personas](../docs/analyse/personas.md), interviews du 13/11/2026 et diagramme de contexte.
- **Format :** « En tant que [acteur], je veux [objectif], afin de [bénéfice]. »
- **Story Points :** estimation relative de complexité, effort et incertitude, pas une durée ; valeurs utilisées : **1, 2, 3, 5, 8**.

## 1. Règles de rédaction et critères INVEST

Chaque story exprime une valeur pour un acteur, reste négociable avec le Product Owner et reçoit une priorité et une estimation propres. Les critères de vérification rendent le résultat testable. Les demandes trop larges sont découpées en unités estimables de 8 points maximum.

- **I — Indépendante :** limiter les dépendances ; les dépendances restantes sont précisées lors du Sprint Planning.
- **N — Négociable :** la story décrit un besoin, pas une solution technique imposée, sauf contrainte technique explicitement demandée.
- **V — Valeur :** le bénéfice pour le visiteur, le lauréat, l'administrateur ou l'application mobile est formulé.
- **E — Estimable :** le périmètre et les critères permettent une première estimation ; les points seront discutés avec le Product Owner.
- **S — Petite :** les stories estimées à plus de 8 points devront être redécoupées.
- **T — Testable :** chaque story comporte un résultat observable à vérifier.

Les Story Points ci-dessous sont des **estimations initiales proposées**, à confirmer avec le Product Owner. Ils ne constituent pas une estimation approuvée.

## 2. Epics

- **Epic A — Lecture & Recherche :** US-01, US-02, US-03A, US-07, US-10, US-12.
- **Epic B — Auteurs & Profils :** US-04, US-09.
- **Epic C — Rédaction & Modération :** US-05, US-06, US-08A.
- **Epic D — Administration & API :** US-03B, US-08B, US-11.

US-03 est scindée pour séparer le besoin du visiteur (filtrer) de celui de l'administrateur (gérer les catégories). US-08 est scindée pour séparer la modération éditoriale de la gestion des rôles et permissions.

## 3. Backlog ordonné selon MoSCoW

### Must Have — indispensable pour une première version utile

1. **US-01 — Lire un article complet** — Epic Lecture & Recherche — **5 points**
   En tant que visiteur, je veux lire un article publié dans une mise en page claire, afin de comprendre l'expérience partagée par le lauréat.
   **Vérification :** l'article publié affiche son titre, son image si elle existe, son contenu et son auteur ; un article non publié n'est pas accessible au public.

2. **US-02 — Voir les derniers articles sur l'accueil** — Epic Lecture & Recherche — **5 points**
   En tant que visiteur, je veux voir les articles publiés les plus récents sur l'accueil, afin de découvrir rapidement les nouveaux contenus.
   **Vérification :** l'accueil affiche des articles publiés par date décroissante et présente un état clair si aucun article n'est publié.

3. **US-03A — Filtrer les articles par catégorie** — Epic Lecture & Recherche — **3 points**
   En tant que visiteur, je veux afficher les articles d'une catégorie, afin de trouver des sujets qui m'intéressent.
   **Vérification :** après le choix d'une catégorie, seuls les articles publiés correspondants sont affichés.

4. **US-03B — Gérer les catégories** — Epic Administration & API — **3 points**
   En tant qu'administrateur, je veux créer, modifier et désactiver une catégorie, afin de garder les articles organisés par sujet.
   **Vérification :** une catégorie créée ou modifiée est disponible pour classer les articles ; une catégorie désactivée ne peut plus être choisie pour un nouvel article.

5. **US-04 — Se connecter et modifier son profil** — Epic Auteurs & Profils — **5 points**
   En tant que lauréat, je veux me connecter et modifier les informations de mon profil, afin de présenter un profil à jour aux visiteurs.
   **Vérification :** après connexion, le lauréat peut enregistrer ses propres informations ; il ne peut pas modifier le profil d'un autre utilisateur.

6. **US-05 — Rédiger et modifier un article avec des tags** — Epic Rédaction & Modération — **8 points**
   En tant que lauréat connecté, je veux rédiger ou modifier mon article et lui associer des tags, afin de partager mon expérience et aider les lecteurs à retrouver son sujet.
   **Vérification :** le lauréat peut enregistrer son titre et son contenu avec les tags choisis ; il ne peut pas modifier l'article d'un autre auteur.

7. **US-06 — Suivre le cycle de validation d'un article** — Epic Rédaction & Modération — **8 points**
   En tant que lauréat, je veux soumettre mon brouillon et suivre son statut jusqu'à sa publication ou son archivage, afin de savoir où en est mon article.
   **Vérification :** l'article suit les statuts autorisés « brouillon → en attente → publié → archivé » ; seul un article publié est visible publiquement. Les décisions de validation sont couvertes par US-08A.

8. **US-07 — Rechercher et filtrer sans rechargement** — Epic Lecture & Recherche — **5 points**
   En tant que visiteur, je veux rechercher des articles par mot-clé et combiner ma recherche avec les filtres disponibles, afin de trouver un contenu précis rapidement.
   **Vérification :** les résultats correspondent au mot-clé et aux filtres choisis, se mettent à jour sans rechargement complet et affichent un message lorsqu'il n'y a aucun résultat.

9. **US-08A — Modérer les articles** — Epic Rédaction & Modération — **5 points**
   En tant qu'administrateur, je veux examiner un article en attente et le publier ou le refuser, afin de garantir la qualité du contenu public.
   **Vérification :** un article publié devient visible ; un article refusé reste invisible et son auteur peut connaître la décision.

10. **US-08B — Gérer les rôles et permissions** — Epic Administration & API — **5 points**
    En tant qu'administrateur, je veux attribuer les rôles et permissions des comptes, afin que chacun accède uniquement aux actions autorisées.
    **Vérification :** un compte sans permission ne peut pas exécuter l'action protégée, même en accédant directement à son URL.

### Should Have — important, mais pouvant suivre le socle essentiel

11. **US-09 — Consulter l'annuaire des lauréats** — Epic Auteurs & Profils — **3 points**
    En tant que visiteur, je veux parcourir l'annuaire des lauréats et ouvrir un profil, afin de découvrir les auteurs et leurs parcours.
    **Vérification :** chaque profil public présente les informations disponibles et les articles publiés de son auteur.

12. **US-11 — Consulter les articles via l'API JSON Sanctum** — Epic Administration & API — **8 points**
    En tant qu'application mobile de lecture, je veux récupérer les articles publiés via une API JSON sécurisée, afin de proposer les mêmes contenus validés que la plateforme web.
    **Vérification :** l'API renvoie les articles publiés dans un format JSON documenté, applique l'accès prévu par Sanctum et n'expose aucun article non publié.

### Could Have — utile si la capacité du Sprint le permet

13. **US-10 — Voir le temps de lecture estimé** — Epic Lecture & Recherche — **1 point**
    En tant que visiteur, je veux voir une estimation du temps de lecture, afin de choisir un article adapté au temps dont je dispose.
    **Vérification :** un temps estimé est affiché sur l'article à partir de son contenu.

14. **US-12 — Partager un article** — Epic Lecture & Recherche — **2 points**
    En tant que visiteur, je veux partager le lien d'un article publié, afin de le faire découvrir à d'autres personnes.
    **Vérification :** le lien partagé ouvre l'article correspondant ; aucun article non publié ne peut être partagé publiquement.

### Won't Have — exclu de la première version

- Messagerie instantanée.
- Réseau social avancé (abonnements, fil d'actualité ou interactions complexes).
- Paiement en ligne.

Ces éléments sont hors du périmètre initial de la note de cadrage. Ils pourront être réévalués ultérieurement, mais ne sont pas prévus pour la première version.

## 4. Synthèse des estimations proposées

- **Must Have :** 10 stories, **52 points**.
- **Should Have :** 2 stories, **11 points**.
- **Could Have :** 2 stories, **3 points**.
- **Total :** 14 stories, **66 points**.

L'ordre proposé place d'abord les fonctionnalités indispensables à la lecture, à la publication et à la modération. Le Product Owner peut le modifier après discussion de la valeur, des risques et des dépendances.

## 5. Validation et points à confirmer avec le Product Owner

- Confirmer l'ordre des Must Have et le périmètre prévu pour le prochain Sprint.
- Confirmer les estimations de Story Points et redécouper toute story évaluée au-delà de 8 points.
- Préciser les informations modifiables dans un profil, les champs d'un article et le vocabulaire des tags/catégories.
- Définir les transitions autorisées entre statuts, les règles de refus et les notifications à l'auteur.
- Définir les rôles exacts, leurs permissions et le niveau d'authentification requis par l'API mobile Sanctum.
- Confirmer l'identité du Product Owner : l'énoncé désigne le formateur, tandis que la note de cadrage désigne le Groupe 1.
- Confirmer que les stories et critères d'acceptation représentent bien la priorité du Product Owner.

## Documents associés

- [Note de cadrage](../docs/cadrage/note-cadrage.md)
- [Vision Produit](../docs/produit/vision-produit.md)
- [Personas](../docs/analyse/personas.md)
