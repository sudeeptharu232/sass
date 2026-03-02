<?php

namespace App\Models;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = ['id'];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);
    }
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
