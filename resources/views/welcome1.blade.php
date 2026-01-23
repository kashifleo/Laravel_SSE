<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST" action="#">
    @csrf

    <x-input name="name" label="Full Name" value="Hello this istest" placeholder="Enter your name"/>

    <x-input name="email" type="email" placeholder="Enter your email"/>

    <x-input name="password" type="password" placeholder="Enter your password"/>

    <button type="submit">Register</button>
</form>

</body>
</html>
