<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Newsletter' }}</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    {!! nl2br(e($content)) !!}
    <br><br>
    <p>Regards,</p>
    <p>{{ config('app.name') }}</p>
</body>
</html>
