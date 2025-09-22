<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cauthu extends Model
{
    use HasFactory;
    protected $table='cauthu';

    protected $fillable=[
        'ten_cau_thu',
        'tuoi',
        'quoc_tich',
        'vi_tri',
        'luong'
    ];
    public $timestamps = false;
}
