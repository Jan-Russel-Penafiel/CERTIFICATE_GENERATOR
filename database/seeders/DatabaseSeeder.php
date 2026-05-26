<?php

namespace Database\Seeders;

use App\Models\CertificateTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CertificateTemplateSeeder::class);

        $user = User::query()->updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => 'password',
            ],
        );

        $template = CertificateTemplate::query()->where('slug', 'classic-gold')->first();

        if (! $user->certificates()->where('event_title', 'Leadership Excellence Workshop')->exists()) {
            $user->certificates()->create([
                'certificate_template_id' => $template?->id,
                'recipient_name' => 'Juan Dela Cruz',
                'event_title' => 'Leadership Excellence Workshop',
                'issued_on' => now()->toDateString(),
                'description' => 'Presented in recognition of successful completion and outstanding participation.',
            ] + config('certificates.default_design'));
        }
    }
}
