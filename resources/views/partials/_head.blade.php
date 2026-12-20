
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