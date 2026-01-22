<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

class RateLimitService
{
    public function __construct(
        private int $monthlyLimit
    ) {
    }

    public function canGenerate(User $user, ?string $fingerprint = null): bool
    {
        return $this->remaining($user, $fingerprint) > 0;
    }

    public function remaining(User $user, ?string $fingerprint = null): int
    {
        $key = $this->buildKey($user->id, $fingerprint);
        $count = (int) Cache::get($key, 0);

        return max(0, $this->monthlyLimit - $count);
    }

    public function hit(User $user, ?string $fingerprint = null): void
    {
        $key = $this->buildKey($user->id, $fingerprint);
        Cache::increment($key, 1);
        Cache::put($key, Cache::get($key, 1), $this->ttl());
    }

    private function buildKey(int $userId, ?string $fingerprint): string
    {
        $month = CarbonImmutable::now()->format('Y-m');
        $suffix = $fingerprint ? ":{$fingerprint}" : '';

        return "rate_limit:generate:{$userId}:{$month}{$suffix}";
    }

    private function ttl(): int
    {
        $now = CarbonImmutable::now();
        $endOfMonth = $now->endOfMonth()->addDay();

        return $now->diffInSeconds($endOfMonth);
    }
}
