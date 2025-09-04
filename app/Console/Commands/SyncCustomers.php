<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customers;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class SyncCustomers extends Command
{
    protected $signature = 'customers:sync {--pretend : Fetch but do not write changes}';
    protected $description = 'Sync customers from Prepaid and Postpaid APIs and upsert into database';

    public function handle()
    {
        $this->info('Starting customer sync...');

        $endpoints = [
            'Prepaid'  => 'https://ipay.ibedc.com:7642/api/V4IBEDC_new_account_setup_sync/initiate/get_prepaid_customers',
            'Postpaid' => 'https://ipay.ibedc.com:7642/api/V4IBEDC_new_account_setup_sync/initiate/get_postpaid_customers',
        ];

        $limitPerType = 1000;
        $total = 0;

        foreach ($endpoints as $type => $url) {
            $this->line("Fetching {$type} customers...");

            $page = 1;
            $collected = [];

            while (count($collected) < $limitPerType) {
                try {
                    $response = Http::timeout(60)
                        ->acceptJson()
                        ->withOptions(['verify' => false])
                        ->get($url, ['page' => $page]);
                } catch (\Throwable $e) {
                    $this->error("Failed to call {$type} endpoint: ".$e->getMessage());
                    break;
                }

                if (! $response->ok()) {
                    $this->error("{$type} API responded with status ".$response->status());
                    break;
                }

                $payload = $response->json();

                if (!isset($payload['payload']['data']) || !is_array($payload['payload']['data'])) {
                    $this->error("{$type} API returned unexpected payload structure.");
                    break;
                }

                $data = $payload['payload']['data'];

                if (empty($data)) {
                    break; // no more pages
                }

                foreach ($data as $item) {
                    if (!is_array($item)) continue;
                    $collected[] = $this->mapPayload($item, $type);
                    if (count($collected) >= $limitPerType) break;
                }

                $page++;
            }

            if ($this->option('pretend')) {
                $this->info("[Pretend] Would upsert ".count($collected)." {$type} customers.");
            } else {
                $chunks = array_chunk($collected, 1000);
                foreach ($chunks as $chunk) {
                    Customers::upsert(
                        $chunk,
                        ['account_number', 'meter_number'],
                        array_keys($this->mapPayload([], $type))
                    );
                }
                $this->info("Upserted ".count($collected)." {$type} customers.");
            }

            $total += count($collected);
        }

        $this->info("Customer sync complete. Total processed: {$total}.");
        return Command::SUCCESS;
    }

    protected function mapPayload(array $item, string $type): array
    {
        $get = fn($keys, $default=null) => Arr::first(
            (array) $keys,
            fn($k) => array_key_exists($k, $item)
        ) ? $item[Arr::first((array)$keys, fn($k)=> array_key_exists($k,$item))] : $default;

        $firstName = (string) $get(['first_name','firstname','FirstName','OtherNames'], '');
        $lastName  = (string) $get(['last_name','lastname','LastName','Surname'], '');

        return [
            'account_number' => (string) $get(['account_number','accountNo','AccountNumber','account', "AccountNo"], null),
            'meter_number'   => (string) $get(['meter_number','meterNo','MeterNumber','meter','MeterNo'], null),
            'customer_type'  => $type,
            'account_type'   => (string) $get(['account_type','AcctTypeDesc','AccountType'], null),
            'first_name'     => $firstName ?: null,
            'middle_name'    => (string) $get(['middle_name','middlename','MiddleName'], null) ?: null,
            'last_name'      => $lastName ?: null,
            'phone'          => (string) $get(['phone','Phone','phone_number','msisdn','Mobile','Telephone'], null) ?: null,
            'email'          => (string) $get(['email','Email','EMail'], null) ?: null,
            'address'        => (string) $get(['address','Address','Address1','Address2','ServiceAddress1','ServiceAddress2'], null) ?: null,
            'city'           => (string) $get(['city','City','ServiceAddressCity','town'], null) ?: null,
            'state'          => (string) $get(['state','State','ServiceAddressState'], null) ?: null,
            'lga'            => (string) $get(['lga','LGA'], null) ?: null,
            'lng'            => (float) ($get(['lng','Lon','longitude'], null) ?: 0) ?: null,
            'lat'            => (float) ($get(['lat','Lat','latitude'], null) ?: 0) ?: null,
            'dt_id'          => null,
            'tariff_id'      => (string) $get(['TariffID'], null),
        ];
    }
}
