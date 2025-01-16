<?php

namespace Database\Seeders;

use App\Domain\BlacklistEmail\Model\BlacklistEmail;
use Illuminate\Database\Seeder;

/**
 * Example entries for the free-listing email blacklist.
 * Real addresses are managed by admins in the UI (Admin → Blacklist emails).
 */
class BlacklistEmailSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['spammer@example.com', 'abuse@example.com', 'blocked@example.org'] as $email) {
            BlacklistEmail::firstOrCreate(['email' => $email]);
        }
    }
}
