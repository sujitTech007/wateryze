WATERYZE ACCOUNT SECURITY

Hello {{ $name }},

{{ $purpose === 'signup' ? 'Use this code to verify your email and finish creating your Wateryze account.' : ($purpose === 'password_reset' ? 'Use this code to verify your email before changing your Wateryze password.' : 'Use this code to finish signing in to your Wateryze account.') }}

Your 4-digit code is: {{ $code }}

This code expires in 10 minutes and can be used once. For your security, do not share it with anyone.
If you did not request this code, you can safely ignore this email.
