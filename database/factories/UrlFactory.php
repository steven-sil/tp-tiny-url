<?php

namespace Database\Factories;

use App\Models\Url;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UrlFactory extends Factory
{
    protected $model = Url::class;

    public function definition(): array
    {
        $url = $this->faker->unique()->url();

        return [
            'url'     => $url,
            'slug'    => Str::slug($url),
            'user_id' => User::query()->inRandomOrder()->first()->id,
        ];
    }
}
