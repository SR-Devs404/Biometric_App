<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Biometric API Token</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="margin: 0; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="text-align: center;">
                            <h2 style="color: #2a2a2a;">Biometric Access Setup</h2>
                            <p style="color: #555;">Dear <strong>{{ $company }}</strong>,</p>
                            <p style="color: #555; font-size: 15px;">
                                Thank you for choosing us as your biometric solutions provider.  
                                Below is your secure API information for device integration:
                            </p>

                            <div style="margin: 20px 0; padding: 15px; background-color: #f1f1f1; border-left: 4px solid #4CAF50; text-align: left;">
                                <p style="margin: 0; font-size: 16px;"><strong>API URL:</strong> {{ $apiUrl }}</p>
                                <p style="margin: 0; font-size: 16px;"><strong>API Token:</strong> {{ $apiToken }}</p>
                            </div>

                            <p style="color: #555; font-size: 14px;">
                                Please store this information securely. It will be required for authenticating with your biometric device.
                            </p>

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
