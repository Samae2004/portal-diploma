<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventsController extends Controller
{


    /**
     * Display the events page
     */
    public function index()
    {
        return view('pages.admin.events');
    }
}
    //

