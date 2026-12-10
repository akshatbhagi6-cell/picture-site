<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function show(){
        return view('registration');
    }

    public function store(Request $request){
        $validated=$request -> validate([
            'fullname' => 'required|min:5|max:40',
            'email' => 'required|email',
            'phoneno' => 'required|digits:10',
            'password' => 'required|between:3,20',
            ]);

            User::create([
                'fullname' => $request->input('fullname'),
                'email' => $request->input('email'), 
                'phoneno' => $request->input('phoneno'),
                'password' => $request->input('password'),
            ]);

            return redirect()->route('register')->with('success', 'Registered successfully!');
            
        }
}