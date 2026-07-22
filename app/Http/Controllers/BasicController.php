<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BasicController extends Controller
{
    public function index() {
        return view('static.home');
    }
    public function about() {
        return view('static.about');
    }
    public function contact() {
        return view('static.contact');
    }
    public function submit(Request $request) {
        $request->validate([
            'name' => 'required|max:55|min:2',
            'email' => ['required', 'email', 'max:55'],
            'subject' => 'required',
            'message' => 'required'
        ]);
    }
}
