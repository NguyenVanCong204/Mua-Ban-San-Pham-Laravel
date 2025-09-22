<?php

namespace App\Models\Member;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historys extends Model
{
    use HasFactory;
    protected $table='historys';
    protected $fillable=[
        'email',
        'phone',
        'name',
        'user_id',
        'price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
