<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isManager(): bool
    {
        return $this->slug === 'hr_manager';
    }

    public function isEmployee(): bool
    {
        return $this->slug === 'employee';
    }
}
