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
            <h3 style="color: #d8971dff;">🎁 You got a new discount coupon!</h3>

            <p>Use the coupon code below to get upto <strong>{{ $coupon->type == 'Fixed' ? '$' . $coupon->max_discount_amount . ' OFF' : $coupon->max_discount_amount . '% OFF' }}</strong>:</p>

            <p style="font-size: 20px; font-weight: bold; color: #2b2b2b; border: 1px dashed #ccc; padding: 10px; display: inline-block;">
                {{ $coupon->code }}
            </p>

            <p>This coupon is valid for: {{ $coupon->end_at }}</p>

            <p style="margin-top: 30px;">If you have any questions, contact us at <a href="mailto:support@goldlync.com">support@goldlync.com</a>.</p>

            <p>Enjoy the savings and thanks for being part of GoldLync!<br>
            — The GoldLync Team</p>
        </td>
    </tr>
</table>

</body>
</html>
