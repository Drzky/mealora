<?php

namespace App\Http\Controllers\Customer;


use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MenuAIController extends Controller
{
    /**
     * Menampilkan rekomendasi Menu AI berdasarkan kategori dan preferensi.
     * Rekomendasi diambil dari seluruh produk aktif yang tersimpan di database.
     */
    public function index(Request $request)
    {
        $menuTypes = [
            'diet' => [
                'label' => 'Lagi Diet',
                'icon' => 'fa-weight-scale',
                'description' => 'Pilihan lebih ringan untuk menemani pola makanmu.',
                'keywords' => ['diet', 'salad', 'sayur', 'rebus', 'kukus', 'grill', 'grilled', 'oat', 'buah', 'healthy', 'low calorie', 'rendah kalori'],
            ],
            'healthy' => [
                'label' => 'Ingin Sehat',
                'icon' => 'fa-heart-pulse',
                'description' => 'Menu bernutrisi untuk pilihan sehari-hari.',
                'keywords' => ['sehat', 'healthy', 'salad', 'sayur', 'vegetable', 'ikan', 'fish', 'buah', 'fruit', 'smoothie', 'sup', 'soup', 'protein'],
            ],
            'breakfast' => [
                'label' => 'Sarapan',
                'icon' => 'fa-sun',
                'description' => 'Mulai hari dengan menu yang mengenyangkan.',
                'keywords' => ['sarapan', 'breakfast', 'roti', 'toast', 'telur', 'egg', 'oatmeal', 'bubur', 'sandwich', 'pancake', 'sereal'],
            ],
            'adventure' => [
                'label' => 'Petualang',
                'icon' => 'fa-compass',
                'description' => 'Coba rasa dan menu yang lebih variatif.',
                'keywords' => ['spicy', 'pedas', 'unik', 'special', 'specialty', 'fusion', 'katsu', 'pasta', 'pizza', 'steak', 'kebab', 'ramen', 'sushi'],
            ],
            'large' => [
                'label' => 'Porsi Besar',
                'icon' => 'fa-bowl-rice',
                'description' => 'Rekomendasi untuk kamu yang ingin makan puas.',
                'keywords' => ['jumbo', 'large', 'big', 'porsi besar', 'double', 'triple', 'komplit', 'special', 'spesial', 'family', 'beef', 'steak'],
            ],
            'rice' => [
                'label' => 'Menu Nasi',
                'icon' => 'fa-utensils',
                'description' => 'Berbagai pilihan menu berbahan dasar nasi.',
                'keywords' => ['nasi', 'rice', 'bowl', 'kebuli', 'uduk', 'goreng', 'liwet', 'biryani', 'bento'],
            ],
        ];

        $selectedType = $request->query('type');

        // Ambil produk yang tersedia. Jika is_available bernilai null, produk tetap bisa tampil.
        $products = Product::with('merchant')
            ->where(function ($query) {
                $query->where('is_available', true)
                    ->orWhereNull('is_available');
            })
            ->latest()
            ->get();

        $recommendations = $products;

        // Filter berdasarkan kategori rekomendasi yang dipilih.
        if ($selectedType && isset($menuTypes[$selectedType])) {
            $keywords = $menuTypes[$selectedType]['keywords'];

            $recommendations = $recommendations->filter(function ($product) use ($keywords) {
                $searchable = mb_strtolower(implode(' ', array_filter([
                    $product->name,
                    $product->description,
                    $product->category,
                    $product->merchant_name,
                ])));

                foreach ($keywords as $keyword) {
                    if (str_contains($searchable, mb_strtolower($keyword))) {
                        return true;
                    }
                }

                return false;
            });
        }

        // Filter budget maksimum.
        $budget = $request->query('budget');
        if ($budget && $budget !== 'unlimited' && is_numeric($budget)) {
            $recommendations = $recommendations->filter(
                fn ($product) => (float) $product->price <= (float) $budget
            );
        }

        // Filter kategori produk yang dipilih pada form.
        $categories = (array) $request->query('categories', []);
        if (!empty($categories)) {
            $recommendations = $recommendations->filter(function ($product) use ($categories) {
                $productCategory = mb_strtolower((string) $product->category);
                $productName = mb_strtolower((string) $product->name);

                foreach ($categories as $category) {
                    $needle = mb_strtolower((string) $category);
                    if ($needle !== '' && (
                        str_contains($productCategory, $needle) ||
                        str_contains($productName, $needle)
                    )) {
                        return true;
                    }
                }

                return false;
            });
        }

        // Hanya tampilkan Eco Food jika pengguna mengaktifkan opsi tersebut.
        if ($request->boolean('eco_food')) {
            $recommendations = $recommendations->filter(
                fn ($product) => (bool) $product->is_eco_food
            );
        }

        // Filter rasa berdasarkan kata kunci pada nama, deskripsi, dan kategori produk.
        $tasteKeywords = [
            'spicy' => ['pedas', 'spicy', 'sambal', 'rica'],
            'sweet' => ['manis', 'sweet', 'cokelat', 'chocolate', 'dessert'],
            'savory' => ['gurih', 'savory', 'keju', 'cheese', 'kaldu'],
            'fresh' => ['segar', 'fresh', 'buah', 'fruit', 'salad', 'lemon'],
            'light' => ['ringan', 'light', 'salad', 'sup', 'soup', 'buah'],
        ];

        $taste = $request->query('taste');
        if ($taste && isset($tasteKeywords[$taste])) {
            $keywords = $tasteKeywords[$taste];

            $recommendations = $recommendations->filter(function ($product) use ($keywords) {
                $searchable = mb_strtolower(implode(' ', array_filter([
                    $product->name,
                    $product->description,
                    $product->category,
                ])));

                foreach ($keywords as $keyword) {
                    if (str_contains($searchable, mb_strtolower($keyword))) {
                        return true;
                    }
                }

                return false;
            });
        }

        // Tampilkan semua produk yang cocok, bukan hanya satu rekomendasi.
        $recommendations = $recommendations->values();

        return view('mealora.customer.menu-ai.index', [
            'products' => $products,
            'recommendations' => $recommendations,
            'selectedType' => $selectedType,
            'menuTypes' => $menuTypes,
        ]);
    }
}
