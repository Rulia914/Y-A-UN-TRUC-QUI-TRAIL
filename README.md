Y a un truc qui trail
Blog nature autour du trail, de la randonnée, du bivouac, de la cuisine vegan et de la vie sauvage, réalisé avec Laravel 13.
Le point de départ est un template HTML statique (Tailwind CSS via CDN) fourni dans documents/template/. L'objectif est de le transformer, étape par étape, en application Laravel dynamique : les contenus ne sont plus écrits en dur dans le HTML, ils viennent de la base de données.



1. Description du projet
1.1 Le template fourni
FichierPageContenuindex.htmlAccueil / BlogHero avec silhouette de montagnes, grille des derniers posts (catégorie, titre, extrait, lien « Lire »)post.htmlDétail d'un postImage hero, fil d'Ariane, tags, titre, contenu, sidebar « Autres récits », bouton « Retour au blog »products.htmlListe des produitsHero, grille de produits (image, catégorie, nom, prix, lien vers le détail)product.htmlDétail d'un produitImage hero, catégorie, nom, prix, description, caractéristiques, sidebar « Autres produits »qui.htmlQui je suisPage de présentation statiquecontacts.htmlContactsPage de contacts statique
Toutes les pages partagent :
le même `` (Tailwind CDN, polices Playfair Display et Inter, palette forest, moss, stone, earth, linen, bark, fog) ;
la même navigation : Blog, Produits, Qui je suis, Contacts ;
le même pied de page.

1.2 Cahier des charges
Contenus dynamiques
Posts : titre, contenu HTML, image, une catégorie, plusieurs tags.
Produits : nom, prix, description, image, une catégorie.
Catégories : partagées entre posts et produits (Vegan Style, Wild Life, Trail Running, Bivouac).
Tags : liés aux posts (#trek, #vegan-diet, #bivouac…).

Pages attendues
PageURLDonnéesAccueil/Liste des posts, du plus récent au plus ancienDétail d'un post/posts/{id}/{slug}Un post, sa catégorie, ses tags, quelques autres posts dans la sidebarListe des produits/productsTous les produits avec leur catégorieDétail d'un produit/products/{id}/{slug}Un produit, sa catégorie, quelques autres produits dans la sidebarQui je suis/qui-je-suisStatiqueContacts/contactsStatique
Contraintes techniques
Un layout Blade commun, découpé en partials (head, navigation, footer).
Des routes nommées, appelées avec route() : aucun lien vers un fichier .html.
Des modèles Eloquent qui déclarent leurs relations.
Aucune donnée écrite en dur dans les vues : tout vient de la base.
Le lien actif de la navigation est mis en évidence selon la route courante.
Le titre de l'onglet change selon la page affichée.

1.3 Base de données
categories 1──< posts      (posts.category_id)
categories 1──< products   (products.category_id)
posts      >──< tags       (table pivot post_tag)
Schéma : documents/database/BLOG_EXAM.png. Dump SQL de référence : documents/database/structure_new.sql.



2. GPS de réalisation
Chaque étape correspond à un commit. Le message de commit proposé est indiqué à la fin de chaque étape. Ne passe à l'étape suivante que quand la précédente fonctionne dans le navigateur.
Étape 1 — Installer Laravel et créer le dépôt Git
laravel new y-a-un-truc-qui-trail      # ou : composer create-project laravel/laravel y-a-un-truc-qui-trail
cd y-a-un-truc-qui-trail
php artisan serve                      # vérifier la page d'accueil Laravel sur http://127.0.0.1:8000
Créer le dépôt local, puis le dépôt distant sur GitHub :
git init
git add .
git commit -m "Initial Commit"
gh repo create Y-A-UN-TRUC-QUI-TRAIL-26 --private --source=. --remote=origin --push
Vérifier avec git remote -v que origin pointe vers le bon dépôt.
Commit : Initial Commit

Étape 2 — Migrations, base de données et seeders
Configurer la base dans .env. SQLite fonctionne sans rien installer (DB_CONNECTION=sqlite). Pour MySQL, renseigner DB_DATABASE=y-a-un-truc-qui-trail-26 et les identifiants.
Créer les migrations dans l'ordre des dépendances : une table référencée par une clé étrangère doit exister avant celle qui la référence.
php artisan make:migration create_categories_table
php artisan make:migration create_tags_table
php artisan make:migration create_posts_table
php artisan make:migration create_products_table
php artisan make:migration create_post_tag_table
Créer les seeders et les appeler depuis DatabaseSeeder :
php artisan make:seeder CategorySeeder   # puis TagSeeder, PostSeeder, ProductSeeder
Construire la base et la remplir :
php artisan migrate:fresh --seed

À vérifier : les 5 tables existent et contiennent des données (4 catégories, 12 tags, 10 posts, 12 produits).
Commit : Migrations et seeders : categories, tags, posts, products, post_tag

Étape 3 — Intégrer le template : layout et yields
Créer le layout resources/views/layouts/app.blade.php à partir de index.html.
Remplacer les parties qui changent d'une page à l'autre par des @yield :

...
@yield('hero')
@yield('content')
Créer resources/views/home.blade.php, qui étend le layout et remplit les sections :
@extends('layouts.app')

@section('title', 'Derniers posts')

@section('hero')
    {{-- hero de index.html --}}
@endsection

@section('content')
    {{-- grille des posts de index.html, encore statique --}}
@endsection
Supprimer welcome.blade.php, qui ne sert plus.

Commit : Intégration du template : layout principal et yields

Étape 4 — Découper le layout en partials
Extraire les blocs communs dans resources/views/partials/ :
PartialContenupartials/head.blade.php``, Tailwind CDN, configuration des couleurs, polices, `


<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
