<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use App\Models\VideoPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();

        $users = User::factory()->count(5)->create();

        $newsItems = collect(range(1, 3))->map(fn () => News::create([
            'title' => $faker->sentence(3),
            'description' => $faker->paragraph(),
        ]));

        $videoPosts = collect(range(1, 3))->map(fn () => VideoPost::create([
            'title' => $faker->sentence(3),
            'description' => $faker->paragraph(),
        ]));

        $newsItems->each(fn (News $news) => $this->seedComments($news, $users));
        $videoPosts->each(fn (VideoPost $videoPost) => $this->seedComments($videoPost, $users));
    }

    /**
     * Seed comments (with a couple of replies) for a commentable model.
     *
     * @param \Illuminate\Database\Eloquent\Model $commentable
     */
    protected function seedComments($commentable, Collection $users): void
    {
        $faker = fake();

        foreach (range(1, 3) as $i) {
            /** @var Comment $comment */
            $comment = $commentable->comments()->create([
                'user_id' => $users->random()->id,
                'body' => $faker->sentence(),
            ]);

            foreach (range(1, 2) as $j) {
                $comment->replies()->create([
                    'user_id' => $users->random()->id,
                    'body' => $faker->sentence(),
                ]);
            }
        }
    }
}


