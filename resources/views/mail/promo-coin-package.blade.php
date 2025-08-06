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

            <p>Don’t miss out! For the next 48 hours only, supercharge your GoldLync account with our exclusive offer:</p>

            <p>Buy ${{ $coinPackage->dollar }} in Lync Coins, Get ${{ $coinPackage->coin }} FREE!</p>

            <p>With Lync Coins, you can instantly unlock high-value job opportunities and connect with customers in your area. This is your chance to jumpstart your bookings and grow your business—don’t let it slip away!</p>

            <p>⏳ Offer expires in 48 hours—act now to claim your bonus coins and start bidding on jobs today.</p>

            <a href="https://goldlync.netlify.app/coin-purchase" style="background: #10b981; color: white; padding: 5px 15px; border-radius: 5px; text-decoration: none;">
                💰 Claim Your Bonus Coins Now
            </a>

            <p>Hurry, the clock is ticking!</p>

            <p>Best,<br>
            — The GoldLync Team<br>
            P.S. More coins = more jobs. Don’t wait—this deal won’t last long!</p>
        </td>
    </tr>
</table>

</body>
</html>
