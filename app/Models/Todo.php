<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Todo extends Model
{
    use HasFactory;
    protected $fillable = [
        "title",
        "description",
        "user_id",
        "category_id",
        "status",
        "priority",
        "completed_at",
        "due_date",
        "is_stared",
    ];


        #orm ilişkileri
        public function user(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }
        public function category(): BelongsTo
        {
            return $this->belongsTo(Category::class);
        }

}
