@extends('layouts.app')

@section('content')
<h3>Add Employee</h3>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('employees.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label class="form-label">Employee ID</label>
    <input type="text" name="employee_id" value="{{ old('employee_id') }}" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Department</label>
    <select name="department" class="form-select" required>
      <option value="">-- Select Department --</option>
      @foreach ($departments as $dept)
        <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
      @endforeach
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Contact Number</label>
    <input type="text" name="contact_number" value="{{ old('contact_number') }}" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Job Title</label>
    <input type="text" name="job_title" value="{{ old('job_title') }}" class="form-control">
  </div>

  <button class="btn btn-success" type="submit">Save</button>
  <a class="btn btn-secondary" href="{{ route('employees.index') }}">Cancel</a>
</form>
@endsection
