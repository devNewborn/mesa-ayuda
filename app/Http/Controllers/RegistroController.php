<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistroController extends Controller
{
    public function registroForm()
    {
        return view('registro');
    }

    public function registroValidate(RegistroRequest $request)
    {
        $validated = $request->validated();
        $user = User::create($validated);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('panel');
        //todo despues de registrarlo se loguea y se redirecciona a /panel
    }
}
