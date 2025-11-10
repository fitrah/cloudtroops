<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    public function listProducts()
    {
        $products = Product::with(['features','pricings','commissions','assets','owner'])->get();
        return response()->json($products);
    }

    public function approve($id)
    {
        $p = Product::findOrFail($id);
        $p->status = 'published';
        $p->save();

        return response()->json(['message' => 'published', 'product' => $p]);
    }

    public function suspend(Request $request, $id)
    {
        $p = Product::findOrFail($id);
        $p->status = 'suspended';
        $p->save();

        return response()->json(['message' => 'suspended', 'product' => $p]);
    }

    public function listUsers()
    {
        $users = User::with('roles')->get();
        return response()->json($users);
    }

    public function updateUserStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:active,suspended'
        ]);

        $u = User::findOrFail($id);
        $u->status = $data['status'];
        $u->save();

        return response()->json(['message' => 'ok', 'user' => $u]);
    }
}
