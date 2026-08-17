<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Outside Attendance Punch Request</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f6f9; color: #333333; margin: 0; padding: 20px; }
        .email-container { max-width: 550px; background: #ffffff; margin: 0 auto; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header { background-color: #1e293b; padding: 25px; text-align: center; color: #ffffff; }
        .header h2 { margin: 0; font-size: 20px; font-weight: 600; }
        .content { padding: 30px; line-height: 1.6; }
        .emp-name { font-weight: bold; color: #0f172a; }
        .btn-wrapper { text-align: center; margin: 25px 0; }
        .action-button { background-color: #059669; color: #ffffff !important; padding: 14px 28px; font-weight: bold; text-decoration: none; border-radius: 6px; display: inline-block; font-size: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .link-text-fallback { word-break: break-all; font-size: 12px; color: #2563eb; background-color: #f8fafc; padding: 10px; border-radius: 4px; border: 1px dashed #cbd5e1; text-align: center; }
        .instruction-box { background-color: #fff9db; border-left: 4px solid #f59f00; padding: 15px; border-radius: 4px; margin-top: 25px; font-size: 13px; color: #664d03; }
        .footer { background-color: #f8fafc; padding: 15px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #f1f5f9; }
    </style>
</head>
<body>

<div class="email-container">
    <div class="header">
        <h2>Outside Attendance System</h2>
    </div>

    <div class="content">
        <p>Hello <span class="emp-name">{{ $outsideAttendance->employee->name ?? 'Team Member' }}</span>,</p>
        
        <p>You have been assigned an outside attendance schedule for today. Please register your attendance by following the instructions below:</p>

        <p style="font-weight: 600; color: #1e293b; margin-top: 15px;">👉 INSTRUCTIONS: Click the green button below to open the secure punch screen and register your location and photo snapshot.</p>

        <div class="btn-wrapper">
            <a href="{{ $punchUrl }}" target="_blank" class="action-button">Click Here to Put Attendance</a>
        </div>

        <p style="font-size: 13px; color: #64748b; margin-bottom: 5px;">If the button above does not open, copy this complete web address link manually:</p>
        <div class="link-text-fallback">
            {{ $punchUrl }}
        </div>

        <div class="instruction-box">
            <strong>📢 MOBILE USER NOTICE:</strong><br>
            If you open this email inside an email app (like Gmail or Outlook) and your camera or location buttons feel unclickable, please <strong>copy the link address above</strong>, open your phone's standalone <strong>Google Chrome</strong> or <strong>Safari app</strong>, paste it into the search bar, and submit your punch from there.
        </div>
    </div>

    <div class="footer">
        <p>This tracking reference link is secure and valid strictly for today's assignment context.</p>
    </div>
</div>

</body>
</html>
