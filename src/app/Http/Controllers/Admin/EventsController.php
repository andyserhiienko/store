<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function orders()
    {
        return view('admin.events.orders.index');
    }

    public function consult()
    {
        return view('admin.events.consult.index');
    }
}
