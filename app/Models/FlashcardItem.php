<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashcardItem extends Model
{
    /** @use HasFactory<\Database\Factories\FlashcardItemFactory> */
    use HasFactory;
    use HasUuids;
}
