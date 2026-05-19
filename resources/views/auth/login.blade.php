<!DOCTYPE html>
<html>
<head>
<title>Login - SRAS</title>

<style>

:root{
    --primary-maroon:#800000;
    --light-bg:#FFF5F5;
    --border-color:#D3A2A2;
}

body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:var(--light-bg);
    font-family:'Segoe UI',sans-serif;
}

.login-card{

    width:400px;
    background:white;
    padding:35px;
    border-radius:10px;
    border:2px solid var(--border-color);

    box-shadow:
    0 5px 15px rgba(0,0,0,.15);

}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo h1{
    color:var(--primary-maroon);
}

input{

    width:100%;
    padding:12px;
    margin-bottom:15px;

    border:1px solid #ddd;
    border-radius:5px;
}

button{

    width:100%;
    padding:12px;

    background:var(--primary-maroon);

    color:white;
    border:none;
    border-radius:5px;

    cursor:pointer;
}

button:hover{

    background:#660000;
}

.register-link{

    margin-top:15px;
    text-align:center;
}

a{
    color:var(--primary-maroon);
}

.error{
    color:red;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="login-card">

<div class="logo">

<h1>SRAS</h1>

<p>School Registrar Appointment System</p>

</div>

@if(session('error'))

<p class="error">

{{ session('error') }}

</p>

@endif

<form method="POST"
      action="{{ route('login.submit') }}">

@csrf

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit">

Login

</button>

</form>

<div class="register-link">

No account?

<a href="{{ route('register') }}">
Register
</a>

</div>

</div>

</body>
</html>