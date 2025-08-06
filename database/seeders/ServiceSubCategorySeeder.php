<?php
namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;



class ServiceSubCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Insert Service Sub Category
        $subCategoryId = DB::table('service_sub_categories')->insertGetId([
            'category_id' => 1,
            'title' => 'Room Cleaning',
            'slug' => Str::slug('Room Cleaning'),
            'thumbnail' => 'uploads/sub_category/cleaning_thumbnail.jpeg',
            'description' => 'Professional room cleaning services to keep your space fresh, sanitized, and spotless.',
            'photo_1' => 'uploads/sub_category/House-Cleaning-Services-1024x683.jpg',
            'photo_2' => 'uploads/sub_category/360_F_421555010_VDODYiU9sAvvhxWKYgnEp0YahXoPLSCg.jpg',
            'status' => 'Active',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Insert Questionnaire
        $questionnaireId = DB::table('questionnaires')->insertGetId([
            'user_id' => 3,
            'service_sub_category_id' => $subCategoryId,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Insert Questions
        $questionId1 = DB::table('questions')->insertGetId([
            'service_sub_category_id' => $subCategoryId,
            'title' => 'What type of cleaning do you need?',
            'type' => 'dropdown',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $questionId2 = DB::table('questions')->insertGetId([
            'service_sub_category_id' => $subCategoryId,
            'title' => 'How many rooms do you want to clean?',
            'type' => 'dropdown',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Insert Options for Questions
        DB::table('options')->insert([
            // Options for Question 1
            ['question_id' => $questionId1, 'option' => 'Deep Cleaning', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['question_id' => $questionId1, 'option' => 'Standard Cleaning', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['question_id' => $questionId1, 'option' => 'Move-in/Move-out Cleaning', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],

            // Options for Question 2
            ['question_id' => $questionId2, 'option' => '1 Room', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['question_id' => $questionId2, 'option' => '2-3 Rooms', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['question_id' => $questionId2, 'option' => '4+ Rooms', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);
    }
}
