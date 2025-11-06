@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4>Employee Details</h4>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">← Back to List</a>
  </div>

  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th>Employee ID</th>
        <td>{{ $employee->employee_id }}</td>
      </tr>
      <tr>
        <th>Full Name</th>
        <td>{{ $employee->full_name }}</td>
      </tr>
      <tr>
        <th>Department</th>
        <td>{{ $employee->department }}</td>
      </tr>
      <tr>
        <th>Email Address</th>
        <td>{{ $employee->email }}</td>
      </tr>
      <tr>
        <th>Contact Number</th>
        <td>{{ $employee->contact_number ?: 'N/A' }}</td>
      </tr>
      <tr>
        <th>Job Title</th>
        <td>{{ $employee->job_title ?: 'N/A' }}</td>
      </tr>
      <tr>
        <th>Created At</th>
        <td>{{ $employee->created_at->format('F d, Y h:i A') }}</td>
      </tr>
      <tr>
        <th>Updated At</th>
        <td>{{ $employee->updated_at->format('F d, Y h:i A') }}</td>
      </tr>
    </table>
  </div>
</div>
@endsection
