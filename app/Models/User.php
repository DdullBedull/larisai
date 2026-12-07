<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'shop_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        // akun baru yang mendaftar sendiri = pemilik kedainya sendiri
        static::created(function (User $user) {
            if ($user->shop_id === null) {
                $user->forceFill(['shop_id' => $user->id])->saveQuietly();
            }
        });
    }

    // data kedai terikat ke shop_id, jadi staf otomatis melihat data pemiliknya
    public function menus()
    {
        return $this->hasMany(Menu::class, 'user_id', 'shop_id');
    }

    public function ingredients()
    {
        return $this->hasMany(Ingredient::class, 'user_id', 'shop_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id', 'shop_id');
    }

    public function shopOwner()
    {
        return $this->belongsTo(User::class, 'shop_id');
    }

    public function getShopNameAttribute(): string
    {
        return $this->shopOwner?->name ?? $this->name;
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isGudang(): bool
    {
        return $this->role === 'gudang';
    }

        // halaman pertama setelah login, sesuai role
    public function homeRoute(): string
    {
        return match ($this->role) {
            'kasir' => 'pos.index',
            'gudang' => 'ingredients.index',
            default => 'dashboard',
        };
    }
}