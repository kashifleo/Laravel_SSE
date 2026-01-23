<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST" action="#">
    @csrf

    <x-input name="email" type="email" />

    <x-input name="password" type="password" />

    <button type="submit">Login</button>
</form>

</body>
</html>
