<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Task::firstOrCreate(['title'=>'kritos'],
            ['description'=>'kritos beginner kamaki',
            'long_description'=>'kritos will be a legend',
            'completed'=>1
            ]);

        Task::firstOrCreate(['title'=>'makis'],
            ['description'=>'kritos beginner kamaki',
            'long_description'=>'kritos will be a legend',
            'completed'=>0
        ]);

        Task::create(['title'=>'Giannis',
            'description'=>'kritos beginner kamaki',
            'long_description'=>'kritos will be a legend',
            'completed'=>1
        ]);

    }
}
