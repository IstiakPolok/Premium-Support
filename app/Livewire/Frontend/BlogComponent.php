<?php

namespace App\Livewire\Frontend;

use App\Models\Blog;
use Livewire\WithPagination;
use Livewire\Component;

class BlogComponent extends Component
{
    use WithPagination; // Uncomment this to enable pagination

    public $search = ''; // The search query

    public function updatingSearch()
    {
        $this->resetPage(); // Reset pagination when search changes
    }

    public function render()
    {
        $blogs = Blog::query()->where('status', 1)
            ->where('title', 'like', '%' . $this->search . '%')
            ->orWhere('description', 'like', '%' . $this->search . '%') // Adjust as needed
            ->orderBy('created_at', 'desc')
            ->paginate(16);

        return view('livewire.frontend.blog-component', compact('blogs'));
    }
}
