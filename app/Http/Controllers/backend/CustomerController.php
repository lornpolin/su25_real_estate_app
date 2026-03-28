<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('Backend.customer.index');
    }

    public function create()
    {
        return view('Backend.customer.create');
    }
}
