# Présentation générale de NETFLUX

Netflux est une application web qui permet aux utilisateurs de parcourir un catalogue de films et de séries,
Les utilisateurs peuvent mettre un film ou une série en favoris, ils peuvent également filtrer le catalogue pour simplifier leur recherche. Les administrateurs peuvent gérer le contenu et les utilisateurs.


# Instructions d'installation

Vous devez avoir une base de données MySQL d'installée

### Installation des librairies pour le backend Symfony

composer install

### Installation des librairies pour le frontend Vue.JS

npm install

### Génération de la base de donnée

php bin/console d:d:c

### Générations des fixtures

php bin/console d:f:l

# Lancement du projet

Lancer votre base de donnée MySQL

symfony serve

npm run dev

# Endpoints de l'API

## Genre : Opérations sur les genres

### GET /api/genres : Retrieves the collection of Genre resources.

```json
{
  "@context": "/api/contexts/Genre",
  "@id": "/api/genres",
  "@type": "Collection",
  "totalItems": 5,
  "member": [
    {
      "@id": "/api/genres/13",
      "@type": "Genre",
      "id": 13,
      "nom": "illum"
    },
    {
      "@id": "/api/genres/14",
      "@type": "Genre",
      "id": 14,
      "nom": "eius"
    },
    {
      "@id": "/api/genres/15",
      "@type": "Genre",
      "id": 15,
      "nom": "cumque"
    },
    {
      "@id": "/api/genres/18",
      "@type": "Genre",
      "id": 18,
      "nom": "Action"
    },
    {
      "@id": "/api/genres/19",
      "@type": "Genre",
      "id": 19,
      "nom": "Fantastique"
    }
  ]
}
```

### POST /api/genres : Creates a Genre resource.

```json
{
  "nom": "string"
}
```

### GET /api/genres/{id} : Retrieves a Genre resource.

```json
{
  "@context": "string",
  "@id": "string",
  "@type": "string",
  "id": 0,
  "nom": "string"
}
```

### DELETE /api/genres/{id} : Removes the Genre resource.

### PATCH /api/genres/{id} : Updates the Genre resource.

```json
{
  "nom": "string"
}
```


## Movie : Opérations sur les films

### GET /api/movies : Retrieves the collection of Movie resources.

```json
{
  "@context": "/api/contexts/Movie",
  "@id": "/api/movies",
  "@type": "Collection",
  "totalItems": 27,
  "member": [
    {
      "@id": "/api/movies/77",
      "@type": "Movie",
      "id": 77,
      "titre": "id fugit",
      "duree": 101,
      "description": "Et pariatur odit ex quasi officiis qui voluptas. Est voluptatum placeat et officiis error sed est id.",
      "dateSortie": "1977-12-01T19:08:11+00:00",
      "type": {
        "@id": "/api/types/9",
        "@type": "Type",
        "id": 9,
        "nom": "Film"
      },
      "genres": [
        {
          "@id": "/api/genres/13",
          "@type": "Genre",
          "id": 13,
          "nom": "illum"
        },
        {
          "@id": "/api/genres/15",
          "@type": "Genre",
          "id": 15,
          "nom": "cumque"
        }
      ]
    },
    {
      "@id": "/api/movies/78",
      "@type": "Movie",
      "id": 78,
      "titre": "non vero",
      "duree": 124,
      "description": "Veritatis modi et quis illo repellendus facilis. Non tempora harum quam sapiente vel itaque laboriosam. Veritatis sapiente voluptatem delectus. Quisquam sunt harum ea ut architecto recusandae fuga architecto.",
      "dateSortie": "1994-08-25T08:22:34+00:00",
      "type": {
        "@id": "/api/types/10",
        "@type": "Type",
        "id": 10,
        "nom": "Série"
      },
      "genres": [
        {
          "@id": "/api/genres/14",
          "@type": "Genre",
          "id": 14,
          "nom": "eius"
        },
        {
          "@id": "/api/genres/15",
          "@type": "Genre",
          "id": 15,
          "nom": "cumque"
        }
      ]
    }
  ]
}
```

### POST /api/movies : Creates a Movie resource.

```json
{
  "titre": "string",
  "duree": 0,
  "description": "string",
  "dateSortie": "2025-11-28T11:11:30.230Z",
  "image": "string",
  "urlBandeAnnonce": "string",
  "type": "https://example.com/",
  "genres": [
    "https://example.com/"
  ]
}
```

### GET /api/movies/{id} : Retrieves a Movie resource.

```json
{
  "@context": "string",
  "@id": "string",
  "@type": "string",
  "id": 0,
  "titre": "string",
  "duree": 0,
  "description": "string",
  "dateSortie": "2025-11-28T11:11:49.242Z",
  "image": "string",
  "urlBandeAnnonce": "string",
  "type": {
    "@context": "string",
    "@id": "string",
    "@type": "string",
    "id": 0,
    "nom": "string"
  },
  "genres": [
    {
      "@context": "string",
      "@id": "string",
      "@type": "string",
      "id": 0,
      "nom": "string"
    }
  ]
}
```

### DELETE /api/movies/{id} : Removes the Movie resource.

### PATCH /api/movies/{id} : Updates the Movie resource.

```json
{
  "titre": "string",
  "duree": 0,
  "description": "string",
  "dateSortie": "2025-11-28T11:12:05.766Z",
  "image": "string",
  "urlBandeAnnonce": "string",
  "type": "https://example.com/",
  "genres": [
    "https://example.com/"
  ]
}
```


## Type : Opérations sur les types

### GET /api/types : Retrieves the collection of Type resources.

```json
{
  "@context": "/api/contexts/Type",
  "@id": "/api/types",
  "@type": "Collection",
  "totalItems": 2,
  "member": [
    {
      "@id": "/api/types/9",
      "@type": "Type",
      "id": 9,
      "nom": "Film"
    },
    {
      "@id": "/api/types/10",
      "@type": "Type",
      "id": 10,
      "nom": "Série"
    }
  ]
}
```

### GET /api/types/{id} : Retrieves a Type resource.

```json
{
  "@context": "string",
  "@id": "string",
  "@type": "string",
  "id": 0,
  "nom": "string"
}
```

## User : Resource 'User' operations.

### PATCH /api/changepassword : Change le mot de passe de l'utilisateur connecté

```json
{
  "oldPassword": "string"
  "password": "string"
}
```

### GET /api/me : Récupère les information de l'utilisateur connecté

```json
{
  "@context": "string",
  "@id": "string",
  "@type": "string",
  "id": 0,
  "email": "string",
  "roles": [
    "string"
  ],
  "name": "string",
  "favorites": [
    "https://example.com/"
  ]
}
```

### PATCH /api/me : Modifie les informations de l'utilisateur connecté.

```json
{
  "email": "string",
  "name": "string"
}
```

### POST /api/register : Crée un compte.

```json
{
  "email": "string",
  "password": "stringst",
  "name": "string"
}
```

### GET /api/users : Retrieves the collection of User resources.

```json
{
  "@context": "/api/contexts/User",
  "@id": "/api/users",
  "@type": "Collection",
  "totalItems": 2,
  "member": [
    {
      "@id": "/api/me",
      "@type": "User",
      "id": 2,
      "email": "test@mail.com",
      "roles": [
        "ROLE_ADMIN",
        "ROLE_USER"
      ],
      "name": "testUser"
    },
    {
      "@id": "/api/me",
      "@type": "User",
      "id": 8,
      "email": "jean@mail.com",
      "roles": [
        "ROLE_USER"
      ],
      "name": "jean"
    }
  ]
}
```

### DELETE /api/users/{id} : Removes the User resource.

### PATCH /api/users/{id} : Modifie les rôles d'un utilisateur

```json
{
  "roles": [
    "string"
  ]
}
```



## Login Check

### POST /api/auth : Connecte l'utilisateur en créant un token

```json
{
  "email": "string",
  "password": "string"
}
```

# Rôles et permissions

## Non authentifié

Il peut créer un compte et se connecter.

## Utilisateur (ROLE_USER)

Il peut accéder au catalogue et à la modification de son compte.

## Administrateur (ROLE_ADMIN)

Il peut faire ce que peut faire un utilisateur ainsi que gérer les films, les genres et les autres utilisateurs.

# Guide d'utilisation

## Création d'un compte

Si l'utilisateur n'est pas connecté, La page d’accueil de Netflux affiche le bouton "Créer un compte", il suffit d'appuyer dessus, remplir le formulaire et valider.


## Connexion

Si l'utilisateur n'est pas connecté, La page d’accueil de Netflux affiche le bouton "Connexion", il suffit d'appuyer dessus, remplir le formulaire et valider.


## Paramètres du compte

Il y a un bouton "Paramètres de votre compte" qui redirige vers un formulaires pour modifier le nom de l'utilisateur connecté ou son adresse mail ainsi qu'un bouton "Changer de mot de passe" qui affiche un formulaire de changement de mot de passe.


## Parcourir le catalogue

Si l'utilisateur est connecté, il peut appuyer sur le bouton "Découvrir le catalogue" pour parcourir le catalogue de Netflux. Il peut également filtrer le contenu avec les différents filtres et la barre de recherche en haut de la page. L'utilisateur peut mettre ou retirer un film ou une série de ses favoris en cliquant sur le bouton " ♥ ", Le bouton est rouge si le film ou la série est déjà en favoris.

## Administration

### Gérez les films

L'administrateur peut gérer les fiches de films ou séries à l'aide des boutons "Modifier la fiche" et "Supprimer la fiche" présents en dessous des fiches. Il peut ajouter un film avec le bouton "Ajouter un film" de la page d'accueil en remplissant un formulaire.

### Gérer les genres

L'administrateur peut appuyer sur le bouton "Gérer les genres" de la page d'accueil pour accéder au dashboard. Il voit la liste des genres ainsi que des boutons "renommer" et "Supprimer", il y a également un bouton "Créer un nouveau genre" pour ajouter un genre avec un formulaire.

### Gérer les utilisateurs

L'administrateur peut appuyer sur le bouton "Gérer les utilisateurs" de la page d'accueil pour accéder au dashboard. Il voit la liste des utilisateurs et leur adresse mail ainsi que la liste de leurs rôles avec des boutons rouges "-" pour les retirer, il y a un champs "Ajouter un rôle" avec le bouton "+" pour entrer un rôle et l'ajouter à l'utilisateur.


# Dépendances et versions

## Backend

PHP >= 8.2
Symfony 7.3
API Platform 4.2
lexik/jwt-authentication-bundle 3.1
nelmio/cors-bundle  2.6

## Frontend

Vite 7.1
Vue.JS 3.5
Vue Router 4.6
Axios 1.13
Pinia 3.0
Tailwindcss 4.1
tailwindcss/vite 4.1
