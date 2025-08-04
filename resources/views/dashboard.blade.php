<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    مرحبًا، {{ auth()->user()->name }} (<{{ auth()->user()->email }}>).<br>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button>Logout</button>
        </form>
</body>

</html>
