<?php

namespace App\Livewire;

use App\Models\Banner;
use Livewire\Component;

class BannerComponent extends Component
{
    public function render()
    {
        $banners = Banner::where('status', 1)->inRandomOrder()->limit(10)->get();
        return view('livewire.banner-component', compact('banners'));
    }
}
