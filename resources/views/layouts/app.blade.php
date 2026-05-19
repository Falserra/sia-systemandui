<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'SRAS')</title>

<style>

:root{
    --primary-maroon:#800000;
    --light-bg:#FFF5F5;
    --border-color:#D3A2A2;
    --text-dark:#333;
    --text-light:#fff;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:var(--light-bg);
    color:var(--text-dark);
}

/* Navbar */

.navbar{
    background:var(--primary-maroon);
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 5%;
}

.logo{
    font-size:22px;
    font-weight:bold;
}

.nav-links{
    display:flex;
    gap:20px;
    align-items:center;
}

.nav-links a{
    color:white;
    text-decoration:none;
}

.nav-links a:hover{
    text-decoration:underline;
}

.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}

/* Welcome card */

.welcome-banner{
    background:white;
    border:2px solid var(--border-color);
    border-radius:6px;
    padding:25px;
    margin-bottom:25px;
}

.welcome-banner h1{
    color:var(--primary-maroon);
    margin-bottom:10px;
}

/* Buttons */

.btn{
    background:var(--primary-maroon);
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}

.btn:hover{
    background:#660000;
}

/* Statistics */

.stats{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.stat-card{
    background:white;
    border:2px solid var(--border-color);
    padding:20px;
    border-radius:5px;
    flex:1;
    min-width:180px;
}

.stat-card h3{
    color:var(--primary-maroon);
}

/* Cards */

.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:white;
    border:2px solid var(--border-color);
    border-radius:6px;
    overflow:hidden;
}

.card-title{
    background:var(--primary-maroon);
    color:white;
    padding:10px;
    font-weight:bold;
}

.card-content{
    padding:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

th{
    background:#eee;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
    SRAS
</div>

<div class="nav-links">

@if(auth()->check())

<a href="{{ route('dashboard') }}">
Dashboard
</a>

@if(auth()->user()->role->name=='admin')

<a href="{{ route('admin.appointments.index') }}">
Appointments
</a>

<a href="{{ route('admin.users.index') }}">
Users
</a>

@endif

<form method="POST"
      action="{{ route('logout') }}"
      style="display:inline">

    @csrf

    <button class="btn">
        Logout
    </button>

</form>

@endif

</div>

</div>

<div class="container">

@yield('content')

</div>

</body>
</html>