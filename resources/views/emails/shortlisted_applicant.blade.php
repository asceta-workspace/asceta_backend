<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>ASCETA Recruitment Shortlisting Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-top: 5px solid #2563eb;">
        <h2 style="color: #2563eb;">ASCETA Recruitment Shortlisting Notification</h2>

        <p>Dear {{ $fullName }},</p>

        <p>
            Congratulations! Your application for <strong>{{ $positionApplied }}</strong>
            @if($department)
                in the <strong>{{ $department }}</strong>
            @endif
            has been shortlisted.
        </p>

        <div style="background-color: #f3f4f6; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p style="margin: 5px 0;"><strong>Application ID:</strong> <span style="font-size: 1.2em; font-weight: bold; color: #2563eb;">{{ $applicationId }}</span></p>
            <p style="margin: 5px 0;"><strong>Position applied for:</strong> {{ $positionApplied }}</p>
            @if($department)
                <p style="margin: 5px 0;"><strong>Department / School:</strong> {{ $department }}</p>
            @endif
            <p style="margin: 5px 0;"><strong>Status:</strong> Shortlisted</p>
        </div>

        @if($message)
            <p>{{ $message }}</p>
        @endif

        <p>Please keep your Application ID safe, as you may need it for communications and verification.</p>
        <p>Further information about the next stage will be communicated to shortlisted candidates.</p>

        <p>Congratulations once again.</p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 0.8em; color: #888;">Abia State College of Education (Technical) Arochukwu</p>
        <p style="font-size: 0.8em; color: #888;">Recruitment Unit</p>
    </div>
</body>
</html>
