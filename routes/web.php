<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [AuthController::class, 'show']) -> name('register');

Route::post('/register' , [AuthController::class, 'store'])->name('register.store');





/*
Route::post('/registersubmit', function(Request $request){

    $request -> validate([
        'fullname' => 'required|min:5|max: 40',
        'email' => 'required|email',
        'phone' => 'required|digits:10',
        'password' => 'required|between:3,20',
    ]);

    $fullname = $request -> input('fullname');
    $email = $request -> input('email');
    $phone = $request -> input('phone');
    $password = $request -> input('password');
    
}) -> name('registersubmit');



<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;


Route::get('/', function () {
    return view('home');
}) -> name('home');

Route::get('/contact', function(){
    return view('contact');
}) -> name("contact");   


Route::resource('posts', PostController::class);



//POST type Route example

Route::post('/formsubmitted', function(Request $request){

    $request->validate([
        'fullname' => 'required|min:3|max:30',
        'email' => 'required|email',
        'phoneno' => 'required|digits:10',
    ]);

    $fullname = $request -> input("fullname");
    $email = $request -> input("email");
    $phoneno = $request -> input("phoneno");

    return "Your name is: {$fullname}" . "<br>" . 
           "Your email is: $email" . "<br>" . 
           "Your phone no is: $phoneno" . "<br>";

}) -> name("formsubmitted");

*/


/*
// Grouped Routes

Route::get('/portfolio',function(){
    return view('portfolio');
});

Route::prefix('portfolio')->group(function(){

    Route::get('/company', function(){
        return view('company');
    });

    Route::get('/organization', function(){
        return view('organization');
    });
    

});

//Parameters using routes
Route::get('/portfolio/{firstname}/{lastname}', function($firstname, $lastname){
    return $firstname . " " . $lastname;
});

//Named routes
Route::get('/test', function(){
    return "You failed the test";
})->name("testpage");
*/