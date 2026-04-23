@extends('master')
@section('title')
Student Registration Form
@endsection
@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h3>Student Registration Form</h3>
        </div>
        <div class="card-body">
         @if(session()->has('success'))
         <div class="alert alert-success"> {{session()->get('success')}} </div>
         @endif
        <form action="save" method="POST" enctype="multipart/form-data">
            @csrf
    <!-- Personal Information -->
    <h5 class="mb-3">Personal Information</h5>
    @if(session()->has('fail'))
        <div class="alert alert-danger">
            {{ session()->get('fail') }}
        </div>
   @endif
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>First Name</label>
            @error('first_name')
            <span class="text-danger">{{ $message }}</span>
                  @enderror   
                  @if(isset($sturecord))
        <input type="text" class="form-control" name="first_name" value="{{$sturecord[0]->first_name}}"
            placeholder="Enter first name" >
                  @else
            <input type="text" class="form-control" name="first_name" value="{{old('first_name')}}"
            placeholder="Enter first name" >
            @endif
        </div>
        <div class="form-group col-md-6">
            <label>Last Name</label>
            @error('last_name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
             @if(isset($sturecord))
        <input type="text" class="form-control" name="first_name" value="{{$sturecord[0]->last_name}}"
            placeholder="Enter first name" >
                  @else
            <input type="text" class="form-control" name="last_name" value="{{old('last_name')}}" placeholder="Enter last name" >
        @endif
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-4">
            <label>Date of Birth</label>
              @error('dob')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="date" class="form-control" name="dob" value="{{old('dob')}}" >
        </div>
        <div class="form-group col-md-4">
            <label>Gender</label>
             @error('gender')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <select class="form-control" name="gender">
                <option value="">Select Gender</option>
                <option value="0">Male</option>
                <option value="1">Female</option>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label>Blood Group</label>
             @error('blood_group')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <select class="form-control" name="blood_group">
                <option value="">Select</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>O+</option>
                <option>O-</option>
                <option>AB+</option>
                <option>AB-</option>
            </select>
        </div>
    </div>

    <!-- Contact Information -->
    <h5 class="mt-4 mb-3">Contact Information</h5>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label>Email</label>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="email" class="form-control" name="email" value="{{old('email')}}" placeholder="Enter email" >
        </div>
        <div class="form-group col-md-6">
            <label>Phone Number</label>
            @error('phone')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="text" class="form-control" name="phone" value="{{old('phone')}}" placeholder="Enter phone number" >
        </div>
    </div>

    <div class="form-group">
        <label>Address</label>
        @error('address')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        <input type="text" class="form-control" name="address" value="{{old('address')}}" placeholder="Street / House No." >
    </div>

    <div class="form-row">
        <div class="form-group col-md-4">
            <label>City</label>
            @error('city')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="text" class="form-control" value="{{old('city')}}" name="city" >
        </div>
        <div class="form-group col-md-4">
            <label>State</label>
            @error('state')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="text" class="form-control" value="{{old('state')}}" name="state" >
        </div>
        <div class="form-group col-md-4">
            <label>Postal Code</label>
               @error('postal_code')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="text" class="form-control" value="{{old('postal_code')}}" name="postal_code" >
        </div>
    </div>

    <!-- Academic Information -->
    <h5 class="mt-4 mb-3">Academic Information</h5>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label>Course</label>
               @error('course')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <select class="form-control" name="course" >
                <option value="">Select course</option>
                <option value="B.Sc">B.Sc</option>
                <option value="B.Com">B.Com</option>
                <option value="B.A">B.A</option>
                <option value="B.Tech">B.Tech</option>
                <option value="M.Sc">M.Sc</option>
                <option value="M.COM">M.Com</option>
                <option value="M.A">M.A</option>
                <option value="M.Tech">M.Tech</option>
            </select>
        </div>
        <div class="form-group col-md-6">
            <label>Department</label>
            @error('department')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="text" class="form-control" name="department" value="{{old('department')}}" placeholder="Enter department" >
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label>Enrollment Number</label>
             @error('enrollment_number')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="text" class="form-control" name="enrollment_number" value="{{old('enrollment_number')}}" placeholder="Enter enrollment number" >
        </div>
        <div class="form-group col-md-6">
            <label>Year of Admission</label>
                  @error('admission_year')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <input type="number" class="form-control" name="admission_year" placeholder="2025" value="{{old('admission_year')}}" >
        </div>
    </div>

    <!-- Parent / Guardian Details -->
    <h5 class="mt-4 mb-3">Parent / Guardian Details</h5>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label>Parent / Guardian Name</label>
            @error('parent_name')
            <span class="text-danger">{{$message}}</span>
            @enderror
            <input type="text" class="form-control" name="parent_name" value="{{old('parent_name')}}" >
        </div>
        <div class="form-group col-md-6">
            <label>Parent Phone Number</label>
              @error('parent_name')
          <span class="text-danger">{{$message}}</span>
            @enderror
            <input type="text" class="form-control" name="parent_phone" value="{{old('parent_phone')}}" >
        </div>
    </div>

    <!-- Uploads -->
    <h5 class="mt-4 mb-3">Document Upload</h5>

    <div class="form-group">
        <label>Upload Photo</label>
        <input type="file" class="form-control-file" name="photo" >
    </div>
<!-- 
    <div class="form-group">
        <label>Upload ID Proof</label>
        <input type="file" class="form-control-file" name="id_proof" >
    </div> -->

    <!-- Submit Button -->
    <button type="submit" class="btn btn-success btn-block">Register Student</button>
</form>

        </div>
    </div>
</div>
@endsection