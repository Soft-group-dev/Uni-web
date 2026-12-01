<?php

namespace Database\Factories;

use App\Models\Grant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GrantFactory extends Factory
{
    protected $model = Grant::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // har bir ariza uchun yangi user
            'fio' => $this->faker->name(),
            'faculty' => $this->faker->randomElement([
                'Informatika', 'Filologiya', 'Iqtisodiyot', 'Tibbiyot', 'Huquq'
            ]),
            'direction' => $this->faker->randomElement([
                'Dasturiy injiniring', 'Tillar', 'Biznes boshqaruvi', 'Tibbiy parvarish', 'Jinoyat huquqi'
            ]),
            'course' => $this->faker->numberBetween(1, 4),
            'group' => 'G-' . $this->faker->numberBetween(101, 499),
            'phone' => '+9989' . $this->faker->numberBetween(100000000, 999999999),
            'email' => $this->faker->unique()->safeEmail(),
            'gpa' => $this->faker->randomFloat(2, 2.0, 5.0),
            'absences' => $this->faker->numberBetween(0, 15),
            'lang' => $this->faker->randomElement(['IELTS 6.0', 'B2', 'C1', 'Intermediate']),
            'lang_certificate' => null,
            'works' => $this->faker->sentence(6),
            'files' => null,
            'status' => $this->faker->randomElement([ 'approved']),
            'grant_type' => $this->faker->randomElement(['100%','75%','50%']),
            'grant_score' => $this->faker->numberBetween(50, 100),
        ];
    }
}
