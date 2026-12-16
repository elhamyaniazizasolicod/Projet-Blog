# User Flow — Plateforme de Cours

## 1. Objectif

Ce diagramme présente le parcours d'un apprenant qui souhaite rechercher et consulter un cours sur la plateforme.

## 2. Scénario principal

L'apprenant ouvre la page d'accueil, consulte les cours disponibles, saisit un mot-clé ou choisit une matière. La plateforme affiche les résultats correspondants.

L'apprenant consulte la liste des cours, choisit un cours et affiche ses détails : titre, description, durée et matière.

Si aucun cours ne correspond à sa recherche, un message lui propose de modifier sa recherche ou de choisir une autre matière.

## 3. Diagramme du parcours utilisateur

```mermaid
flowchart TD
    A[Arriver sur la page d'accueil] --> B[Consulter les cours disponibles]
    B --> C[Saisir un mot-clé ou choisir une matière]
    C --> D[Afficher les résultats]
    D --> E{Des cours sont-ils trouvés ?}
    E -->|Oui| F[Consulter la liste des cours]
    F --> G[Choisir un cours]
    G --> H[Afficher le détail du cours]
    H --> I[Lire la description et consulter la durée et la matière]
    E -->|Non| J[Afficher le message Aucun cours trouvé]
    J --> K[Modifier la recherche ou le filtre]
    K --> D
```

## 4. Cas particulier : aucun résultat

Lorsque la recherche ne retourne aucun cours, la plateforme affiche un message clair :

**« Aucun cours trouvé. Essayez un autre mot-clé ou choisissez une autre matière. »**

L'apprenant peut modifier sa recherche et consulter les nouveaux résultats.

## 5. Résultat attendu

L'apprenant peut :
- Consulter les cours disponibles.
- Rechercher un cours par titre.
- Filtrer les cours par matière.
- Consulter les détails d'un cours.
- Connaître la durée et la description du cours.
- Modifier sa recherche si aucun résultat n'est trouvé.