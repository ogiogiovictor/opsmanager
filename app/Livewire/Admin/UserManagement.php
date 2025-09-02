<?php

namespace App\Livewire\Admin;

use App\Models\Region;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $searchInput = '';
    public int $perPage = 10;

    public ?string $filterLevel = null; // 'HQ','Region','BusinessHub','ServiceCenter'
    public ?string $filterRole = null;
    public ?string $filterStatus = null; // 'active'|'inactive'|null

    public bool $showingForm = false;
    public bool $showingDelete = false;
    public bool $showingAssignRegions = false;

    public ?User $editing = null;

    // Form fields
    public ?int $user_id = null;
    public ?string $level = null;
    public ?string $role = null;
    public ?string $user_type = null;
    public ?string $first_name = null;
    public ?string $middle_name = null;
    public ?string $last_name = null;
    public ?string $phone = null;
    public ?string $email = null;
    public ?string $address = null;
    public ?string $city = null;
    public ?string $state = null;
    public bool $active_status = true;
    public ?string $password = null; // only for create or optional on update

    // Regions assignment
    public array $selectedRegionIds = [];
    public $availableRegions = [];
    public string $assignLabel = 'Regions';
    public string $assignMode = 'all'; // region|businesshub|servicecenter|all

    protected function rules(): array
    {
        $rules = [
            'level' => ['nullable', Rule::in(['HQ','Region','BusinessHub','ServiceCenter'])],
            'role' => ['nullable','string','max:255'],
            'user_type' => ['nullable','string','max:255'],
            'first_name' => ['nullable','string','max:255'],
            'middle_name' => ['nullable','string','max:255'],
            'last_name' => ['nullable','string','max:255'],
            'phone' => ['nullable','string','max:255'],
            'address' => ['nullable','string','max:255'],
            'city' => ['nullable','string','max:255'],
            'state' => ['nullable','string','max:255'],
            'active_status' => ['boolean'],
        ];

        // On create, email and password are required; on edit, they are not part of this form
        if (! $this->user_id) {
            $rules['email'] = ['required', 'email', 'max:255', Rule::unique(User::class, 'email')];
            $rules['password'] = ['required', 'string', 'min:8'];
        }

        return $rules;
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatedFilterLevel(): void { $this->resetPage(); }
    public function updatedFilterRole(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedPerPage(): void { $this->resetPage(); }

    public function mount(): void
    {
        $this->searchInput = $this->search;
    }

    public function applySearch(): void
    {
        $this->search = trim((string) $this->searchInput);
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->searchInput = '';
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showingForm = true;
    }

    public function edit(int $id): void
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->editing = $user;

        $this->user_id = $user->id;
        $this->level = $user->level;
        $this->role = $user->role;
        $this->user_type = $user->user_type;
        $this->first_name = $user->first_name;
        $this->middle_name = $user->middle_name;
        $this->last_name = $user->last_name;
        $this->phone = $user->phone;
        $this->email = $user->email;
        $this->address = $user->address;
        $this->city = $user->city;
        $this->state = $user->state;
        $this->active_status = (bool) $user->active_status;
        $this->password = null; // don't prefill

        $this->showingForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        if (! $this->user_id) {
            // compute name only on create
            $name = trim(($data['first_name'] ?? '').' '.($data['last_name'] ?? '')) ?: ($data['email'] ?? '');
            $data['name'] = $name;
        }

        // Password only considered if present (create)
        if (array_key_exists('password', $data) && !empty($data['password'])) {
            // User model casts will hash
            $data['password'] = $data['password'];
        } else {
            unset($data['password']);
        }

        if ($this->user_id) {
            $user = User::findOrFail($this->user_id);
            $user->fill($data);
            $user->save();
        } else {
            $user = new User($data);
            // ensure password exists for new user
            if (!array_key_exists('password', $data) || empty($data['password'])) {
                $user->password = Hash::make(str()->random(12));
            }
            $user->save();
        }

        $this->dispatch('user-saved');
        $this->showingForm = false;
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $this->editing = User::findOrFail($id);
        $this->showingDelete = true;
    }

    public function delete(): void
    {
        if ($this->editing) {
            $this->editing->delete();
        }

        // Close the confirmation modal after successful delete
        $this->dispatch('close-modal', name: 'confirm-delete');

        $this->showingDelete = false;
        $this->editing = null;
    }

    public function openAssignRegions(int $id): void
    {
        $this->editing = User::with('regions')->findOrFail($id);
        $this->selectedRegionIds = $this->editing->regions->pluck('id')->all();

        // Build availableRegions strictly based on the edited user's level
        $levelRaw = (string) $this->editing->level;
        $normalized = strtolower(trim(str_replace([' ', '-'], '', $levelRaw)));

        $query = Region::query();
        $this->assignLabel = __('Regions');

        if ($normalized === 'region') {
            // Build options from distinct region values, using a representative id per region
            $this->availableRegions = Region::query()
                ->selectRaw('MIN(id) as id, region')
                ->whereNotNull('region')
                ->where('region', '<>', '')
                ->groupBy('region')
                ->orderBy('region')
                ->get();
            $this->assignLabel = __('Regions');
            $this->assignMode = 'region';
        } elseif ($normalized === 'businesshub') {
            // Build options from distinct (region, businesshub) pairs, using a representative id per pair
            $this->availableRegions = Region::query()
                ->selectRaw('MIN(id) as id, region, businesshub')
                ->whereNotNull('businesshub')
                ->where('businesshub', '<>', '')
                ->groupBy('region', 'businesshub')
                ->orderBy('businesshub')
                ->orderBy('region')
                ->get();
            $this->assignLabel = __('Business Hubs');
            $this->assignMode = 'businesshub';
        } elseif ($normalized === 'servicecenter') {
            // Service centers are row-level already
            $this->availableRegions = Region::query()
                ->select('id', 'region', 'businesshub', 'service_center')
                ->whereNotNull('service_center')
                ->where('service_center', '<>', '')
                ->orderBy('service_center')
                ->orderBy('businesshub')
                ->orderBy('region')
                ->get();
            $this->assignLabel = __('Service Centers');
            $this->assignMode = 'servicecenter';
        } else {
            // HQ (or anything else) sees everything
            $this->availableRegions = Region::query()
                ->orderBy('region')
                ->orderBy('businesshub')
                ->orderBy('service_center')
                ->get();
            $this->assignLabel = __('All Locations');
            $this->assignMode = 'all';
        }

        // Ensure preselected IDs are limited to the available set
        $allowedIds = $this->availableRegions->pluck('id')->all();
        $this->selectedRegionIds = array_values(array_intersect($this->selectedRegionIds, $allowedIds));

        $this->showingAssignRegions = true;
    }

    public function saveAssignedRegions(): void
    {
        if ($this->editing) {
            $finalIds = [];

            foreach ((array) $this->selectedRegionIds as $id) {
                $row = Region::find($id);
                if (! $row) {
                    continue;
                }

                // Map selected option to a canonical row id depending on level
                if ($this->assignMode === 'region') {
                    // Ensure a region-only row exists
                    $canonical = Region::firstOrCreate([
                        'region' => $row->region,
                        'businesshub' => null,
                        'service_center' => null,
                    ]);
                } elseif ($this->assignMode === 'businesshub') {
                    // Ensure a hub-only row exists
                    $canonical = Region::firstOrCreate([
                        'region' => $row->region,
                        'businesshub' => $row->businesshub,
                        'service_center' => null,
                    ]);
                } elseif ($this->assignMode === 'servicecenter') {
                    // Use the exact service center row
                    $canonical = $row;
                } else {
                    // HQ or unknown mode: respect the specific row; if it has no hub/center it's fine
                    if (!empty($row->service_center)) {
                        $canonical = $row;
                    } elseif (!empty($row->businesshub)) {
                        $canonical = Region::firstOrCreate([
                            'region' => $row->region,
                            'businesshub' => $row->businesshub,
                            'service_center' => null,
                        ]);
                    } else {
                        $canonical = Region::firstOrCreate([
                            'region' => $row->region,
                            'businesshub' => null,
                            'service_center' => null,
                        ]);
                    }
                }

                $finalIds[] = $canonical->id;
            }

            $finalIds = array_values(array_unique($finalIds));
            $this->editing->regions()->sync($finalIds);
        }

        $this->showingAssignRegions = false;
        $this->editing = null;
        $this->selectedRegionIds = [];
    }

    public function resetForm(): void
    {
        $this->reset([
            'user_id','level','role','user_type','first_name','middle_name','last_name','phone','email','address','city','state','active_status','password'
        ]);
        $this->active_status = true;
        $this->editing = null;
        $this->resetValidation();
    }

    public function render()
    {
        $query = User::query()->with('regions');

        if ($this->search !== '') {
            $s = '%'.$this->search.'%';
            $query->where(function ($q) use ($s) {
                $q->where('name','like',$s)
                  ->orWhere('email','like',$s)
                  ->orWhere('phone','like',$s)
                  ->orWhere('first_name','like',$s)
                  ->orWhere('last_name','like',$s);
            });
        }

        if ($this->filterLevel) {
            $query->where('level', $this->filterLevel);
        }
        if ($this->filterRole) {
            $query->where('role', $this->filterRole);
        }
        if ($this->filterStatus) {
            $query->where('active_status', $this->filterStatus === 'active');
        }

        $users = $query->orderBy('name')->paginate($this->perPage);

        $levels = ['HQ','Region','BusinessHub','ServiceCenter'];
        $roles = User::query()
            ->whereNotNull('role')
            ->distinct()
            ->orderBy('role')
            ->pluck('role')
            ->all();

        $regions = collect($this->availableRegions);

        return view('livewire.admin.user-management', compact('users','levels','roles','regions'))
            ->layout('components.layouts.app', ['title' => __('User Management')]);
    }
}

