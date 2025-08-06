<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ServiceCategorySeeder extends Seeder{
    public function run(): void
    {
        DB::table('service_categories')->insert([
            [
                'title' => 'Cleaning',
                'slug' => Str::slug('Cleaning'),
                'description' => 'Cleaning involves removing dirt, dust, and other unwanted substances from surfaces or objects,typically using tools like cloths, sponges, or brushes, and cleaning agents like soap or detergent to maintain hygiene, appearance, and the longevity of items. ',
                'photo' => '/images/cleaning.png',
                'thumbnail' => '/images/cleaning_thumbnail.jpeg',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Handyman Services',
                'slug' => Str::slug('Handyman Services'),
                'description' => 'Reliable handyman services for repairs, maintenance, and installations, ensuring quality and efficiency.',
                'photo' => '/images/handyman.png',
                'thumbnail' => '/images/shutterstock_2058408935.jpg',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pet Care Services',
                'slug' => Str::slug('Pet Care Services'),
                'description' => "Comprehensive pet care services, including grooming, feeding, and medical attention, ensuring your pet's well-being.",
                'photo' => '/images/petCare.png',
                'thumbnail' => '/images/Petcare_thumbnail.png',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
