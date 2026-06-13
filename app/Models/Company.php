<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function getLatestCompany()
    {
        return Company::withCount('users')->latest()->get();
    }

    public function storeCompany($name) 
    {
        $company = new Company; 
        $company->name = $name; 
        $company->save(); 

        return $company; 
    }
}
