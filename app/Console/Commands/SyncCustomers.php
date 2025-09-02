<?php

namespace App\Console\Commands;

use App\Models\Customer;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SyncCustomers extends Command
{
    protected $signature = 'customers:sync {--pretend : Fetch but do not write changes}';

    protected $description = 'Sync customers from Prepaid and Postpaid APIs and upsert into database';

    public function handle(): int
    {
        $this->info('Starting customer sync...');

        $endpoints = [
            'Prepaid' => 'https://ipay.ibedc.com:7642/api/V4IBEDC_new_account_setup_sync/initiate/get_prepaid_customers',
            'Postpaid' => 'https://ipay.ibedc.com:7642/api/V4IBEDC_new_account_setup_sync/initiate/get_postpaid_customers',
        ];

        $total = 0;
        foreach ($endpoints as $type => $url) {
            $this->line("Fetching {$type} customers...");
            try {
                $response = Http::timeout(60)->acceptJson()->get($url);
            } catch (\Throwable $e) {
                $this->error("Failed to call {$type} endpoint: ".$e->getMessage());
                continue;
            }

            if (! $response->ok()) {
                $this->error("{$type} API responded with status ".$response->status());
                continue;
            }

            $payload = $response->json();
            if (! is_array($payload)) {
                $this->error("{$type} API returned unexpected payload.");
                continue;
            }

            $rows = [];
            foreach ($payload as $item) {
                if (! is_array($item)) continue;

                $rows[] = $this->mapPayload($item, $type);
            }

            if ($this->option('pretend')) {
                $this->info("[Pretend] Would upsert ".count($rows)." {$type} customers.");
            } else {
                // Upsert by composite key (account_number, meter_number)
                $chunks = array_chunk($rows, 1000);
                foreach ($chunks as $chunk) {
                    Customer::upsert(
                        $chunk,
                        ['account_number', 'meter_number'], // conflict target
                        array_keys($this->mapPayload([], $type)) // columns to update
                    );
                }
                $this->info("Upserted ".count($rows)." {$type} customers.");
            }

            $total += count($rows);
        }

        $this->info("Customer sync complete. Total processed: {$total}.");
        return Command::SUCCESS;
    }

    protected function mapPayload(array $item, string $type): array
    {
        // Flexible mapping in case keys differ across APIs
        $get = fn($keys, $default=null) => Arr::first((array) $keys, fn($k) => array_key_exists($k, $item)) ? $item[Arr::first((array)$keys, fn($k)=> array_key_exists($k,$item))] : $default;

        $firstName = (string) $get(['first_name','firstname','FirstName','firstName'], '');
        $lastName  = (string) $get(['last_name','lastname','LastName','lastName'], '');

        return [
            // Identifiers
            'account_number' => (string) $get(['account_number','accountNo','AccountNumber','account'], null),
            'meter_number'   => (string) $get(['meter_number','meterNo','MeterNumber','meter'], null),
            // Types
            'customer_type'  => $type,
            'account_type'   => (string) $get(['account_type','AccountType'], null),
            // Names/contact
            'first_name'     => $firstName ?: null,
            'middle_name'    => (string) $get(['middle_name','middlename','MiddleName'], null) ?: null,
            'last_name'      => $lastName ?: null,
            'phone'          => (string) $get(['phone','Phone','phone_number','msisdn'], null) ?: null,
            'email'          => (string) $get(['email','Email'], null) ?: null,
            // Address
            'address'        => (string) $get(['address','Address'], null) ?: null,
            'city'           => (string) $get(['city','City','town'], null) ?: null,
            'state'          => (string) $get(['state','State'], null) ?: null,
            'lga'            => (string) $get(['lga','LGA'], null) ?: null,
            // Coordinates
            'lng'            => (float) ($get(['lng','Lon','longitude'], null) ?: 0) ?: null,
            'lat'            => (float) ($get(['lat','Lat','latitude'], null) ?: 0) ?: null,
            // Foreign refs (placeholders for now)
            'dt_id'          => null,
            'tariff_id'      => null,
        ];
    }
}

