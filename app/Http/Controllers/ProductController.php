<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\Trip;
use App\Models\Video;


class ProductController extends Controller
{
    private function getProducts()
    {
        return [
            // TRAIL
            ['id' => 1, 'name' => 'CRF 150L', 'price' => 150000, 'price_weekend' => 175000, 'price_weekday' => 150000, 'sold' => '0', 'image' => asset('images/trail-unit.jpg'), 'category' => 'trail'],
            ['id' => 2, 'name' => 'Boxy T-Shirt White Men', 'price' => 150000, 'price_weekend' => 175000, 'price_weekday' => 150000, 'sold' => '0', 'image' => asset('images/trail-unit.jpg'), 'category' => 'trail'],
            ['id' => 3, 'name' => 'Boxy T-Shirt White Men', 'price' => 150000, 'price_weekend' => 175000, 'price_weekday' => 150000, 'sold' => '0', 'image' => asset('images/trail-unit.jpg'), 'category' => 'trail'],
            ['id' => 4, 'name' => 'YAMAHA WR 155 R', 'price' => 230000, 'price_weekend' => 260000, 'price_weekday' => 230000, 'sold' => '0', 'image' => asset('images/trail-unit.jpg'), 'category' => 'trail'],
            ['id' => 11, 'name' => 'KTM 350 EXC-F', 'price' => 480000, 'price_weekend' => 550000, 'price_weekday' => 480000, 'sold' => '0', 'image' => asset('images/trail-unit.jpg'), 'category' => 'trail'],
            ['id' => 12, 'name' => 'SHERCO 300 SE', 'price' => 460000, 'price_weekend' => 520000, 'price_weekday' => 460000, 'sold' => '0', 'image' => asset('images/trail-unit.jpg'), 'category' => 'trail'],

            // JEEP
            ['id' => 5, 'name' => 'JEEP WRANGLER RUBICON', 'price' => 1200000, 'price_weekend' => 1500000, 'price_weekday' => 1200000, 'sold' => 'Popular', 'image' => asset('images/jeep-unit.jpg'), 'category' => 'jeep'],
            ['id' => 6, 'name' => 'TOYOTA LAND CRUISER', 'price' => 1500000, 'price_weekend' => 1800000, 'price_weekday' => 1500000, 'sold' => 'Premium', 'image' => asset('images/jeep-unit.jpg'), 'category' => 'jeep'],
            ['id' => 7, 'name' => 'SUZUKI JIMNY OFFROAD', 'price' => 850000, 'price_weekend' => 1000000, 'price_weekday' => 850000, 'sold' => 'Best Seller', 'image' => asset('images/jeep-unit.jpg'), 'category' => 'jeep'],
            ['id' => 8, 'name' => 'JEEP CHEROKEE MODS', 'price' => 950000, 'price_weekend' => 1100000, 'price_weekday' => 950000, 'sold' => 'Limited', 'image' => asset('images/jeep-unit.jpg'), 'category' => 'jeep'],
            ['id' => 15, 'name' => 'LAND ROVER DEFENDER', 'price' => 1100000, 'price_weekend' => 1300000, 'price_weekday' => 1100000, 'sold' => 'Classic', 'image' => asset('images/jeep-unit.jpg'), 'category' => 'jeep'],
            ['id' => 16, 'name' => 'FORD BRONCO WILDTRAK', 'price' => 1300000, 'price_weekend' => 1600000, 'price_weekday' => 1300000, 'sold' => 'New', 'image' => asset('images/jeep-unit.jpg'), 'category' => 'jeep'],

            // PAKET TRIP
            ['id' => 101, 'name' => 'TOUR BROMO SUNRISE', 'price' => 500000, 'price_weekend' => 600000, 'price_weekday' => 500000, 'sold' => 'Best Seller', 'image' => asset('images/paket-trip.jpg'), 'category' => 'paket-trip', 'includes' => ['Antar Jemput', 'Tiket Masuk', 'Makan 1x', 'Dokumentasi', 'Driver & BBM']],
            ['id' => 102, 'name' => 'KAWAH IJEN BLUE FIRE', 'price' => 650000, 'price_weekend' => 750000, 'price_weekday' => 650000, 'sold' => 'Best Seller', 'image' => asset('images/paket-trip.jpg'), 'category' => 'paket-trip', 'includes' => ['Guide Lokal', 'Masker Gas', 'Tiket Masuk', 'Sarapan', 'Sewa Jeep']],
            ['id' => 103, 'name' => 'BALI ADVENTURE TOUR', 'price' => 450000, 'price_weekend' => 550000, 'price_weekday' => 450000, 'sold' => 'Popular', 'image' => asset('images/paket-trip.jpg'), 'category' => 'paket-trip', 'includes' => ['Tiket Wisata', 'Lunch Buffet', 'Private Drive', 'Parkir & Tol']],
            ['id' => 104, 'name' => 'TUMPANG SEWU TRIP', 'price' => 350000, 'price_weekend' => 450000, 'price_weekday' => 350000, 'sold' => 'New', 'image' => asset('images/paket-trip.jpg'), 'category' => 'paket-trip', 'includes' => ['Tiket Masuk', 'Guide Khusus', 'Makan 1x', 'Air Mineral', 'Retribusi']],
        ];
    }

    public function index()
    {
        $allHardcoded = $this->getProducts();

        // Fetch DB units separately for Trail and Jeep
        $trailUnits = Unit::whereIn('category', ['Trail', 'trail'])->get();
        $jeepUnits = Unit::whereIn('category', ['Jeep', 'jeep'])->get();

        // Fetch trips from database
        $dbTrips = Trip::where('status', 'Aktif')->get();

        // Fetch highlight videos
        $highlightVideos = Video::where('is_highlight', true)->orderBy('order')->get();

        // Pass everything to the view
        return view('welcome', [
            'products' => $allHardcoded,
            'trailUnits' => $trailUnits,
            'jeepUnits' => $jeepUnits,
            'tripPackages' => $dbTrips,
            'highlightVideos' => $highlightVideos
        ]);
    }

    public function products()
    {
        $products = $this->getProducts();
        return view('products', compact('products'));
    }

    public function unitRental()
    {
        // Combined query for pagination
        $units = Unit::whereIn('category', ['Trail', 'trail', 'Jeep', 'jeep'])->paginate(6);
        return view('rental', compact('units'));
    }

    public function paketTrip()
    {
        $tripPackages = Trip::where('status', 'Aktif')->paginate(3);
        return view('packages', compact('tripPackages'));
    }

    public function videos()
    {
        $videos = Video::orderBy('order')->get();

        return view('videos', compact('videos'));
    }

    public function category($slug)
    {
        $allProducts = $this->getProducts();
        $products = array_values(array_filter($allProducts, function ($p) use ($slug) {
            return $p['category'] === strtolower($slug) || $slug === 'baru';
        }));

        $categoryName = ucfirst($slug);
        return view('category', compact('products', 'categoryName'));
    }

    public function show(Request $request, $id)
    {
        $product = null;
        $otherProducts = [];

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
                    'average_rating' => $trip->average_rating,
                    'description' => $trip->description ?? "Rasakan sensasi petualangan tak terlupakan menjelajahi kawasan Bromo Tengger Semeru bersama Trans19 Adventure. Trip ini mengajak Anda menaklukkan jalur offroad khas Bromo menggunakan motor trail pilihan, menyusuri lautan pasir, perbukitan, hingga spot ikonik dengan panorama alam yang luar biasa.\n\nDipandu oleh guide lokal berpengalaman, perjalanan dirancang aman dan nyaman, baik untuk pemula maupun rider yang sudah terbiasa dengan medan offroad. Anda akan menikmati momen sunrise Bromo, udara pegunungan yang sejuk, serta pemandangan Gunung Semeru yang megah dari sudut terbaik.\n\nPaket trip ini cocok bagi Anda yang ingin liburan berbeda—lebih menantang, lebih dekat dengan alam, and penuh pengalaman seru. Semua rute telah disesuaikan dengan kondisi medan dan keselamatan peserta, sehingga Anda bisa fokus menikmati petualangan tanpa khawatir.",
                    'features' => (!empty($trip->includes) && is_array($trip->includes)) ? $trip->includes : ['Jeep 4x4 Siap Medan', 'Include Driver & BBM', 'Mendapatkan Makanan & Minuman', 'Rute Alam Offroad Premium', 'Akan Ada Kegiatan Outbond'],
                    'routes' => (!empty($trip->routes) && is_array($trip->routes)) ? $trip->routes : [
                        'Rute Gunung Bromo - Lautan pasir & Sunrise point',
                        'Rute Coban Pelangi - Jalur hutan & air terjun',
                        'Rute Selecta - Trail pegunungan dengan view kota',
                        'Rute Custom - Sesuai permintaan rider'
                    ]
                ];
                $otherProducts = Trip::where('id', '!=', $id)->limit(4)->get()->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'name' => $t->name,
                        'price' => $t->price,
                        'image' => $t->banner_path ? asset('storage/' . $t->banner_path) : asset('images/paket-trip.jpg'),
                    ];
                });
            } else {
                // Fallback for hardcoded trip if any
                $allProducts = $this->getProducts();
                $p = collect($allProducts)->firstWhere('id', (int) $id);
                if ($p && $p['category'] === 'paket-trip') {
                    $product = array_merge($p, [
                        'description' => "Rasakan sensasi petualangan tak terlupakan menjelajahi kawasan Bromo Tengger Semeru bersama Trans19 Adventure. Trip ini mengajak Anda menaklukkan jalur offroad khas Bromo menggunakan motor trail pilihan, menyusuri lautan pasir, perbukitan, hingga spot ikonik dengan panorama alam yang luar biasa.\n\nDipandu oleh guide lokal berpengalaman, perjalanan dirancang aman dan nyaman, baik untuk pemula maupun rider yang sudah terbiasa dengan medan offroad. Anda akan menikmati momen sunrise Bromo, udara pegunungan yang sejuk, serta pemandangan Gunung Semeru yang megah dari sudut terbaik.\n\nPaket trip ini cocok bagi Anda yang ingin liburan berbeda—lebih menantang, lebih dekat dengan alam, dan penuh pengalaman seru. Semua rute telah disesuaikan dengan kondisi medan dan keselamatan peserta, sehingga Anda bisa fokus menikmati petualangan tanpa khawatir.",
                        'features' => ['Jeep 4x4 Siap Medan', 'Include Driver & BBM', 'Mendapatkan Makanan & Minuman', 'Rute Alam Offroad Premium', 'Akan Ada Kegiatan Outbond'],
                        'routes' => [
                            'Rute Gunung Bromo - Lautan pasir & Sunrise point',
                            'Rute Coban Pelangi - Jalur hutan & air terjun',
                            'Rute Selecta - Trail pegunungan dengan view kota',
                            'Rute Custom - Sesuai permintaan rider'
                        ]
                    ]);
                    $otherProducts = collect($allProducts)->where('category', 'paket-trip')->where('id', '!=', $p['id'])->take(4)->values()->all();
                }
            }
        } else {
            // Try to find unit in database first
            $unit = Unit::find($id);

            if ($unit) {
                $product = [
                    'id' => $unit->id,
                    'name' => $unit->name,
                    'category' => strtolower($unit->category),
                    'price' => $unit->price,
                    'price_weekend' => $unit->price_weekend ?? $unit->price,
                    'price_weekday' => $unit->price_weekday ?? $unit->price,
                    'status' => $unit->status,
                    'image' => $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg'),
                    'sold' => $unit->status,
                    'average_rating' => $unit->average_rating,
                    'short_description' => $unit->short_description,
                    'description' => $unit->description ?: "Rasakan sensasi petualangan tak terlupakan menjelajahi kawasan Bromo Tengger Semeru bersama Trans19 Adventure. Unit ini dipastikan dalam kondisi prima dan telah melalui pengecekan menyeluruh sebelum disewakan.",
                    'features' => (!empty($unit->features) && is_array($unit->features)) ? $unit->features : (strtolower($unit->category) == 'trail' ? ['Kondisi Unit Sehat', 'Gear Lengkap (Helm/Glove)', 'Free BBM & Guide Jalur'] : ['Kapasitas 6 Orang', 'Include Driver', 'Jemput Malkot']),
                    'routes' => (!empty($unit->routes) && is_array($unit->routes)) ? $unit->routes : [
                        'Rute Gunung Bromo - Lautan pasir & Sunrise point',
                        'Rute Coban Pelangi - Jalur hutan & air terjun',
                        'Rute Selecta - Trail pegunungan dengan view kota',
                        'Rute Custom - Sesuai permintaan rider'
                    ]
                ];
                $otherProducts = Unit::where('id', '!=', $id)->where('category', $unit->category)->limit(4)->get()->map(function ($u) {
                    return [
                        'id' => $u->id,
                        'name' => $u->name,
                        'price' => $u->price,
                        'image' => $u->image_path ? asset('storage/' . $u->image_path) : asset('images/trail-unit.jpg'),
                    ];
                });
            } else {
                // Fallback to hardcoded products
                $allProducts = $this->getProducts();
                $p = collect($allProducts)->firstWhere('id', (int) $id);
                if ($p) {
                    $product = array_merge($p, [
                        'description' => "Sewa Honda CRF 150 untuk menjelajahi jalur offroad di Malang dan Bromo. Motor trail 150cc ini bertenaga dan tangguh, cocok untuk pemula maupun rider berpengalaman dalam menaklukkan medan offroad yang menantang.\n\nHonda CRF 150 dilengkapi dengan suspensi premium yang mampu menangani berbagai kondisi medan, dari trail ringan hingga extreme offroad. Mesin 150cc yang responsif memberikan power yang cukup untuk menanjak dan melintasi obstacle dengan mudah.\n\nSetiap unit dipastikan dalam kondisi prima dan telah melalui pengecekan menyeluruh sebelum disewakan.",
                        'features' => ['Transmisi Manual', 'Include Helm Standar SNI', 'Durasi Rental 24 Jam', 'Rute Alam Offroad Premium', 'Panduan Safety Riding Profesional', 'Bensin Full Tank'],
                        'routes' => [
                            'Rute Gunung Bromo - Lautan pasir & Sunrise point',
                            'Rute Coban Pelangi - Jalur hutan & air terjun',
                            'Rute Selecta - Trail pegunungan dengan view kota',
                            'Rute Custom - Sesuai permintaan rider'
                        ]
                    ]);
                    $otherProducts = collect($allProducts)->where('category', $p['category'])->where('id', '!=', $p['id'])->take(4)->values()->all();
                }
            }
        }

        if (!$product)
            abort(404);

        return view('product-detail', compact('product', 'otherProducts'));
    }


    public function checkout(Request $request, $id)
    {
        // Check if it's a trip (explicit type=trip OR category search)
        $isTrip = $request->query('type') === 'trip';

        $product = null;
        if ($isTrip) {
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
        }

        // If not found as trip or not a trip, look in units
        if (!$product) {
            $unit = Unit::find($id);
            if ($unit) {
                $product = [
                    'id' => $unit->id,
                    'name' => $unit->name,
                    'category' => strtolower($unit->category),
                    'price' => $unit->price,
                    'price_weekend' => $unit->price_weekend ?? $unit->price,
                    'price_weekday' => $unit->price_weekday ?? $unit->price,
                    'status' => $unit->status,
                    'image' => $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg'),
                    'sold' => $unit->status,
                    'short_description' => $unit->short_description,
                ];
            } else {
                // Fallback to hardcoded products
                $allProducts = $this->getProducts();
                $product = collect($allProducts)->firstWhere('id', (int) $id);
                if (!$product)
                    abort(404);
            }
        }

        // Use day_type for weekend/weekday pricing, fallback to type if not 'trip'
        $priceType = $request->query('day_type');
        if (!$priceType && $request->query('type') !== 'trip') {
            $priceType = $request->query('type');
        }
        $priceType = $priceType ?: 'weekday';

        $price = $priceType === 'weekend' ? ($product['price_weekend'] ?? $product['price'] ?? 0) : ($product['price_weekday'] ?? $product['price'] ?? 0);

        return view('checkout', [
            'product' => $product,
            'type' => $priceType,
            'price' => $price
        ]);
    }
}
