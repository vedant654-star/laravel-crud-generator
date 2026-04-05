<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('items')->get();
        return response()->json(['success' => true, 'data' => $menus]);
    }
}
