<?php

namespace Database\Factories;

use App\Models\CertificateTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Certificate>
 */
class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return array_merge(config('certificates.default_design'), [
            'user_id' => User::factory(),
            'certificate_template_id' => CertificateTemplate::factory(),
            'recipient_name' => fake()->name(),
            'event_title' => fake()->sentence(3),
            'issued_on' => fake()->date(),
            'description' => fake()->sentence(12),
        ]);
    }
}
