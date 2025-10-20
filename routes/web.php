<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ShowsController;
use Illuminate\Support\Facades\Route;



Route::get('/shows', [ShowsController::class, 'shows']);

Route::get('/deletar_shows/{id}', [ShowsController::class, 'deletar_shows']);

Route::get('/ver_shows/{id}', [ShowsController::class, 'visualiza_shows']);

Route::get('/altera_shows/{id}', [ShowsController::class, 'shows_alterar']);

Route::post('/salva_shows', [ShowsController::class, 'salva_shows'])->name('salva_shows');

Route::post('/muda_shows', [ShowsController::class, 'muda_shows'])->name('update_shows');

Route::post('/shows/{id}', [ShowsController::class, 'apaga_shows'])->name('apaga_shows');







Route::get('/reserva', [ReservaController::class, 'Reserva']);

Route::get('/deletar/{id}', [ReservaController::class, 'deletar_reserva']);

Route::get('/ver_reserva/{id}', [ReservaController::class, 'visualiza_Reserva']);

Route::get('/altera_reserva/{id}', [ReservaController::class, 'Reserva_alterar']);

Route::post('/salvar_Reserva', [ReservaController::class, 'salva_Reserva'])->name('salvar_Reserva');

Route::post('/muda_Reserva', [ReservaController::class, 'muda_Reserva'])->name('update_reserva');

Route::post('/deleta_reserva/{id}', [ReservaController::class, 'apaga_reserva'])->name('apaga_reserva');


 Route::get('/home', [ShowsController::class, 'ver_home'])->name('home');   


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/sobre', function () {
    return view('teste');
})->name("sobre");


// routes/web.php
Route::get('/', function () {
    return view('pacotes'); // ou o nome correto do seu arquivo .blade.php
})->name('pacotes');

Route::get('/Reserva', function () {
    return view('Reserva'); // ou o nome correto do seu arquivo .blade.php
})->name('Reserva');

Route::get('/modal', function () {
    return view('modal');
});



Route::get('/pacotes', function () {
    return view('pacotes');});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
