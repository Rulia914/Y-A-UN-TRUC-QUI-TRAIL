<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Seed the shop products, each linked to a category.
     */
    public function run(): void
    {
        $categoryIds = DB::table('categories')->pluck('id', 'name');

        foreach ($this->products() as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'price' => $product['price'],
                'description' => $product['description'],
                'picture' => $product['picture'],
                'category_id' => $categoryIds[$product['category']],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * @return array<int, array{name: string, price: float, description: string, picture: string, category: string}>
     */
    private function products(): array
    {
        return [
            [
                'name' => 'Sac à dos 40L Trailwood',
                'price' => 89.00,
                'description' => 'Sac de randonnée de 40 litres en polyester recyclé, sans aucun composant d\'origine animale. Dos ventilé, ceinture amovible et housse de pluie intégrée.',
                'picture' => 'products/sample/sac-a-dos-trailwood.jpg',
                'category' => 'Wild Life',
            ],
            [
                'name' => 'Gourde isotherme 750ml',
                'price' => 24.90,
                'description' => 'Gourde en inox double paroi : 12 heures au chaud, 24 heures au frais. Bouchon en bambou, idéale pour le thé chaud en bivouac d\'hiver.',
                'picture' => 'products/sample/gourde-isotherme.jpg',
                'category' => 'Vegan Style',
            ],
            [
                'name' => 'Bâtons de marche carbone',
                'price' => 59.00,
                'description' => 'Paire de bâtons pliables en carbone, 280 g la paire. Poignées en liège naturel et dragonnes en textile synthétique.',
                'picture' => 'products/sample/batons-carbone.jpg',
                'category' => 'Wild Life',
            ],
            [
                'name' => 'Chaussures de trail Vegan Grip',
                'price' => 139.00,
                'description' => 'Chaussures de trail certifiées vegan : tige en mesh recyclé, colles sans dérivés animaux, semelle crantée de 5 mm pour terrains boueux.',
                'picture' => 'products/sample/chaussures-vegan-grip.jpg',
                'category' => 'Trail Running',
            ],
            [
                'name' => 'Gilet d\'hydratation 8L',
                'price' => 79.90,
                'description' => 'Gilet léger avec deux flasques souples de 500 ml, poche dorsale pour la veste imperméable et sifflet de sécurité. Conforme au matériel obligatoire de la plupart des trails.',
                'picture' => 'products/sample/gilet-hydratation.jpg',
                'category' => 'Trail Running',
            ],
            [
                'name' => 'Lampe frontale 400 lumens',
                'price' => 49.00,
                'description' => 'Frontale rechargeable USB-C, 400 lumens, autonomie de 8 heures en mode moyen. Mode lumière rouge pour préserver la vision nocturne.',
                'picture' => 'products/sample/frontale-400.jpg',
                'category' => 'Trail Running',
            ],
            [
                'name' => 'Sac de couchage synthétique 0°C',
                'price' => 119.00,
                'description' => 'Alternative au duvet d\'oie : garnissage synthétique qui garde sa chaleur même humide. Température confort 0°C, 1,1 kg, sac de compression fourni.',
                'picture' => 'products/sample/sac-couchage-synthetique.jpg',
                'category' => 'Bivouac',
            ],
            [
                'name' => 'Tente 2 places ultralégère',
                'price' => 249.00,
                'description' => 'Tente autoportante de 1,4 kg, montage en 3 minutes, double toit en nylon siliconé. Deux absides pour ranger les sacs à l\'abri.',
                'picture' => 'products/sample/tente-ultralegere.jpg',
                'category' => 'Bivouac',
            ],
            [
                'name' => 'Réchaud à alcool en titane',
                'price' => 34.50,
                'description' => 'Réchaud silencieux de 30 g, sans pièce mobile. Fait bouillir 500 ml d\'eau en 6 minutes avec 20 ml d\'alcool à brûler.',
                'picture' => 'products/sample/rechaud-titane.jpg',
                'category' => 'Bivouac',
            ],
            [
                'name' => 'Pack de 12 barres dattes-cajou',
                'price' => 21.00,
                'description' => 'Barres énergétiques crues, 100 % végétales et sans sucre ajouté, fabriquées en Belgique. 190 kcal par barre, emballage compostable.',
                'picture' => 'products/sample/barres-dattes-cajou.jpg',
                'category' => 'Vegan Style',
            ],
            [
                'name' => 'Protéine de pois saveur cacao 1 kg',
                'price' => 32.90,
                'description' => 'Protéine de pois jaune d\'origine européenne, 22 g de protéines par portion. Pour la récupération après les sorties longues.',
                'picture' => 'products/sample/proteine-pois-cacao.jpg',
                'category' => 'Vegan Style',
            ],
            [
                'name' => 'Jumelles compactes 8x25',
                'price' => 89.00,
                'description' => 'Jumelles de 310 g, étanches et anti-buée, pour observer cerfs, rapaces et chamois sans les déranger. Étui en coton bio.',
                'picture' => 'products/sample/jumelles-8x25.jpg',
                'category' => 'Wild Life',
            ],
        ];
    }
}
