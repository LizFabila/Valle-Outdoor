<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistroRequest;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** Alta de clientes. Las cuentas nuevas nunca son de administrador. */
class RegistroController extends Controller
{
    public function create(): View
    {
        return view('auth.registro');
    }

    public function store(RegistroRequest $request): RedirectResponse
    {
        $user = User::create([
            ...$request->safe()->only(['nombre', 'apellido_paterno', 'apellido_materno', 'email', 'telefono', 'password']),
            'rol_id' => Rol::CLIENTE,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('actividades'))
            ->with('ok', '¡Bienvenido, '.$user->nombre.'! Ya puedes reservar.');
    }
}
