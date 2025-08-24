<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormsController extends Controller
{
    /**
     * Display the forms page
     */
    public function index()
    {
        return view('pages.admin.forms');
    }
}