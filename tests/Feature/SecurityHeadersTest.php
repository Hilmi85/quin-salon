<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

test('public responses include security headers', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Permissions-Policy');
    $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
    $response->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');
    $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
    $response->assertHeader('Content-Security-Policy');
    $response->assertHeaderMissing('X-Powered-By');

    expect((string) $response->headers->get('Content-Security-Policy'))
        ->toContain("frame-ancestors 'none'")
        ->toContain("script-src-attr 'none'");
});

test('admin login page includes security headers', function () {
    $response = $this->get('/admin/login');

    $response->assertOk();
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('Content-Security-Policy');
    $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
    $response->assertHeaderMissing('X-Powered-By');
});

test('admin content security policy does not allow unsafe eval', function () {
    $admin = User::factory()->create([
        'role_id' => \App\Models\Role::create([
            'role_name' => 'admin',
            'description' => 'Administrator',
        ])->id,
    ]);

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk();
    $csp = (string) $response->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("script-src 'self'")
        ->toContain("style-src 'self'")
        ->not->toContain('unsafe-inline')
        ->not->toContain('unsafe-eval');
});

test('admin search input is escaped in html attribute context', function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();

    $payload = '<script>alert("xss-probe")</script>';

    $this->actingAs($admin)
        ->get('/admin/categories?search='.urlencode($payload))
        ->assertOk()
        ->assertDontSee($payload, false)
        ->assertSee('&lt;script&gt;alert(&quot;xss-probe&quot;)&lt;/script&gt;', false);
});

test('password reset request does not reveal whether email exists', function () {
    Notification::fake();

    $unknown = $this->from('/forgot-password')
        ->post('/forgot-password', ['email' => 'tidak-ada@example.test']);
    $unknown->assertSessionHas('status', __('passwords.sent'));
    $unknown->assertSessionHasNoErrors();

    $user = User::factory()->create();
    $known = $this->from('/forgot-password')
        ->post('/forgot-password', ['email' => $user->email]);
    $known->assertSessionHas('status', __('passwords.sent'));
    $known->assertSessionHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class);
});
