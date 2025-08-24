<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    /**
     * Display the announcements page
     */
    public function index()
    {
        return view('pages.admin.announcements');
    }
}