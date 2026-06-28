<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use Livewire\WithPagination; // Ensure this is imported
use App\Models\Service;

class ServiceComponent extends Component
{
    use WithPagination; // Uncomment this to enable pagination

    public $search = ''; // The search query

    protected $paginationTheme = 'bootstrap'; // Optional: Use Bootstrap for styling

    public function updatingSearch()
    {
        $this->resetPage(); // Reset pagination when search changes
    }

    public function render()
    {
        $services = Service::publiclyVisible()
            ->where(function ($query) {
                $query
                    ->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy('title')
            // ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.frontend.service-component', compact('services'));
    }
}
