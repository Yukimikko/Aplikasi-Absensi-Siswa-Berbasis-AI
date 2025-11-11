<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return redirect('/login')->with('show_register', true);
    }

    /**
     * Handle a registration request for the application.
     */
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => ['required', 'confirmed', Password::defaults()],
            ]);

            Log::info('Registration attempt', ['email' => $validated['email'], 'nama' => $validated['nama']]);

            // Gunakan DB facade langsung untuk memastikan data masuk ke tabel users
            $data = [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'level' => 'user', // default level
                'created_at' => now(),
                'updated_at' => now(),
            ];

            Log::info('Data to insert', $data);

            // Insert langsung tanpa transaction untuk memastikan data tersimpan
            $userId = DB::table('users')->insertGetId($data);

            Log::info('User created with ID', ['user_id' => $userId]);
            
            // Verifikasi langsung setelah insert
            $insertedUser = DB::table('users')->where('id', $userId)->first();
            Log::info('Inserted user data', ['user' => $insertedUser]);

            // Verifikasi data benar-benar ada di database
            $userExists = DB::table('users')->where('id', $userId)->exists();
            
            if (!$userExists) {
                Log::error('User not found after insert', ['user_id' => $userId]);
                return redirect('/login')
                    ->withErrors(['error' => 'Gagal membuat akun. Data tidak tersimpan.'])
                    ->withInput()
                    ->with('register_errors', true);
            }

            // Ambil user yang baru dibuat untuk login
            $user = User::find($userId);

            if ($user) {
                Auth::login($user);
                Log::info('User logged in successfully', ['user_id' => $userId]);
                return redirect('/dashboard')->with('success', 'Registrasi berhasil!');
            } else {
                Log::error('User model not found', ['user_id' => $userId]);
                return redirect('/login')
                    ->withErrors(['error' => 'Gagal membuat akun. Silakan coba lagi.'])
                    ->withInput()
                    ->with('register_errors', true);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation error', ['errors' => $e->errors()]);
            return redirect('/login')
                ->withErrors($e->errors())
                ->withInput()
                ->with('register_errors', true);
        } catch (\Exception $e) {
            // Tangkap semua exception lainnya (database error, dll)
            Log::error('Registration error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect('/login')
                ->withErrors(['error' => 'Terjadi kesalahan saat registrasi: ' . $e->getMessage()])
                ->withInput()
                ->with('register_errors', true);
        }
    }
}

