@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h2>Employees</h2>
  <a class="btn btn-primary" href="{{ route('employees.create') }}">+ Add Employee</a>
</div>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Employee ID</th>
      <th>Full Name</th>
      <th>Department</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Job Title</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($employees as $index => $employee)
      <tr>
        <td>{{ $employees->firstItem() + $index }}</td>
        <td>{{ $employee->employee_id }}</td>
        <td>{{ $employee->full_name }}</td>
        <td>{{ $employee->department }}</td>
        <td>{{ $employee->email }}</td>
        <td>{{ $employee->contact_number }}</td>
        <td>{{ $employee->job_title }}</td>
        <td>
            <a class="btn btn-sm btn-info" href="{{ route('employees.show', $employee) }}">View</a>
            <a class="btn btn-sm btn-secondary" href="{{ route('employees.edit', $employee) }}">Edit</a>
          
            <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline-block;"
                  onsubmit="return confirm('Delete this employee?');">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger" type="submit">Delete</button>
            </form>
          </td>          
        <td>
          <a class="btn btn-sm btn-secondary" href="{{ route('employees.edit', $employee) }}">Edit</a>

          <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline-block;"
                onsubmit="return confirm('Delete this employee?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center">No employees found.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $employees->links() }}
@endsection
