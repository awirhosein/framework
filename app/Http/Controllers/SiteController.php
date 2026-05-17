<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Contact;

class SiteController extends Controller
{
    public function home()
    {
        $params = [
            'page_title' => 'Home',
            'name'       => auth()->user()->name ?? 'awirhosein',
        ];

        return view('home', $params);
    }

    public function contact()
    {
        return view('contact', ['page_title' => 'Contact']);
    }

    public function handleContact(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', ['min', 3]],
            'email'   => ['required', 'email'],
            'message' => ['required', ['min', 10]],
        ]);

        if ($data === false) {
            return $this->contact();
        }

        Contact::create($data);

        response()->redirect('/', ['success' => 'Thanks for contacting us.']);
    }
}