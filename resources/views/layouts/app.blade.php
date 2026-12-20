<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Y a un truc qui blog — @yield('title')</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    forest: '#2C3B2D',
                    moss: '#8FAF6A',
                    stone: '#6B7B5E',
                    earth: '#A8845C',
                    linen: '#F0EBE1',
                    bark: '#4A3728',
                    fog: '#D6CEBF',
                },
                fontFamily: {
                    display: ['"Playfair Display"', 'Georgia', 'serif'],
                    body: ['Inter', 'system-ui', 'sans-serif'],
                },
            }
        }
    }
</script>
<style>
    body {
        font-family: 'Inter', system-ui, sans-serif;
        background: #F0EBE1;
    }

    .font-display {
        font-family: 'Playfair Display', Georgia, serif;
    }

    .card-lift {
        transition: transform 0.25s ease;
    }

    .card-lift:hover {
        transform: translateY(-5px);
    }

    .tag {
        font-family: 'Inter', sans-serif;
        letter-spacing: 0.12em;
    }
</style>
</head>

<body class="text-forest min-h-screen">

    <!-- NAV -->
<header class="bg-forest text-linen">
    <div class="max-w-5xl mx-auto px-5 flex items-center justify-between h-16">
        <a href="index.html"
            class="font-display text-xl font-bold italic text-linen hover:text-moss transition-colors duration-200">
            Y a un truc qui blog
        </a>
        <nav>
    <ul class="flex items-center gap-2">
        <li>
            <a href="blog.html"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Blog
            </a>
        </li>
        <li>
            <a href="products.html"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Produits
            </a>
        </li>
        <li>
            <a href="qui.html"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Qui je suis
            </a>
        </li>
        <li>
            <a href="contacts.html"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Contacts
            </a>
        </li>
    </ul>
</nav>
    </div>
</header>

    <!-- HERO  -->
        <section class="bg-forest relative overflow-hidden">
        <!-- Silhouette montagne SVG -->
        <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 1200 180" preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg">
            <polygon
                points="0,180 0,120 100,80 200,100 320,40 440,90 520,20 600,60 700,10 820,55 920,30 1020,70 1100,45 1200,80 1200,180"
                fill="#3D5040" opacity="0.6" />
            <polygon
                points="0,180 0,140 150,100 280,120 380,70 480,110 580,50 680,85 780,40 900,75 1020,55 1120,90 1200,65 1200,180"
                fill="#2C3B2D" />
        </svg>
        <div class="relative z-10 max-w-5xl mx-auto px-5 pt-16 pb-28">
            <div class="flex flex-wrap gap-2 mb-5">
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#wild-life</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#vegan-style</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#mountains</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#trek</span>
            </div>
            <h1 class="font-display text-5xl md:text-7xl font-black italic text-linen leading-none mb-4">
                Y a un truc<br>qui <span class="text-moss">blog.</span>
            </h1>
            <p class="text-fog/70 max-w-md text-base leading-relaxed">
                Sentiers, bivouacs, cuisine sauvage et rencontres animales. Des récits du dehors, pour ceux qui préfèrent
                les boots aux baskets.
            </p>
        </div>
    </section>


    <!-- MAIN : page composite -->
    <main class="pb-20">

        <!-- DERNIERS POSTS (les 3 plus récents) -->
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Derniers posts</span>
        <div class="flex-1 h-px bg-forest/15"></div>
        <a href="blog.html" class="tag text-xs font-semibold uppercase text-forest hover:text-moss transition-colors duration-200">Tout le blog &rarr;</a>
    </div>
    <section class="max-w-5xl mx-auto px-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Vegan Style</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Recette Chili Sin Carne
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Le plat idéal à préparer la veille d'une sortie longue : riche en protéines végétales et encore meilleur réchauffé...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Wild Life</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Le tour des Écrins
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Découvrez le GR® 54, Tour de l'Oisans et des Écrins, au cœur du Parc national des Écrins...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Trail Running</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Préparer son premier trail de 20 km
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Passer de la course sur route au trail demande surtout de l'humilité : le dénivelé change tout...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

        </div>
    </section>

        <!-- DERNIERS PRODUITS (les 3 plus récents) -->
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Derniers produits</span>
        <div class="flex-1 h-px bg-forest/15"></div>
        <a href="products.html" class="tag text-xs font-semibold uppercase text-forest hover:text-moss transition-colors duration-200">Toute la boutique &rarr;</a>
    </div>
    <section class="max-w-5xl mx-auto px-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Produit 1 -->
            <article class="bg-linen border border-fog rounded-xl overflow-hidden card-lift group flex flex-col">
                <div class="h-40 bg-stone/40 relative overflow-hidden flex-shrink-0">
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 300 160"
                        xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                        <rect width="300" height="160" fill="#3D5040" />
                        <circle cx="60" cy="40" r="60" fill="#2C3B2D" opacity="0.7" />
                        <circle cx="220" cy="100" r="80" fill="#4A6040" opacity="0.6" />
                    </svg>
                    <span
                        class="absolute top-3 left-3 tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss text-forest rounded-sm">Trek</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h2
                        class="font-display text-lg font-bold italic leading-snug mb-2 group-hover:text-moss transition-colors duration-200">
                        Sac à dos 40L Trailwood
                    </h2>
                    <p class="text-stone text-sm leading-relaxed mb-4 line-clamp-3">
                        Conçu en toile recyclée résistante à l'eau, ce sac 40 litres allie légèreté et robustesse pour
                        les treks de plusieurs jours en autonomie.
                    </p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-display text-xl font-bold text-earth">89,00&nbsp;€</span>
                        <a href="product.html"
                            class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                            Voir
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Produit 2 -->
            <article class="bg-linen border border-fog rounded-xl overflow-hidden card-lift group flex flex-col">
                <div class="h-40 bg-stone/40 relative overflow-hidden flex-shrink-0">
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 300 160"
                        xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                        <rect width="300" height="160" fill="#4A3728" />
                        <circle cx="240" cy="50" r="70" fill="#A8845C" opacity="0.5" />
                        <circle cx="80" cy="120" r="60" fill="#2C3B2D" opacity="0.6" />
                    </svg>
                    <span
                        class="absolute top-3 left-3 tag text-xs font-semibold uppercase px-2.5 py-1 bg-earth text-linen rounded-sm">Vegan
                        style</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h2
                        class="font-display text-lg font-bold italic leading-snug mb-2 group-hover:text-moss transition-colors duration-200">
                        Gourde isotherme 750ml
                    </h2>
                    <p class="text-stone text-sm leading-relaxed mb-4 line-clamp-3">
                        Acier inoxydable sans plastique, garde le froid 24h et le chaud 12h. Le compagnon idéal pour
                        les longues marches en altitude.
                    </p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-display text-xl font-bold text-earth">24,90&nbsp;€</span>
                        <a href="product.html"
                            class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                            Voir
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Produit 3 -->
            <article class="bg-moss/10 border border-moss/30 rounded-xl overflow-hidden card-lift group flex flex-col">
                <div class="h-40 bg-stone/40 relative overflow-hidden flex-shrink-0">
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 300 160"
                        xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                        <rect width="300" height="160" fill="#2C3B2D" />
                        <polygon points="100,160 150,60 200,160" fill="#3D5040" opacity="0.7" />
                        <polygon points="180,160 230,80 280,160" fill="#1E2A1F" opacity="0.6" />
                    </svg>
                    <span
                        class="absolute top-3 left-3 tag text-xs font-semibold uppercase px-2.5 py-1 bg-moss text-forest rounded-sm">Mountains</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h2
                        class="font-display text-lg font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                        Bâtons de marche carbone
                    </h2>
                    <p class="text-stone text-sm leading-relaxed mb-4 line-clamp-3">
                        Pliables, ultra-légers et réglables en seconde, ces bâtons en fibre de carbone accompagnent
                        chaque dénivelé sans peser sur le sac.
                    </p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-display text-xl font-bold text-earth">59,00&nbsp;€</span>
                        <a href="product.html"
                            class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                            Voir
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

        </div>
    </section>

    </main>

    <!-- FOOTER -->
<footer class="bg-forest text-fog/40 py-7 border-t border-moss/20">
    <div class="max-w-5xl mx-auto px-5 flex flex-col md:flex-row items-center justify-between gap-3 text-xs">
        <span class="font-display italic text-fog/60 text-sm">Y a un truc qui blog</span>
        <div class="flex gap-4 items-center">
            <span class="tag text-xs uppercase text-stone">#wild-life · #vegan · #trek</span>
            <span>&copy; EAFC 2023</span>
        </div>
    </div>
</footer>

</body>

</html>
