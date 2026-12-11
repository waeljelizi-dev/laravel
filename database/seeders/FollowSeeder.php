<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class FollowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ids = User::pluck('id');

        User::all()->each(function (User $user) use($ids) {
            //Each user follows 3-8 random others, never themselves
            $targets = $ids->reject(fn($id) => $id === $user->id)
                ->random(min(rand(3, 8), $ids->count() - 1));

            $user->following()->syncWithoutDetaching($targets);
        });
    }
}
