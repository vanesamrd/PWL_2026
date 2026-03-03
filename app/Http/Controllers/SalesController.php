<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class SalesController extends Controller
{
    public function index(): Factory|View
    {
        return view('sales.index');
    }
}
