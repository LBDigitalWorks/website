<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloadController extends Controller
{
    /**
     * Display the downloads page
     */
    public function index()
    {
        return view('downloads');
    }
}
