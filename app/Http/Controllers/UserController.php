<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact;

class UserController extends Controller
{
    //
    function contact(request $request) {
        $contact = new contact;
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->message = $request->message;
        $contact->save();
        if($contact) {
            return redirect('send');
        } else {
            return 'Something went wrong, please try again later.';
        }

    }
}
