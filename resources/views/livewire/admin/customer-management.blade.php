<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Customers') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('View all customers with search, filters and pagination') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-end">
        <div class="flex-1 grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-4">
            <flux:input
                wire:model.defer="searchInput"
                :label="__('Search')"
                placeholder="{{ __('Account number, meter number, name, email...') }}"
            />

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Type') }}</label>
                <select wire:model="filterType" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                    <option value="">{{ __('All') }}</option>
                    <option value="Prepaid">{{ __('Prepaid') }}</option>
                    <option value="Postpaid">{{ __('Postpaid') }}</option>
                </select>
            </div>
        </div>

        <div class="flex items-end gap-2">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Per page') }}</label>
                <select wire:model="perPage" class="w-28 rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                    @foreach([10,25,50,100] as $n)
                        <option value="{{ $n }}">{{ $n }}</option>
                    @endforeach
                </select>
            </div>

            <flux:button variant="filled" class="self-end" icon="magnifying-glass" wire:click="applySearch">
                {{ __('Search') }}
            </flux:button>
            <flux:button variant="subtle" class="self-end" wire:click="clearSearch">
                {{ __('Clear') }}
            </flux:button>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
            <thead class="bg-neutral-50 dark:bg-neutral-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Account') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Meter') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Type') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Phone') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Email') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('City') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('State') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse($customers as $c)
                    <tr class="bg-white dark:bg-neutral-800">
                        <td class="px-4 py-3">{{ $c->account_number }}</td>
                        <td class="px-4 py-3">{{ $c->meter_number }}</td>
                        <td class="px-4 py-3">{{ trim(($c->first_name ?? '').' '.($c->last_name ?? '')) }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full bg-neutral-200 px-2.5 py-0.5 text-xs dark:bg-neutral-700">{{ $c->customer_type }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $c->phone }}</td>
                        <td class="px-4 py-3">{{ $c->email }}</td>
                        <td class="px-4 py-3">{{ $c->city }}</td>
                        <td class="px-4 py-3">{{ $c->state }}</td>
                        <td class="px-4 py-3 text-right">
                            <flux:modal.trigger name="view-customer">
                                <flux:button size="sm" variant="outline" wire:click="openView({{ $c->id }})">{{ __('View') }}</flux:button>
                            </flux:modal.trigger>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-neutral-500">{{ __('No customers found.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $customers->links() }}</div>

    <!-- View Customer Modal -->
    <flux:modal name="view-customer" focusable class="max-w-3xl">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Customer Details') }}</flux:heading>
            @if($viewing)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Account Number') }}</div>
                        <div class="font-medium">{{ $viewing->account_number }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Meter Number') }}</div>
                        <div class="font-medium">{{ $viewing->meter_number }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Customer Type') }}</div>
                        <div class="font-medium">{{ $viewing->customer_type }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Account Type') }}</div>
                        <div class="font-medium">{{ $viewing->account_type }}</div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="text-xs text-neutral-500">{{ __('Name') }}</div>
                        <div class="font-medium">{{ trim(($viewing->first_name ?? '').' '.($viewing->middle_name ?? '').' '.($viewing->last_name ?? '')) }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Phone') }}</div>
                        <div class="font-medium">{{ $viewing->phone }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Email') }}</div>
                        <div class="font-medium">{{ $viewing->email }}</div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="text-xs text-neutral-500">{{ __('Address') }}</div>
                        <div class="font-medium">{{ $viewing->address }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('City') }}</div>
                        <div class="font-medium">{{ $viewing->city }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('State') }}</div>
                        <div class="font-medium">{{ $viewing->state }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('LGA') }}</div>
                        <div class="font-medium">{{ $viewing->lga }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Longitude') }}</div>
                        <div class="font-medium">{{ $viewing->lng }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Latitude') }}</div>
                        <div class="font-medium">{{ $viewing->lat }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('DT ID') }}</div>
                        <div class="font-medium">{{ $viewing->dt_id }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-neutral-500">{{ __('Tariff ID') }}</div>
                        <div class="font-medium">{{ $viewing->tariff_id }}</div>
                    </div>
                </div>
            @else
                <div class="text-neutral-500">{{ __('No customer selected.') }}</div>
            @endif
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="filled">{{ __('Close') }}</flux:button>
                </flux:modal.close>
            </div>
        </div>
    </flux:modal>
</section>

