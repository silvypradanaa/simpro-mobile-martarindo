<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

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
     * Get the login username to be used by the controller.
     * CUSTOM: Ubah dari email ke username
     *
     * @return string
     */
    public function username()
    {
        return 'username';
    }

    /**
     * The user has been authenticated.
     * CUSTOM: Redirect berdasarkan role + Cek approval status
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
   protected function authenticated(Request $request, $user)
{
    // ========================================
    // 🔒 SKIP CHECK UNTUK ADMIN & DIREKTUR
    // ========================================
    
    // Admin dan Direktur bypass approval check
    if (in_array($user->role, ['admin', 'direktur'])) {
        // Langsung redirect tanpa check approval
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('direktur.dashboard'); // Direktur redirect ke admin
        }
    }
    
    // ========================================
    // 🔒 CEK APPROVAL STATUS (untuk non-admin)
    // ========================================
    
    // 1️⃣ Cek jika user masih pending approval
    if ($user->approval_status === 'pending') {
        auth()->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/pending-approval')
            ->with('warning', 'Akun Anda masih menunggu persetujuan dari Administrator.');
    }
    
    // 2️⃣ Cek jika user ditolak (rejected)
    if ($user->approval_status === 'rejected') {
        auth()->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        throw ValidationException::withMessages([
            $this->username() => [
                'Akun Anda telah ditolak oleh Administrator. Silakan hubungi admin untuk informasi lebih lanjut.'
            ],
        ]);
    }
    
    // 3️⃣ Cek jika user tidak aktif
    if (!$user->is_active) {
        auth()->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        throw ValidationException::withMessages([
            $this->username() => [
                'Akun Anda tidak aktif. Silakan hubungi Administrator untuk mengaktifkan kembali.'
            ],
        ]);
    }

    // ========================================
    // ✅ REDIRECT BERDASARKAN ROLE
    // ========================================
    
    // Untuk supervisor atau mandor
    return redirect()->route('field.dashboard');
}
    /**
     * Get the failed login response instance.
     * CUSTOM: Custom error message
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => [
                'Username atau password salah. Silakan coba lagi.'
            ],
        ]);
    }

    /**
     * Log the user out of the application.
     * OVERRIDE: Ensure proper logout
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Anda berhasil logout.');
    }
}