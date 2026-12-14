# Dossier technique — Choix de la stack

**Projet :** Blog des Lauréats  
**Date :** 23 novembre 2026  
**Document lié :** [Note de cadrage](./note-cadrage.md)

## 1. Synthèse des exigences techniques

La note de cadrage vise une plateforme permettant la publication, la modération, la consultation des articles et des profils des lauréats, ainsi que l'administration des utilisateurs et des catégories. Les besoins techniques qui en découlent sont les suivants :

| Besoin | Exigence de conception | Réponse technique |
|---|---|---|
| Performance | Temps de réponse maîtrisé, pages rapides et requêtes optimisées. | Routage Laravel, Eloquent, index de base de données, pagination et mise en cache ciblée lorsque nécessaire. |
| Modularité | Séparation claire des responsabilités et évolution par fonctionnalités. | Architecture MVC, routes, contrôleurs, modèles, vues Blade, services et migrations/versionnage du schéma. |
| Sécurité | Protection des comptes, des données personnelles et des actions d'administration. | Authentification Laravel, hachage des mots de passe, middleware, contrôles d'accès, protection CSRF, validation des entrées et échappement Blade. |
| Ergonomie responsive | Affichage utilisable du mobile au grand écran. | Tailwind CSS, Preline UI, HTML sémantique, navigation clavier et vues Blade adaptatives. |
| Accessibilité | Navigation compréhensible avec une grande variété d'utilisateurs. | Cibles tactiles suffisantes, contrastes adaptés, libellés accessibles, HTML sémantique et tests clavier, conformément aux WCAG 2.2. |
| Accès nomade | Consultation des articles sur téléphone Android. | Application mobile Android créée avec NativePHP for Mobile, réutilisant Laravel et les vues de l'application. |
| Qualité | Comportement vérifiable et régressions limitées. | TDD avec PHPUnit/Pest, tests unitaires, fonctionnels, HTTP et interface lorsque pertinent. |

Ces choix visent un MVP simple à maintenir, sans complexité distribuée inutile. La note de cadrage excluait initialement les applications mobiles natives ; cette technologie est donc ajoutée uniquement pour répondre à l'exigence explicite d'accès nomade, sous réserve de validation du périmètre par le Product Owner.

## 2. Backend : Laravel

Laravel est retenu comme framework backend principal.

### Architecture MVC robuste

Laravel impose une séparation claire entre les routes, les contrôleurs, les modèles et les vues :

- les contrôleurs orchestrent les cas d'utilisation ;
- les modèles représentent les données et les règles métier ;
- les vues Blade produisent les pages HTML ;
- les services, événements, jobs ou classes dédiées peuvent isoler les traitements plus complexes.

Cette organisation réduit le couplage, facilite la répartition des tâches et permet de faire évoluer les fonctionnalités sans transformer les vues ou les contrôleurs en composants monolithiques.

### ORM Eloquent

Eloquent fournit les relations entre utilisateurs, lauréats, profils, articles, catégories et statuts de modération. Les migrations rendent le schéma MySQL reproductible entre les environnements de développement, de test et de production.

Eloquent améliore également la lisibilité du code applicatif. Les accès devront toutefois être surveillés : chargement anticipé des relations, index adaptés, pagination et mesures de requêtes éviteront les problèmes classiques de performance tels que les requêtes N+1.

### Moteur de templates Blade

Blade permet de construire des composants et mises en page réutilisables tout en bénéficiant de l'échappement automatique des données. Ce mécanisme limite les failles de type Cross-Site Scripting (XSS) lors de l'affichage des témoignages et des contenus saisis.

### Écosystème de test

Laravel s'intègre avec PHPUnit et Pest pour des tests unitaires, de services, HTTP et de fonctionnalités. Les helpers, bases de données isolées et migrations facilitent l'écriture de scénarios reproductibles. Laravel convient ainsi au protocole TDD demandé.

### Sécurité et accès

Laravel fournit notamment :

- une authentification configurable et des mécanismes de session sécurisés ;
- des protections contre les attaques CSRF sur les formulaires ;
- des middleware pour contrôler l'accès aux espaces authentifiés et administrateurs ;
- des policies ou gates pour centraliser les règles d'autorisation ;
- la validation des données, le hachage des mots de passe et les capacités de configuration HTTPS.

Ces mécanismes n'éliminent pas les contrôles d'autorisation métier : chaque opération de création, modification ou modération devra vérifier explicitement les droits de l'utilisateur courant.

## 3. Base de données : MySQL

MySQL est retenu comme système de gestion relationnelle.

- **Conformité aux standards industriels :** SQL, relations, clés étrangères, index et transactions sont largement utilisés et compatibles avec les outils d'administration, d'hébergement et de sauvegarde retenus.
- **Cohérence relationnelle :** MySQL permet de modéliser les relations entre utilisateurs, lauréats, profils, catégories et articles, et d'appliquer les contraintes d'intégrité.
- **Robustesse transactionnelle :** avec le moteur InnoDB et les propriétés ACID, les opérations complexes restent cohérentes en cas d'erreur ou d'interruption.
- **Maturité opérationnelle :** sauvegardes, réplication, restauration et surveillance disposent d'une documentation et d'un outillage éprouvés.

Les migrations Laravel et les contraintes de clés étrangères seront utilisées pour maintenir un schéma vérifiable. Les données personnelles seront limitées aux besoins fonctionnels, avec suppression ou anonymisation prévue conformément à la loi marocaine 09-08.

## 4. Frontend : Tailwind CSS, Preline UI et Alpine.js

### Tailwind CSS

Tailwind CSS propose des classes utilitaires permettant de construire une mise en page responsive directement dans les vues Blade. Ses points d'appui (mobile, tablette, bureau) évitent le maintien d'une feuille de styles imposante et fragmentée. Le contenu final devra être construit de manière à conserver une feuille de styles raisonnable grâce à la compilation et à la purge des classes inutilisées.

### Preline UI

Preline UI fournit des composants accessibles et cohérents : menus, cartes, formulaires, modales, alertes, onglets et états vides. Son utilisation accélère la conception responsive tout en conservant une intégration native avec Tailwind CSS. Les composants sélectionnés seront adaptés au design du projet, sans dépendance à un framework SPA.

### Alpine.js

Alpine.js apporte des interactions légères côté client : ouverture de menus, basculement d'états, filtres locaux, modales ou retours visuels. Cette approche est suffisante pour les interactions du blog et évite le coût de maintenance d'une application React ou Vue entièrement séparée.

### Justification globale de la stack frontend

L'ensemble Blade + Tailwind CSS + Preline UI + Alpine.js présente un bon compromis entre :

- un rendu serveur rapide et SEO-favorable ;
- un affichage responsive sur plusieurs tailles d'écran ;
- des composants ergonomiques cohérents ;
- des interactions dynamiques limitées ;
- l'absence de redéveloppement complet d'une SPA pour des usages qui ne l'exigent pas.

## 5. Application mobile Android : NativePHP for Mobile

NativePHP for Mobile, présenté sur https://nativephp.com/, est retenu pour l'application de consultation des articles sur Android.

### Principe

NativePHP permet d'embarquer le runtime PHP/Laravel dans une application mobile native plutôt que de réimplémenter toute la logique dans JavaScript, Kotlin ou un autre SDK mobile. L'application native peut servir de conteneur Android à l'application Laravel, tandis que les fonctionnalités métier restent écrites dans l'écosystème Laravel.

### Réutilisation applicative

Cette solution permet de réutiliser directement :

- les modèles Eloquent et leurs relations ;
- une partie des contrôleurs et des règles métier ;
- les vues Blade lorsque l'expérience mobile les accepte ;
- les services de validation, d'authentification et d'autorisation ;
- les migrations et les conventions de données.

Elle évite la duplication d'un second projet dans React Native, Flutter ou Kotlin pour une application dont l'objectif principal est la consultation des articles. Les adaptations Android, les écrans mobiles spécifiques, les états hors ligne et les interactions du terminal restent cependant nécessaires.

### Cas d'utilisation mobile cible

- afficher la liste des articles et rechercher du contenu ;
- filtrer les articles par catégorie ;
- lire un article sur un petit écran ;
- consulter le profil d'un lauréat ;
- conserver une navigation claire en mode portrait et support tactile.

### Architecture réseau et nomadisme

Une application mobile a besoin d'une stratégie de connectivité explicite. Le mobile pourra appeler les services Laravel existants via des routes HTTP/API authentifiées ou fonctionner avec une architecture embarquée lorsque cette configuration est prise en charge et adaptée au produit. Dans tous les cas :

- les accès API seront authentifiés et limités au strict nécessaire ;
- les secrets et jetons ne seront jamais inclus dans les vues ou le code source exposé ;
- les réponses seront validées côté serveur ;
- les données locales devront être chiffrées ou limitées aux éléments non sensibles ;
- les états hors ligne devront être définis sans présenter de contenus obsolètes comme actuels.

NativePHP ne garantit pas à lui seul le mode hors ligne ni les performances réseau. Ces dimensions seront traitées par une politique de synchronisation, un cache local et des tests sur Android réel ou émulateur.

### Limite du choix

NativePHP ne remplace pas entièrement les tests Android, les adaptations du système d'exploitation ou l'étude des contraintes de publication. Le premier livrable devra donc confirmer les versions compatibles de PHP/Laravel, les ressources disponibles à l'empaquetage et les services Android réellement nécessaires avant un engagement complet sur le périmètre mobile.

## 6. Outillage de test et protocole TDD

### Cycle TDD

Chaque évolution fonctionnelle suivra le cycle Red — Green — Refactor :

1. **Red :** écrire un test PHPUnit ou Pest décrivant le comportement attendu et vérifier qu'il échoue.
2. **Green :** implémenter le minimum nécessaire pour faire passer le test.
3. **Refactor :** améliorer la structure sans modifier le comportement, puis relancer les tests.
4. **Regression :** lancer au minimum les tests concernés ainsi que les tests clés du parcours avant de fusionner.

Exemples de tests attendus :

- pagination et filtrage des articles publiés ;
- accès anonyme à la lecture mais refus d'accès aux actions réservées ;
- autorisation de modification uniquement pour le propriétaire ou un modérateur ;
- changement de statut lors de la modération ;
- validation des données invalides ;
- affichage responsive sur mobile, tablette et bureau ;
- navigation clavier et identification accessible des composants.

La suite sera exécutée avec les commandes locales prévues par le projet Laravel, par exemple `php artisan test` ou les commandes PHPUnit/Pest configurées. Les tests doivent disposer d'une base isolée et ne jamais dépendre de données de production.

### Agent IA copilote sous Windows PowerShell

Un Agent IA copilote pourra assister le développement sous Windows à partir de PowerShell, dans le respect des règles suivantes :

- fournir à l'agent le résultat attendu, les contraintes et les fichiers concernés ;
- demander d'abord une analyse ou un plan pour les changements importants ;
- produire ou modifier les tests avant l'implémentation lors d'une tâche TDD ;
- utiliser les outils locaux pour lire, rechercher, éditer et exécuter les validations ;
- vérifier les résultats réels au lieu de supposer que les modifications ont réussi ;
- lancer la suite ciblée, puis relancer les validations pertinentes après correction ;
- ne jamais transmettre de secret, mot de passe, jeton ou donnée personnelle à l'agent ;
- faire relire les changements au regard de la sécurité, des migrations, des autorisations et de l'accessibilité.

Exemple de workflow PowerShell :

```powershell
# Vérifier l'état du dépôt
git status

# Vérifier le résultat des tests ciblés
php artisan test --filter=ArticleTest

# Vérifier puis intégrer les changements
composer validate
git diff --stat
git diff
```

Les suggestions de l'Agent IA restent une assistance : la validation finale appartient à l'équipe, les tests automatisés servent de preuve technique et les tests Android sont réalisés sur les appareils ou émulateurs compatibles.

## 7. Tableau de traçabilité

| Exigence du cadrage | Décision technique | Critère de validation |
|---|---|---|
| Consultation/recherche des articles | Laravel, Eloquent, Blade | Tests HTTP et recherche manuelle sur plusieurs contenus. |
| Modération et gestion des statuts | Middleware, policies/gates, MySQL | Tests d'autorisation et historique cohérent des statuts. |
| Responsive multi-écrans | Tailwind CSS, Preline UI | Vérification mobile/tablette/bureau et clavier. |
| Sécurité des données | Laravel, validation, accès MySQL | Tests négatifs, revue des autorisations et configuration HTTPS. |
| Accès mobile Android | NativePHP for Mobile | APK testée sur émulateur/Android réel, affichage et lecture des articles. |
| Qualité et maintenance | MVC, TDD, PHPUnit/Pest | Suite automatisée reproductible et passage des tests ciblés. |

## 8. Décisions à valider avant implémentation

1. Confirmation du périmètre mobile avec le Product Owner, car la note initiale indiquait « applications mobiles natives » dans les éléments hors périmètre.
2. Choix de la méthode de données mobile : contenu web rendu dans le conteneur NativePHP ou routes API avec cache local.
3. Politique de synchronisation et comportement hors ligne.
4. Version Laravel/PHP réellement prise en charge par la version actuelle de NativePHP for Mobile.
5. Niveau d'indexation SEO nécessaire pour les vues Blade publiées.
6. Charte d'accessibilité, taille des composants tactiles et breakpoints officiels.

## 9. Conclusion

Le couple Laravel/MySQL fournit une base serveur modulaire, sécurisable et transactionnellement cohérente. Tailwind CSS, Preline UI et Alpine.js permettent une interface responsive et accessible avec peu de complexité frontend. NativePHP for Mobile ajoute une voie Android permettant de réutiliser une grande partie du code Laravel et des vues Blade au lieu de dupliquer le projet dans un autre framework. Cette stack reste proportionnée au MVP à condition d'encadrer le périmètre mobile, de protéger les API, de tester régulièrement les interactions et de mesurer les performances avant déploiement.
