<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Staff;

class StaffFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Staff::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'name' => fake()->name(),
            'image' => fake()->regexify('[A-Za-z0-9]{200}'),
            'short_description' => fake()->text(),
            'description' => fake()->text(),
            'speciality' => fake()->regexify('[A-Za-z0-9]{400}'),
            'degrees' => fake()->regexify('[A-Za-z0-9]{400}'),
            'training' => fake()->text(),
            'contact_info' => fake()->text(),
            'work_days' => fake()->text(),
            'services' => '{}',
            'status' => fake()->boolean(),
        ];
    }
}
