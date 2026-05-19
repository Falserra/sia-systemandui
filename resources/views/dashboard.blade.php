@extends('layouts.app')

@section('title','Student Dashboard')

@section('content')

<div class="welcome-banner">

    <h1>
        Welcome, {{ $user->full_name }}
    </h1>

    <p>
        Manage your appointments, track requests, and schedule meetings with school offices.
    </p>

</div>


<div class="stats">

    <div class="stat-card">

        <h3>Appointments</h3>

        <p>
            Manage your schedules and requests
        </p>

    </div>

    <div class="stat-card">

        <h3>Status</h3>

        <p>
            View appointment updates
        </p>

    </div>

</div>


<div class="dashboard-grid">

    <div class="card">

        <div class="card-title">
            Book Appointment
        </div>

        <div class="card-content">

            <p>
                Schedule a new appointment with a department.
            </p>

            <br>

            <a href="{{ route('appointments.create') }}">
                <button class="btn">
                    Book Appointment
                </button>
            </a>

        </div>

    </div>


    <div class="card">

        <div class="card-title">
            My Appointments
        </div>

        <div class="card-content">

            <p>
                View your appointment history and status.
            </p>

            <br>

            <a href="{{ route('appointments.index') }}">
                <button class="btn">
                    View Appointments
                </button>
            </a>

        </div>

    </div>

</div>

@endsection