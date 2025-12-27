<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']); // доступ тільки для авторизованих і підтверджених користувачів
    }

    public function index()
    {
        return view('dashboard');
    }
}
