<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">

<table style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px;">
    <tr>
        <td>
            <h2 style="color: #1d4ed8;">Hi {{ $name }},</h2>

            <p>Your purchase of <strong>{{ $coins }} Lync Coins</strong> was successful!</p>

            <p><strong>Total Amount Paid:</strong> ${{ number_format($amount, 2) }}</p>

            <p>You can now use your Lync Coins to apply for jobs and grow your business on GoldLync.</p>

            <a href="https://goldlync.netlify.app/constructor-profile" style="background: #10b981; color: white; padding: 5px 15px; border-radius: 5px; text-decoration: none;">
                Go to Dashboard
            </a>

            <p style="margin-top: 30px;">If you have any questions, contact us at <a href="mailto:support@goldlync.com">support@goldlync.com</a>.</p>

            <p>Thanks for trusting GoldLync,<br>
            — The GoldLync Team</p>
        </td>
    </tr>
</table>

</body>
</html>
