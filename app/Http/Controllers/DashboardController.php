<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProducts' => 0,
            'stockIn' => 0,
            'stockOut' => 0,
        ]);
    }
}
