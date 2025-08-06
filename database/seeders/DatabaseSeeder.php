<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
//        $this->call(UserSeeder::class);
//        $this->call(ServiceCategorySeeder::class);
        // $this->call(ServiceSubCategorySeeder::class);


        // Disable foreign key checks to prevent issues with deletions
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing data
        DB::table('users')->truncate();
        DB::table('service_categories')->truncate();
        DB::table('service_sub_categories')->truncate();
        DB::table('portfolios')->truncate();
        DB::table('budgets')->truncate();
        DB::table('coin_packages')->truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Call seeders
        $this->call([
            UserSeeder::class,
            ServiceCategorySeeder::class,
            ServiceSubCategorySeeder::class,
            PortfolioSeeder::class,
            BudgetSeeder::class,
            CoinPackageSeeder::class,
        ]);

    }
}
