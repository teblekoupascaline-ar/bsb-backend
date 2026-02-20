<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable {
    use HasApiTokens;
    protected $fillable = ['name', 'prenom', 'email', 'password', 'promotion', 'telephone', 'photo_profil', 'role'];
    public function posts(): HasMany { return $this->hasMany(Post::class); }
}