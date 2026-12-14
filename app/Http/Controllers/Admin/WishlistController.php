<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with(['user', 'product'])->orderByDesc('created_at')->paginate(20);
        return view('admin.wishlists.index', compact('wishlists'));
    }
}
