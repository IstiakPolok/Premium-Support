<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use App\Models\ProductWishlist as WishlistModel;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductWishlistAddRemoveComponent extends Component
{
    public $productId;
    public $isWishlisted = false;

    public function mount($id)
    {
        $this->productId = $id;
        $this->checkIfWishlisted();
    }

    public function checkIfWishlisted()
    {
        $this->isWishlisted = WishlistModel::where('user_id', Auth::id())
            ->where('product_id', $this->productId)
            ->exists();
    }

    public function toggleWishlist()
    {
        if (!$this->productId) {
            session()->flash('error_wishlist', 'Invalid product.');
            return;
        }

        $product = Product::find($this->productId);

        if (!$product) {
            session()->flash('error_wishlist', 'Product not found.');
            return;
        }

        $wishlist = WishlistModel::where('user_id', Auth::id())
            ->where('product_id', $this->productId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $this->isWishlisted = false;
            session()->flash('success_wishlist', 'Removed wishlist!');
        } else {
            WishlistModel::create([
                'user_id' => Auth::id(),
                'product_id' => $this->productId,
            ]);
            $this->isWishlisted = true;
            session()->flash('success_wishlist', 'Add wishlist!');
        }
    }

    public function render()
    {
        return view('livewire.frontend.product-wishlist-add-remove-component', [
            'isWishlisted' => $this->isWishlisted,
        ]);
    }
}
