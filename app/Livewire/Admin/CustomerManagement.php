<?php

namespace App\Livewire\Admin;

use Livewire\Component;

use App\Models\Customers;
use Livewire\WithPagination;


class CustomerManagement extends Component
{
     use WithPagination;

    public string $search = '';
    public string $searchInput = '';
    public ?string $filterType = null; // Prepaid|Postpaid|null
    public int $perPage = 10;

    public ?Customers $viewing = null;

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

     public function openView(int $id): void
    {
        $this->viewing = Customers::findOrFail($id);
    }

    public function updatedFilterType(): void { $this->resetPage(); }
    public function updatedPerPage(): void { $this->resetPage(); }



    public function render()
    {
        $query = Customers::query();

        if ($this->search !== '') {
            $s = '%'.$this->search.'%';
            $query->where(function ($q) use ($s) {
                $q->where('account_number','like',$s)
                  ->orWhere('meter_number','like',$s)
                  ->orWhere('first_name','like',$s)
                  ->orWhere('last_name','like',$s)
                  ->orWhere('email','like',$s)
                  ->orWhere('phone','like',$s)
                  ->orWhere('address','like',$s)
                  ->orWhere('city','like',$s)
                  ->orWhere('state','like',$s);
            });
        }

        if ($this->filterType) {
            $query->where('customer_type', $this->filterType);
        }

        $customers = $query->orderBy('created_at')->paginate($this->perPage);

        return view('livewire.admin.customer-management', compact('customers'))
         ->layout('components.layouts.app', ['title' => __('Customers')]);
    }
}
