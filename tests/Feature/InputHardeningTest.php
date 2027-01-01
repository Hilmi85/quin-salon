<?php

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

test('catalog ignores array query parameters instead of failing', function () {
    $this->get('/katalog?q[]=x&sort[]=y&type[]=z&page[]=2')
        ->assertOk();

    $this->get('/katalog?q[]=x')
        ->assertOk();
});

test('query string values are bounded in length and trimmed', function () {
    $long = str_repeat('a', 250);

    expect(\App\Support\QueryString::string(
        \Illuminate\Http\Request::create('/katalog?q='.urlencode('  '.$long.'  '), 'GET'),
        'q'
    ))->toBe(str_repeat('a', 100));

    $this->get('/katalog?q='.urlencode($long))->assertOk();
});

test('reset password endpoint returns the same error for known and unknown emails', function () {
    $user = User::factory()->create();

    $payload = fn (string $email): array => [
        'token' => 'token-palsu',
        'email' => $email,
        'password' => 'PasswordBaru#123',
        'password_confirmation' => 'PasswordBaru#123',
    ];
    $message = 'Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';

    $known = $this->from('/reset-password/token-palsu')
        ->post('/reset-password', $payload($user->email));
    $known->assertSessionHasErrors(['email' => $message]);

    $unknown = $this->from('/reset-password/token-palsu')
        ->post('/reset-password', $payload('tidak-ada@example.test'));
    $unknown->assertSessionHasErrors(['email' => $message]);
});

test('forgot password requests are rate limited per IP', function () {
    for ($i = 1; $i <= 6; $i++) {
        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => "qa{$i}@example.test"])
            ->assertRedirect('/forgot-password');
    }

    $this->from('/forgot-password')
        ->post('/forgot-password', ['email' => 'qa7@example.test'])
        ->assertStatus(429);
});

test('login rate limit cannot be bypassed by rotating X-Forwarded-For', function () {
    $email = 'qa-brute@example.test';
    $emailKey = 'login-email|'.$email;

    RateLimiter::clear($emailKey);
    $throttlePrefix = trim(\Illuminate\Support\Str::before(
        __('auth.throttle', ['seconds' => 'N', 'minutes' => 'N']),
        'N'
    ));

    $blocked = null;

    for ($i = 1; $i <= 21; $i++) {
        $response = $this->withHeaders([
            'X-Forwarded-For' => '203.0.113.'.$i,
        ])->from('/admin/login')->post('/admin/login', [
            'email' => $email,
            'password' => 'salah-'.$i,
        ]);

        $errors = session('errors');
        $message = $errors ? (string) $errors->first('email') : '';

        if (str_contains($message, $throttlePrefix)) {
            $blocked = $i;
            break;
        }

        $response->assertSessionHasErrors('email');
    }

    expect($blocked)->not->toBeNull();
    expect($blocked)->toBeLessThanOrEqual(21);

    RateLimiter::clear($emailKey);
    RateLimiter::clear($email.'|203.0.113.1');
});
