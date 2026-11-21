<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Legacy demo catalogue names (seeded previously with hot-linked Unsplash URLs).
     * Soft-deleted here so order history referencing them is preserved.
     */
    private const DEMO_NAMES = [
        'Creator Pro Laptop',
        'Frame X Mirrorless Camera',
        'Pulse Smartwatch',
        'Orbit Wireless Headphones',
        'AeroRun Everyday Sneakers',
        'CloudKnit Walking Shoes',
        'Minimal Steel Wristwatch',
        'Everyday Leather Backpack',
        'Studio Lounge Chair',
        'Oakline Desk Lamp',
        'Linen Table Set',
        'Ceramic Brew Set',
        'Roaster House Coffee Beans',
        'Citrus Sparkling Tonic',
        'Harvest Pantry Box',
        'Trail Daypack',
        'All-Weather Travel Bottle',
        'Summit Camp Blanket',
        'Compact Travel Organizer',
        'Motion Sunglasses',
        'Desk Focus Mat',
    ];

    public function run(): void
    {
        $this->call(CategorySeeder::class);
        $categoryIds = Category::query()->pluck('id', 'name');

        $this->retireDemoCatalogue();

        $products = [
            ['name' => 'Aurora X1 Pro Laptop', 'category' => 'Technology', 'price' => 84999, 'image' => 'images/products/aurora-x1-pro-laptop.jpg', 'description' => 'A 14-inch performance laptop with an all-day battery, silent cooling, and a colour-accurate display for creators and professionals.'],
            ['name' => 'Lumina M50 Mirrorless Camera', 'category' => 'Technology', 'price' => 62499, 'image' => 'images/products/lumina-m50-mirrorless-camera.jpg', 'description' => 'Mirrorless camera with 24MP sensor, 4K video, and fast eye-autofocus — ready for travel, product, and portrait work.'],
            ['name' => 'Pulse S2 Smartwatch', 'category' => 'Technology', 'price' => 9499, 'image' => 'images/products/pulse-s2-smartwatch.jpg', 'description' => 'Bright edge-to-edge display with heart-rate, sleep, SpO2 tracking, and 10-day battery life.'],
            ['name' => 'Orbit ANC Wireless Headphones', 'category' => 'Technology', 'price' => 6999, 'image' => 'images/products/orbit-anc-wireless-headphones.jpg', 'description' => 'Active noise cancelling over-ear headphones with 40-hour playback and plush memory-foam earcups.'],
            ['name' => 'AeroStride Knit Sneakers', 'category' => 'Fashion', 'price' => 3899, 'image' => 'images/products/aerostride-knit-sneakers.jpg', 'description' => 'Breathable knit upper with a responsive cushioned sole for everyday miles.'],
            ['name' => 'CloudWalk White Sneaker', 'category' => 'Fashion', 'price' => 2999, 'image' => 'images/products/cloudwalk-white-sneaker.jpg', 'description' => 'Minimal white leather sneakers with a flexible cupsole — clean from commute to dinner.'],
            ['name' => 'Heritage Analog Wristwatch', 'category' => 'Fashion', 'price' => 5499, 'image' => 'images/products/heritage-analog-wristwatch.jpg', 'description' => 'Brushed stainless-steel case with Japanese automatics, sapphire glass, and a quick-release leather strap.'],
            ['name' => 'Voyager Leather Backpack', 'category' => 'Fashion', 'price' => 4899, 'image' => 'images/products/voyager-leather-backpack.jpg', 'description' => 'Full-grain leather backpack with a padded 16-inch laptop sleeve and lifetime stitching guarantee.'],
            ['name' => 'Studio Lounge Accent Chair', 'category' => 'Home & Living', 'price' => 13499, 'image' => 'images/products/studio-lounge-accent-chair.jpg', 'description' => 'Sculptural accent chair with kiln-dried hardwood frame and high-density feather-blend cushions.'],
            ['name' => 'Oakline Brass Desk Lamp', 'category' => 'Home & Living', 'price' => 2399, 'image' => 'images/products/oakline-brass-desk-lamp.jpg', 'description' => 'Solid brass articulating lamp with warm-dim LED and a weighted walnut base.'],
            ['name' => 'DeskPod Focus Desk Mat', 'category' => 'Home & Living', 'price' => 1299, 'image' => 'images/products/desk-focus-mat.jpg', 'description' => '900x400mm water-resistant felt desk mat with a non-slip natural rubber base.'],
            ['name' => 'Nordic Pour-Over Coffee Set', 'category' => 'Home & Living', 'price' => 1999, 'image' => 'images/products/nordic-pour-over-coffee-set.jpg', 'description' => 'Hand-glazed ceramic dripper with server, carafe, and two tasting cups — a complete slow-coffee ritual.'],
            ['name' => 'Roaster House Arabica Whole Beans', 'category' => 'Food & Beverage', 'price' => 899, 'image' => 'images/products/roaster-house-arabica-whole-beans.jpg', 'description' => 'Single-origin Arabica from the Western Ghats — chocolate, orange zest, and a long caramel finish. 250g whole beans.'],
            ['name' => 'Citrus Sparkling Tonic', 'category' => 'Food & Beverage', 'price' => 499, 'image' => 'images/products/citrus-sparkling-tonic.jpg', 'description' => 'Craft-brewed citrus tonic with real lemon and yuzu — crisp, bittersweet, naturally no sugar. 4 x 200ml cans.'],
            ['name' => 'Organic Harvest Pantry Box', 'category' => 'Food & Beverage', 'price' => 1499, 'image' => 'images/products/organic-harvest-pantry-box.jpg', 'description' => 'Chef-curated weekly box of organic pulses, cold-pressed oils, millets, and seasonal pantry staples.'],
            ['name' => 'Artisan Sourdough Loaf', 'category' => 'Food & Beverage', 'price' => 249, 'image' => 'images/products/artisan-sourdough-loaf.jpg', 'description' => '72-hour fermented country loaf with a deep amber crust and open, pillowy crumb. Baked fresh every morning.'],
            ['name' => 'Trailhead 30L Daypack', 'category' => 'Travel & Outdoor', 'price' => 3499, 'image' => 'images/products/trailhead-30l-daypack.jpg', 'description' => 'Featherlight 30L daypack with ventilated back panel, rain cover, and stowable trekking-pole loops.'],
            ['name' => 'Summit Insulated Steel Bottle 750ml', 'category' => 'Travel & Outdoor', 'price' => 999, 'image' => 'images/products/summit-insulated-steel-bottle.jpg', 'description' => 'Triple-walled 18/8 steel bottle keeping drinks cold for 24h or hot for 12h. Leakproof, 750ml.'],
            ['name' => 'North Ridge Two-Person Tent', 'category' => 'Travel & Outdoor', 'price' => 8499, 'image' => 'images/products/north-ridge-two-person-tent.jpg', 'description' => '3-season dome tent with 20D ripstop fly, 3000mm water column, and 4.2kg trail weight — pitches in under five minutes.'],
            ['name' => 'Compass Travel Organizer', 'category' => 'Travel & Outdoor', 'price' => 1199, 'image' => 'images/products/compact-travel-organizer.jpg', 'description' => 'Slim RFID-blocking organiser for passport, cards, boarding passes, and travel documents in one zip.'],
        ];

        foreach ($products as $index => $product) {
            $category = $product['category'];
            unset($product['category']);

            $model = Product::query()->updateOrCreate(
                ['name' => $product['name']],
                [
                    ...$product,
                    'category_id' => $categoryIds[$category],
                    'is_active' => true,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 5,
                ],
            );

            // Spread created_at across the past ~12 months so the dashboard trend chart has real shape.
            $count = count($products);
            $monthsAgo = 11 - intdiv($index * 11, $count - 1);
            $createdAt = now()->copy()
                ->subMonthsNoOverflow($monthsAgo)
                ->setDay(3 + ($index * 5) % 25)
                ->setTime(8 + ($index * 7) % 10, ($index * 13) % 60)
                ->min(now());

            DB::table('products')
                ->where('id', $model->id)
                ->update(['created_at' => $createdAt, 'updated_at' => $createdAt]);
        }
    }

    private function retireDemoCatalogue(): void
    {
        $demo = Product::query()->whereIn('name', self::DEMO_NAMES)->get();

        foreach ($demo as $product) {
            $product->delete();
        }
    }
}
