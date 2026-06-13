<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth ; 
use Illuminate\Support\Str; 
use App\Models\ShortUrl ; 

class ShortUrlController extends Controller
{
    public  $shortUrl ; 
    public function __construct(ShortUrl $short)
    {
        $this->shortUrl = $short;  
    }

    public function create()
    {
        return view('shorturl.create'); 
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
        $check = $this->shortUrl->codeExistOrNot($shortUrl, $companyId); 
        if($check == "new code found"){
            $insert = $this->shortUrl->createShortUrl($originalUrl, $shortUrl); 
        }
        // else {
        //     $update = $this->shortUrl->updateShortUrl($originalUrl, $shortUrl); 
        // }

        return redirect()->route('admin.dashboard')->with('success', 'Short URL generated successfully.');
    }

    public function redirect($code)
    {
        $redirect = $this->shortUrl->updateShortUrlHits($code); 
        return redirect($redirect->original_url);
    }
    
}
