<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Department;


class PositionFactory extends Factory
{
public function definition(): array
{
return [
'name' => $this->faker->jobTitle(),
'department_id' => Department::factory(),
];
}
}