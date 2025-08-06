<?php

namespace Database\Seeders;

use App\Models\CoinPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoinPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $budgets = [
            [
                'name' => 'Package 1',
                'thumbnail' => null,
                'dollar' => '100',
                'coin' => '100',
                'first_purchase_bonus_coin' => '10',
                'status' => 'Active',
            ],
            [
                'name' => 'Package 2',
                'thumbnail' => null,
                'dollar' => '500',
                'coin' => '500',
                'first_purchase_bonus_coin' => '50',
                'status' => 'Active',
            ],
            [
                'name' => 'Package 3',
                'thumbnail' => null,
                'dollar' => '1000',
                'coin' => '1000',
                'first_purchase_bonus_coin' => '100',
                'status' => 'Active',
            ]
        ];

        foreach ($budgets as $data) {
            CoinPackage::create([
                'name' => $data['name'],
                'thumbnail' => $data['thumbnail'],
                'dollar' => $data['dollar'],
                'coin' => $data['coin'],
                'first_purchase_bonus_coin' => $data['first_purchase_bonus_coin'],
                'status' => $data['status'],
            ]);
        }
    }
}
