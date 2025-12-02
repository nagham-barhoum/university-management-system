<?php

namespace Database\Factories;

use App\Models\AcceptanceChannel;
use App\Models\College;
use App\Models\Department;
use App\Models\PreciseSpecialty;
use App\Models\PublicSpecialty;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name'=>$this->faker->name(),
            'second_name'=>$this->faker->name(),
            'third_name'=>$this->faker->name(),
            'fourth_name'=>$this->faker->name(),
            'mother_name'=>$this->faker->name(),
            'birth_year'=>$this->faker->year(),
            'email'=>$this->faker->unique()->safeEmail(),
            'phone'=>$this->faker->unique()->phoneNumber(),
            'country'=>$this->faker->country,
            'nationality'=>$this->faker->text(10),
            'is_employee'=>$this->faker->boolean(30),
            'study_program'=>$this->faker->numberBetween(0,2),
            'acceptance_channel_id'=>$this->faker->numberBetween(1,AcceptanceChannel::count()-1),
            'public_specialties_id'=>$this->faker->numberBetween(1,PublicSpecialty::count()-1),
            'precise_specialties_id'=>$this->faker->numberBetween(1,PreciseSpecialty::count()-1),
            'phase'=>$this->faker->numberBetween(0,1),
            'accepted_year'=>$this->faker->year(),
            'gender'=>$this->faker->numberBetween(0,1),
            'college_id'=>$this->faker->numberBetween(1,College::count()-1),
            'department_id'=>$this->faker->numberBetween(1,Department::count()-1),
        ];
    }
}
