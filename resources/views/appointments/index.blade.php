@extends('layouts.app')

@section('title','My Appointments')

@section('content')

<h1>My Appointments</h1>

@if(session('success'))

<div class="card">

<p style="color:green">
{{ session('success') }}
</p>

</div>

@endif


<div class="card">

<div class="card-title">
My Appointment History
</div>

<div class="card-content">

<table>

<tr>
    <th>Reference</th>
    <th>Service</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>
</tr>

@forelse($appointments as $a)

<tr>

<td>
{{ substr($a->id,0,8) }}
</td>

<td>
{{ $a->appointmentType->name ?? 'N/A' }}
</td>

<td>
{{ \Carbon\Carbon::parse($a->appointment_date)->format('M d, Y') }}
</td>

<td>
{{ \Carbon\Carbon::parse($a->start_time)->format('g:i A') }}
</td>

<td>

@if($a->status=='pending')

<span style="color:orange;font-weight:bold">
Pending
</span>

@elseif($a->status=='confirmed')

<span style="color:blue;font-weight:bold">
Confirmed
</span>

@elseif($a->status=='completed')

<span style="color:green;font-weight:bold">
Completed
</span>

@elseif($a->status=='cancelled')

<span style="color:red;font-weight:bold">
Cancelled
</span>

@endif

</td>

<td>

@if(in_array($a->status,['pending','confirmed']))

<form method="POST"
      action="{{ route('appointments.cancel',$a->id) }}"
      style="display:inline">

@csrf

<button class="btn"
onclick="return confirm('Cancel appointment?')">

Cancel

</button>

</form>

@else

<span style="color:gray">

No actions available

</span>

@endif

</td>

</tr>

@empty

<tr>

<td colspan="6"
style="text-align:center">

No appointments found.

</td>

</tr>

@endforelse

</table>

</div>

</div>

@endsection