<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model {
    protected $fillable = ['name', 'subject', 'sender_name', 'sender_email', 'content', 'status', 'scheduled_at', 'smtp_config_id'];
    public function smtpConfig() { return $this->belongsTo(SMTPConfig::class); }
}