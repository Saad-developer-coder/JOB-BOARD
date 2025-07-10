<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use Illuminate\Support\Str;


 
class PostFactory extends Factory
{
    protected $model = Post::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "id"=> Str::uuid(), // Generate a UUID for the post
            "title"=> $this->faker->sentence,
            "body"=> $this->faker->paragraph,
          "published" => $this->faker->boolean, 
           "author" => $this->faker->name,// 80% chance of being true
            // Assuming 'published' is a boolean field
            //
        ];
    }
}
