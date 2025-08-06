<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // Asegúrate de importar Request

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * Ya no usaremos esta propiedad porque redirigiremos dinámicamente
     *
     * @var string
     */
    // protected $redirectTo = '/admin';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Redirecciona al usuario según su rol después de autenticar.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function authenticated(Request $request, $user)
    {
        AuditLog::create([
        'user_id' => $user->id,
        'login_at' => now(),
        'ip_address' => $request->ip(),
        'user_agent' => $request->header('User-Agent'),
        'host_name' => gethostname(),
        'description' => 'Inicio de sesión'
    ]);
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.index');
        }

        if ($user->hasRole('entrenador')) {
            return redirect()->route('admin.index'); // Cambia a la ruta real del entrenador
        }

        // Por defecto, usuarios sin roles específicos redirigen a esta ruta:
        return redirect()->route('index.user');
    }
    public function logout(Request $request){
        // Registra la hora de salida en el último log de ese usuario
        AuditLog::where('user_id', Auth::id())
            ->latest()
            ->first()
            ?->update([
                'logout_at' => now(),
                'description' => 'Cierre de sesión',
            ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
