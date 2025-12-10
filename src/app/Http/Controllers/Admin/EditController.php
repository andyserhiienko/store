<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EditController extends Controller
{
    public function contacts()
    {
        return view('admin.edit.contacts.index');
    }

    public function currencies()
    {
        return view('admin.edit.currencies.index');
    }
    
    public function goods()
    {
        return view('admin.edit.goods.index');
    }
    
    public function parts()
    {
        return view('admin.edit.parts.index');
    }
    
    public function photos()
    {
        return view('admin.edit.photos.index');
    }

    public function posts()
    {
        return view('admin.edit.posts.index');
    }

}
