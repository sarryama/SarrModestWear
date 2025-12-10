<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relation avec les produits.
     * Un utilisateur peut avoir plusieurs produits.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Récupère le nombre total de produits de l'utilisateur.
     */
    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    /**
     * Récupère les produits les plus récents de l'utilisateur.
     */
    public function recentProducts($limit = 5)
    {
        return $this->products()
                   ->latest()
                   ->limit($limit)
                   ->get();
    }

    /**
     * Récupère la valeur totale des produits de l'utilisateur.
     */
    public function getTotalProductsValueAttribute()
    {
        return $this->products()->sum('price');
    }

    /**
     * Vérifie si l'utilisateur a des produits.
     */
    public function hasProducts()
    {
        return $this->products()->exists();
    }

    /**
     * Récupère les statistiques des produits de l'utilisateur.
     */
    public function getProductsStats()
    {
        return [
            'total' => $this->products_count,
            'total_value' => $this->total_products_value,
            'average_price' => $this->products_count > 0 
                ? $this->total_products_value / $this->products_count 
                : 0,
            'latest' => $this->recentProducts(3),
        ];
    }
}