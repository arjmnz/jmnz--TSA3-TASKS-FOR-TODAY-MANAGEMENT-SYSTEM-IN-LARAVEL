<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $user = User::updateOrCreate(['username' => 'arjmnz'], [
                'full_name' => 'Arwind Craig Jimenez',
                // Example address; replace with your own before submission.
                'email' => 'arjimenez@feualabang.edu.ph',
            ]);

            // TSA3 requires exactly one user, replacing the five POS samples.
            User::where('id', '!=', $user->id)->delete();
        });
    }
}
