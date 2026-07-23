<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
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
    public function posts() {
        return view('static.posts');
    }
    public function submit(ContactRequest $request) {
        $message = new Message();
        $message->name = $request->input('name');
        $message->email = $request->input('email');
        $message->subject = $request->input('subject');
        $message->message = $request->input('message');
        $message->save();
        return view('static.home');
    }
}
