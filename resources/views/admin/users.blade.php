@extends('layouts.app')

@section('title','Manage Users')

@section('content')

<a href="{{ route('admin.dashboard') }}">
    <button class="btn">
        ← Back to Dashboard
    </button>
</a>

<br><br>

<h1>Manage Users</h1>

@if(session('flash'))

<div class="card">

<p style="color:green">
    {{ session('flash')['message'] }}
</p>

</div>

@endif


<div class="card">

<div class="card-title">

User Management

</div>

<div class="card-content">

<table>

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>School ID</th>
    <th>Role</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

@foreach($users as $user)

<tr>

<td>
{{ $user->full_name }}
</td>

<td>
{{ $user->email }}
</td>

<td>
{{ $user->school_id }}
</td>

<td>
{{ $user->role->name ?? 'N/A' }}
</td>

<td>

@if($user->is_active)

<span style="color:green;font-weight:bold">
Active
</span>

@else

<span style="color:red;font-weight:bold">
Inactive
</span>

@endif

</td>

<td>

@if($user->is_active)

<form method="POST"
      action="{{ route('admin.users.deactivate',$user->id) }}"
      style="display:inline">

    @csrf

    <button class="btn"
            type="submit">

        Deactivate

    </button>

</form>

@else

<form method="POST"
      action="{{ route('admin.users.activate',$user->id) }}"
      style="display:inline">

    @csrf

    <button class="btn"
            type="submit">

        Activate

    </button>

</form>

@endif

</td>

</tr>

@endforeach

</table>

</div>

</div>

@endsection