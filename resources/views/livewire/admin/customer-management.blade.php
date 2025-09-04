<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Customers') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('View all customers with search, filters and pagination') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

   

    <div class="mb-4 flex flex-wrap gap-3 items-end">
        <!-- Search Input -->
        <div class="w-72">
            <flux:input
                wire:model.defer="searchInput"
                :label="__('Search')"
                placeholder="{{ __('Account / Meter / Name') }}"
            />
        </div>

        <!-- Type Dropdown -->
        <div class="w-60">
            <label class="block text-sm font-medium mb-1">{{ __('Type') }}</label>
            <select wire:model="filterType" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                <option value="">{{ __('All') }}</option>
                <option value="Prepaid">{{ __('Prepaid') }}</option>
                <option value="Postpaid">{{ __('Postpaid') }}</option>
            </select>
        </div>

        <!-- Per Page Dropdown -->
        <div class="w-40">
            <label class="block text-sm font-medium mb-1">{{ __('Per page') }}</label>
            <select wire:model="perPage" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                @foreach([10,25,50,100] as $n)
                    <option value="{{ $n }}">{{ $n }}</option>
                @endforeach
            </select>
        </div>

        <!-- Buttons -->
       <div class="flex flex-col">
            <label class="block text-sm font-medium mb-1 invisible">Actions</label>
            <div class="flex gap-2">
                <flux:button variant="filled" icon="magnifying-glass" wire:click="applySearch">
                    {{ __('Search') }}
                </flux:button>
                <flux:button variant="subtle" wire:click="clearSearch">
                    {{ __('Clear') }}
                </flux:button>
            </div>
        </div>

    </div>




  

<div class="w-full overflow-x-auto rounded-xl border border-gray-300 shadow-md">
    <table class="w-full table-auto border-collapse">
        <!-- Table Head -->
        <thead>
            <tr style="background-color:black; color:white">
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Account</th>
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Meter</th>
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Name</th>
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Type</th>
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Phone</th>
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Email</th>
                <!-- <th class="bg-gray-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">City</th> -->
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">State</th>
                <th class="bg-black-200 dark:bg-gray-800 px-4 py-3 text-left text-sm font-semibold uppercase tracking-wide border border-gray-300 dark:border-gray-600">Actions</th>
            </tr>
        </thead>

        <!-- Table Body -->
        <tbody>
            @forelse($customers as $c)
                <tr class="hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ $c->account_number }}</td>
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ $c->meter_number }}</td>
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ trim(($c->first_name ?? '').' '.($c->last_name ?? '')) }}</td>
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600">
                        @if(strtolower($c->customer_type) === 'prepaid')
                            <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold dark:bg-green-900 dark:text-green-300">
                                {{ $c->customer_type }}
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-purple-100 text-purple-700 px-2.5 py-0.5 text-xs font-semibold dark:bg-purple-900 dark:text-purple-300">
                                {{ $c->customer_type }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ $c->phone }}</td>
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ $c->email }}</td>
                    <!-- <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ $c->city }}</td> -->
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-sm">{{ $c->state }}</td>
                    <td class="px-4 py-3 border border-gray-300 dark:border-gray-600 text-right">
                        <flux:modal.trigger name="view-customer">
                            <flux:button size="sm" variant="outline" class="hover:bg-blue-600 hover:text-white transition" wire:click="openView({{ $c->id }})">
                                View
                            </flux:button>
                        </flux:modal.trigger>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">No customers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $customers->links() }}
</div>


 
  <!-- View Customer Modal -->
    <flux:modal name="view-customer" focusable class="max-w-3xl">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Customer Details') }}</flux:heading>
            <hr/><br/>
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