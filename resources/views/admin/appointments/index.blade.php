@extends('layouts.app')

@section('title','Manage Appointments')

@section('content')

<a href="{{ route('admin.dashboard') }}">
    <button class="btn">
        ← Back to Dashboard
    </button>
</a>

<br><br>

<h1>Appointments</h1>

@if(session('success'))
<div class="card">
    <div class="card-content">
        <p style="color:green">
            {{ session('success') }}
        </p>
    </div>
</div>
@endif


<div class="card">

    <div class="card-title">
        Appointment Management
    </div>

    <div class="card-content">

        <table>

            <tr>
                <th>Reference</th>
                <th>Student</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            @forelse($appointments as $a)

            <tr>

                <td>
                    {{ substr($a->id,0,8) }}
                </td>

                <td>
                    {{ $a->user->full_name ?? 'N/A' }}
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

                    @if($a->status=='pending')

                    <form action="{{ route('admin.appointments.confirm',$a->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf

                        <button class="btn">
                            Confirm
                        </button>

                    </form>

                    @endif


                    @if($a->status=='confirmed')

                    <form action="{{ route('admin.appointments.complete',$a->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf

                        <button class="btn">
                            Complete
                        </button>

                    </form>

                    @endif


                    @if(in_array($a->status,['pending','confirmed']))

                    <form action="{{ route('admin.appointments.cancel',$a->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf

                        <button class="btn"
                                onclick="return confirm('Cancel appointment?')">

                            Cancel

                        </button>

                    </form>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7"
                    style="text-align:center">

                    No appointments found.

                </td>

            </tr>

            @endforelse

        </table>

    </div>

</div>

@endsection