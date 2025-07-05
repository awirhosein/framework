<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;

class SiteController extends Controller
{
    public function home()
    {
        $params = [
            'page_title' => 'Home',
            'name' => auth()->user()->name ?? 'awirhosein',
        ];

        return view('home', $params);
    }

    public function contact()
    {
        return view('contact', ['page_title' => 'Contact']);
    }

    public function handleContact(Request $request)
    {
        $body = $request->body();

        return 'handle submitted data';
    }
}