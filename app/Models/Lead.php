<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EmailTemplate;

class Lead extends Model {
    protected $fillable = [ 'user_id', 'message_id', 'country', 'name', 'email', 'mobile', 'last_followup_sent_at', 'followup_count', 'status'];
    
    public function user() { return $this->belongsTo(User::class, 'assigned_to'); }
    
    public function emailTemplate()
    {
        return $this->belongsTo(EmailTemplate::class, 'template_id');
    }
}
