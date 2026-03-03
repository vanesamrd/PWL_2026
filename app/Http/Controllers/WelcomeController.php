<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function hello() {
    	    return 'Hello World';
	}

    public function greeting(): View{
    return view(view: 'blog.hello')
    ->with(key: 'name', value: 'Vanesa Mardiana')
    ->with(key: 'occupation', value: 'Student');
    }
}
