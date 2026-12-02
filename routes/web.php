<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Cache;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
/*
class Fish {
    public function swim()
    {
        return 'Swimming in the water!';
    }
    public function eat()
    {
        return 'Eating fish food!';
    }
}
$fish = new Fish();
dd($fish->swim()); // Output: Swimming in the water!

Cache::set('name', 'John Doe');
dd(Cache::get('name')); // Output: John Doe




class FishFacade {
    public static function getFacadeRoot()
    {
        return 'swimming';
    }

    public static function __callStatic($method, $args)
    {
        return (new static)->$method(...$args);
    }
}

class BikeFacade extends Facade {
    public static function getFacadeRoot()
    {
        return 'starting';
    }
}
*/

// dd(app()->make('Hello'));

// dd(app());


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () { 
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/', function (){
    return view('welcome');
});

    Route::get('about', function(){
        return view('about');
    })->middleware('auth');


Route::middleware(['IpCheck'])->group(function (){

    Route::get('contact', function(){
        return view('contact');
    });
});

Route::get('user', function(){
    return view('user.index');
})->middleware('IpCheck');