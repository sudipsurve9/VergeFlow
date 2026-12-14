<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Remove auth middleware to allow public access
    }

    public function landing()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('welcome', $this->homeData());
    }

    private function homeData(): array
    {
        try {
            $categories = Category::withCount('products')->take(8)->get();
        } catch (\Exception $e) {
            $categories = collect();
        }

        try {
            $featuredProducts = Product::with('category')->where('is_featured', true)->take(8)->get();
        } catch (\Exception $e) {
            $featuredProducts = collect();
        }

        return compact('categories', 'featuredProducts');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    /**
     * Show the application homepage.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data = $this->homeData();

        if (! auth()->check()) {
            return view('welcome', $data);
        }

        return view('home', $data);
    }
}
