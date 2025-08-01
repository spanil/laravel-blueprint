<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Testimonial;

class TestimonialFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Testimonial::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'client_name' => fake()->regexify('[A-Za-z0-9]{400}'),
            'client_title' => fake()->regexify('[A-Za-z0-9]{400}'),
            'client_company' => fake()->regexify('[A-Za-z0-9]{400}'),
            'testimonial_text' => fake()->text(),
            'status' => fake()->boolean(),
        ];
    }
}
