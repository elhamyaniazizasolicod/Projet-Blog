# Product Backlog initial : Blog des Lauréats

## 1. Règles du Backlog

Le backlog regroupe les besoins du Blog des Lauréats, classés par priorité. Il est construit à partir de la Vision Produit et des Personas et pourra évoluer avec les retours du Product Owner.

- **Format :** « En tant que [utilisateur], je veux [action] afin de [bénéfice]. »
- **INVEST :** Indépendante, Négociable, apporte de la Valeur, Estimable, Petite et Testable.
- **Story Points :** estimation de l'effort avec Fibonacci : **1, 2, 3, 5, 8**.
- **MoSCoW :** **Must Have** (indispensable), **Should Have** (important), **Could Have** (facultatif), **Won't Have** (non prévu actuellement).

Les estimations et les priorités sont des propositions à confirmer avec le Product Owner. Chaque User Story devra être vérifiée à partir de critères d'acceptation lors de sa préparation.

## 2. Epics

1. **Lecture & Recherche :** accueil, consultation des articles, catégories, tags et recherche.
2. **Auteurs & Profils :** connexion, profils et annuaire des lauréats.
3. **Rédaction & Modération :** rédaction, modification et validation des articles.
4. **Administration & API :** gestion des catégories, des rôles, des permissions et API JSON.

## 3. Product Backlog ordonné selon MoSCoW

### Must Have — Indispensable

| ID | User Story | Epic | SP |
|---|---|---|---:|
| US-01 | En tant que lecteur, je veux lire un article publié afin de découvrir l'expérience d'un lauréat. | Lecture & Recherche | 2 |
| US-02 | En tant que lecteur, je veux voir les derniers articles sur l'accueil afin de découvrir les nouveautés. | Lecture & Recherche | 3 |
| US-03a | En tant que lecteur, je veux filtrer les articles par catégorie afin de trouver les sujets qui m'intéressent. | Lecture & Recherche | 2 |
| US-03b | En tant qu'administrateur, je veux gérer les catégories afin d'organiser les articles. | Administration & API | 3 |
| US-04 | En tant que lauréat, je veux me connecter et modifier mon profil afin de présenter mon parcours. | Auteurs & Profils | 3 |
| US-05 | En tant que lauréat connecté, je veux rédiger et modifier mes articles avec des tags afin de partager mon expérience. | Rédaction & Modération | 5 |
| US-06 | En tant que lauréat, je veux enregistrer un brouillon et le soumettre à validation afin de faire vérifier mon article avant publication. | Rédaction & Modération | 5 |
| US-07 | En tant que lecteur, je veux rechercher et filtrer les articles sans recharger la page afin de trouver rapidement un contenu. | Lecture & Recherche | 5 |
| US-08a | En tant que modérateur, je veux accepter ou refuser les articles soumis afin de garantir la qualité des publications. | Rédaction & Modération | 5 |
| US-08b | En tant qu'administrateur, je veux gérer les rôles et permissions afin de sécuriser les accès au site. | Administration & API | 3 |

### Should Have — Important

| ID | User Story | Epic | SP |
|---|---|---|---:|
| US-09 | En tant que visiteur, je veux consulter l'annuaire des lauréats afin de découvrir leurs parcours. | Auteurs & Profils | 3 |
| US-10 | En tant que lecteur, je veux voir le temps de lecture estimé afin de savoir combien de temps prévoir. | Lecture & Recherche | 1 |
| US-11 | En tant qu'application cliente autorisée, je veux accéder aux données via une API JSON sécurisée afin de réutiliser les contenus. | Administration & API | 3 |

### Could Have — Facultatif

| ID | User Story | Epic | SP |
|---|---|---|---:|
| US-12 | En tant que lecteur, je veux partager un article afin de le faire découvrir à d'autres personnes. | Lecture & Recherche | 2 |

### Won't Have — Non prévu actuellement

Aucune des fonctionnalités demandées n'est placée dans cette catégorie pour le moment. Les nouvelles idées seront discutées avec le Product Owner avant d'être ajoutées au backlog.

## 4. Règles métier à retenir

- Le cycle d'un article comprend les statuts : `brouillon`, `en attente`, `publié` et `archivé`.
- Seuls les articles publiés sont visibles par les visiteurs.
- L'API prévue utilise le préfixe `/api/v1/` et Laravel Sanctum pour protéger les routes concernées.

## 5. Validation

Ce Product Backlog initial sera relu et validé avec le Product Owner. Les User Stories, leurs estimations et leurs priorités pourront être ajustées avant les prochains Sprints.

> **Remarque :** US-03 et US-08 ont été séparées en deux User Stories chacune, car elles concernent des utilisateurs et des responsabilités différents. Ce découpage facilite leur estimation et leur réalisation selon INVEST.
