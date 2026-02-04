<!DOCTYPE html>
<html>

<head>
    <title>Payment Successful</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div
        style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-top: 5px solid #2563eb;">
        <h2 style="color: #2563eb;">Payment Confirmation</h2>
        <p>Dear {{ $name }},</p>

        <p>Your payment for the <strong>{{ $formType }}</strong> Application was successful.</p>

        <div style="background-color: #f3f4f6; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p style="margin: 5px 0;"><strong>Application ID:</strong> <span
                    style="font-size: 1.2em; font-weight: bold; color: #2563eb;">{{ $applicationId }}</span></p>
            <p style="margin: 5px 0;"><strong>Transaction Reference:</strong> {{ $txnRef }}</p>
            <p style="margin: 5px 0;"><strong>Amount Paid:</strong> ₦{{ number_format($amount, 2) }}</p>
        </div>

        <p>Please keep your Application ID safe as you will need it to track your application status.</p>

        <p>Thank you for choosing ASCETA.</p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 0.8em; color: #888;">Abia State College of Education (Technical) Arochukwu</p>
    </div>
</body>

</html>