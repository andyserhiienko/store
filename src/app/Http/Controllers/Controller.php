<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function auth()
    {
        return view('admin.auth.index');
    }
}
