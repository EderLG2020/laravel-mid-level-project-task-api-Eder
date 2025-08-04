<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'status',
        'proyecto_id',
        'priority',
        'due_date',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }
}
