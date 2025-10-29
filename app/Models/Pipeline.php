<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pipeline extends Model {
    protected $fillable = ['lead_id', 'stage'];
    public function lead() { return $this->belongsTo(Lead::class); }
}
