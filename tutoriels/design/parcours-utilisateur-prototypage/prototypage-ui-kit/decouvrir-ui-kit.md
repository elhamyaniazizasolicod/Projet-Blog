# Découvrir l'UI Kit avec Tailwind CSS et Preline UI

## Projet : Plateforme de Cours

## Objectif

L'objectif est de préparer les règles visuelles de la Plateforme de Cours avant de développer les pages.

Un **UI Kit** est un ensemble de couleurs, de styles de texte et de composants réutilisables. Il permet de garder le même design sur toutes les pages.

## Choisir les couleurs et les textes

### Palette de couleurs

Pour la Plateforme de Cours, nous choisissons une palette simple basée sur le bleu et le blanc.

| Utilisation | Classe Tailwind CSS | Rôle |
|---|---|---|
| Couleur principale | `bg-blue-600` | Boutons et éléments importants |
| Texte principal | `text-slate-900` | Titres et textes importants |
| Texte secondaire | `text-slate-600` | Descriptions et informations |
| Fond de page | `bg-slate-50` | Arrière-plan des pages |
| Fond des cartes | `bg-white` | Cartes de cours |
| Bordure | `border-slate-200` | Séparation des éléments |

### Tailles des textes

| Élément | Classe Tailwind CSS | Utilisation |
|---|---|---|
| Grand titre | `text-4xl font-bold` | Titre principal de la page |
| Titre de section | `text-2xl font-semibold` | Titre d'une section |
| Titre de carte | `text-lg font-semibold` | Nom d'un cours |
| Texte normal | `text-base` | Description |
| Petit texte | `text-sm` | Durée ou information secondaire |

### Bordures et ombres

| Classe | Rôle |
|---|---|
| `rounded-lg` | Arrondir les coins |
| `rounded-xl` | Arrondir davantage les coins |
| `border` | Ajouter une bordure |
| `shadow-sm` | Ajouter une ombre légère |
| `p-4` | Ajouter un espace intérieur |

## Décrire les quatre composants

###  Header / Navbar

**Rôle :** Le Header est la barre située en haut de la page. Il permet à l'utilisateur de naviguer dans la plateforme.

**Contenu :**
- Logo et nom de la plateforme.
- Lien Accueil.
- Lien Cours.
- Lien Matières.
- Boutons Connexion et Inscription.

**Classes Tailwind de base :**

`bg-white shadow-sm p-4 flex items-center justify-between`

**Sur ordinateur :**
- Le logo et les liens sont affichés sur une seule ligne.
- Les liens de navigation sont visibles.

**Sur mobile :**
- Le contenu s'adapte à la petite largeur.
- Les liens peuvent être placés dans un menu mobile.
- Un bouton Menu permet d'ouvrir et de fermer la navigation.

Exemple de classes responsive : `hidden md:flex` pour afficher les liens à partir de la taille moyenne de l'écran. Un vrai menu mobile doit aussi être ajouté.

### Hero Section

**Rôle :** Le Hero est la première grande section visible sur la page d'accueil. Il présente la plateforme et aide l'apprenant à commencer sa recherche.

**Contenu :**
- Un titre : « Apprenez à votre rythme ».
- Une courte description.
- Un champ de recherche de cours.
- Un bouton « Voir les cours ».

**Classes Tailwind de base :**

`bg-blue-50 text-center p-8 md:p-16`

**Sur ordinateur :**
- Le titre, la description et la recherche sont bien espacés.
- Le contenu peut être centré dans une grande zone.

**Sur mobile :**
- Les éléments sont placés verticalement.
- Le champ de recherche et le bouton prennent une largeur adaptée à l'écran.

### Card — Carte de cours

**Rôle :** La Card présente les informations principales d'un cours dans un bloc séparé.

**Contenu :**
- Titre du cours.
- Description courte.
- Matière.
- Durée.
- Bouton « Voir les détails ».

**Classes Tailwind de base :**

`bg-white border border-slate-200 rounded-xl shadow-sm p-4`

**Sur ordinateur :**
- Plusieurs cartes peuvent être affichées sur la même ligne.
- Exemple : trois cartes par ligne.

**Sur mobile :**
- Les cartes sont affichées une par ligne.
- Le texte et les boutons restent faciles à lire et à utiliser.

Exemple de grille responsive :

`grid grid-cols-1 md:grid-cols-3 gap-6`

Cela signifie : une colonne sur petit écran et trois colonnes à partir de la taille moyenne.

### Footer

**Rôle :** Le Footer est la partie située en bas de la page. Il contient les informations complémentaires de la plateforme.

**Contenu :**
- Nom de la plateforme.
- Liens utiles.
- Contact.
- Copyright.

**Classes Tailwind de base :**

`bg-slate-900 text-white p-8`

**Sur ordinateur :**
- Les informations peuvent être réparties en plusieurs colonnes.

**Sur mobile :**
- Les informations sont placées les unes sous les autres.
- Les liens restent faciles à consulter.

## Conclusion

Cet UI Kit définit les couleurs, les textes et les composants principaux de la Plateforme de Cours.

Il permet de garder un design cohérent, simple et responsive sur ordinateur et sur mobile.

**Remarque :** Tailwind CSS fournit les classes de style. Preline UI propose des composants prêts à utiliser, construits avec Tailwind CSS. Les composants peuvent être adaptés aux besoins du projet.
