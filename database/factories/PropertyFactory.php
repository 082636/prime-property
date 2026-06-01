<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    protected static $unsplashIds = [
        'photo-1560448204-e02f11c3d75e',
        'photo-1564013799919-ab600027ffc6',
        'photo-1580587771525-78b9dba3b914',
        'photo-1568605114967-8130f3a36994',
        'photo-1570129477492-45c003edd2be',
        'photo-1574362848149-11496d93a7c7',
        'photo-1583608205776-bfd35f0d9f83',
        'photo-1512917774080-9991f1c4c750',
        'photo-1523217582562-09d0def993a6',
        'photo-1502672260266-1c1ef2d93688',
        'photo-1600596542815-ffad4c1539a9',
        'photo-1600607687939-ce8a6c25118c',
        'photo-1600573472550-8090b5e0745e',
        'photo-1600585154340-be6161a56a0c',
        'photo-1600566753086-00f18f6bae34',
    ];

    protected static $indonesianNames = [
        'Griya Harmoni Asri',
        'Villa Puncak Permai',
        'Ruko Sentra Niaga',
        'Permata Hijau Residence',
        'Puri Indah Permai',
        'Kavling Dahlia Indah',
        'Ruko Central Business',
        'Villa Bukit Pesona',
        'Griya Anggrek Lestari',
        'Ruko Golden Boulevard',
        'Permata Mutiara Indah',
        'Puri Serpong Asri',
        'Kavling Melati Wangi',
        'Griya Kenanga Permai',
        'Ruko Emerald Suites',
        'Villa Cendana Asri',
        'Puri Bangun Mandiri',
        'Griya Mawar Biru',
        'Ruko Grand Niaga',
        'Permata Bumi Asri',
        'Villa Merpati Indah',
        'Kavling Flamboyan',
        'Griya Pesona Alam',
        'Ruko Platinum Walk',
        'Puri Bukit Indah',
        'Villa Kencana Permai',
        'Griya Seroja Hijau',
        'Permata Safira Indah',
        'Ruko Niaga Utama',
        'Puri Cendana Asri',
    ];

    public function definition(): array
    {
        return [
            'nama_property' => fake()->randomElement(static::$indonesianNames),
            'group' => fake()->randomElement(['Premium', 'Deluxe', 'Eksekutif', 'Standar', 'Mewah', 'Bisnis', 'Komersial']),
            'lebar' => fake()->randomFloat(2, 5, 20),
            'panjang' => fake()->randomFloat(2, 10, 30),
            'hadap' => fake()->randomElements(['Utara', 'Timur', 'Selatan', 'Barat'], rand(1, 2)),
            'tipe' => fake()->randomElement(['Ruko', 'Villa']),
            'tingkat' => fake()->randomFloat(1, 1, 3),
            'price' => fake()->numberBetween(500_000_000, 5_000_000_000),
            'carport' => fake()->boolean(),
            'status' => fake()->randomElement(['In Stock', 'Sold Out']),
            'siap' => fake()->randomElement(['Siap Huni', 'Siap Kosong', 'Siap Huni Renovasi']),
            'maps_link' => fake()->optional()->url(),
            'kawasan' => fake()->randomElements(['BSD City', 'Alam Sutera', 'Gading Serpong', 'Kelapa Gading', 'Pantai Indah Kapuk', 'Pondok Indah'], rand(1, 3)),
            'unit' => fake()->optional()->bothify('##/##'),
            'featured' => fake()->boolean(30),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Property $property) {
            $count = rand(2, 4);
            $isFirst = true;

            for ($i = 0; $i < $count; $i++) {
                $id = static::$unsplashIds[array_rand(static::$unsplashIds)];
                $path = "https://images.unsplash.com/{$id}?w=800&q=80";

                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $path,
                    'is_primary' => $isFirst,
                ]);

                $isFirst = false;
            }
        });
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }
}
