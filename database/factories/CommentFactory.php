<?php

namespace Database\Factories;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
    protected $model = Comment::class;
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'post_id'    =>Post::factory(), // Associate the comment with a post using PostFactory
            'content' =>$this->faker->sentence(),
            'author' =>$this->faker->name
            
        ];
    }
}