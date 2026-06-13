<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company ; 
use App\Models\User ; 
use App\Models\ShortUrl ; 


class CompanyController extends Controller
{
    public $company; 
    public $user; 
    public $shorturl; 

    public function __construct(Company $company, User $user, ShortUrl $shortUrl)
    {
        $this->company = $company; 
        $this->user = $user; 
        $this->shorturl = $shortUrl; 
    }

    public function index()
    {
        $companies = $this->company->getLatestCompany();
        $allLinks = $this->shorturl->getAllLinks(); 
        return view('superadmin.dashboard', compact('companies','allLinks'));
    }

    public function create()
    {
        return view('superadmin.companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|max:255'
        ]);

        $company = $this->company->storeCompany($request->company_name); 
        $role = "admin"; 
        $this->user->storeNewUser($request,$company->id,$role);

        return redirect()
            ->route('superadmin.dashboard')
            ->with('success', 'Company created successfully');
    }

    public function allUrls()
    {
        $allLinks = $this->shorturl->getLinks(); 
        return view('superadmin.companies.all_links',compact('allLinks'));
    }
}
