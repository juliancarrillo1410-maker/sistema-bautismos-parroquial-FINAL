<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Padrino extends Model
{
    use HasFactory;

    protected $table = 'padrinos';

    protected $fillable = ['nombre_completo', 'orden'];

    public function bautismo(): BelongsTo
    {
        return $this->belongsTo(Bautismo::class)->withTrashed();
    }
}
