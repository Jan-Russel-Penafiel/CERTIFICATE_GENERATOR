<?php

use App\Models\Certificate;
use App\Models\CertificateTemplate;
use App\Models\User;
use Database\Seeders\CertificateTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('requires authentication for the dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('creates a certificate from validated form data', function () {
    $user = User::factory()->create();
    $template = CertificateTemplate::factory()->create([
        'name' => 'Classic Gold',
        'slug' => 'classic-gold',
    ]);

    $response = $this->actingAs($user)->post(route('certificates.store'), [
        'certificate_template_id' => $template->id,
        'recipient_name' => 'Maria Santos',
        'event_title' => 'Community Leadership Forum',
        'issued_on' => '2026-05-26',
        'description' => 'Presented for completing the leadership program.',
        'layout' => 'classic',
        'font_family' => 'serif',
        'background_color' => '#F8F5EF',
        'border_color' => '#D4AF37',
        'accent_color' => '#D4AF37',
        'text_color' => '#1F2933',
    ]);

    $certificate = Certificate::query()->firstOrFail();

    $response->assertRedirect(route('certificates.show', $certificate));
    $this->assertDatabaseHas('certificates', [
        'user_id' => $user->id,
        'recipient_name' => 'Maria Santos',
        'event_title' => 'Community Leadership Forum',
    ]);

    $this->actingAs($user)
        ->get(route('certificates.show', $certificate))
        ->assertOk()
        ->assertSee('Maria Santos')
        ->assertSee($certificate->certificate_number);
});

it('lists the seeded certificate template catalog', function () {
    $this->seed(CertificateTemplateSeeder::class);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('templates.index'))
        ->assertOk()
        ->assertSee('Choose from 12 certificate templates')
        ->assertSee('Platinum Crest')
        ->assertSee('Botanical Sage')
        ->assertSee('Copper Modern')
        ->assertSee('Indigo Academic')
        ->assertSee('Sunrise Achievement');

    expect(CertificateTemplate::query()->active()->count())->toBe(12);
});

it('exports an owned certificate as an svg image', function () {
    $user = User::factory()->create();
    $certificate = Certificate::factory()->for($user)->create([
        'recipient_name' => 'Jose Reyes',
    ]);

    $response = $this->actingAs($user)->get(route('certificates.download.image', $certificate));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('image/svg+xml');
    $response->assertSee('<svg', false);
    $response->assertSee('Jose Reyes');
    $response->assertDontSee('>AW<', false);
    $response->assertDontSee('>EX<', false);
    $response->assertDontSee('>AC<', false);
    $response->assertDontSee('>MT<', false);
    $response->assertDontSee('>DS<', false);
    $response->assertDontSee('>OK<', false);
    $response->assertDontSee('>RH<', false);
});

it('exports an owned certificate as a pdf download', function () {
    $user = User::factory()->create();
    $certificate = Certificate::factory()->for($user)->create([
        'recipient_name' => 'Ana Cruz',
    ]);

    $response = $this->actingAs($user)->get(route('certificates.download.pdf', $certificate));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
    expect($response->headers->get('content-disposition'))->toContain('.pdf');
    expect(preg_match_all('/\/Type\s*\/Page(?!s)/', $response->getContent()))->toBe(1);
    expect($response->getContent())->toContain('/Count 1');
});

it('prevents users from viewing another users certificate', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $certificate = Certificate::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->get(route('certificates.show', $certificate))
        ->assertForbidden();
});

it('serves uploaded certificate assets only to the owning user', function () {
    Storage::fake('public');

    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $path = "certificates/{$owner->id}/logo.png";

    Storage::disk('public')->put($path, 'fake-image');

    $this->actingAs($owner)
        ->get(route('certificate-assets.show', ['path' => $path]))
        ->assertOk()
        ->assertSee('fake-image');

    $this->actingAs($otherUser)
        ->get(route('certificate-assets.show', ['path' => $path]))
        ->assertForbidden();
});
