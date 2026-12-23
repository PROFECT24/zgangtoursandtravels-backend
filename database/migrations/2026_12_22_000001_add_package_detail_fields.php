<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('category', 120)->nullable();
            $table->string('group_size', 100)->nullable();
            $table->string('difficulty', 100)->nullable();
            $table->string('season', 160)->nullable();
            $table->string('transport', 160)->nullable();
            $table->decimal('rating', 2, 1)->nullable();
            $table->unsignedInteger('review_count')->default(0);
        });

        $package = DB::table('packages')->where('slug', 'hornbill-festival-escape')->first();
        if (!$package) {
            return;
        }

        DB::table('packages')->where('id', $package->id)->update([
            'destination' => 'Nagaland',
            'category' => 'Cultural & Heritage',
            'duration' => '6 Days / 5 Nights',
            'group_size' => 'Max 12 People',
            'difficulty' => 'Easy-Moderate',
            'season' => 'Dec 1 - Dec 10 (Festival)',
            'transport' => 'Private 4x4 SUV',
            'price' => 24999,
            'rating' => 4.9,
            'review_count' => 48,
            'summary' => 'Experience the vibrant Hornbill Festival and the rich living traditions of Nagaland.',
            'description' => 'Experience the legendary Festival of Festivals in Nagaland. Witness the rich cultural tapestry of 17 major Naga tribes gathering at Kisama Heritage Village to celebrate traditional music, indigenous dances, folk games, and culinary heritage. Explore historic villages, visit the Kohima War Cemetery, walk through highland paths, and discover the vibrant warmth of Naga hospitality in the hills of Northeast India.',
            'highlights' => json_encode([
                'Hornbill Festival performances at Kisama Heritage Village',
                'Explore Kohima and the historic War Cemetery',
                'Visit Khonoma, a celebrated Angami heritage village',
                'Traditional Naga food and local cultural experiences',
            ]),
            'itinerary' => json_encode([
                'Day 1: Arrival in Dimapur & Transfer to Kohima | Traditional welcome, scenic drive into the Naga hills, and evening orientation at the lodge.',
                'Day 2: Hornbill Festival Inauguration at Kisama Heritage Village | Spend the day with opening ceremonies, tribal performances, music, crafts, and local cuisine.',
                'Day 3: Tribal Performances, Traditional Cuisine & Night Bazaar | Return to Kisama for festival showcases, then explore the evening food stalls and bazaar.',
                'Day 4: Living History & Heritage Walk in Khonoma Village | Meet local hosts, walk historic lanes, and learn about Angami culture and community conservation.',
                'Day 5: Dzüko Valley Viewpoint Hike & World War II Memorial | Take a guided highland walk and visit the Kohima War Cemetery and memorial.',
                'Day 6: Farewell Kohima & Departure from Dimapur | Breakfast, transfer to Dimapur, and onward departure.',
            ]),
            'inclusions' => json_encode([
                'Boutique stays and heritage homestays',
                'All internal private 4x4 transport',
                'Hornbill Festival multi-day entry passes',
                'Cultural expert and local tribe guides',
                'Daily breakfast and curated dinners',
                'Community and village entry fees',
            ]),
            'exclusions' => json_encode([
                'Flights or train to Dimapur',
                'Personal shopping and tribal crafts',
                'Alcohol and specialty beverages',
                'Lunch on festival grounds',
                'Travel insurance',
            ]),
            'seo_title' => 'Hornbill Festival Escape | 6 Days in Nagaland',
            'seo_description' => 'Explore the Hornbill Festival, Kohima, and Khonoma on a six-day guided Nagaland journey.',
            'updated_at' => now(),
        ]);

        if (!DB::table('package_images')->where('package_id', $package->id)->exists()) {
            foreach (['gallery-1.jpg', 'gallery-2.jpg'] as $index => $image) {
                DB::table('package_images')->insert([
                    'package_id' => $package->id,
                    'path' => 'assets/images/'.$image,
                    'alt_text' => 'Naga cultural festival in Nagaland',
                    'sort_order' => $index,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['category', 'group_size', 'difficulty', 'season', 'transport', 'rating', 'review_count']);
        });
    }
};
