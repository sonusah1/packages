<?php

namespace Vianet\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Vianet\Events\Mail\EventsMailable;
use Vianet\Events\Models\Events;

class EventController extends Controller
{
    public function index()
    {
        return view('Events::events');
    }

    public function send( Request $request)
    {
        // Mail::to('roshansah@gmail.com')->send(new EventsMailable($request->message,$request->name));
        Events::create($request->all());
        return redirect(route('event'));
    }
}
