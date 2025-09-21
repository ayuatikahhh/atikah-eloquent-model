<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BukuBuku>
 */
class BukuBukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence(2),
            'penulis' => $this->faker->randomElement([
                'Tere Liye', 'James Clear', 'Stephen R. Covey', 'Henry Manampiring', 'Iman Usman'
            ]), 
            'penerbit' => $this->faker->randomElement(['Gramedia Pustaka Utama', 
            'Elex Media Komputindo', 'Mizan Publishing', 'Erlangga', 'Bentang Pustaka']),
            'harga' =>$this->faker->numberBetween(100000, 200000),
            'tgl_terbit'=>$this->faker->date(),
        ];
    }
}
