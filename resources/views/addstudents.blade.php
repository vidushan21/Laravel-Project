@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">{{ __('Add New Student') }}</div>

                <div class="card-body">
                    <form id="studentForm" action="/newaddstudentsDetails" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="studentName" class="form-label">Student Name</label>
                            <input type="string" class="form-control" id="studentName" name="studentName" required>
                            <small class="text-danger" id="nameError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="NIC" class="form-label">NIC</label>
                            <input type="string" class="form-control" id="NIC" name="NIC" required pattern="^[0-9]{9}[vVxX]$|^[0-9]{12}$">
                            <small class="text-danger" id="nicError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="string" class="form-control" id="age" name="age" required min="5" max="100">
                            <small class="text-danger" id="ageError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="DOB" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="DOB" name="DOB" required>
                            <small class="text-danger" id="dobError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="string" class="form-control" id="address" name="address" required>
                            <small class="text-danger" id="addressError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="contactNumber" class="form-label">Contact Number</label>
                            <input type="string" class="form-control" id="contactNumber" name="phone" required pattern="^(?:\+94|0)[1-9][0-9]{8}$">
                            <small class="text-danger" id="contactError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <small class="text-danger" id="emailError"></small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Submit</button>

                        <div class="mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <a href="/home" class="btn btn-primary w-100">Back</a>
                                    </div>
                                </div>
                            </div>
                            

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection
