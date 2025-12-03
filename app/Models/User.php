<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory; // << add this
class User extends Authenticatable
{
     use HasFactory, Notifiable; // << add HasFactory here

    protected $fillable = [
        'name','email','password','company_id','role_id'
    ];

    protected $hidden = [
        'password','remember_token'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function shortUrls(): HasMany
    {
        return $this->hasMany(ShortUrl::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role && strtolower($this->role->name) === 'superadmin';
    }
}
