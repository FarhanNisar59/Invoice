@extends('admin.layout.master')
@section('title')
personal
@endsection

@section('content')
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">User Information</h5>
    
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
            <form class="row g-3" method="POST" enctype="multipart/form-data" action="{{ url('/addpersonal') }}">
                {{ csrf_field() }}
    
                <div class="col-6">
                    <label for="profile_image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                </div>
    
                @if (Auth::user() && Auth::user()->Role == 2)
                    <div class="col-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="{{ Auth::user()->email }}" disabled>
                    </div>
                @else
                    <div class="col-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">
                    </div>
                @endif

                <div class="col-6">
                    <label for="first" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first" name="first" placeholder="Enter First Name">
                </div>
    
                <div class="col-6">
                    <label for="last" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last" name="last" placeholder="Enter Last Name">
                </div>

                <div class="col-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
                </div>
                
                <div class="col-6">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="Enter Address">
                </div>
                <div class="col-6">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" onchange="calculateAge()">
                </div>

                <div class="col-6">
                    <label for="age" class="form-label">Age</label>
                    <input type="text" class="form-control" id="age" name="age" readonly>
                </div>
    
                <div class="col-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number">
                </div>
    
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function calculateAge() {
            var dob = document.getElementById('dob').value;
    
            if (dob) {
                var dobDate = new Date(dob);
                var currentDate = new Date();
    
                var age = currentDate.getFullYear() - dobDate.getFullYear();
    
                if (currentDate.getMonth() < dobDate.getMonth() || (currentDate.getMonth() === dobDate.getMonth() && currentDate.getDate() < dobDate.getDate())) {
                    age--;
                }
    
                document.getElementById('age').value = age;
            }
        }
    </script>
    
    
</main>
@endsection