<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class EmailTemplateController extends Controller
{
    public function regitserTemplates()
    {
        $data['emailTemplates'] = EmailTemplate::where('status', 'registration')->get();
        foreach ($data['emailTemplates'] as $template)
        {
            $template->status = strtolower($template->status);
        }
        return view('users.templates.email_templates', $data);
    }
    
    public function abstractTemplate()
    {
        $data['emailTemplates'] = EmailTemplate::where('status', 'abstract')->get();
        
        return view('users.templates.abstract_index', $data);
    }
    
    public function emailTemplateAdd()
    {
        return view('users.templates.create_email_template');
    }
    
    public function storeEmailTemplate(Request $request)
    {
       
        $validate = Validator::make($request->all(), [
          'subject' => 'required|string',
          'body' => 'required|string',
          'followup_number' => 'required|integer',
          'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,csv|max:5120',
          'status' => 'required|string'
        ]);
         
        if($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }
        
        if($request->hasFile('attachment'))
        {
            $file = $request->file('attachment');
            $fileName = time(). '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('templates/attachments/'), $fileName);
        }
        
        EmailTemplate::create([
          'user_id' => Auth::user()->id,
          'subject' => $request->subject,
          'attachment' => $fileName,
          'body' => $request->body,
          'followup_number' => $request->followup_number,
          'status' => $request->status,
          
        ]);
        
        if($request->status === 'abstract')
        {
            return redirect()->route('abstract.templates');
        }
        
        return redirect()->route('register.templates');
    }
    
    public function emailTemplateView($id)
    {
        $data['emailTemplate'] = EmailTemplate::find($id);
        return view('users.templates.view_email_templates', $data);
    }
    
    public function emailTemplateEdit($id){
        $data['emailTemplate'] = EmailTemplate::find($id);
        
        return view('users.templates.edit_email_template', $data);
    }
    
    public function emailTemplateUpdate(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
          'subject' => 'required|string',
          'body' => 'required|string',
          'followup_number' => 'required|integer',
          'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,csv|max:5120',
          'status' => 'required|string'
        ]);
         
        if($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }
        
       $emailTemplate = EmailTemplate::where('id', $id)->first();
       
       if($request->hasFile('attachment'))
       {
           $file = $request->file('attachment');
           $fileName = time(). '_' . uniqid() . '.' . $file->getClientOriginalExtension();
           $file->move(public_path('templates/'), $fileName);
       }
       
        $emailTemplate->update([
        'subject' => $request->input('subject'),
        'attachment' => $fileName,
        'body' => $request->input('body'),
        'followup_number' => $request->input('followup_number'),
        'status' => $request->input('status'),
    ]);
      if($emailTemplate->status == 'abstract')
      {
       return redirect()->route('abstract.templates');   
      }else{
       return redirect()->route('register.templates');   
      }
    }
    
    public function emailTemplateDelete($id)
    {
        $emailTemplate = EmailTemplate::find($id);
        $emailTemplate->delete();
        
        return redirect()->back();
    }
}
