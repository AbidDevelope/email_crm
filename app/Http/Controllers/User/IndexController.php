<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Lead;

class IndexController extends Controller
{
    public function index()
    {
        $data['lead'] = Lead::all();
        $data['registrationCount'] = Lead::whereRaw('LOWER(status) = ?', ['registration'])->count();
        $data['abstractCount'] = Lead::whereRaw('LOWER(status) = ?', ['abstract'])->count();
        return view('users.dashboard', $data);
    }
    
     public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate(); 
    
    $request->session()->regenerateToken(); 

    return redirect()->route('user.login');
}

}
