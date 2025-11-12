<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'title',
        'description',
        'content',
        'author',
        'date_created',
    ];

    public $timestamps = true; // usa created_at / updated_at

    // Si quieres un helper para listar:
    public static function getAll()
    {
        return self::all();
    }
}
