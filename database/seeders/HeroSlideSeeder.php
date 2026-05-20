<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slide;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'img'        => '/images/hero1.png',
                'alt'        => null,
                'caption'    => "iPhone 17e: Apple's Most Affordable A19-Powered iPhone Yet",
                'is_active'  => true,
                'sort_order' => 1,
                'article_id' => null,
            ],
            [
                'img'        => '/images/hero2.png',
                'alt'        => null,
                'caption'    => 'MacBook Neo: The Perfect Balance Between Power and Price',
                'is_active'  => true,
                'sort_order' => 2,
                'article_id' => null,
            ],
            [
                'img'        => '/images/projector.png',
                'alt'        => null,
                'caption'    => "Projectors are More Popular than Ever Now – Here's Why",
                'is_active'  => true,
                'sort_order' => 3,
                'article_id' => null,
            ],
        ];

        foreach ($slides as $slide) {
            Slide::create($slide);
        }
    }
}