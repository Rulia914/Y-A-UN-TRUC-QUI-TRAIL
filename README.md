# Y a un truc qui trail

Blog nature autour du **trail, de la randonnée, du bivouac, de la cuisine vegan et de la vie sauvage**, réalisé avec **Laravel 13**.

Le point de départ est un template HTML statique (Tailwind CSS via CDN) fourni dans [documents/template/](documents/template/). L'objectif est de le transformer, étape par étape, en application Laravel dynamique : les contenus ne sont plus écrits en dur dans le HTML, ils viennent de la base de données.

---

## 1. Description du projet

### 1.1 Le template fourni

| Fichier | Page | Contenu |
|---|---|---|
<<<<<<< HEAD
| `index.html` | Accueil | Hero avec silhouette de montagnes, puis une page composite : les **3 derniers posts** et les **3 derniers produits**, chacun avec un lien vers la liste complète |
| `blog.html` | Blog | Hero, grille de **tous les posts** (catégorie, titre, extrait, lien « Lire ») |
=======
| `index.html` | Accueil / Blog | Hero avec silhouette de montagnes, grille des derniers posts (catégorie, titre, extrait, lien « Lire ») |
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
| `post.html` | Détail d'un post | Image hero, fil d'Ariane, tags, titre, contenu, sidebar « Autres récits », bouton « Retour au blog » |
| `products.html` | Liste des produits | Hero, grille de produits (image, catégorie, nom, prix, lien vers le détail) |
| `product.html` | Détail d'un produit | Image hero, catégorie, nom, prix, description, caractéristiques, sidebar « Autres produits » |
| `qui.html` | Qui je suis | Page de présentation statique |
| `contacts.html` | Contacts | Page de contacts statique |

Toutes les pages partagent :

- le même `<head>` (Tailwind CDN, polices Playfair Display et Inter, palette `forest`, `moss`, `stone`, `earth`, `linen`, `bark`, `fog`) ;
<<<<<<< HEAD
- la même navigation : le **logo** mène à l'accueil, puis **Blog**, **Produits**, **Qui je suis**, **Contacts** ;
=======
- la même navigation : **Blog**, **Produits**, **Qui je suis**, **Contacts** ;
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
- le même pied de page.

### 1.2 Cahier des charges

**Contenus dynamiques**

- **Posts** : titre, contenu HTML, image, une catégorie, plusieurs tags.
- **Produits** : nom, prix, description, image, une catégorie.
- **Catégories** : partagées entre posts et produits (Vegan Style, Wild Life, Trail Running, Bivouac).
- **Tags** : liés aux posts (`#trek`, `#vegan-diet`, `#bivouac`…).

**Pages attendues**

<<<<<<< HEAD
| Page | URL | Nom de route | Traitée par | Données |
|---|---|---|---|---|
| Accueil | `/` | `pages.home` | `PagesController@home` | Les 3 derniers posts et les 3 derniers produits |
| Blog | `/posts` | `posts.index` | `PostsController@index` | Tous les posts, du plus récent au plus ancien |
| Détail d'un post | `/posts/{id}/{slug}` | `posts.show` | `PostsController@show` | Un post, sa catégorie, ses tags, quelques autres posts dans la sidebar |
| Liste des produits | `/products` | `products.index` | `ProductsController@index` | Tous les produits avec leur catégorie |
| Détail d'un produit | `/products/{id}/{slug}` | `products.show` | `ProductsController@show` | Un produit, sa catégorie, quelques autres produits dans la sidebar |
| Qui je suis | `/about` | `pages.about` | `PagesController@about` | Statique |
| Contacts | `/contacts` | `pages.contacts` | `PagesController@contacts` | Statique |

Le logo mène à `pages.home` ; le lien « Blog » mène à `posts.index`.
=======
| Page | URL | Données |
|---|---|---|
| Accueil | `/` | Liste des posts, du plus récent au plus ancien |
| Détail d'un post | `/posts/{id}/{slug}` | Un post, sa catégorie, ses tags, quelques autres posts dans la sidebar |
| Liste des produits | `/products` | Tous les produits avec leur catégorie |
| Détail d'un produit | `/products/{id}/{slug}` | Un produit, sa catégorie, quelques autres produits dans la sidebar |
| Qui je suis | `/qui-je-suis` | Statique |
| Contacts | `/contacts` | Statique |
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c

**Contraintes techniques**

- Un **layout Blade commun**, découpé en **partials** (head, navigation, footer).
- Des **routes nommées**, appelées avec `route()` : aucun lien vers un fichier `.html`.
<<<<<<< HEAD
- **Toutes les routes passent par un contrôleur**, aucune closure dans `routes/web.php` : `PagesController` (home, about, contacts), `PostsController` (index, show), `ProductsController` (index, show).
- Des **modèles Eloquent** qui déclarent leurs relations.
- Aucune donnée écrite en dur dans les vues : tout vient de la base.
- Les slugs des URLs de détail sont **calculés à la volée** à partir du titre ou du nom, sans colonne en base.
=======
- Des **modèles Eloquent** qui déclarent leurs relations.
- Aucune donnée écrite en dur dans les vues : tout vient de la base.
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
- Le lien actif de la navigation est mis en évidence selon la route courante.
- Le titre de l'onglet change selon la page affichée.

### 1.3 Base de données

```
categories 1──< posts      (posts.category_id)
categories 1──< products   (products.category_id)
posts      >──< tags       (table pivot post_tag)
```

Schéma : [documents/database/BLOG_EXAM.png](documents/database/BLOG_EXAM.png). Dump SQL de référence : [documents/database/structure_new.sql](documents/database/structure_new.sql).

---

## 2. GPS de réalisation

Chaque étape correspond à **un commit**. Le message de commit proposé est indiqué à la fin de chaque étape. Ne passe à l'étape suivante que quand la précédente fonctionne dans le navigateur.

### Étape 1 — Installer Laravel et créer le dépôt Git

```bash
laravel new y-a-un-truc-qui-trail      # ou : composer create-project laravel/laravel y-a-un-truc-qui-trail
cd y-a-un-truc-qui-trail
php artisan serve                      # vérifier la page d'accueil Laravel sur http://127.0.0.1:8000
```

Créer le dépôt local, puis le dépôt distant sur GitHub :

```bash
git init
git add .
git commit -m "Initial Commit"
gh repo create Y-A-UN-TRUC-QUI-TRAIL-26 --private --source=. --remote=origin --push
```

Vérifier avec `git remote -v` que `origin` pointe vers le bon dépôt.

> Commit : `Initial Commit`

### Étape 2 — Migrations, base de données et seeders

1. Configurer la base dans `.env`. SQLite fonctionne sans rien installer (`DB_CONNECTION=sqlite`). Pour MySQL, renseigner `DB_DATABASE=y-a-un-truc-qui-trail-26` et les identifiants.
2. Créer les migrations **dans l'ordre des dépendances** : une table référencée par une clé étrangère doit exister avant celle qui la référence.

   ```bash
   php artisan make:migration create_categories_table
   php artisan make:migration create_tags_table
   php artisan make:migration create_posts_table
   php artisan make:migration create_products_table
   php artisan make:migration create_post_tag_table
   ```

3. Créer les seeders et les appeler depuis `DatabaseSeeder` :

   ```bash
   php artisan make:seeder CategorySeeder   # puis TagSeeder, PostSeeder, ProductSeeder
   ```

4. Construire la base et la remplir :

   ```bash
   php artisan migrate:fresh --seed
   ```

À vérifier : les 5 tables existent et contiennent des données (4 catégories, 12 tags, 10 posts, 12 produits).

> Commit : `Migrations et seeders : categories, tags, posts, products, post_tag`

### Étape 3 — Intégrer le template : layout et yields

1. Créer le layout `resources/views/layouts/app.blade.php` à partir de `index.html`.
2. Remplacer les parties qui changent d'une page à l'autre par des `@yield` :

   ```blade
   <title>Y a un truc qui blog — @yield('title')</title>
   ...
   @yield('hero')
   @yield('content')
   ```

<<<<<<< HEAD
3. Créer la vue d'accueil `resources/views/pages/home.blade.php`, qui étend le layout et remplit les sections :
=======
3. Créer `resources/views/home.blade.php`, qui étend le layout et remplit les sections :
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c

   ```blade
   @extends('layouts.app')

<<<<<<< HEAD
   @section('title', 'Accueil')
=======
   @section('title', 'Derniers posts')
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c

   @section('hero')
       {{-- hero de index.html --}}
   @endsection

   @section('content')
<<<<<<< HEAD
       {{-- blocs « Derniers posts » et « Derniers produits » de index.html, encore statiques --}}
=======
       {{-- grille des posts de index.html, encore statique --}}
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
   @endsection
   ```

4. Supprimer `welcome.blade.php`, qui ne sert plus.

> Commit : `Intégration du template : layout principal et yields`

### Étape 4 — Découper le layout en partials

Extraire les blocs communs dans `resources/views/partials/` :

| Partial | Contenu |
|---|---|
| `partials/head.blade.php` | `<meta>`, Tailwind CDN, configuration des couleurs, polices, `<style>` |
<<<<<<< HEAD
| `partials/nav.blade.php` | `<header>`, logo et menu |
=======
| `partials/nav.blade.php` | `<header>` et menu |
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
| `partials/footer.blade.php` | `<footer>` |

Le layout ne contient plus que la structure :

```blade
<head>
    @include('partials.head')
</head>
<body class="text-forest min-h-screen">
    @include('partials.nav')
    @yield('hero')
    @yield('content')
    @include('partials.footer')
</body>
```

> Commit : `Découpe du layout en partials : head, nav, footer`

<<<<<<< HEAD
### Étape 5 — Route par défaut et PagesController

1. Créer le contrôleur :

   ```bash
   php artisan make:controller PagesController
   ```

2. Ajouter la méthode `home`, qui renvoie pour l'instant la vue statique :

   ```php
   public function home(): View
   {
       return view('pages.home');
   }
   ```

3. Dans `routes/web.php`, faire pointer `/` vers cette méthode et **nommer la route** :

   ```php
   use App\Http\Controllers\PagesController;

   Route::get('/', [PagesController::class, 'home'])->name('pages.home');
   ```

4. Dans `partials/nav.blade.php`, le **logo** pointe vers `{{ route('pages.home') }}`. Le lien « Blog » sera branché à l'étape 7.

> Commit : `PagesController et route par défaut pages.home`
=======
### Étape 5 — Route par défaut

Dans `routes/web.php`, faire pointer `/` vers la vue d'accueil et **nommer la route** :

```php
Route::get('/', function () {
    return view('home');
})->name('home');
```

Dans `partials/nav.blade.php`, remplacer `href="index.html"` (logo et lien « Blog ») par `href="{{ route('home') }}"`.

> Commit : `Route par défaut vers la page d'accueil`
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c

### Étape 6 — Modèles et relations

```bash
php artisan make:model Category
php artisan make:model Tag
php artisan make:model Post
```

- `Category` : `hasMany(Post::class)` et `hasMany(Product::class)`.
- `Post` : `belongsTo(Category::class)` et `belongsToMany(Tag::class)`.
- `Tag` : `belongsToMany(Post::class)`.

Tester dans Tinker :

```bash
php artisan tinker --execute 'echo App\Models\Post::first()->category->name;'
```

> Commit : `Modèles Category, Tag, Post et leurs relations`

<<<<<<< HEAD
### Étape 7 — Blog : PostsController et liste de tous les posts

```bash
php artisan make:controller PostsController
```

Dans `routes/web.php` :

```php
use App\Http\Controllers\PostsController;

Route::get('/posts', [PostsController::class, 'index'])->name('posts.index');
```

Dans `PostsController` :

```php
public function index(): View
{
    $posts = Post::with('category')->latest()->get();

    return view('posts.index', ['posts' => $posts]);
}
```

- Créer `resources/views/posts/index.blade.php` à partir de `blog.html`.
- Garder **une seule** carte du template et la répéter avec `@foreach`. Afficher la catégorie, le titre et un extrait du contenu sans balises HTML :

  ```blade
  {{ Str::limit(strip_tags($post->content), 120) }}
  ```

- Extraire cette carte dans un partial `partials/post-card.blade.php` : elle servira aussi sur l'accueil (étape 10).
- Dans la navigation, le lien « Blog » pointe vers `{{ route('posts.index') }}`.

> Commit : `Blog : liste des posts depuis la base de données`

### Étape 8 — Détail d'un post

Dans `routes/web.php` :

```php
Route::get('/posts/{id}/{slug}', [PostsController::class, 'show'])->name('posts.show');
```

Dans `PostsController` :

```php
public function show(int $id, string $slug): View|RedirectResponse
{
=======
### Étape 7 — Liste des posts sur l'accueil

La route récupère les posts et les passe à la vue :

```php
Route::get('/', function () {
    $posts = Post::with('category')->latest()->get();

    return view('home', ['posts' => $posts]);
})->name('home');
```

Dans `home.blade.php`, garder **une seule** carte du template et la répéter avec `@foreach`. Afficher la catégorie, le titre et un extrait du contenu sans balises HTML :

```blade
{{ Str::limit(strip_tags($post->content), 120) }}
```

> Commit : `Accueil : liste des posts depuis la base de données`

### Étape 8 — Détail d'un post

```php
Route::get('/posts/{id}/{slug}', function (int $id, string $slug) {
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
    $post = Post::with(['category', 'tags'])->findOrFail($id);

    // Mauvais slug (titre modifié, faute de frappe) : redirection permanente vers la bonne URL
    if ($slug !== Str::slug($post->title)) {
        return redirect()->route('posts.show', [$post->id, Str::slug($post->title)], 301);
    }

    $otherPosts = Post::where('id', '!=', $id)->latest()->take(3)->get();

    return view('posts.show', ['post' => $post, 'otherPosts' => $otherPosts]);
<<<<<<< HEAD
}
=======
})->name('posts.show');
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
```

- Créer `resources/views/posts/show.blade.php` à partir de `post.html`.
- Afficher le contenu HTML avec `{!! $post->content !!}` : c'est le seul endroit où on n'échappe pas, parce que le contenu est saisi par l'administrateur.
- Afficher les tags et la catégorie, et remplir la sidebar « Autres récits » avec `$otherPosts`.
<<<<<<< HEAD
- Dans la carte de post, le lien « Lire » devient `{{ route('posts.show', [$post->id, Str::slug($post->title)]) }}`, ce qui donne par exemple `/posts/1/recette-chili-sin-carne`.
- L'`id` sert à retrouver le post, le slug rend l'URL lisible et utile au référencement. Pas besoin de colonne `slug` en base : il est calculé à la volée à partir du titre avec `Str::slug()`. Pense à `use Illuminate\Support\Str;` en haut du contrôleur.
- Le fil d'Ariane « Blog » et le bouton « Retour au blog » pointent vers `route('posts.index')`.

> Commit : `Détail d'un post avec tags, catégorie et autres récits`

### Étape 9 — Produits : modèle, ProductsController, liste et détail

1. `php artisan make:model Product`, avec `belongsTo(Category::class)`.
2. `php artisan make:controller ProductsController`, avec les méthodes `index` et `show` sur le même modèle que `PostsController`.
3. Deux routes nommées vers ce contrôleur : `products.index` (`/products`) et `products.show` (`/products/{id}/{slug}`), avec le slug calculé à la volée depuis `$product->name` et la même redirection si le slug ne correspond pas.
4. Deux vues : `products/index.blade.php` (depuis `products.html`) et `products/show.blade.php` (depuis `product.html`).
5. Extraire la carte produit dans `partials/product-card.blade.php`, réutilisée sur l'accueil.
6. Formater le prix à la belge : `{{ number_format($product->price, 2, ',', ' ') }}&nbsp;€`.
7. Dans la navigation, le lien « Produits » pointe vers `route('products.index')`.

> Commit : `Produits : modèle, ProductsController, vues liste et détail`

### Étape 10 — Accueil composite

La méthode `home` du `PagesController` récupère maintenant les données des deux blocs :

```php
public function home(): View
{
    $latestPosts = Post::with('category')->latest()->take(3)->get();
    $latestProducts = Product::with('category')->latest()->take(3)->get();

    return view('pages.home', [
        'latestPosts' => $latestPosts,
        'latestProducts' => $latestProducts,
    ]);
}
```

Dans `pages/home.blade.php` :

- bloc « Derniers posts » : `@foreach ($latestPosts as $post)` avec `@include('partials.post-card')`, et le lien « Tout le blog » vers `route('posts.index')` ;
- bloc « Derniers produits » : `@foreach ($latestProducts as $product)` avec `@include('partials.product-card')`, et le lien « Toute la boutique » vers `route('products.index')`.

À vérifier : ajouter un post récent en base fait disparaître le plus ancien des trois sur l'accueil, mais pas du blog.

> Commit : `Accueil composite : 3 derniers posts et 3 derniers produits`

### Étape 11 — Pages statiques

Deux nouvelles méthodes dans `PagesController`, qui renvoient une vue sans données :

```php
Route::get('/about', [PagesController::class, 'about'])->name('pages.about');
Route::get('/contacts', [PagesController::class, 'contacts'])->name('pages.contacts');
```

Créer `pages/about.blade.php` et `pages/contacts.blade.php` à partir de `qui.html` et `contacts.html`, puis mettre à jour les derniers liens `.html` de la navigation.

À vérifier : `routes/web.php` ne contient plus aucune `function ()`.
=======
- Sur l'accueil, le lien « Lire » devient `{{ route('posts.show', [$post->id, Str::slug($post->title)]) }}`, ce qui donne par exemple `/posts/1/recette-chili-sin-carne`.
- L'`id` sert à retrouver le post, le slug rend l'URL lisible et utile au référencement. Pas besoin de colonne `slug` en base : il est calculé à partir du titre avec `Str::slug()`. Pense à `use Illuminate\Support\Str;` en haut de `routes/web.php`.

> Commit : `Détail d'un post avec tags, catégorie et autres récits`

### Étape 9 — Produits : modèle, liste et détail

1. `php artisan make:model Product`, avec `belongsTo(Category::class)`.
2. Deux routes nommées, sur le même modèle que les posts : `products.index` (`/products`) et `products.show` (`/products/{id}/{slug}`), avec le slug calculé depuis `$product->name` et la même redirection si le slug ne correspond pas.
3. Deux vues : `products/index.blade.php` (depuis `products.html`) et `products/show.blade.php` (depuis `product.html`).
4. Formater le prix à la belge : `{{ number_format($product->price, 2, ',', ' ') }}&nbsp;€`.
5. Dans la navigation, le lien « Produits » pointe vers `route('products.index')`.

> Commit : `Produits : modèle, routes, vues liste et détail`

### Étape 10 — Pages statiques

Deux routes qui renvoient une vue sans données : `about` (`/qui-je-suis`) et `contacts` (`/contacts`). Créer leurs vues à partir de `qui.html` et `contacts.html`, puis mettre à jour les derniers liens `.html` de la navigation.
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c

À vérifier : `grep -rn "\.html" resources/views` ne renvoie plus rien.

> Commit : `Pages statiques Qui je suis et Contacts`

<<<<<<< HEAD
### Étape 12 — Images
=======
### Étape 11 — Images
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c

Les champs `picture` contiennent un chemin relatif (`posts/sample/chili-sin-carne.jpg`).

```bash
php artisan storage:link
```

Déposer les images dans `storage/app/public/posts/` et `storage/app/public/products/`, puis les afficher avec :

```blade
@if ($post->picture)
    <img src="{{ asset('storage/' . $post->picture) }}" alt="{{ $post->title }}">
@endif
```

> Commit : `Affichage des images des posts et des produits`

<<<<<<< HEAD
### Étape 13 — Finitions

- **Lien actif** dans la navigation, selon la route courante. Sur l'accueil, aucun lien n'est actif ; « Blog » est actif sur la liste **et** le détail des posts :

  ```blade
  class="{{ request()->routeIs('posts.*') ? 'bg-moss text-forest' : 'text-fog hover:text-moss' }}"
=======
### Étape 12 — Finitions

- **Lien actif** dans la navigation, selon la route courante :

  ```blade
  class="{{ request()->routeIs('products.*') ? 'bg-moss text-forest' : 'text-fog hover:text-moss' }}"
>>>>>>> 4124660d8c174a8fd6ba51999a36cc4ad2fd8d3c
  ```

- **Titre de l'onglet** propre à chaque page : `@section('title', $post->title)`.
- **Page 404** : `findOrFail()` renvoie déjà une 404 ; on peut la personnaliser dans `resources/views/errors/404.blade.php` avec le layout du site.

> Commit : `Finitions : lien actif, titres des pages, page 404`

---

## 3. Relancer le projet depuis le dépôt

```bash
git clone https://github.com/pascal-lacroix-pro/Y-A-UN-TRUC-QUI-TRAIL-26.git
cd Y-A-UN-TRUC-QUI-TRAIL-26
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```
