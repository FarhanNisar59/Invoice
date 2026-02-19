@extends('admin.layout.master')
@section('title')
Edit personal detail
@endsection

@section('content')
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">EDIT PERSONAL DETAIL</h5>
    
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="text-capitalize">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif
    
            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif
    
            <!-- Vertical Form -->
             <form class="row g-3" method="POST" action="{{ route('updatepersonalDetail', ['id' => $information->id]) }}"  enctype="multipart/form-data"> 
                {{ csrf_field() }}
    
                <div class="col-6">
                    <label for="profile_image" class="form-label">Profile Image</label>
                    <input type="file" id="profile_image" name="profile_image" accept="image/*" class="form-control" value="{{$information->profile_image}}">
                </div>
    
                @if (Auth::user() && Auth::user()->Role == 2)
                    <div class="col-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="{{ Auth::user()->email }}" disabled>
                    </div>
                @else
                    <div class="col-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" value="{{$information->email}}">
                    </div>
                @endif

                <div class="col-6">
                    <label for="first" class="form-label">First Name</label>
                    <input type="text" id="first" name="first" placeholder="Enter First Name" class="form-control" value="{{$information->first}}">
                </div>
    
                <div class="col-6">
                    <label for="last" class="form-label">Last Name</label>
                    <input type="text" id="last" name="last" placeholder="Enter Last Name" class="form-control"value="{{$information->last}}">
                </div>
                
                <div class="col-6">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="Enter Address" value="{{$information->address}}">
                </div>
                <div class="col-6">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" onchange="calculateAge()" value="{{$information->dob}}">
                </div>

                <div class="col-6">
                    <label for="age" class="form-label">Age</label>
                    <input type="text" class="form-control" id="age" name="age"value="{{$information->age}}"readonly>
                </div>

                <div class="col-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number" value="{{$information->phone}}">
                </div>
    
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"style="background-color: #6776f4; border:none;">Submit</button>
                </div>
            </form>
        </div>
    </div>
</main> 

<script>
    function calculateAge() {
        // Get the value of the date of birth input
        var dob = document.getElementById('dob').value;

        // Check if a date is selected
        if (dob) {
            // Convert the date string to a Date object
            var dobDate = new Date(dob);

            // Get the current date
            var currentDate = new Date();

            // Calculate the difference in years
            var age = currentDate.getFullYear() - dobDate.getFullYear();

            // Check if the birthday has occurred this year
            if (currentDate.getMonth() < dobDate.getMonth() || (currentDate.getMonth() === dobDate.getMonth() && currentDate.getDate() < dobDate.getDate())) {
                age--;
            }

            // Update the age input with the calculated age
            document.getElementById('age').value = age;
        }
    }
</script>
@endsection

    
