# Clôturer un Sprint : Sprint Review & Sprint Retrospective

## 1. Contexte & Objectif

Cette fiche explique comment clôturer un Sprint avec la **Sprint Review** (démonstration du résultat) et la **Sprint Retrospective** (amélioration continue), avec l'exemple **Plateforme de Cours**.

## 2. Notions Essentielles

### 2.1 La Sprint Review (Revue de Sprint)

- C'est la réunion de fin de Sprint avec le **Product Owner (formateur)**.
- L'apprenant montre **ce qui fonctionne réellement** dans l'application (pas seulement du code ou des slides).
- Le Product Owner vérifie si les critères de validation (**Definition of Done**) sont respectés et prononce le **Go / No-Go** pour passer au Sprint suivant.

### 2.2 La Sprint Retrospective (Rétrospective)

- C'est un bilan personnel ou d'équipe après la Review.
- On répond à 3 questions simples :
  1. **Qu'est-ce qui a bien marché ?**
  2. **Qu'est-ce qui a bloqué ou pris trop de temps ?**
  3. **Quelle action concrète améliorer au prochain Sprint ?**

## 3. Exemple sur Plateforme de Cours

### Sprint Review

Démonstration en direct de l'ajout d'un cours dans la plateforme et de l'affichage de la liste des cours.

Vérification que :
- Le formulaire permet de saisir les informations du cours.
- Le titre et la description sont obligatoires.
- Le cours est enregistré dans la base de données MySQL.
- Le nouveau cours apparaît dans la liste.
- Les tests de fonctionnement passent.

**Résultat :** validation **Go** par le formateur si les critères sont respectés.

### Sprint Retrospective

- **Qu'est-ce qui a bien marché ?** J'ai réussi à créer le formulaire d'ajout et à afficher les cours.
- **Qu'est-ce qui a bloqué ?** J'ai perdu du temps sur la communication entre JavaScript et PHP avec Fetch API.
- **Quelle action pour le prochain Sprint ?** Tester chaque fonctionnalité après son développement et vérifier les réponses JSON du backend.

## 4. Conclusion

La Sprint Review permet de présenter le travail réalisé et de vérifier les fonctionnalités avec le formateur.

La Sprint Retrospective permet d'identifier les difficultés et de trouver des solutions pour améliorer le prochain Sprint.

Ces deux réunions aident l'équipe à améliorer progressivement la qualité de la Plateforme de Cours.