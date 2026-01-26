<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\Trip;


class ProductController extends Controller
{
    private function getProducts()
    {
        return [
            // TRAIL
            [ 'id' => 1, 'name' => 'CRF 150L', 'price' => 150000, 'price_weekend' => 175000, 'price_weekday' => 150000, 'sold' => '0', 'image' => '/images/trail-unit.jpg', 'category' => 'trail' ],
            [ 'id' => 2, 'name' => 'Boxy T-Shirt White Men', 'price' => 150000, 'price_weekend' => 175000, 'price_weekday' => 150000, 'sold' => '0', 'image' => '/images/trail-unit.jpg', 'category' => 'trail' ],
            [ 'id' => 3, 'name' => 'Boxy T-Shirt White Men', 'price' => 150000, 'price_weekend' => 175000, 'price_weekday' => 150000, 'sold' => '0', 'image' => '/images/trail-unit.jpg', 'category' => 'trail' ],
            [ 'id' => 4, 'name' => 'YAMAHA WR 155 R', 'price' => 230000, 'price_weekend' => 260000, 'price_weekday' => 230000, 'sold' => '0', 'image' => '/images/trail-unit.jpg', 'category' => 'trail' ],
            [ 'id' => 11, 'name' => 'KTM 350 EXC-F', 'price' => 480000, 'price_weekend' => 550000, 'price_weekday' => 480000, 'sold' => '0', 'image' => '/images/trail-unit.jpg', 'category' => 'trail' ],
            [ 'id' => 12, 'name' => 'SHERCO 300 SE', 'price' => 460000, 'price_weekend' => 520000, 'price_weekday' => 460000, 'sold' => '0', 'image' => '/images/trail-unit.jpg', 'category' => 'trail' ],
            
            // JEEP
            [ 'id' => 5, 'name' => 'JEEP WRANGLER RUBICON', 'price' => 1200000, 'price_weekend' => 1500000, 'price_weekday' => 1200000, 'sold' => 'Popular', 'image' => '/images/jeep-unit.jpg', 'category' => 'jeep' ],
            [ 'id' => 6, 'name' => 'TOYOTA LAND CRUISER', 'price' => 1500000, 'price_weekend' => 1800000, 'price_weekday' => 1500000, 'sold' => 'Premium', 'image' => '/images/jeep-unit.jpg', 'category' => 'jeep' ],
            [ 'id' => 7, 'name' => 'SUZUKI JIMNY OFFROAD', 'price' => 850000, 'price_weekend' => 1000000, 'price_weekday' => 850000, 'sold' => 'Best Seller', 'image' => '/images/jeep-unit.jpg', 'category' => 'jeep' ],
            [ 'id' => 8, 'name' => 'JEEP CHEROKEE MODS', 'price' => 950000, 'price_weekend' => 1100000, 'price_weekday' => 950000, 'sold' => 'Limited', 'image' => '/images/jeep-unit.jpg', 'category' => 'jeep' ],
            [ 'id' => 15, 'name' => 'LAND ROVER DEFENDER', 'price' => 1100000, 'price_weekend' => 1300000, 'price_weekday' => 1100000, 'sold' => 'Classic', 'image' => '/images/jeep-unit.jpg', 'category' => 'jeep' ],
            [ 'id' => 16, 'name' => 'FORD BRONCO WILDTRAK', 'price' => 1300000, 'price_weekend' => 1600000, 'price_weekday' => 1300000, 'sold' => 'New', 'image' => '/images/jeep-unit.jpg', 'category' => 'jeep' ],

            // PAKET TRIP
            [ 'id' => 101, 'name' => 'TOUR BROMO SUNRISE', 'price' => 500000, 'price_weekend' => 600000, 'price_weekday' => 500000, 'sold' => 'Best Seller', 'image' => '/images/paket-trip.jpg', 'category' => 'paket-trip', 'includes' => ['Antar Jemput', 'Tiket Masuk', 'Makan 1x', 'Dokumentasi', 'Driver & BBM'] ],
            [ 'id' => 102, 'name' => 'KAWAH IJEN BLUE FIRE', 'price' => 650000, 'price_weekend' => 750000, 'price_weekday' => 650000, 'sold' => 'Best Seller', 'image' => '/images/paket-trip.jpg', 'category' => 'paket-trip', 'includes' => ['Guide Lokal', 'Masker Gas', 'Tiket Masuk', 'Sarapan', 'Sewa Jeep'] ],
            [ 'id' => 103, 'name' => 'BALI ADVENTURE TOUR', 'price' => 450000, 'price_weekend' => 550000, 'price_weekday' => 450000, 'sold' => 'Popular', 'image' => '/images/paket-trip.jpg', 'category' => 'paket-trip', 'includes' => ['Tiket Wisata', 'Lunch Buffet', 'Private Drive', 'Parkir & Tol'] ],
            [ 'id' => 104, 'name' => 'TUMPANG SEWU TRIP', 'price' => 350000, 'price_weekend' => 450000, 'price_weekday' => 350000, 'sold' => 'New', 'image' => '/images/paket-trip.jpg', 'category' => 'paket-trip', 'includes' => ['Tiket Masuk', 'Guide Khusus', 'Makan 1x', 'Air Mineral', 'Retribusi'] ],
        ];
    }

    public function index()
    {
        $allHardcoded = $this->getProducts();

        // Fetch DB units (case-insensitive)
        $dbTrail = Unit::where('category', 'Trail')->orWhere('category', 'trail')->get();
        $dbJeep = Unit::where('category', 'Jeep')->orWhere('category', 'jeep')->get();
        
        // Fetch trips from database
        $dbTrips = Trip::where('status', 'Aktif')->get();

        // Pass everything to the view
        return view('welcome', [
            'products' => $allHardcoded,
            'trailUnits' => $dbTrail,
            'jeepUnits' => $dbJeep,
            'tripPackages' => $dbTrips
        ]);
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

    public function show(Request $request, $id)
    {
        if ($request->query('type') === 'trip') {
            $trip = Trip::find($id);
            if ($trip) {
                $product = [
                    'id' => $trip->id,
                    'name' => $trip->name,
                    'category' => 'paket-trip',
                    'price' => $trip->price,
                    'price_weekend' => $trip->price_weekend ?? $trip->price,
                    'price_weekday' => $trip->price_weekday ?? $trip->price,
                    'includes' => $trip->includes ?? [],
                    'status' => $trip->status,
                    'image' => $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg'),
                    'sold' => 'Premium',
                ];
                return view('product-detail', compact('product'));
            }
        }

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


    public function checkout(Request $request, $id)
    {
        if ($request->query('type') === 'trip') {
            $trip = Trip::find($id);
            if ($trip) {
                $product = [
                    'id' => $trip->id,
                    'name' => $trip->name,
                    'category' => 'paket-trip',
                    'price' => $trip->price,
                    'price_weekend' => $trip->price_weekend ?? $trip->price,
                    'price_weekday' => $trip->price_weekday ?? $trip->price,
                    'includes' => $trip->includes ?? [],
                    'status' => $trip->status,
                    'image' => $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg'),
                ];
            }
        } else {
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
            } else {
                // Fallback to hardcoded products
                $allProducts = $this->getProducts();
                $product = collect($allProducts)->firstWhere('id', (int)$id);
                if (!$product) abort(404);
            }
        }

        $type = $request->query('type', 'weekday');
        $price = $type === 'weekend' ? ($product['price_weekend'] ?? $product['price'] ?? 0) : ($product['price_weekday'] ?? $product['price'] ?? 0);

        return view('checkout', compact('product', 'type', 'price'));
    }
}
