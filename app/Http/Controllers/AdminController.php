<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Halaman Login Admin
    public function showLogin()
    {
        if (session('is_admin')) {
            return redirect('/admin/dashboard');
        }
        return view('admin.login');
    }

    // Proses Login Admin
    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        // Username: admin, Password: admin123 (Bisa diganti sesuai kebutuhan)
        if ($credentials['username'] === 'admin' && $credentials['password'] === 'admin123') {
            session(['is_admin' => true]);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // Halaman Dashboard Admin
    public function dashboard()
    {
        if (!session('is_admin')) {
            return redirect('/admin/login');
        }

        $comments = Comment::latest()->get();
        return view('admin.dashboard', compact('comments'));
    }

    // Hapus Komentar dari Dashboard
    public function destroyComment($id)
    {
        if (!session('is_admin')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $comment = Comment::find($id);
        if ($comment) {
            $comment->delete();
            return back()->with('success', 'Komentar berhasil dihapus.');
        }

        return back()->with('error', 'Komentar tidak ditemukan.');
    }

    // Logout Admin
    public function logout()
    {
        session()->forget('is_admin');
        return redirect('/admin/login');
    }
}