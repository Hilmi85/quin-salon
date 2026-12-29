<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /** Batas percobaan per kombinasi email + IP. */
    private const MAX_PER_EMAIL_IP = 5;

    /**
     * Batas percobaan per alamat email, tanpa bergantung pada IP.
     * Mencegah bypass pembatasan dengan memalsukan X-Forwarded-For
     * pada deployment yang mempercayai proxy.
     */
    private const MAX_PER_EMAIL = 20;

    /**
     * Batas percobaan gagal per alamat IP dalam satu jendela waktu.
     * Mencegah password spraying ke banyak email dari satu sumber.
     */
    private const MAX_PER_IP = 30;

    private const DECAY_SECONDS = 900;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $authenticated = Auth::guard('web')->attemptWhen(
            $this->only('email', 'password'),
            fn (User $user): bool => $user->role?->role_name === 'admin',
            $this->boolean('remember')
        );

        if (! $authenticated) {
            RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS);
            RateLimiter::hit($this->emailThrottleKey(), self::DECAY_SECONDS);
            RateLimiter::hit($this->ipThrottleKey(), self::DECAY_SECONDS);

            Log::warning('admin.login.failed', [
                'email_hash' => $this->emailHash(),
                'ip' => $this->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        RateLimiter::clear($this->emailThrottleKey());
        RateLimiter::clear($this->ipThrottleKey());

        Log::channel('audit')->info('admin.login.success', [
            'user_id' => Auth::id(),
            'ip' => $this->ip(),
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        $perEmailIpBlocked = RateLimiter::tooManyAttempts(
            $this->throttleKey(),
            self::MAX_PER_EMAIL_IP
        );
        $perEmailBlocked = RateLimiter::tooManyAttempts(
            $this->emailThrottleKey(),
            self::MAX_PER_EMAIL
        );
        $perIpBlocked = RateLimiter::tooManyAttempts(
            $this->ipThrottleKey(),
            self::MAX_PER_IP
        );

        if (! $perEmailIpBlocked && ! $perEmailBlocked && ! $perIpBlocked) {
            return;
        }

        event(new Lockout($this));

        $seconds = max(
            $perEmailIpBlocked ? RateLimiter::availableIn($this->throttleKey()) : 0,
            $perEmailBlocked ? RateLimiter::availableIn($this->emailThrottleKey()) : 0,
            $perIpBlocked ? RateLimiter::availableIn($this->ipThrottleKey()) : 0
        );

        Log::warning('admin.login.locked', [
            'email_hash' => $this->emailHash(),
            'ip' => $this->ip(),
            'retry_after_seconds' => $seconds,
        ]);

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }

    /**
     * Kunci pembatas tambahan yang hanya memakai alamat email.
     */
    public function emailThrottleKey(): string
    {
        return 'login-email|'.Str::transliterate(Str::lower($this->string('email')));
    }

    /**
     * Kunci pembatas per alamat IP, tanpa memandang email.
     */
    public function ipThrottleKey(): string
    {
        return 'login-ip|'.$this->ip();
    }

    /**
     * Sidik email untuk log keamanan; nilai mentah tidak ditulis ke log.
     */
    private function emailHash(): string
    {
        return hash('sha256', Str::lower(trim((string) $this->input('email'))));
    }
}
