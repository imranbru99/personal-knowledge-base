<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WikiNote extends Model
{
    protected $table = 'wiki_notes';

    protected $fillable = ['title', 'slug_key', 'summary', 'source', 'trusted'];

    protected $casts = ['trusted' => 'boolean'];
}
