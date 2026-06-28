<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PerfumeSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Oriental',  'name_ar' => 'شرقي',  'description' => 'Warm, spicy and resinous compositions.'],
            ['name' => 'Floral',    'name_ar' => 'زهري',  'description' => 'Bouquets of rose, jasmine and tuberose.'],
            ['name' => 'Woody',     'name_ar' => 'خشبي',  'description' => 'Sandalwood, oud and cedar at the heart.'],
            ['name' => 'Fresh',     'name_ar' => 'منعش',  'description' => 'Citrus, aquatic and green freshness.'],
        ];

        $cats = [];
        foreach ($categories as $c) {
            $cats[$c['name']] = Category::firstOrCreate(
                ['slug' => Str::slug($c['name'])],
                $c
            );
        }

        $perfumes = [
            ['Noir Absolu', 'نوار أبسولو', 'Perfume Planet', 'Oriental', 'men',    'Oud & Amber',     90, 320, 280, true,  '#c9a227'],
            ['Rose Éternelle', 'الوردة الخالدة', 'Perfume Planet', 'Floral', 'women', 'Rose & Peony',   75, 240, null, true,  '#e0739a'],
            ['Santal Royale', 'الصندل الملكي', 'Perfume Planet', 'Woody', 'unisex', 'Sandalwood',      100, 295, null, true,  '#b9763d'],
            ['Brise Marine', 'نسيم البحر', 'Perfume Planet', 'Fresh', 'unisex', 'Bergamot & Sea Salt', 100, 180, 150, false, '#3da4b9'],
            ['Ambre Mystique', 'العنبر الغامض', 'Atelier 7', 'Oriental', 'women', 'Amber & Vanilla', 50, 210, null, true,  '#d9a441'],
            ['Cèdre Sauvage', 'الأرز البري', 'Atelier 7', 'Woody', 'men', 'Cedar & Vetiver',         100, 230, 190, false, '#7f8a4a'],
            ['Jardin Blanc', 'الحديقة البيضاء', 'Perfume Planet', 'Floral', 'women', 'Jasmine & Lily', 75, 260, null, false, '#cfd2d6'],
            ['Citrus Vivant', 'الحمضيات النابضة', 'Atelier 7', 'Fresh', 'unisex', 'Lemon & Neroli',   90, 165, null, false, '#e3c14a'],
            ['Velours Noir', 'المخمل الأسود', 'Perfume Planet', 'Oriental', 'unisex', 'Patchouli & Oud', 100, 340, 299, true, '#8a6d3b'],
            ['Pivoine Rosée', 'الفاوانيا الندية', 'Atelier 7', 'Floral', 'women', 'Peony & Musk',     50, 195, null, false, '#e58aa6'],
            ['Bois Profond', 'الغابة العميقة', 'Perfume Planet', 'Woody', 'men', 'Guaiac Wood',         100, 275, null, false, '#6e4f33'],
            ['Aqua Pura', 'الماء النقي', 'Atelier 7', 'Fresh', 'unisex', 'Aquatic & Mint',            125, 140, 119, false, '#4bb3c4'],
        ];

        foreach ($perfumes as $i => $row) {
            [$name, $nameAr, $brand, $cat, $gender, $scent, $size, $price, $sale, $featured, $color] = $row;

            $product = Product::create([
                'category_id'  => $cats[$cat]->id,
                'name'         => $name,
                'name_ar'      => $nameAr,
                'slug'         => Str::slug($name).'-'.Str::lower(Str::random(4)),
                'brand'        => $brand,
                'description'  => "An exquisite {$scent} composition. {$name} unfolds slowly on the skin, leaving a refined, long-lasting trail crafted for those who appreciate rare materials.",
                'description_ar' => "تركيبة فاخرة من {$scent}. يفوح عطر {$name} ببطء على البشرة تاركاً أثراً راقياً يدوم طويلاً.",
                'scent_family' => $scent,
                'gender'       => $gender,
                'size_ml'      => $size,
                'price'        => $price,
                'sale_price'   => $sale,
                'stock'        => [25, 12, 0, 8, 40, 5, 18, 30, 3, 22, 15, 0][$i],
                'is_featured'  => $featured,
                'is_active'    => true,
            ]);

            // generate two placeholder images per product
            for ($n = 1; $n <= 2; $n++) {
                $path = $this->generateBottleImage($name, $brand, $color, $n);
                $product->images()->create([
                    'path'       => $path,
                    'is_primary' => $n === 1,
                    'sort_order' => $n,
                ]);
            }
        }
    }

    /** Render a simple teal-on-light perfume-bottle placeholder and store it. */
    private function generateBottleImage(string $name, string $brand, string $hex, int $variant): string
    {
        $w = 600; $h = 800;
        $img = imagecreatetruecolor($w, $h);

        // light background
        $bg = imagecolorallocate($img, 244, 248, 249);
        imagefilledrectangle($img, 0, 0, $w, $h, $bg);

        // soft teal radial glow behind the bottle
        $glow = imagecolorallocatealpha($img, 143, 192, 199, 95);
        imagefilledellipse($img, $w / 2, (int) ($h * 0.42), 440, 440, $glow);

        $accent = imagecolorallocate($img, hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2)));
        $glass  = imagecolorallocatealpha($img, 255, 255, 255, 40);
        $line   = imagecolorallocate($img, 62, 110, 120);   // teal-deep outline

        // bottle body
        $bx1 = (int) ($w / 2 - 110); $bx2 = (int) ($w / 2 + 110);
        $by1 = (int) ($h * 0.34);     $by2 = (int) ($h * 0.78);
        imagefilledrectangle($img, $bx1, $by1, $bx2, $by2, $glass);
        imagerectangle($img, $bx1, $by1, $bx2, $by2, $line);

        // liquid
        $liquidTop = (int) ($by1 + ($by2 - $by1) * (0.30 + $variant * 0.08));
        imagefilledrectangle($img, $bx1 + 6, $liquidTop, $bx2 - 6, $by2 - 6, $accent);

        // neck + cap
        imagefilledrectangle($img, (int) ($w / 2 - 34), (int) ($h * 0.26), (int) ($w / 2 + 34), $by1, $glass);
        imagefilledrectangle($img, (int) ($w / 2 - 46), (int) ($h * 0.20), (int) ($w / 2 + 46), (int) ($h * 0.27), $line);

        // text
        $dark = imagecolorallocate($img, 44, 62, 68);
        imagestring($img, 5, (int) (($w - strlen($name) * 9) / 2), (int) ($h * 0.86), $name, $dark);
        imagestring($img, 3, (int) (($w - strlen($brand) * 7) / 2), (int) ($h * 0.90), strtoupper($brand), $line);

        $relative = 'products/seed-'.Str::slug($name).'-'.$variant.'.jpg';
        ob_start();
        imagejpeg($img, null, 88);
        Storage::disk('public')->put($relative, ob_get_clean());
        imagedestroy($img);

        return $relative;
    }
}
