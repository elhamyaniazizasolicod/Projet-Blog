# Sprint 0 — Blog des Lauréats

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 0 — Cadrage, conception et préparation technique
- **Durée prévisionnelle :** 10 jours ouvrés (80 heures indicatives)
- **Product Owner :** Formateur
- **Équipe :** Équipe projet
- **Dates :** À définir avec le Product Owner
- **Statut :** Planification proposée — validation du Product Owner à confirmer

## 2. Objectif du Sprint (Sprint Goal)

À la fin du Sprint 0, disposer d'une base claire et prête pour le développement du **Blog des Lauréats** : projet préparé et documenté, besoins utilisateurs clarifiés, maquette responsive de la page d'accueil conçue et environnement Laravel/MySQL installé et testé.

## 3. Travail à réaliser

### Bloc 1 — Préparation du projet

- Créer ou vérifier le dépôt Git et organiser les branches de travail.
- Ajouter les fichiers essentiels : `README.md`, `.gitignore` et structure de documentation.
- Rassembler et vérifier la note de cadrage, la Vision Produit, les Personas et le Product Backlog.
- Confirmer avec le Product Owner le périmètre du MVP et les priorités initiales.
- Préparer les outils de travail et noter les versions utilisées.

**Livrables :** dépôt Git initialisé, documentation organisée et Product Backlog prêt pour la planification.

### Bloc 2 — Étude des utilisateurs et préparation des fonctionnalités

- Relire les besoins des apprenants, des lauréats et de l'équipe pédagogique.
- Identifier les besoins prioritaires et les difficultés rencontrées par chaque persona.
- Définir le parcours principal du visiteur : accueil, recherche ou filtre, liste des articles, lecture d'un article.
- Vérifier que les fonctionnalités prévues correspondent à la Vision Produit.
- Faire confirmer les priorités et les éventuelles questions ouvertes par le Product Owner.

**Livrables :** besoins synthétisés, parcours utilisateur principal et périmètre fonctionnel clarifié.

### Bloc 3 — Conception de la maquette de la page d'accueil

- Définir la structure de la page : navigation, présentation du blog, recherche, catégories et derniers articles.
- Préparer un wireframe, puis une maquette de l'accueil.
- Prévoir une mise en page adaptée aux ordinateurs et aux téléphones.
- Vérifier la lisibilité, la simplicité de navigation et la cohérence avec les besoins des personas.
- Présenter la maquette au Product Owner et intégrer ses retours prioritaires.

**Livrables :** wireframe et maquette responsive de la page d'accueil validée ou accompagnée des retours à traiter.

### Bloc 4 — Installation de l'environnement Laravel et MySQL

- Vérifier les prérequis techniques : PHP, Composer, Node.js et npm.
- Créer le projet Laravel et installer les dépendances nécessaires.
- Configurer la connexion à la base de données MySQL dans l'environnement local.
- Préparer le fichier `.env.example` sans y exposer de mot de passe ni de donnée sensible.
- Lancer les migrations initiales et vérifier la connexion à la base de données.
- Démarrer l'application localement et vérifier qu'elle répond correctement.
- Exécuter les tests automatiques avec `php artisan test` et corriger les erreurs éventuelles.
- Documenter les commandes d'installation et de démarrage dans le `README.md`.

**Stack de référence :** Laravel 13, PHP 8.2+, MySQL, Tailwind CSS, Preline UI et Alpine.js. Les versions réellement installées doivent être consignées dans la documentation du projet.

**Livrables :** application Laravel exécutable en local, connexion MySQL fonctionnelle, migrations exécutées et tests automatiques réussis.

## 4. Organisation prévisionnelle du Sprint

| Période | Activités principales | Résultat attendu |
|---|---|---|
| Jours 1–2 | Dépôt Git, documentation, outils et clarification du périmètre | Projet organisé |
| Jours 3–4 | Analyse des personas, besoins et parcours utilisateur | Besoins et parcours clarifiés |
| Jours 5–6 | Wireframe et maquette responsive de l'accueil | Maquette présentable |
| Jours 7–9 | Installation Laravel, configuration MySQL, migrations et tests | Environnement fonctionnel |
| Jour 10 | Vérifications, démonstration, retours du PO et rétrospective | Sprint évalué et suite préparée |

Cette répartition est indicative et peut être ajustée avec le Product Owner selon l'avancement de l'équipe.

## 5. Definition of Done (DoD) — Critères de fin du Sprint 0

Le Sprint 0 est considéré comme terminé lorsque les éléments suivants sont vérifiables :

- [ ] Le dépôt Git existe, les fichiers essentiels sont présents et le projet est correctement organisé.
- [ ] La documentation de cadrage, la Vision Produit, les Personas et le Product Backlog sont accessibles et cohérents.
- [ ] Les besoins prioritaires et le parcours utilisateur principal sont documentés.
- [ ] La maquette de la page d'accueil présente les éléments essentiels et s'adapte aux écrans ordinateur et mobile.
- [ ] La maquette a été présentée au Product Owner et ses retours sont consignés.
- [ ] Le projet Laravel est installé et démarre sans erreur dans l'environnement local.
- [ ] La connexion à MySQL fonctionne et les migrations initiales s'exécutent correctement.
- [ ] Les tests automatiques sont exécutés avec succès (`php artisan test`).
- [ ] Les étapes d'installation et de lancement sont documentées dans le `README.md`.
- [ ] Aucun secret ou mot de passe n'est versionné dans le dépôt Git.
- [ ] Le Product Owner a examiné les livrables et donné son accord sur la fin du Sprint 0.

