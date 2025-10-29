<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Lead;
use Illuminate\Support\Facades\Mail;
use App\Mail\FollowUpEmail;
use App\Models\EmailTemplate;

class LeadController extends Controller
{
    public function index()
    {
        $data['leads'] = Lead::where('status', 'abstract')->latest()->get();
       foreach ($data['leads'] as $lead)
       {
           $lead->status = strtolower($lead->status);
       }
        
        return view('users.lead.index', $data);
    }
    
    public function addlead()
    {
        $data['templates'] = EmailTemplate::all();
        return view('users.lead.lead_add', $data);
    }
    
   public function createLead(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|unique:leads,email',
            'country' => 'nullable',
            'status'  => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    
        $lead = Lead::create([
            'user_id'               => Auth::id(),
            'name'                  => $request->input('name'),
            'email'                 => $request->input('email'),
            'mobile'                => $request->input('mobile'),
            'country'               => $request->input('country'),
            'status'                => $request->input('status'),
            'last_followup_sent_at' => now(),
            'followup_count'        => 1
        ]);
    
        $template = EmailTemplate::where('status', $lead->status)
                            ->where('followup_number', 1)
                            ->first();
                            
        if ($template) {
            $subject = str_replace('{{name}}', $lead->name, $template->subject);
            $body    = str_replace('{{name}}', $lead->name, $template->body);
    
            $attachment = $template->attachment;
            
            if (!$lead->message_id) {
                $lead->message_id = "lead-{$lead->id}@technotipsolutions.com";
                $lead->save();
            }

            
    
          $test =  Mail::to($lead->email)->send(
                new FollowUpEmail($lead, $subject, $body, $attachment)
            );
            
            
        }
    
        return redirect()->route('abstract.index')->with('success', 'Lead created and follow-up mail sent!');
    }

    
    public function regIndex()
    {
        $data['leads'] = Lead::where('status', 'registration')->latest()->get();
        foreach ($data['leads'] as $lead)
        {
            $lead->status = $lead->status;
        }
        return view('users.lead.register_index', $data);
    }
    
    public function showAbstract()
    {
        return view('users.followup_form.abstract_form');
    }
    
    public function showRegistration()
    {
        return view('users.followup_form.show_registration');
    }
    
    public function leadEdit($id)
    {
        $data['lead'] = Lead::where('id', $id)->first();
        $data['templates']  = EmailTemplate::all();
        
        return view('users.lead.edit', $data);
    }
    
   public function leadUpdate(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'email'  => 'required|email',
            'status' => 'required|in:abstract,registration',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }

        $lead = Lead::findOrFail($id);

        $statusChanged = $lead->status !== $request->status;

        $lead->name = $request->name;
        $lead->email = $request->email;
        $lead->mobile = $request->mobile;
        $lead->status = $request->status;
        $lead->save();

        if ($statusChanged && $lead->followup_count < 1) {
            $template = EmailTemplate::where('status', $lead->status)
                ->where('followup_number', 1)
                ->first();

            if ($template) {
                $subject = str_replace('{{name}}', $lead->name, $template->subject);
                $body = str_replace('{{name}}', $lead->name, $template->body);

                Mail::to($lead->email)->send(new FollowUpEmail($lead, $subject, $body));

                $lead->update([
                    'followup_count' => 1,
                    'last_followup_sent_at' => now(),
                ]);
            }
        }
        
        if($lead->status == 'abstract')
        {
            return redirect()->route('abstract.index')->with('success', 'Lead updated successfully!');
        }else{
            return redirect()->route('register.index')->with('success', 'Lead updated successfully!');
        }

    }
    
    public function leadDelete($id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();
        
        return redirect()->back()->with('success', 'lead deleted successfully');
    }
    
    public function leadView($id)
    {
        $data['lead'] = Lead::find($id);
        return view('users.lead.view_lead', $data);
    }

   
}
