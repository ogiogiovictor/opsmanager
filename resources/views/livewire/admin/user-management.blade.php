<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('User Management') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage users: create, edit, delete, search, filter and assign regions') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-end">
        <div class="flex-1 grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-4">
            <flux:input
                wire:model.defer="searchInput"
                :label="__('Search')"
                placeholder="{{ __('Name, email or phone...') }}"
            />

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Level') }}</label>
                <select wire:model="filterLevel" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                    <option value="">{{ __('All Levels') }}</option>
                    @foreach($levels as $lvl)
                        <option value="{{ $lvl }}">{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Role') }}</label>
                <select wire:model="filterRole" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                    <option value="">{{ __('All Roles') }}</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}">{{ $role }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Status') }}</label>
                <select wire:model="filterStatus" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                    <option value="">{{ __('All') }}</option>
                    <option value="active">{{ __('Active') }}</option>
                    <option value="inactive">{{ __('Inactive') }}</option>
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

            <div class="flex items-end gap-2">
                <flux:button variant="filled" class="self-end" icon="magnifying-glass" wire:click="applySearch">
                    {{ __('Search') }}
                </flux:button>
                <flux:button variant="subtle" class="self-end" wire:click="clearSearch">
                    {{ __('Clear') }}
                </flux:button>
                <flux:modal.trigger name="user-form">
                    <flux:button
                        variant="primary"
                        class="self-end"
                        wire:click="create"
                    >
                        {{ __('Create User') }}
                    </flux:button>
                </flux:modal.trigger>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">
            <thead class="bg-neutral-50 dark:bg-neutral-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Email') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Phone') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Level') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Role') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('User Type') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Status') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Regions') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse($users as $user)
                    <tr class="bg-white dark:bg-neutral-800">
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $user->first_name }} {{ $user->last_name }}</div>
                            <div class="text-xs text-neutral-500">{{ $user->name }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->phone }}</td>
                        <td class="px-4 py-3">{{ $user->level }}</td>
                        <td class="px-4 py-3">{{ $user->role }}</td>
                        <td class="px-4 py-3">{{ $user->user_type }}</td>
                        <td class="px-4 py-3">
                            @if($user->active_status)
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/40 dark:text-green-300">{{ __('Active') }}</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-900/40 dark:text-red-300">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach($user->regions as $r)
                                    <span class="inline-flex items-center rounded bg-neutral-200 px-1.5 py-0.5 text-xs dark:bg-neutral-700">
                                        {{ $r->service_center ?: ($r->businesshub ?: $r->region) }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <flux:modal.trigger name="assign-regions">
                                    <flux:button size="sm" variant="filled" wire:click="openAssignRegions({{ $user->id }})">
                                        {{ __('Assign Regions') }}
                                    </flux:button>
                                </flux:modal.trigger>
                                <flux:modal.trigger name="user-form">
                                    <flux:button size="sm" variant="outline" wire:click="edit({{ $user->id }})">
                                        {{ __('Edit') }}
                                    </flux:button>
                                </flux:modal.trigger>
                                <flux:modal.trigger name="confirm-delete">
                                    <flux:button size="sm" variant="danger" wire:click="confirmDelete({{ $user->id }})">
                                        {{ __('Delete') }}
                                    </flux:button>
                                </flux:modal.trigger>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-neutral-500">{{ __('No users found.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

    <!-- Create/Edit User Modal -->
    <flux:modal name="user-form" :show="$errors->isNotEmpty()" focusable class="max-w-3xl">
        <form wire:submit="save" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <flux:input wire:model="first_name" :label="__('First name')" />
                <flux:input wire:model="last_name" :label="__('Last name')" />
                <flux:input wire:model="middle_name" :label="__('Middle name')" />
                @if(! $user_id)
                    <flux:input wire:model="email" :label="__('Email')" type="email" />
                @endif
                <flux:input wire:model="phone" :label="__('Phone')" />
                <flux:input wire:model="address" :label="__('Address')" />
                <flux:input wire:model="city" :label="__('City')" />
                <flux:input wire:model="state" :label="__('State')" />
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Level') }}</label>
                    <select wire:model="level" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                        <option value="">{{ __('Select level') }}</option>
                        @foreach($levels as $lvl)
                            <option value="{{ $lvl }}">{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>
                <flux:input wire:model="role" :label="__('Role')" />
                <flux:input wire:model="user_type" :label="__('User type')" />
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Active status') }}</label>
                    <select wire:model="active_status" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                        <option value="1">{{ __('Active') }}</option>
                        <option value="0">{{ __('Inactive') }}</option>
                    </select>
                </div>
                @if(! $user_id)
                    <flux:input wire:model="password" :label="__('Password')" type="password" />
                @endif
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="filled">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Delete confirmation -->
    <flux:modal name="confirm-delete" focusable class="max-w-lg">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Confirm delete') }}</flux:heading>
            <flux:subheading>{{ __('This action cannot be undone.') }}</flux:subheading>
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="filled">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" wire:click="delete">{{ __('Delete') }}</flux:button>
            </div>
        </div>
    </flux:modal>

    <!-- Assign Regions -->
    <flux:modal name="assign-regions" focusable class="max-w-2xl">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Assign Regions') }}</flux:heading>
            @if($editing)
                <flux:subheading>
                    {{ $editing->name ?: trim(($editing->first_name ?? '') . ' ' . ($editing->last_name ?? '')) }} — {{ $editing->email }}
                </flux:subheading>
            @endif
            <div>
                <label class="block text-sm font-medium mb-1">{{ $this->assignLabel }}</label>
                <select wire:model="selectedRegionIds" multiple size="8" class="w-full rounded-md border border-neutral-300 bg-white p-2 dark:bg-neutral-800 dark:border-neutral-700">
                    @php($mode = $this->assignMode)
                    @foreach($regions as $region)
                        <option value="{{ $region->id }}">
                            @if($mode === 'businesshub')
                                {{ $region->businesshub }}
                            @elseif($mode === 'servicecenter')
                                {{ $region->service_center }}
                            @elseif($mode === 'region')
                                {{ $region->region }}
                            @else
                                {{ $region->region }}@if($region->businesshub) - {{ $region->businesshub }}@endif @if($region->service_center) - {{ $region->service_center }}@endif
                            @endif
                        </option>
                    @endforeach
                </select>
                <p class="mt-2 text-xs text-neutral-500">{{ __('Hold Ctrl/Cmd to select multiple') }}</p>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="filled">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" wire:click="saveAssignedRegions">{{ __('Save') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</section>

