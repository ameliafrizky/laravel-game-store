<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // TEST 1: Return plain text saja dulu
        return "DEBUG: Admin Dashboard Controller is WORKING!";
    }
}