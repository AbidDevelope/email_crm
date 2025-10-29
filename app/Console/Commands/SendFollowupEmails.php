<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\FollowUpEmail;
use App\Models\Lead;
use App\Models\EmailTemplate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendFollowupEmails extends Command
{
  
    protected $signature = 'followup:send';
   
    protected $description = 'Send follow-up emails to leads every 6 days';

   
    public function handle()
    {

       $leads = Lead::whereTime('last_followup_sent_at', '<=', now()->subMinutes(1))
                    ->where('followup_count', '<', 6)
                    ->get();

        foreach($leads as $lead)
        {
            $nextFollowup  = $lead->followup_count + 1;

            $template = EmailTemplate::where('status', $lead->status)->where('followup_number', $nextFollowup)->first();
      

            if($template)
            {
                $subject = str_replace('{name}', $lead->name, $template->subject);
                $body = str_replace('{name}', $lead->name, $template->body);
                $attachment = $template->attachment;

                Mail::to($lead->email)->send(new FollowUpEmail($lead, $subject, $body, $attachment));

                $lead->update([
                    'followup_count' => $nextFollowup,
                    'last_followup_sent_at' => now()
                ]);

                 $this->info("Follow-up #$nextFollowup sent to {$lead->email}");
            }
        }
    }
}
