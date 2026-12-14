<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdminActivity extends Model
{
    protected $fillable = ['action', 'description'];

    public static function record(string $action, string $description): void
    {
        self::create(['action' => $action, 'description' => $description]);
    }
}
