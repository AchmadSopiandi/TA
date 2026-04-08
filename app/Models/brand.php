<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class brand extends Model
{
    use HasFactory;

    protected $table = 'brands';
    protected $primaryKey = 'brand_id';
    public $timestamps = false;

    protected $fillable = ['brand_id', 'nama_brand'];

    public function products()
    {
        return $this->hasMany(product::class, 'brand_id', 'brand_id');
    }
}