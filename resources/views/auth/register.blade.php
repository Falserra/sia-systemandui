@extends('layouts.app')

@section('title','Register')

@section('content')

<div style="max-width:500px;margin:auto;">

<div class="card">

<div class="card-title">

Create Account

</div>

<div class="card-content">

@if($errors->any())

<div style="color:red;margin-bottom:15px">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif


<form method="POST"
      action="{{ route('register.submit') }}">

@csrf


<div style="margin-bottom:15px">

<label>First Name</label>

<input type="text"
       name="first_name"
       value="{{ old('first_name') }}"
       style="width:100%;padding:10px">

</div>


<div style="margin-bottom:15px">

<label>Last Name</label>

<input type="text"
       name="last_name"
       value="{{ old('last_name') }}"
       style="width:100%;padding:10px">

</div>


<div style="margin-bottom:15px">

<label>School ID</label>

<input type="text"
       name="school_id"
       value="{{ old('school_id') }}"
       style="width:100%;padding:10px">

</div>


<div style="margin-bottom:15px">

<label>Phone</label>

<input type="text"
       name="phone"
       value="{{ old('phone') }}"
       style="width:100%;padding:10px">

</div>


<div style="margin-bottom:15px">

<label>Email</label>

<input type="email"
       name="email"
       value="{{ old('email') }}"
       style="width:100%;padding:10px">

</div>


<div style="margin-bottom:15px">

<label>Password</label>

<input type="password"
       id="password"
       name="password"
       style="width:100%;padding:10px">

<label style="font-size: 0.9rem;">
    <input type="checkbox" onclick="togglePassword()">
    Show password
</label>

</div>


<div style="margin-bottom:20px">

<label>Confirm Password</label>

<input type="password"
       id="password_confirmation"
       name="password_confirmation"
       style="width:100%;padding:10px">

<label style="font-size: 0.9rem;">
    <input type="checkbox" onclick="toggleConfirmPassword()">
    Show confirm password
</label>

</div>



<script>
function togglePassword() {
    let el = document.getElementById('password');
    el.type = el.type === "password" ? "text" : "password";
}

function toggleConfirmPassword() {
    let el = document.getElementById('password_confirmation');
    el.type = el.type === "password" ? "text" : "password";
}
</script>


<button type="submit"
        class="btn">

Register

</button>

</form>


<br><br>

Already have an account?

<a href="{{ route('login') }}">
Login
</a>

</div>

</div>

</div>

@endsection