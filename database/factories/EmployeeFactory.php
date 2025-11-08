<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Department;
use App\Models\Position;


class EmployeeFactory extends Factory
{
public function definition(): array
{
return [
'first_name' => $this->faker->firstName(),
'last_name' => $this->faker->lastName(),
'email' => $this->faker->unique()->safeEmail(),
'birth_date' => $this->faker->date('Y-m-d','2000-01-01'),
'hire_date' => $this->faker->dateTimeBetween('-5 years', 'now'),
'department_id' => Department::factory(),
'position_id' => Position::factory(),
'phone' => $this->faker->phoneNumber(),
'status' => 'active',
];
}
}