<?php

namespace Database\Seeders;

use App\Models\Budget;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BudgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $budgets = [
            [
                'budget' => '$50 - $99',
                'amount' => '15',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$100 - $199',
                'amount' => '30',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$200 - $499',
                'amount' => '50',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$500 - $999',
                'amount' => '75',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$1000 - $2499',
                'amount' => '99',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$2500 - $4999',
                'amount' => '99',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$5000 - $9999',
                'amount' => '99',
                'type' => 'Dollar',
                'status' => 'Active',
            ],
            [
                'budget' => '$10000+',
                'amount' => '3.5',
                'type' => 'Percentage',
                'status' => 'Active',
            ]
        ];

        foreach ($budgets as $data) {
            Budget::create([
                'budget' => $data['budget'],
                'amount' => $data['amount'],
                'type' => $data['type'],
                'status' => $data['status'],
            ]);
        }
    }
}
