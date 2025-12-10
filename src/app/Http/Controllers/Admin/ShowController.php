<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function goods()
    {
        return view('admin.show.goods.index');
    }

    public function main()
    {
        return view('admin.show.main.index');
    }
    
    public function parts()
    {
        return view('admin.show.parts.index');
    }
    
    public function posts()
    {
        return view('admin.show.posts.index');
    }
}
