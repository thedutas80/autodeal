<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        $brands = ['Toyota', 'Honda', 'BMW', 'Mercedes', 'Audi', 'Ford', 'Tesla', 'Porsche', 'Mitsubishi', 'Nissan', 'Mazda', 'Hyundai'];
        $models = [
            'Toyota' => ['Camry', 'Corolla', 'RAV4', 'Fortuner', 'Innova'],
            'Honda' => ['Civic', 'CR-V', 'HR-V', 'Accord', 'Brio'],
            'BMW' => ['330i', 'X5', 'M4', '520i', 'X3'],
            'Mercedes' => ['C200', 'E300', 'GLC', 'A200', 'S500'],
            'Audi' => ['A4', 'Q5', 'A6', 'Q3', 'e-tron'],
            'Ford' => ['Mustang', 'Everest', 'Ranger', 'Focus', 'Explorer'],
            'Tesla' => ['Model 3', 'Model Y', 'Model S', 'Model X', 'Cybertruck'],
            'Porsche' => ['911', 'Cayenne', 'Macan', 'Panamera', 'Taycan'],
        ];
        $brand = $this->faker->randomElement($brands);
        $model = $this->faker->randomElement($models[$brand] ?? ['Unknown']);
        $colors = ['White', 'Black', 'Silver', 'Gray', 'Red', 'Blue', 'Green', 'Navy'];
        $transmissions = ['Automatic', 'Manual', 'CVT'];
        $fuelTypes = ['Petrol', 'Diesel', 'Electric', 'Hybrid'];
        $conditions = ['Brand New', 'Certified Pre-Owned', 'Used', 'Excellent', 'Good'];
        $statuses = ['available', 'available', 'available', 'reserved', 'sold'];

        return [
            'stock_code' => 'STK-' . strtoupper(Str::random(6)),
            'brand' => $brand,
            'model' => $model,
            'year' => $this->faker->numberBetween(2018, 2026),
            'price' => $this->faker->numberBetween(15000, 120000),
            'mileage' => $this->faker->numberBetween(0, 80000),
            'color' => $this->faker->randomElement($colors),
            'transmission' => $this->faker->randomElement($transmissions),
            'fuel_type' => $this->faker->randomElement($fuelTypes),
            'engine_cc' => $this->faker->randomElement([1500, 1800, 2000, 2500, 3000, 3500, 4000]),
            'plate_number' => strtoupper($this->faker->bothify('? ?### ???')),
            'condition' => $this->faker->randomElement($conditions),
            'vin' => strtoupper($this->faker->bothify('?????????????????')),
            'description' => $this->faker->paragraph(3),
            'photos' => null,
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
