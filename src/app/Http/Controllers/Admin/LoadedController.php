<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoadedController extends Controller
{
    public function archive()
    {
        return view('admin.loaded.archive.index');
    }

    public function audio()
    {
        return view('admin.loaded.audio.index');
    }

    public function video()
    {
        return view('admin.loaded.video.index');
    }

    public function photo()
    {
        return view('admin.loaded.photo.index');
    }
}
