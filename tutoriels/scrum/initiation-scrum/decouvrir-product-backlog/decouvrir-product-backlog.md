# Workshop Technical Sheet — Epics, Estimation & Product Backlog

## 1. Contexte & Objectif

Cette fiche explique comment regrouper les User Stories en **Epics**, estimer leur effort et les classer dans le **Product Backlog**, avec l'exemple **Plateforme de Cours**.

## 2. Notions Essentielles

### 2.1 Epics (Grands blocs) et Product Backlog

- **Epic :** un grand bloc qui regroupe plusieurs User Stories liées au même thème (ex. *Gestion des cours*, *Gestion des formateurs*).
- **Product Backlog :** la liste ordonnée de toutes les User Stories à réaliser pour le projet.

### 2.2 Estimation en Story Points (Fibonacci)

On mesure l'effort relatif d'une User Story (pas en heures) avec la suite : **1, 2, 3, 5, 8**.

- `1` ou `2` : tâche très simple.
- `3` ou `5` : tâche moyenne.
- `8` : tâche complexe (souvent à découper).

### 2.3 Priorisation MoSCoW

On classe les User Stories par priorité :

- **Must Have :** indispensable dès le début.
- **Should Have :** utile, à faire juste après.
- **Could Have :** confort (si on a le temps).
- **Won’t Have :** exclu pour le moment.

## 3. Exemple sur Plateforme de Cours

### Epic 1 — Consultation des cours

Regroupe les fonctionnalités qui permettent aux étudiants de découvrir les cours.

- **US1 :** En tant qu'étudiant, je veux consulter la liste des cours afin de découvrir les formations proposées.
- **US2 :** En tant qu'étudiant, je veux consulter les détails d'un cours afin de connaître son contenu et sa durée.

### Epic 2 — Gestion des cours

Regroupe les fonctionnalités qui permettent à l'administrateur de gérer les cours.

- **US3 :** En tant qu'administrateur, je veux ajouter un cours afin d'enrichir la plateforme.
- **US4 :** En tant qu'administrateur, je veux modifier un cours afin de corriger ses informations.
- **US5 :** En tant qu'administrateur, je veux supprimer un cours afin de retirer un cours qui n'est plus disponible.

### Epic 3 — Gestion des matières

Regroupe les fonctionnalités qui permettent de classer les cours.

- **US6 :** En tant qu'administrateur, je veux associer une matière à un cours afin de bien organiser les formations.
- **US7 :** En tant qu'étudiant, je veux filtrer les cours par matière afin de trouver facilement les cours qui m'intéressent.

### Epic 4 — Gestion des formateurs

Regroupe les fonctionnalités liées aux formateurs.

- **US8 :** En tant qu'administrateur, je veux associer un formateur à un cours afin d'indiquer qui encadre la formation.
- **US9 :** En tant qu'étudiant, je veux consulter les cours d'un formateur afin de découvrir ses formations.

## 4. Estimation en Story Points

Voici une estimation proposée pour les User Stories :

| User Story | Description | Story Points |
|---|---|---:|
| US1 | Consulter la liste des cours | 3 |
| US2 | Consulter les détails d'un cours | 3 |
| US3 | Ajouter un cours | 5 |
| US4 | Modifier un cours | 5 |
| US5 | Supprimer un cours | 3 |
| US6 | Associer une matière | 2 |
| US7 | Filtrer par matière | 3 |
| US8 | Associer un formateur | 2 |
| US9 | Consulter les cours d'un formateur | 3 |

## 5. Product Backlog — Priorisation MoSCoW

| ID | User Story | Priorité | Points |
|---|---|---|---:|
| US1 | Consulter la liste des cours | Must Have | 3 |
| US3 | Ajouter un cours | Must Have | 5 |
| US6 | Associer une matière | Must Have | 2 |
| US8 | Associer un formateur | Must Have | 2 |
| US2 | Consulter les détails | Should Have | 3 |
| US4 | Modifier un cours | Should Have | 5 |
| US5 | Supprimer un cours | Should Have | 3 |
| US7 | Filtrer par matière | Could Have | 3 |
| US9 | Consulter les cours d'un formateur | Could Have | 3 |

### Fonctionnalités Won't Have

Pour la première version, les fonctionnalités suivantes ne sont pas prévues :

- Commentaires sur les cours.
- Évaluation des cours.
- Notifications.
- Recherche avancée.

## 6. Organisation du Product Backlog

### Must Have — Version MVP

- Consulter la liste des cours.
- Ajouter un cours.
- Associer une matière.
- Associer un formateur.

### Should Have — Après le MVP

- Consulter les détails.
- Modifier un cours.
- Supprimer un cours.

### Could Have — Évolutions

- Filtrer par matière.
- Consulter les cours d'un formateur.

## 7. Conclusion

Les Epics permettent de regrouper les User Stories par thème. Les Story Points permettent d'estimer l'effort de réalisation. La méthode MoSCoW permet de classer les fonctionnalités selon leur importance.

Le Product Backlog aide l'équipe à organiser le travail et à commencer par les fonctionnalités les plus importantes pour réaliser le MVP de la Plateforme de Cours.
