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

            <p>Great news! Your job, “{{ $desc }},” with a budget of {{ $budget }}, has been successfully posted on GoldLync.</p>

            <p>Verified pros in your area are reviewing it now and will respond soon to take on your project.</p>

            <p>What’s next?</p>

            <ul style="padding-left: 20px; color: #333; margin-bottom: 20px;">
                <li>Check your inbox or GoldLync dashboard for responses from interested pros.</li>
                <li>Review their profiles, licenses, and insurance details to choose the best match.</li>
            </ul>

            <a href="https://goldlync.netlify.app/profile/my-jobs/pending" style="background: #10b981; color: white; padding: 5px 15px; border-radius: 5px; text-decoration: none;">
                View Your Job Details
            </a>

            <p style="margin-top: 30px;">Need help? Contact us at <a href="mailto:support@goldlync.com">support@goldlync.com</a>.</p>

            <p style="margin-top: 10px;">Best,<br>
            — The GoldLync Team</p>
        </td>
    </tr>
</table>

</body>
</html>