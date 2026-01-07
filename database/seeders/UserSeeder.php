<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(['name'=>'kritos'],
            ['email'=> 'antreassotiriou96@gmail.com',
            'password'=> 'kritossex']
        );
        User::firstOrCreate(['name'=>'stelios'],
            ['email'=> 'stelioschrysostomou@gmail.com',
            'password'=> 'estellarsex']
        );
        User::firstOrCreate(['name'=>'kaizer'],
            ['email'=> 'kaizer96@gmail.com',
            'password'=> 'kaizerpass']
        );
        User::firstOrCreate(['name'=>'sotiriou'],
            ['email'=> 'antreassotirio96@gmail.com',
            'password'=> 'sotiriousex']
        );
    }
}
