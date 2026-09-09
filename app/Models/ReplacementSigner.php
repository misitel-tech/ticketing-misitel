<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReplacementSigner extends Model
{
    protected $fillable = ['name', 'group', 'sort_order'];

    public static function group(string $group)
    {
        return static::where('group', $group)->orderBy('sort_order')->get();
    }
}