<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

use App\Services\PlatformApiClient;

trait LoadsWorkspacePages
{
    private function loadRevenue(PlatformApiClient $api, string $accessToken, string $organizationId): void
    {
        $this->financials = $api->financials($accessToken, $organizationId);
        foreach (['commissions', 'agreements'] as $resource) {
            $this->loadWorkspacePage($api, $accessToken, $organizationId, $resource, $this->currentPage($resource));
        }
    }

    /** Refresh once if rows disappeared between requests. Leave authorization to the caller and Platform. */
    private function loadWorkspacePage(PlatformApiClient $api, string $token, string $organizationId, string $resource, int $page): void
    {
        $fetch = fn (int $number): array => match ($resource) {
            'bookings' => $api->bookings($token, $organizationId, $number, status: $this->bookingFilter()),
            'commissions' => $api->commissions($token, $organizationId, $number),
            'agreements' => $api->agreements($token, $organizationId, $number),
            default => throw new \LogicException('Unknown workspace list.'),
        };

        $result = $fetch($page);
        $last = max(1, $result['meta']['last_page']);
        if ($page > $last) {
            $result = $fetch($last);
        }
        $this->assignPage($resource, $result);
        if ($resource === 'bookings') {
            $this->bookingPage = $result['meta']['current_page'];
        }
    }
}
