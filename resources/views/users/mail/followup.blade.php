<!DOCTYPE html>
<html>
<head>
  <title>follow-up email template</title>
  <style>
    body {
      background: #e9ecef;
      padding: 20px;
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
      /*background-color: #6359ae;*/
      color: #000000;
      padding: 10px 20px;
      text-align: center;
    }

    .email-body {
      padding: 30px;
    }

    .footer {
      margin-top: 40px;
      font-size: 13px;
      color: #777;
      text-align: center;
      padding-bottom: 20px;
    }
  </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        @if($lead->status == 'abstract')
            <h2>{{ $subjectLine }}</h2>
        @elseif($lead->status == 'registration')
            <h2>{{ $subjectLine }}</h2>
        @endif
    </div>

    <div class="email-body">
        <h3>Dear {{ $lead->name }},</h3>

        <p>We hope this message finds you well.</p>

        <p>
            {!! ($bodyContent) !!}
        </p>

        <p style="margin-top: 25px;">
            If you've already completed it, feel free to ignore this message.
        </p>
    </div>
</div>

</body>
</html>
