@extends('users.layouts.master')
@section('content')
 <!DOCTYPE html>
<html>
<head>
  <title>follow-up email template</title>
  <style>
    body {
      background: #e9ecef;
      /*padding: 20px;*/
    }

    .email-container {
      max-width: 600px;
      margin: auto;
      background: #f8f9fa;
      padding: 0;
      border-radius: 10px;
      font-family: Arial, sans-serif;
      color: #333;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .email-header {
      background-color: #6359ae;
      color: white;
      padding: 10px 20px;
      text-align: center;
    }
    
    .email-header h2{
        font-family: Sans-Serif;
      color: white;
      font-size: 20px;
      padding: 10px 20px;
      text-align: center;
    }

    .email-body {
      padding: 30px;
    }
  </style>
</head>
<body>
       <div class="card-header">
        <h2>Templates</h2>
      </div> 
<div class="email-container mt-4">
  

  @php
    $emailStatus = strtolower($emailTemplate->status);
    $title = $emailStatus === 'abstract' ? 'Abstract Submission Reminder' : 'Registration Reminder';
  @endphp

  <div class="email-header">
    <h2>{{ $title }}</h2>
  </div>

  <div class="email-body">
    <h5>Dear <span>{{ $emailTemplate->title }}</span>,</h5>
   <br>
  <p>{!! $emailTemplate->body !!}</p>
  
    
    <p style="margin-top: 25px;">If you've already completed it, feel free to ignore this message.</p>
  </div>
</div>

</body>
</html>

@endsection