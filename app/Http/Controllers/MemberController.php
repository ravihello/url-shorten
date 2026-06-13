<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShortUrl ; 
use Illuminate\Support\Facades\Auth ; 
use Illuminate\Support\Str ;  

class MemberController extends Controller
{
    public $shorturl; 
    public function __construct(ShortUrl $shorturl)
    {
        $this->shorturl = $shorturl; 
    }

    public function dashboard()
    {
        $urls = $this->shorturl->getCompanyWiseLinks(); 

        return view('member.dashboard',compact('urls')); 
    }

    public function create()
    {
        return view('member.create'); 
    }

    public function store(Request $request)
    {
        $user = Auth::user(); 
        $id = $user->id; 
        $companyId = $user->company_id;

        $request->validate([
            'original_url' => 'required|url'
        ]);

        $originalUrl = $request->original_url; 
        $shortUrl = Str::random(8); 
        $check = $this->shorturl->codeExistOrNot($shortUrl, $companyId); 
        if($check == "new code found"){
            $insert = $this->shorturl->createShortUrl($originalUrl, $shortUrl); 
        }

        return redirect()->route('member.dashboard')->with('success', 'Short URL generated successfully.');
    }
}
