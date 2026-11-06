<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        $user = Auth::user();

        if (! $user->status_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => __('Your account has been deactivated. Please contact IT.'),
            ]);
        }

        $request->session()->regenerate();

        // return redirect()->intended($this->redirectPathFor($user));
        return redirect()->to($this->redirectPathFor($user));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    protected function redirectPathFor(\App\Models\User$user): string 
    {
        return match(true) {
            $user->isIt()=>route('dashboard.it'),
            $user->isProcurement()=>route('dashboard.procurement'),
            $user->isGa()=>route('dashboard.ga'),
            $user->isAccounting()=>route('accounting.asset-requests.index'),
            $user->isHr()=>route('replacement-requests.index'),
            default=>route('dashboard.user'),
        };
    }
}
