<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function getProducts()
    {
        return [
            [ 'id' => 1, 'name' => 'Boxy T-Shirt White Men', 'price' => 150000, 'sold' => '1.2k', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 2, 'name' => 'Boxy T-Shirt Black Men', 'price' => 165000, 'sold' => '800+', 'image' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 3, 'name' => 'Premium Oversized Grey', 'price' => 185000, 'sold' => '500+', 'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 4, 'name' => 'Vintage Wash Tee Navy', 'price' => 175000, 'sold' => '300+', 'image' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 5, 'name' => 'Essential White Crew', 'price' => 120000, 'sold' => '2.5k', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=1000&auto=format&fit=crop', 'category' => 'wanita' ],
            [ 'id' => 6, 'name' => 'Midnight Black Heavy', 'price' => 210000, 'sold' => '150+', 'image' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?q=80&w=1000&auto=format&fit=crop', 'category' => 'wanita' ],
            [ 'id' => 7, 'name' => 'Sand Stone Boxy Fit', 'price' => 195000, 'sold' => '450+', 'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=1000&auto=format&fit=crop', 'category' => 'anak' ],
            [ 'id' => 8, 'name' => 'Forest Green Classic', 'price' => 155000, 'sold' => '1.0k', 'image' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?q=80&w=1000&auto=format&fit=crop', 'category' => 'anak' ],
            [ 'id' => 9, 'name' => 'Linen Shirt Beige', 'price' => 220000, 'sold' => '200+', 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 10, 'name' => 'Denim Jacket Blue', 'price' => 350000, 'sold' => '100+', 'image' => 'https://images.unsplash.com/photo-1523205771623-e0faa4d2813d?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 11, 'name' => 'Knitted Sweater White', 'price' => 280000, 'sold' => '300+', 'image' => 'https://images.unsplash.com/photo-1556905055-8f358a7a4bb4?q=80&w=1000&auto=format&fit=crop', 'category' => 'wanita' ],
            [ 'id' => 12, 'name' => 'Summer Dress Floral', 'price' => 320000, 'sold' => '150+', 'image' => 'https://images.unsplash.com/photo-1572804013307-59c85b376d21?q=80&w=1000&auto=format&fit=crop', 'category' => 'wanita' ],
            [ 'id' => 13, 'name' => 'Kids Hoodie Yellow', 'price' => 160000, 'sold' => '400+', 'image' => 'https://images.unsplash.com/photo-1519233909786-90f701550257?q=80&w=1000&auto=format&fit=crop', 'category' => 'anak' ],
            [ 'id' => 14, 'name' => 'Cargo Pants Grey', 'price' => 240000, 'sold' => '500+', 'image' => 'https://images.unsplash.com/photo-1542272454315-4c01d7edca16?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
            [ 'id' => 15, 'name' => 'Silk Blouse Navy', 'price' => 210000, 'sold' => '120+', 'image' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?q=80&w=1000&auto=format&fit=crop', 'category' => 'wanita' ],
            [ 'id' => 16, 'name' => 'Chino Shorts Tan', 'price' => 140000, 'sold' => '600+', 'image' => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?q=80&w=1000&auto=format&fit=crop', 'category' => 'pria' ],
        ];
    }

    public function index()
    {
        $products = $this->getProducts();
        return view('welcome', compact('products'));
    }

    public function products()
    {
        $products = $this->getProducts();
        return view('products', compact('products'));
    }

    public function category($slug)
    {
        $allProducts = $this->getProducts();
        $products = array_values(array_filter($allProducts, function($p) use ($slug) {
            return $p['category'] === strtolower($slug) || $slug === 'baru';
        }));
        
        $categoryName = ucfirst($slug);
        return view('category', compact('products', 'categoryName'));
    }

    public function show($id)
    {
        $allProducts = $this->getProducts();
        $product = collect($allProducts)->firstWhere('id', (int)$id);
        
        if (!$product) abort(404);
        
        return view('product-detail', compact('product'));
    }
}
