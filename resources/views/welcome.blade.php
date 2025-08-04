<!DOCTYPE html>
<html>

<head>
    <title>Keycloak Login</title>
</head>

<body>
    @if (session('errors'))
    <div style="color:red">{{ session('errors')->first() }}</div>
    @endif

    <a href="{{ route('keycloak.login') }}">🔐 Login with Keycloak</a>
</body>

</html>
