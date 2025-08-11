<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Login Credentials</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="margin: 0; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="text-align: center;">
                            <h2 style="color: #2a2a2a;">Welcome to {{ config('app.name') }}</h2>
                            <p style="color: #555;">Dear <strong>{{ $name }}</strong>,</p>
                            <p style="color: #555; font-size: 15px;">
                                Your account has been created successfully.  
                                Below are your login credentials:
                            </p>

                            <div style="margin: 20px 0; padding: 15px; background-color: #f1f1f1; border-left: 4px solid #4CAF50; text-align: left;">
                                <p style="margin: 0; font-size: 16px;"><strong>Username:</strong> {{ $username }}</p>
                                <p style="margin: 0; font-size: 16px;"><strong>Password:</strong> {{ $password }}</p>
                            </div>

                            <p style="color: #555; font-size: 14px;">
                                Please click the button below to log in:
                            </p>

                            <a href="{{ $loginUrl }}" 
                               style="display: inline-block; padding: 12px 25px; background-color: #4CAF50; color: #fff; font-size: 16px; font-weight: bold; text-decoration: none; border-radius: 5px;">
                                Login Now
                            </a>

                            <p style="margin-top: 40px; color: #888; font-size: 13px;">
                                — The {{ config('app.name') }} Team
                            </p>
                        </td>
                    </tr>
                </table>
                <p style="font-size: 12px; color: #999; margin-top: 20px;">
                    This is an automated message. Please do not reply.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
