<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class UserController extends Controller
{
    public function profile($id, $name): Factory|View{
    return view(view: 'user.profile', data: [
    'id' => $id,
    'name' => $name
    ]);
    }
}
