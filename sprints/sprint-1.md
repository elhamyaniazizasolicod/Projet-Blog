# Sprint 1 — Création de la Page d'Accueil sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S1
- **Titre :** Création de la Page d'Accueil sous Laravel
- **Niveau d'encadrement :** Découvrir (Imiter)
- **Durée prévue :** 10 jours ouvrés
- **Date de début :** 
- **Date de fin :** 

## 2. Objectif du Sprint

Permettre aux lecteurs de voir la liste des articles publiés sur la page d'accueil et de lire un article complet.

### User Story sélectionnée

**US-01 — Lire un article**

- **Epic :** 1
- **Estimation :** 2 points

*En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.*

### Travail à réaliser

- Planifier le Sprint 1, découper US-01 en tâches techniques et publier les tâches dans GitHub Issues.
- Modéliser le contexte et les cas d'utilisation du Blog (US-01), puis rédiger la fiche ADR-01.
- Créer la table `articles`, le modèle `Article`, `ArticleFactory` et `ArticleSeeder` sous MySQL.
- Développer `ArticleService`, les contrôleurs (`HomeController`, `ArticleController`) et les vues Blade (`home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php`).
- Écrire les tests PHPUnit (`ArticleServiceTest` et `ArticleConsultationTest`).
- Contrôler la Definition of Done et clôturer le Sprint 1.

## 3. Travail à réaliser — Issues GitHub

Chaque bloc de travail correspond à une Issue GitHub existante. Chaque Issue sera fermée par son commit dédié contenant `Closes #numéro`, après réalisation et envoi du commit sur la branche par défaut ou fusion de la Pull Request.

### Issue #1 — Architecture MVC, couche Service et ADR-01

**Compétences :** T.312.111, T.312.112

**Travail :**
- Comprendre les responsabilités de l'architecture MVC.
- Comprendre le rôle de la couche Service.
- Séparer les responsabilités entre contrôleurs et services.
- Rédiger la fiche ADR-01 dans `docs/architecture/adr-01-consultation-article.md`.
- Justifier le choix de l'architecture MVC + Couche Service.

**Commit :**
`docs(architecture): documenter architecture MVC et Service et ADR-01 (Closes #1)`

### Issue #2 — Modélisation UML : contexte, cas d'utilisation et classes statiques

**Compétences :** T.311.212, T.311.213, T.311.214

**Travail :**
- Tracer le diagramme de contexte :
  `docs/analyse/uml-contexte-iteration-1.md`
- Réaliser les cas d'utilisation par acteur :
  `docs/analyse/uml-cas-visiteur-iteration-1.md`
- Réaliser les cas d'utilisation du Sprint 1 :
  `docs/analyse/uml-cas-sprint-1-iteration-1.md`
- Réaliser le diagramme de classes statique Article :
  `docs/conception/uml-classes-iteration-1.md`

**Commit :**
`docs(uml): modeliser contexte, cas d'utilisation et classes statiques (Closes #2)`

### Issue #3 — Base de données MySQL, modèle, Factory et Seeder

**Compétences :** T.321.121, T.321.122, T.321.123

**Travail :**
- Créer la migration de la table `articles`.
- Créer le modèle `Article`.
- Créer `ArticleFactory`.
- Créer `ArticleSeeder`.
- Configurer et vérifier la connexion MySQL.
- Insérer des articles de test dans la base de données.

**Commit :**
`feat(db): creer migration, modele Article, factory et seeder (Closes #3)`

### Issue #4 — Service métier ArticleService

**Compétence :** T.321.131

**Travail :**
- Créer `ArticleService`.
- Isoler les requêtes Eloquent dans le Service.
- Ajouter la méthode pour lister les articles publiés.
- Ajouter la méthode pour consulter un article publié.
- Vérifier le comportement lorsqu'un article n'existe pas ou n'est pas publié.

**Commit :**
`feat(service): creer ArticleService pour lister et consulter les articles (Closes #4)`

### Issue #5 — Contrôleurs, routes, vues Blade, page 404 et pagination

**Compétences :** T.321.132, T.321.133, T.321.134, T.321.135, T.321.136

**Travail :**
- Développer `HomeController`.
- Développer `ArticleController`.
- Créer les routes nommées.
- Ajouter `favicon.svg`.
- Créer le layout `app.blade.php`.
- Créer la page d'accueil `home.blade.php`.
- Ajouter la pagination des articles.
- Créer la page de détail `articles/show.blade.php`.
- Créer la page d'erreur `errors/404.blade.php`.
- Vérifier l'affichage des articles publiés.

**Commit :**
`feat(web): ajouter controllers, routes, vues Blade, 404 et pagination (Closes #5)`

### Issue #6 — Tests automatisés PHPUnit

**Compétences :** T.331.121, T.331.122, T.331.123

**Travail :**
- Configurer la base de données de test.
- Utiliser `RefreshDatabase`.
- Écrire les tests unitaires `ArticleServiceTest`.
- Écrire les tests Feature `ArticleConsultationTest`.
- Tester la consultation d'un article publié.
- Tester le cas d'un article inexistant.
- Tester le cas d'un article non publié.
- Vérifier que tous les tests passent.

**Commit :**
`test(phpunit): ajouter tests unitaires et feature pour US-01 (Closes #6)`

### Issue #7 — Contrôle DoD, Sprint Review 1, Refinement S2 et rétrospective

**Compétences :** T.352.141, T.352.142, T.352.143

**Travail :**
- Vérifier la Definition of Done.
- Rédiger le rapport :
  `docs/qualite/rapport-dod-sprint-1.md`
- Organiser la Sprint Review 1 avec un test de l'application par les utilisateurs.
- Rédiger le procès-verbal :
  `sprints/pv-review-1.md`
- Documenter le test utilisateur :
  `docs/design-thinking/test-utilisateur-sprint-1.md`
- Préparer le backlog refinement du Sprint 2 :
  `scrum/backlog-refinement-s2.md`
- Réaliser la rétrospective :
  `sprints/retrospective-1.md`

**Commit :**
`docs(scrum): verifier DoD, animer review 1, raffiner sprint 2 et cloturer sprint 1 (Closes #7)`

## 4. Productions attendues

### Documentation

- Fiche du Sprint 1 : `sprints/sprint-1.md`
- Issues GitHub liées à US-01.
- Diagramme de contexte UML.
- Diagrammes de cas d'utilisation.
- Diagramme de classes statique Article.
- Fiche ADR-01.
- Rapport DoD du Sprint 1.
- Compte-rendu de Sprint Review.
- Test utilisateur.
- Backlog Refinement S2.
- Rétrospective du Sprint 1.

### Application Laravel

- Migration `articles`.
- Modèle `Article`.
- `ArticleFactory`.
- `ArticleSeeder`.
- `ArticleService`.
- `HomeController`.
- `ArticleController`.
- Vues Blade :
  - `home.blade.php`
  - `articles/show.blade.php`
  - `errors/404.blade.php`
- Tests PHPUnit :
  - `ArticleServiceTest`
  - `ArticleConsultationTest`

## 5. Vérification du travail

À la fin du Sprint 1, vérifier que :

- La page d'accueil affiche la liste des articles publiés.
- Le lecteur peut ouvrir un article publié.
- La page d'un article affiche son titre, son auteur, sa date et son contenu complet.
- Un article brouillon ou introuvable affiche une page d'erreur 404.
- La pagination fonctionne.
- Les requêtes Eloquent sont isolées dans `ArticleService`.
- Les tests `ArticleServiceTest` et `ArticleConsultationTest` passent au vert.
- La commande `php artisan test` fonctionne.
- La commande `npm run build` fonctionne.
- Le code est envoyé sur GitHub.
- Les Issues terminées sont fermées.

## 6. Definition of Done (DoD)

Une User Story est considérée comme terminée lorsque :

- [ ] Le code respecte l'architecture MVC + Service.
- [ ] Les fonctionnalités demandées sont développées.
- [ ] Les articles publiés sont consultables.
- [ ] Les articles non publiés ne sont pas accessibles.
- [ ] La page 404 fonctionne correctement.
- [ ] Les tests PHPUnit passent au vert.
- [ ] `php artisan test` est exécuté avec succès.
- [ ] `npm run build` est exécuté avec succès.
- [ ] Le code est poussé sur GitHub.
- [ ] La documentation est mise à jour.
- [ ] L'Issue correspondante est fermée.

## 7. Bilan du Sprint

### Travail réalisé
- À compléter à la fin du Sprint 1.

### Travail restant
- À compléter à la fin du Sprint 1.

### Difficultés rencontrées
- À compléter à la fin du Sprint 1.

### Améliorations à apporter
- À compléter pendant la rétrospective du Sprint 1.