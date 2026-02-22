<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $address=['NYC','Chicago','Louisiana','Texas','New Jersy','LA','Illinois'];
        return [
            'title'=>$this->faker->text(50),
            'description'=>$this->faker->sentence(100),
            'price'=>rand(2000,50000),
            'address'=>$address[array_rand($address)],
            'rate'=>rand(0,5)
        ];
    }
}
