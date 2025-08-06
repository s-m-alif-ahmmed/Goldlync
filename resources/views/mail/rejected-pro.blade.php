<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">

<table style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px;">
    <tr>
        <td>
            <h2 style="color: #1d4ed8;">Hi, {{ $user->name }}</h2>

            <p>Thank you for submitting your documents and completing your GoldLync application. After carefully reviewing your information, we were unable to approve your profile at this time due to the following issue(s):</p>

            <p style="margin-top: 10px;"><strong>Reason(s) for Rejection:</strong></p>

            <p>{!! $reason !!}</p>

            <p style="margin-top: 10px;">This decision is not final. You’re welcome to reapply once the issue is resolved.</p>
            
            <p style="margin-top: 10px;">To Resubmit:</p>

            <p style="margin-top: 10px;">Please send updated documents or corrected details by replying directly to this email. Make sure all images are:</p>

            <ul style="padding-left: 20px; color: #333; margin-bottom: 20px;">
                <li>Clear, uncropped, and legible</li>
                <li>Current and government-issued</li>
                <li>Matching your registered information</li>
            </ul>

            <p style="margin-top: 20px;">If you have any questions or need clarification, feel free to reach out to us at <a href="mailto:support@goldlync.com">support@goldlync.com</a>.</p>

            <p>We appreciate your interest in GoldLync and hope to welcome you soon.<br>

            <p style="margin-top: 20px;">Warm regards,<br>
            — The GoldLync Team</p>
        </td>
    </tr>
</table>

</body>
</html>

