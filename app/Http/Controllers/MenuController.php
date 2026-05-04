<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;

class MenuController extends Controller
{
    public function index($table_number)
    {
        session(['current_table' => $table_number]);

        $menus = Menu::with('category')->get();
        $categories = Category::all();

        return view('menu.index', compact('menus', 'categories', 'table_number'));
    }
}
