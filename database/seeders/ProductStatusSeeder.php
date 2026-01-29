<?php

namespace Database\Seeders;

use App\Models\ProductStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'name' => 'NEW',
            ],
            [
                'name' => 'FOR REPLACEMENT',
            ],
            [
                'name' => 'USED',
            ],
            [
                'name' => 'DISPOSED',
            ],
        ];
        foreach ($data as $key => $value) {
            ProductStatus::create([
                'name' => $value['name']
            ]);
        }

        // DB::table('product_statuses')->insert([
        //     [
        //         'name' => 'NEW',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'name' => 'FOR REPLACEMENT',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'name' => 'USED',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'name' => 'DISPOSED',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
    }
}
