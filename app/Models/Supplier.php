<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'company_name', 'trading_name', 'nif_number', 'sorca_number',
        'business_type', 'address_street', 'address_suco', 'address_district',
        'address_country', 'phone', 'fax', 'email', 'website',
        'established_year', 'number_of_employees', 'status', 'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    public static array $districts = [
        'Aileu', 'Ainaro', 'Baucau', 'Bobonaro', 'Covalima', 'Dili',
        'Ermera', 'Lautem', 'Liquiçá', 'Manatuto', 'Manufahi', 'Oecusse', 'Viqueque',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
