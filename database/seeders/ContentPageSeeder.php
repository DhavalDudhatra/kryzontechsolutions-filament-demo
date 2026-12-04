<?php

namespace Database\Seeders;

use App\Models\ContentPage;
use App\Support\StorefrontContent;
use Illuminate\Database\Seeder;

class ContentPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'about' => StorefrontContent::about(),
            'privacy-policy' => StorefrontContent::privacyPolicy(),
            'terms-and-conditions' => StorefrontContent::terms(),
            'return-policy' => StorefrontContent::returnPolicy(),
            'shipping-policy' => StorefrontContent::shippingPolicy(),
            'cancellation-policy' => StorefrontContent::cancellationPolicy(),
            'payment-information' => StorefrontContent::paymentInformation(),
            'cookie-policy' => StorefrontContent::cookiePolicy(),
        ];

        foreach ($pages as $slug => $page) {
            ContentPage::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $page['title'],
                    'description' => $page['description'],
                    'sections' => $page['sections'],
                    'is_published' => true,
                ],
            );
        }
    }
}
