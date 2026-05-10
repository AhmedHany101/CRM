<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Generator as Faker;

class ClientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Client::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name'            => $this->faker->name,
            'phone'           => $this->faker->phoneNumber,
            'country'         => $this->faker->country,
            'city'            => $this->faker->city,
            'subscription_type' => $this->faker->randomElement(['basic', 'premium', 'vip']),
            'address'         => $this->faker->address,
            'governorate'     => $this->faker->state,
            'phone2'          => $this->faker->phoneNumber,
            'landline_number' => $this->faker->phoneNumber,
            'email'           => $this->faker->unique()->safeEmail,
            'book_number'     => $this->faker->numerify('#######'),
            'delegate'        => $this->faker->name,
            'classification1' => $this->faker->word,
            'classification2' => $this->faker->word,
            'classification3' => $this->faker->word,
            'status'          => $this->faker->randomElement(['active', 'inactive']),
            'client_color'    => $this->faker->hexColor,
            'report_color'    => $this->faker->hexColor,
            'fingerprint'     => $this->faker->uuid,
            'code'            => $this->faker->unique()->word,
        ];
    }
}
