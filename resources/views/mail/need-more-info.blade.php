<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">

<table style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px;">
    <tr>
        <td>
            <h2 style="color: #1d4ed8;">Hi, {{ $user->name }}!</h2>

            <p>Thanks for signing up with GoldLync! Before we can complete your application review, we need a bit more information to verify your account.</p>

            <p style="margin-top: 10px;">Please submit the following:</p>

            <p>{!! $info !!}</p>

            <p style="margin-top: 30px;">You can reply directly to this email or send your documents to <a href="mailto:support@goldlync.com">support@goldlync.com</a>.</p>

            <p style="margin-top: 15px;">Once received, we’ll finalize your review and follow up with next steps.</p>

            <p style="margin-top: 20px;">Thank you,<br>
            — The GoldLync Team</p>
        </td>
    </tr>
</table>

</body>
</html>
