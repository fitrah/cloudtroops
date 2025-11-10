<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductFeature;
use App\Models\ProductPricing;
use App\Models\ProductCommission;
use App\Models\ProductAsset;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // admin: semua
        if ($user->hasRole('admin')) {
            $products = Product::with(['features','pricings','commissions','assets'])->get();
            return response()->json($products);
        }

        // owner: hanya milik dia
        if ($user->hasRole('owner')) {
            $products = Product::with(['features','pricings','commissions','assets'])
                ->where('owner_id', $user->id)
                ->get();
            return response()->json($products);
        }

        // sales: hanya published
        if ($user->hasRole('sales')) {
            $products = Product::with(['features','pricings','commissions','assets'])
                ->where('status', 'published')
                ->get();
            return response()->json($products);
        }

        return response()->json([], 200);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();

        $query = Product::with(['features','pricings','commissions','assets'])
            ->where('id', $id);

        if ($user->hasRole('admin')) {
            // no filter
        } elseif ($user->hasRole('owner')) {
            $query->where('owner_id', $user->id);
        } elseif ($user->hasRole('sales')) {
            $query->where('status', 'published');
        } else {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $product = $query->first();
        if (!$product) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($product);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        // hanya owner (sudah difilter middleware role:owner di routes)

        $data = $request->validate([
            'product_name'    => 'required|string',
            'short_tagline'   => 'nullable|string',
            'problem_solved'  => 'required|string',
            'target_market'   => 'nullable|string',

            'features'        => 'array',
            'features.*.feature_title'       => 'required|string',
            'features.*.feature_description' => 'nullable|string',

            'pricings'        => 'array',
            'pricings.*.pricing_label'       => 'required|string',
            'pricings.*.pricing_value_text'  => 'required|string',
            'pricings.*.notes'               => 'nullable|string',

            'commissions'     => 'array',
            'commissions.*.commission_label'       => 'required|string',
            'commissions.*.commission_value_text'  => 'required|string',
            'commissions.*.notes_for_sales'        => 'nullable|string',

            'assets'          => 'array',
            'assets.*.asset_type'   => 'required|string',
            'assets.*.title'        => 'required|string',
            'assets.*.url_or_text'  => 'required|string',
        ]);

        return DB::transaction(function () use ($user, $data) {
            $product = Product::create([
                'owner_id'       => $user->id,
                'product_name'   => $data['product_name'],
                'short_tagline'  => $data['short_tagline'] ?? null,
                'problem_solved' => $data['problem_solved'],
                'target_market'  => $data['target_market'] ?? null,
                'status'         => 'pending',
            ]);

            if (!empty($data['features'])) {
                foreach ($data['features'] as $i => $f) {
                    ProductFeature::create([
                        'product_id'         => $product->id,
                        'feature_title'      => $f['feature_title'],
                        'feature_description'=> $f['feature_description'] ?? null,
                        'sort_order'         => $i + 1,
                    ]);
                }
            }

            if (!empty($data['pricings'])) {
                foreach ($data['pricings'] as $p) {
                    ProductPricing::create([
                        'product_id'         => $product->id,
                        'pricing_label'      => $p['pricing_label'],
                        'pricing_value_text' => $p['pricing_value_text'],
                        'notes'              => $p['notes'] ?? null,
                    ]);
                }
            }

            if (!empty($data['commissions'])) {
                foreach ($data['commissions'] as $c) {
                    ProductCommission::create([
                        'product_id'            => $product->id,
                        'commission_label'      => $c['commission_label'],
                        'commission_value_text' => $c['commission_value_text'],
                        'notes_for_sales'       => $c['notes_for_sales'] ?? null,
                    ]);
                }
            }

            if (!empty($data['assets'])) {
                foreach ($data['assets'] as $a) {
                    ProductAsset::create([
                        'product_id'  => $product->id,
                        'asset_type'  => $a['asset_type'],
                        'title'       => $a['title'],
                        'url_or_text' => $a['url_or_text'],
                    ]);
                }
            }

            return response()->json($product->load(['features','pricings','commissions','assets']), 201);
        });
    }

    public function update(Request $request, $id)
    {
        // owner only, kita bisa lakukan mirip store tapi untuk simple MVP:
        // - cek kepemilikan
        // - update field dasar
        // - hapus anak lama & re-insert
        // Untuk sekarang, demi singkat, kita bisa TODO di tahap berikutnya
        return response()->json(['message' => 'TODO update product'], 200);
    }
}
