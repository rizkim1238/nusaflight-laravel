<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function flights()
    {
        return view('admin.flights');
    }

    public function fleet()
    {
        return view('admin.fleet');
    }

    public function crew()
    {
        return view('admin.crew');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function finance()
    {
        return view('admin.finance');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}