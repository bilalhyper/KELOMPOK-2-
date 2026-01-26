<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class ProductController extends Controller
{
    private function getProducts()
    {
        return [
            // TRAIL
            [ 'id' => 1, 'name' => 'TRAIL HONDA CRF 150', 'price' => 225000, 'price_weekend' => 250000, 'price_weekday' => 225000, 'sold' => 'New', 'image' => 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=1000&auto=format&fit=crop', 'category' => 'trail' ],
            [ 'id' => 2, 'name' => 'KAWASAKI KLX 150', 'price' => 225000, 'price_weekend' => 250000, 'price_weekday' => 225000, 'sold' => 'Popular', 'image' => 'https://images.unsplash.com/photo-1444491741275-3747c53c99b4?q=80&w=1000&auto=format&fit=crop', 'category' => 'trail' ],
            [ 'id' => 3, 'name' => 'HUSQVARNA TE 300', 'price' => 450000, 'price_weekend' => 500000, 'price_weekday' => 450000, 'sold' => 'Premium', 'image' => 'https://images.unsplash.com/photo-1614165939020-f71f0683a30c?q=80&w=1000&auto=format&fit=crop', 'category' => 'trail' ],
            [ 'id' => 4, 'name' => 'YAMAHA WR 155 R', 'price' => 230000, 'price_weekend' => 260000, 'price_weekday' => 230000, 'sold' => 'New', 'image' => 'https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?q=80&w=1000&auto=format&fit=crop', 'category' => 'trail' ],
            [ 'id' => 11, 'name' => 'KTM 350 EXC-F', 'price' => 480000, 'price_weekend' => 550000, 'price_weekday' => 480000, 'sold' => 'Special', 'image' => 'https://images.unsplash.com/photo-1588666309990-268388baa872?q=80&w=1000&auto=format&fit=crop', 'category' => 'trail' ],
            [ 'id' => 12, 'name' => 'SHERCO 300 SE', 'price' => 460000, 'price_weekend' => 520000, 'price_weekday' => 460000, 'sold' => 'New', 'image' => 'https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?q=80&w=1000&auto=format&fit=crop', 'category' => 'trail' ],
            
            // JEEP
            [ 'id' => 5, 'name' => 'JEEP WRANGLER RUBICON', 'price' => 1200000, 'price_weekend' => 1500000, 'price_weekday' => 1200000, 'sold' => 'Popular', 'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=1000&auto=format&fit=crop', 'category' => 'jeep' ],
            [ 'id' => 6, 'name' => 'TOYOTA LAND CRUISER', 'price' => 1500000, 'price_weekend' => 1800000, 'price_weekday' => 1500000, 'sold' => 'Premium', 'image' => 'https://images.unsplash.com/photo-1541565640705-4c602058e072?q=80&w=1000&auto=format&fit=crop', 'category' => 'jeep' ],
            [ 'id' => 7, 'name' => 'SUZUKI JIMNY OFFROAD', 'price' => 850000, 'price_weekend' => 1000000, 'price_weekday' => 850000, 'sold' => 'Best Seller', 'image' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1000&auto=format&fit=crop', 'category' => 'jeep' ],
            [ 'id' => 8, 'name' => 'JEEP CHEROKEE MODS', 'price' => 950000, 'price_weekend' => 1100000, 'price_weekday' => 950000, 'sold' => 'Limited', 'image' => 'https://images.unsplash.com/photo-1609520440235-9005080c98f9?q=80&w=1000&auto=format&fit=crop', 'category' => 'jeep' ],
            [ 'id' => 15, 'name' => 'LAND ROVER DEFENDER', 'price' => 1100000, 'price_weekend' => 1300000, 'price_weekday' => 1100000, 'sold' => 'Classic', 'image' => 'https://images.unsplash.com/photo-1549397624-9189b828cdbd?q=80&w=1000&auto=format&fit=crop', 'category' => 'jeep' ],
            [ 'id' => 16, 'name' => 'FORD BRONCO WILDTRAK', 'price' => 1300000, 'price_weekend' => 1600000, 'price_weekday' => 1300000, 'sold' => 'New', 'image' => 'https://images.unsplash.com/photo-1620986518742-1e90e7135f60?q=80&w=1000&auto=format&fit=crop', 'category' => 'jeep' ],

            // PAKET TRIP
            [ 'id' => 101, 'name' => 'TOUR BROMO SUNRISE', 'price' => 500000, 'price_weekend' => 600000, 'price_weekday' => 500000, 'sold' => 'Best Seller', 'image' => 'https://images.unsplash.com/photo-1588666309886-999331777b72?q=80&w=1200&auto=format&fit=crop', 'category' => 'paket-trip', 'includes' => ['Antar Jemput', 'Tiket Masuk', 'Makan 1x', 'Dokumentasi', 'Driver & BBM'] ],
            [ 'id' => 102, 'name' => 'KAWAH IJEN BLUE FIRE', 'price' => 650000, 'price_weekend' => 750000, 'price_weekday' => 650000, 'sold' => 'Best Seller', 'image' => 'https://images.unsplash.com/photo-1526481280693-3bfa75618079?q=80&w=1200&auto=format&fit=crop', 'category' => 'paket-trip', 'includes' => ['Guide Lokal', 'Masker Gas', 'Tiket Masuk', 'Sarapan', 'Sewa Jeep'] ],
            [ 'id' => 103, 'name' => 'BALI ADVENTURE TOUR', 'price' => 450000, 'price_weekend' => 550000, 'price_weekday' => 450000, 'sold' => 'Popular', 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200&auto=format&fit=crop', 'category' => 'paket-trip', 'includes' => ['Tiket Wisata', 'Lunch Buffet', 'Private Drive', 'Parkir & Tol'] ],
            [ 'id' => 104, 'name' => 'TUMPANG SEWU TRIP', 'price' => 350000, 'price_weekend' => 450000, 'price_weekday' => 350000, 'sold' => 'New', 'image' => 'https://images.unsplash.com/photo-1623861596245-20155b964344?q=80&w=1200&auto=format&fit=crop', 'category' => 'paket-trip', 'includes' => ['Tiket Masuk', 'Guide Khusus', 'Makan 1x', 'Air Mineral', 'Retribusi'] ],
        ];
    }

    public function index()
    {
        $products = $this->getProducts();
        $trailUnits = Unit::where('category', 'Trail')->get();
        $jeepUnits = Unit::where('category', 'Jeep')->get();
        return view('welcome', compact('products', 'trailUnits', 'jeepUnits'));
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
        // Try to find unit in database first
        $unit = Unit::find($id);
        
        if ($unit) {
            // Convert unit to product format for the view
            $product = [
                'id' => $unit->id,
                'name' => $unit->name,
                'category' => strtolower($unit->category),
                'price' => $unit->price,
                'price_weekend' => $unit->price_weekend ?? $unit->price,
                'price_weekday' => $unit->price_weekday ?? $unit->price,
                'status' => $unit->status,
                'image' => $unit->image_path ? asset('storage/' . $unit->image_path) : 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=1000&auto=format&fit=crop',
                'sold' => $unit->status,
            ];
            return view('product-detail', compact('product'));
        }
        
        // Fallback to hardcoded products
        $allProducts = $this->getProducts();
        $product = collect($allProducts)->firstWhere('id', (int)$id);
        
        if (!$product) abort(404);
        
        return view('product-detail', compact('product'));
    }


    public function checkout($id)
    {
        // Try to find unit in database first
        $unit = Unit::find($id);
        
        if ($unit) {
            // Convert unit to product format for the view
            $product = [
                'id' => $unit->id,
                'name' => $unit->name,
                'category' => strtolower($unit->category),
                'price' => $unit->price,
                'price_weekend' => $unit->price_weekend ?? $unit->price,
                'price_weekday' => $unit->price_weekday ?? $unit->price,
                'status' => $unit->status,
                'image' => $unit->image_path ? asset('storage/' . $unit->image_path) : 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=1000&auto=format&fit=crop',
                'sold' => $unit->status,
            ];
            return view('checkout', compact('product'));
        }
        
        // Fallback to hardcoded products
        $allProducts = $this->getProducts();
        $product = collect($allProducts)->firstWhere('id', (int)$id);
        
        if (!$product) abort(404);
        
        return view('checkout', compact('product'));
    }
}
