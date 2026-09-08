<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Validation\ValidationException;

class WhmcsLeadSyncService
{
    public function __construct(private readonly WhmcsDomainApiClient $whmcs) {}

    public function sync(Lead $lead): Lead
    {
        if (! $lead->whmcs_client_id) throw ValidationException::withMessages(['whmcs_client_id' => 'Link a WHMCS client before synchronization.']);
        $response = $this->whmcs->call('GetClientsDetails', ['clientid' => $lead->whmcs_client_id, 'stats' => false]);
        $client = $response['client'] ?? $response;
        $name = trim(($client['firstname'] ?? '').' '.($client['lastname'] ?? ''));
        $lead->update(array_filter([
            'name' => $name ?: null, 'company_name' => $client['companyname'] ?? null, 'email' => $client['email'] ?? null,
            'phone' => $client['phonenumber'] ?? null, 'country_code' => isset($client['countrycode']) ? strtoupper((string) $client['countrycode']) : null,
            'whmcs_synced_at' => now(),
        ], fn ($value) => $value !== null && $value !== ''));
        return $lead->fresh();
    }
}
