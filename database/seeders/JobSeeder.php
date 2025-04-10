<?php

namespace Database\Seeders;

use App\Models\Employer;
use App\Models\Job;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countTags = 8;
        $countJobs = 50;
        $countEmployers = 5;

        $tags = Tag::factory($countTags)->create();
        $employers = Employer::factory($countEmployers)->create();

        for ($i = 0; $i < $countJobs; $i++) {
            $count = rand(0, 3);
            $arrTags = $tags->random($count); ;
            $employer = $employers->random();

            Job::factory()->hasAttached($arrTags)->for($employer)->create();
        }
    }
}
