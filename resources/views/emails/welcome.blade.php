<!doctype html>
<html>
<body>
  <h2>Welcome, {{ $user->name }}!</h2>
  <p>Your account has been created on <strong>Nassima Project</strong>.</p>

  @if($tempPassword)
    <p><strong>Temporary password:</strong> {{ $tempPassword }}</p>
  @endif

  <p>You can sign in at: {{ url('/login') }}</p>
</body>
</html>
