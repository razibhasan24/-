<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Block, Plot, Booking, Payment};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Blocks তৈরি ---
        $blocks = ['A', 'B', 'C', 'D', 'E'];

        foreach ($blocks as $b) {
            Block::create([
                'name' => $b,
                'total_plots' => rand(80, 120),
            ]);
        }

        // --- Plots তৈরি ---
        $sizes = ['৩ কাঠা', '৫ কাঠা'];
        $statuses = ['available', 'sold', 'reserved'];

        for ($i = 1; $i <= 30; $i++) {
            $block = Block::inRandomOrder()->first();

            $plot = Plot::create([
                'block_id' => $block->id,
                'plot_number' => $block->name . '-' . rand(100, 199),
                'size' => $sizes[array_rand($sizes)],
                'price' => rand(7500000, 9000000),
                'status' => $statuses[array_rand($statuses)],
            ]);

            // --- কিছু Plot এর জন্য Booking ---
            if ($plot->status != 'available') {
                $booking = Booking::create([
                    'plot_id' => $plot->id,
                    'customer_name' => fake()->name('bn_BD'),
                    'phone' => '017' . rand(10000000, 99999999),
                    'email' => fake()->safeEmail(),
                    'amount' => $plot->price,
                    'paid' => rand(2000000, $plot->price),
                    'installments' => rand(3, 10),
                    'status' => $plot->status == 'sold' ? 'completed' : 'active',
                    'booking_date' => Carbon::now()->subDays(rand(10, 60)),
                ]);

                // --- Payment History ---
                for ($j = 0; $j < rand(1, 3); $j++) {
                    Payment::create([
                        'booking_id' => $booking->id,
                        'amount' => rand(200000, 500000),
                        'payment_date' => Carbon::now()->subDays(rand(1, 30)),
                        'method' => 'cash',
                    ]);
                }
            }
        }
    }
}
