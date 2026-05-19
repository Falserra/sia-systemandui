@extends('layouts.app')

@section('title','Book Appointment')

@section('content')

<div class="welcome-banner">

    <h1>
        Book Appointment
    </h1>

    <p>
        Select a department, choose a service, and schedule your appointment.
    </p>

</div>


@if ($errors->any())

<div class="card">

<div class="card-content">

<div style="color:red">

<ul>

@foreach ($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

</div>

</div>

@endif


<div class="card">

<div class="card-title">

Appointment Details

</div>

<div class="card-content">

<form method="POST"
      action="{{ route('appointments.store') }}">

@csrf


<div style="margin-bottom:20px">

<label>
<strong>Department</strong>
</label>

<br><br>

<select name="department_id"
        required
        style="width:100%;padding:10px">

<option value="">

Select Department

</option>

@foreach ($departments as $department)

<option value="{{ $department->id }}">

{{ $department->name }}

</option>

@endforeach

</select>

</div>



<div style="margin-bottom:20px">

<label>
<strong>Appointment Type</strong>
</label>

<br><br>

<select name="appointment_type_id"
        required
        style="width:100%;padding:10px">

<option value="">

Select Type

</option>

@foreach ($types as $type)

<option value="{{ $type->id }}">

{{ $type->name }}

</option>

@endforeach

</select>

</div>



<div style="margin-bottom:20px">

<label>
<strong>Date</strong>
</label>

<br><br>

<input type="date"
       name="appointment_date"
       required
       style="width:100%;padding:10px">

</div>



<div style="margin-bottom:20px">

<label>
<strong>Start Time</strong>
</label>

<br><br>

<input type="time"
       name="start_time"
       required
       style="width:100%;padding:10px">

</div>



<div style="margin-bottom:20px">

<label>
<strong>Purpose</strong>
</label>

<br><br>

<textarea
    name="purpose"
    rows="4"
    style="width:100%;padding:10px">

</textarea>

</div>


<div style="display:flex;gap:10px">

<button class="btn"
        type="submit">

Book Appointment

</button>


<a href="{{ route('dashboard') }}">

<button type="button"
        class="btn">

← Back

</button>

</a>

</div>

</form>

</div>

</div>

@endsection