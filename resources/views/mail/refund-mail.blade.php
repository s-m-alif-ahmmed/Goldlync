<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">

<table style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px;">
    <tr>
        <td>
            <h2 style="color: #1d4ed8;">Hi {{ $user->name }},</h2>

            <p>We’ve processed your refund of Refund Amount: {{ $amount }} for Reason for Refund #{{$order->order_number}}</p>

            <p>The funds have been credited back to your GoldLync Account</p>

            <p style="margin-top: 30px;">If you have any questions about this refund or need assistance with your account, reach out to us at<a href="mailto:support@goldlync.com">support@goldlync.com</a>.</p>

            <p>Ready to get back to booking jobs? Explore new opportunities in your area now!</p>

            <a href="https://goldlync.netlify.app/constructor-profile/jobs" style="background: #10b981; color: white; padding: 5px 15px; border-radius: 5px; text-decoration: none;">
                Browse Jobs Now
            </a>

            <p>Thank you for being a valued GoldLync pro!</p>

            <p>Best,<br>
            — The GoldLync Team</p>
        </td>
    </tr>
</table>

</body>
</html>
