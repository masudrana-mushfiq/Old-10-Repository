<!DOCTYPE html>
<html>

<head>
	<title>Password Reset OTP</title>
</head>

<body>
	<p>Hello {{ $name }},</p>
	<p>Your OTP for password reset is: <strong>{{ $otp }}</strong></p>
	<p>This code will expire in 3 minutes.</p>
	<p>Thank you,<br>Team {{ config('app.name') }}</p>
</body>

</html>