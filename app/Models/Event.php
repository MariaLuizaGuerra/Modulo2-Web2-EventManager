<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'description', 'date', 'cover'];

    protected $casts = ['date' => 'date'];

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function getStatusAttribute(): string
    {
        if ($this->date->isToday()) {
            return 'Hoje';
        }
        if ($this->date->isFuture()) {
            return 'Em breve';
        }
        return 'Encerrado';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
}
