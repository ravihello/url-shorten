<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth ; 
use App\Models\User ; 
use App\Models\ShortUrl ; 

class AdminController extends Controller
{
    public $user; 
    public $url; 

    public function __construct(User $user, ShortUrl $url)
    {
        $this->user = $user; 
        $this->url = $url; 
    }
    public function dashboard()
    {
        $companyId = Auth::user()->company_id;
        $users = $this->user->getUserByCompanyId($companyId);  
        $shortUrls = $this->url->getShortUrlByCompanyId($companyId);   

        return view('admin.dashboard', compact(
            'users',
            'shortUrls'
        ));
    }

    public function createUser()
    {
        return view('admin.create_user'); 
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:Admin,Member'
        ]);

        $companyId = Auth::user()->company_id; 
        $role = $request->role; 
        $this->user->storeNewUser($request,$companyId,$role);

        return redirect()->route('admin.dashboard')->with('success', 'User created successfully.');
}

    }

