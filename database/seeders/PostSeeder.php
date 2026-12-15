<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Seed the blog posts and attach their tags.
     */
    public function run(): void
    {
        $categoryIds = DB::table('categories')->pluck('id', 'name');
        $tagIds = DB::table('tags')->pluck('id', 'name');

        foreach ($this->posts() as $index => $post) {
            $publishedAt = now()->subDays(60 - ($index * 6));

            $postId = DB::table('posts')->insertGetId([
                'title' => $post['title'],
                'content' => $post['content'],
                'picture' => $post['picture'],
                'category_id' => $categoryIds[$post['category']],
                'created_at' => $publishedAt,
                'updated_at' => $publishedAt,
            ]);

            foreach ($post['tags'] as $tagName) {
                DB::table('post_tag')->insert([
                    'post_id' => $postId,
                    'tag_id' => $tagIds[$tagName],
                    'created_at' => $publishedAt,
                    'updated_at' => $publishedAt,
                ]);
            }
        }
    }

    /**
     * @return array<int, array{title: string, content: string, picture: string, category: string, tags: array<int, string>}>
     */
    private function posts(): array
    {
        return [
            [
                'title' => 'Recette Chili Sin Carne',
                'content' => '<p>Le chili sin carne est le plat idéal à préparer la veille d\'une sortie longue : riche en protéines végétales, en glucides complexes et encore meilleur réchauffé.</p>'
                    .'<h3>Ingrédients (4 personnes)</h3><ul><li>2 oignons, 2 gousses d\'ail</li><li>1 poivron rouge</li><li>400 g de haricots rouges cuits</li><li>150 g de lentilles corail</li><li>800 g de tomates concassées</li><li>Cumin, paprika fumé, piment, coriandre fraîche</li></ul>'
                    .'<h3>Étapes</h3><ol><li>Faire revenir l\'oignon, l\'ail et le poivron dans un filet d\'huile d\'olive.</li><li>Ajouter les lentilles, les haricots, les tomates et les épices.</li><li>Laisser mijoter 45 minutes, en ajoutant un peu d\'eau si besoin.</li><li>Servir bien chaud avec du riz et de la coriandre ciselée.</li></ol>',
                'picture' => 'posts/sample/chili-sin-carne.jpg',
                'category' => 'Vegan Style',
                'tags' => ['#vegan-diet', '#recette'],
            ],
            [
                'title' => 'Le tour des Écrins',
                'content' => '<p>Découvrez le <strong>GR® 54 - Tour de l\'Oisans et des Écrins</strong>, au cœur du Parc national des Écrins. La Meije (3983 m), la Barre des Écrins (4102 m) : ces noms font rêver et leur vue, voyager !</p>'
                    .'<p>Ce GR® montagnard est accessible aux initiés. Le « 54 » enchaîne les étapes soutenues, pimentées de passages techniques, de vallées alpines en cols majestueux.</p>'
                    .'<p>Côté ravitaillement, la plupart des refuges proposent désormais une option végétale sur demande : pensez à le préciser à la réservation.</p>',
                'picture' => 'posts/sample/tour-des-ecrins.jpg',
                'category' => 'Wild Life',
                'tags' => ['#trek', '#mountain', '#summer'],
            ],
            [
                'title' => 'Barres énergétiques maison dattes et noix de cajou',
                'content' => '<p>Fini les barres du commerce bourrées de sucres ajoutés. Ces barres crues se préparent en 15 minutes et tiennent une semaine au frigo.</p>'
                    .'<h3>Ingrédients (10 barres)</h3><ul><li>200 g de dattes Medjool dénoyautées</li><li>100 g de noix de cajou</li><li>60 g de flocons d\'avoine</li><li>2 c. à soupe de beurre de cacahuète</li><li>1 pincée de sel</li></ul>'
                    .'<h3>Étapes</h3><ol><li>Mixer les noix de cajou et les flocons grossièrement.</li><li>Ajouter les dattes, le beurre de cacahuète et le sel, puis mixer jusqu\'à obtenir une pâte collante.</li><li>Étaler dans un moule tapissé de papier cuisson et réserver 2 heures au frais.</li><li>Découper en barres et emballer dans un bee wrap vegan à la cire de soja.</li></ol>',
                'picture' => 'posts/sample/barres-energetiques.jpg',
                'category' => 'Vegan Style',
                'tags' => ['#vegan-diet', '#recette', '#zero-dechet'],
            ],
            [
                'title' => 'Préparer son premier trail de 20 km',
                'content' => '<p>Passer de la course sur route au trail demande surtout de l\'humilité : le dénivelé change tout. Voici un plan simple sur 10 semaines.</p>'
                    .'<ul><li><strong>Semaines 1 à 4</strong> : 3 sorties par semaine, dont une en côte, sans regarder l\'allure.</li><li><strong>Semaines 5 à 8</strong> : allonger la sortie longue jusqu\'à 2 heures et apprendre à marcher dans les montées.</li><li><strong>Semaines 9 et 10</strong> : réduire le volume et tester ton ravitaillement de course.</li></ul>'
                    .'<p>Côté alimentation, une assiette végétale bien construite (légumineuses, céréales complètes, oléagineux) couvre largement les besoins d\'un traileur amateur. Pense simplement à la vitamine B12.</p>',
                'picture' => 'posts/sample/premier-trail.jpg',
                'category' => 'Trail Running',
                'tags' => ['#debutant', '#vegan-diet'],
            ],
            [
                'title' => 'Ultra-Trail des Ardennes : 70 km entre Semois et forêts',
                'content' => '<p>Bouillon, ses méandres de la Semois et ses montées sèches : l\'ultra des Ardennes est plus exigeant qu\'il n\'y paraît, avec près de 2800 m de dénivelé positif.</p>'
                    .'<p>Les ravitaillements proposent fruits secs, soupe et pain, mais peu d\'options salées 100 % végétales. Prévois tes propres compotes et purées de patate douce en gourde souple.</p>'
                    .'<p>Le plus beau passage ? Le lever du jour sur le Tombeau du Géant, après 30 km de nuit à la frontale.</p>',
                'picture' => 'posts/sample/ultra-ardennes.jpg',
                'category' => 'Trail Running',
                'tags' => ['#ultra-trail', '#ardennes'],
            ],
            [
                'title' => 'Bivouac en Fagne : les bons gestes',
                'content' => '<p>En Belgique, le bivouac n\'est autorisé que dans des <strong>zones de bivouac</strong> balisées. Les Hautes Fagnes en comptent plusieurs en lisière de la réserve naturelle.</p>'
                    .'<ul><li>Arriver tard, partir tôt, ne rien laisser derrière soi.</li><li>Pas de feu : un réchaud à alcool suffit pour un repas lyophilisé végétal.</li><li>Rester sur les caillebotis : les tourbières mettent des siècles à se reformer.</li></ul>'
                    .'<p>Au réveil, avec un peu de chance, tu entendras le tétras lyre, emblème fragile du plateau.</p>',
                'picture' => 'posts/sample/bivouac-fagnes.jpg',
                'category' => 'Bivouac',
                'tags' => ['#bivouac', '#ardennes', '#zero-dechet'],
            ],
            [
                'title' => 'Observer le cerf pendant le brame',
                'content' => '<p>De mi-septembre à mi-octobre, les forêts ardennaises résonnent du brame du cerf. Un spectacle saisissant, à condition de respecter quelques règles.</p>'
                    .'<ul><li>Se poster au crépuscule, vent de face, à bonne distance des lisières.</li><li>Pas de lampe, pas d\'appel, pas de drone.</li><li>Privilégier les sorties encadrées par un guide nature.</li></ul>'
                    .'<p>Prévois une thermos de chocolat chaud au lait d\'avoine : l\'attente est souvent longue et fraîche.</p>',
                'picture' => 'posts/sample/brame-du-cerf.jpg',
                'category' => 'Wild Life',
                'tags' => ['#faune', '#ardennes'],
            ],
            [
                'title' => 'Courir l\'hiver sans se blesser',
                'content' => '<p>Le froid n\'est pas l\'ennemi du traileur, le manque de préparation l\'est. Trois couches, des chaussures crantées et un échauffement plus long que d\'habitude suffisent.</p>'
                    .'<p>Sur neige, raccourcis ta foulée et accepte de ralentir. Pour la récupération, un dahl de lentilles corail au lait de coco réchauffe et recharge les réserves de glycogène.</p>',
                'picture' => 'posts/sample/trail-hiver.jpg',
                'category' => 'Trail Running',
                'tags' => ['#winter', '#debutant'],
            ],
            [
                'title' => 'Repas de bivouac 100 % végétal en 10 minutes',
                'content' => '<p>Pas besoin de sachets lyophilisés hors de prix : un couscous préparé à la maison voyage très bien.</p>'
                    .'<ol><li>Dans un sachet congélation : 80 g de semoule, 2 c. à soupe de protéines de soja texturées, 1 c. à soupe de bouillon de légumes en poudre, des raisins secs et des amandes effilées.</li><li>Au bivouac, verser 200 ml d\'eau bouillante directement dans le sachet.</li><li>Fermer, attendre 8 minutes, ajouter un filet d\'huile d\'olive.</li></ol>'
                    .'<p>Près de 600 kcal et 30 g de protéines pour moins de 150 g dans le sac.</p>',
                'picture' => 'posts/sample/repas-bivouac.jpg',
                'category' => 'Bivouac',
                'tags' => ['#bivouac', '#recette', '#vegan-diet'],
            ],
            [
                'title' => 'Le retour du loup en Wallonie',
                'content' => '<p>Depuis 2018, plusieurs loups ont été observés dans les Hautes Fagnes et l\'Eifel. Une meute s\'est même installée durablement dans le camp militaire d\'Elsenborn.</p>'
                    .'<p>Le loup évite l\'humain. Si tu en croises un sur un sentier, reste calme, ne le nourris pas et signale l\'observation au réseau Loup de Wallonie.</p>',
                'picture' => 'posts/sample/loup-wallonie.jpg',
                'category' => 'Wild Life',
                'tags' => ['#faune', '#ardennes', '#mountain'],
            ],
        ];
    }
}
