<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // \App\Models\JobListing::factory(100)->create();

        
        User::factory()->create([
            'name' => 'Eugene Madegwa',
            'email' => 'test@example.com',
        ]);
        \App\Models\User::factory(300)->create();

        $users = \App\Models\User::all()->shuffle();//randomize the users

        for ($i = 0; $i < 20; $i++) {
            \App\Models\Employer::factory()->create([
                'user_id' => $users->pop()->id//set unique users--returns one user and removes it from list of users
            ]);
        }

        $employers = \App\Models\Employer::all();

        for ($i = 0; $i < 100; $i++) {
            \App\Models\JobListing::factory()->create([
                'employer_id' => $employers->random()->id
            ]);
        }

        foreach ($users as $user) {
            $jobs = \App\Models\JobListing::inRandomOrder()->take(rand(0, 4))->get();

            foreach ($jobs as $job) {
                \App\Models\JobApplication::factory()->create([
                    'job_listing_id' => $job->id,
                    'user_id' => $user->id
                ]);
            }
        }

        
    }
}