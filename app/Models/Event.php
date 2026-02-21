<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public function era() {
        return $this->belongsTo(Era::class);
    }
}