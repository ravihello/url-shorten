<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth ; 

class ShortUrl extends Model
{
    public function user()
    {
      return $this->belongsTo(User::class);
    }

    public function getShortUrlByCompanyId($companyId)
    {
      $url =   ShortUrl::where('company_id', $companyId)->get();
      return $url; 
    }

    public function getAllLinks()
    {
        $recentUrls = ShortUrl::latest()->take(10)->get();
        return $recentUrls ; 
    }

    public function getLinks()
    {
        $recentUrls = ShortUrl::paginate(10);
        return $recentUrls ; 
    }

    public function codeExistOrNot($code, $companyId)
    {
        $check = ShortUrl::where(['company_id'=>$companyId,'short_code'=>$code])->first(); 

        if(isset($check->short_code) && !is_null($check->short_code)){
          return "code exist" ; 
        }else{
          return "new code found"; 
        }
    }

    public function createShortUrl($originalUrl, $shortUrl)
    {
        $user = Auth::user(); 
        $id = $user->id; 
        $companyId = $user->company_id;

        $url = new ShortUrl ; 
        $url->company_id = $companyId ; 
        $url->user_id = $id ; 
        $url->original_url = $originalUrl; 
        $url->short_code  = $shortUrl ;
        $url->save(); 

        
        return $url; 
    }

    // public function updateShortUrl($original, $short)
    // {
    //     $user = Auth::user(); 
    //     $id = $user->id; 
    //     $companyId = $user->company_id;

    //     $update = ShortUrl::where(['original_url'=>$original,'short_code'=>$short,'company_id'=>$companyId,'user_id'=>$id])->update([
    //       'original_url'=>$original, 
    //       'short_code'=>$short 
    //     ]);  
      
    //     if($update){
    //       return true ; 
    //     }
    //     return false; 
    // }

    public function updateShortUrlHits($code)
    {
        $shortUrl = ShortUrl::where('short_code',$code)->firstOrFail();
        $shortUrl->increment('total_hits');

        return $shortUrl ; 
    }

    public function getCompanyWiseLinks()
    {
        $user = Auth::user(); 
        $companyId = $user->company_id;
        $recentUrls = ShortUrl::where('company_id',$companyId)->paginate(10);
        return $recentUrls ; 
    }


}
