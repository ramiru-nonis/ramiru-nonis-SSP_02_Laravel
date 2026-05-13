<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class ProductSearch extends Component
{
    public $search = '';
    public $category = '';

    public function render()
    {
        $query = Product::with('mainImage')->where('status', 'active');

        if ($this->category) {
            $query->where('category', $this->category);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('brand', 'like', '%' . $this->search . '%')
                  ->orWhere('model_name', 'like', '%' . $this->search . '%');
            });
        }

        $products = $query->get();

        return view('livewire.product-search', [
            'products' => $products
        ]);
    }
}
