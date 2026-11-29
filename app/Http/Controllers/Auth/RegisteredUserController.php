<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        

        $request->validate([
    'login' => ['required', 'string', 'max:45', 'unique:user,login'],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
]);

$userRole = Role::where('name', 'Пользователь')->firstOrFail();

$user = User::create([
    'login' => $request->login,
    'password' => $request->password, 
    'role_idrole' => $userRole->idrole,
    'token_au' => false,
    'token_ax' => 0,
]);

event(new Registered($user));

Auth::login($user);

return redirect(route('dashboard', absolute: false));

        return redirect(route('dashboard', absolute: false));
    }
}
