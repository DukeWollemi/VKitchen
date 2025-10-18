<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    //
    use HasFactory;

    public $timestamps = false;

    protected $primaryKey = 'rid';

    protected $fillable = [
        'name',
        'description',
        'type',
        'Cookingtime',
        'ingredients',
        'instructions',
        'uid',
        'image',
    ];
    
    public function user() {
        return $this->belongsTo(User::class, 'uid');
    }
}
