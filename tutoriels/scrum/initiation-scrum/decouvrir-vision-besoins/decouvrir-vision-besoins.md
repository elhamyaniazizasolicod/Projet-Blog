# Workshop Technical Sheet — Product Vision & User Needs

## Projet

**Plateforme de Cours** — une application web pour consulter et gérer des cours de programmation.

## 1. Concepts importants

- **POV :** utilisateur + besoin + problème.
- **Product Goal :** objectif principal du produit.
- **Persona :** profil d'un utilisateur.
- **User Story :** besoin d'un utilisateur.
- **INVEST :** 6 critères pour une bonne User Story.
- **Critères d'acceptation :** conditions pour vérifier une fonctionnalité.
- **MVP :** première version simple et utile du produit.

## 2. POV — Point of View

En tant qu'étudiant, j'ai besoin de consulter les cours disponibles avec leurs descriptions afin de découvrir les formations et choisir les cours qui m'intéressent.

## 3. Vision Produit — Product Goal

Créer une plateforme web qui permet aux étudiants de consulter les cours disponibles et aux administrateurs d'ajouter et d'organiser les cours par matière et par formateur.

## 4. Personas

### Sara — Étudiante

- Elle souhaite apprendre la programmation.
- Elle veut découvrir les cours disponibles.
- Elle veut consulter les descriptions des cours.
- Elle souhaite trouver facilement les informations.

### Adam — Administrateur

- Il veut gérer les cours.
- Il veut ajouter de nouveaux cours.
- Il veut associer chaque cours à une matière.
- Il veut choisir un formateur.
- Il veut utiliser un formulaire simple.

## 5. User Stories et critères d'acceptation

### US1 — Consulter les cours

**En tant qu'étudiant, je veux consulter les cours disponibles, afin de découvrir les formations proposées.**

**Critères d'acceptation :**

- Les cours enregistrés dans la base de données s'affichent.
- Chaque cours affiche son titre et sa description.
- Chaque cours affiche sa durée.
- Si aucun cours n'existe, un message s'affiche.
- Si une erreur se produit, un message d'erreur s'affiche.

### US2 — Ajouter un cours

**En tant qu'administrateur, je veux ajouter un cours, afin d'enrichir la plateforme avec de nouvelles formations.**

**Critères d'acceptation :**

- Le titre et la description sont obligatoires.
- L'administrateur peut saisir la durée du cours.
- L'administrateur peut choisir un formateur.
- L'administrateur peut choisir une matière.
- Si un champ obligatoire est vide, un message d'erreur s'affiche.
- Si les informations sont correctes, le cours est enregistré dans la base de données.
- Le nouveau cours apparaît dans la liste des cours.

## 6. INVEST

- **I — Indépendante :** séparée des autres User Stories.
- **N — Négociable :** peut être discutée.
- **V — Valuable :** apporte une valeur à l'utilisateur.
- **E — Estimable :** le travail peut être estimé.
- **S — Small :** petite et simple.
- **T — Testable :** peut être testée.

## 7. MVP

### Fonctions importantes

- Consulter les cours.
- Ajouter un cours.
- Choisir une matière.
- Choisir un formateur.
- Afficher les cours enregistrés.

### Fonctions futures

- Modifier un cours.
- Supprimer un cours.
- Rechercher un cours.
- Filtrer les cours par matière.
- Consulter les cours d'un formateur.

## 8. Validation

Le MVP est utile quand :

- L'étudiant peut consulter les cours.
- L'administrateur peut ajouter un cours.
- L'administrateur peut choisir une matière.
- L'administrateur peut choisir un formateur.
- Les cours sont enregistrés dans la base de données.

Les critères d'acceptation permettent de vérifier que les fonctionnalités fonctionnent correctement.