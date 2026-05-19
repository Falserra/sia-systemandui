@extends('layouts.app')

@section('title','Admin Dashboard')

@section('content')

<div class="welcome-banner">

<h1>Welcome Admin</h1>

<p>
Manage appointments, monitor statistics,
and handle users through SRAS.
</p>

</div>


<div class="stats">

<div class="stat-card">
<h3>Total</h3>
<p>{{ $stats['totalAppointments'] }}</p>
</div>

<div class="stat-card">
<h3>Pending</h3>
<p>{{ $stats['pendingAppointments'] }}</p>
</div>

<div class="stat-card">
<h3>Confirmed</h3>
<p>{{ $stats['confirmedAppointments'] }}</p>
</div>

<div class="stat-card">
<h3>Completed</h3>
<p>{{ $stats['completedAppointments'] }}</p>
</div>

</div>


<div class="card">

<div class="card-title">
Upcoming Appointments
</div>

<div class="card-content">

<table>

<tr>
<th>Student</th>
<th>Service</th>
<th>Date</th>
<th>Status</th>
</tr>

@foreach($todayAppointments as $a)

<tr>

<td>{{ $a->user->full_name }}</td>

<td>{{ $a->appointmentType->name }}</td>

<td>{{ $a->appointment_date }}</td>

<td>{{ ucfirst($a->status) }}</td>

</tr>

@endforeach

</table>

</div>

</div>

@endsection