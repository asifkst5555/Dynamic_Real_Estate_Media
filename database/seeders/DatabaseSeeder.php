<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DemoUserSeeder::class,
            DemoClientSeeder::class,
            DemoLeadSeeder::class,
            DemoQuoteSeeder::class,
            DemoProjectSeeder::class,
            DemoBookingSeeder::class,
            DemoInvoiceSeeder::class,
            DemoMediaSeeder::class,
            DemoMessageSeeder::class,
            DemoNotificationSeeder::class,
        ]);
    }
}
