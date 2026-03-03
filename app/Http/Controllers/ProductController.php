<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function food(): Factory|View
    {
        return view('products.food');
    }

    public function beauty(): Factory|View
    {
        return view('products.beauty');
    }

    public function homeCare(): Factory|View
    {
        return view('products.homeCare');
    }

    public function baby(): Factory|View
    {
        return view('products.baby');
    }
}
