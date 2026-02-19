<head>
    <!-- Bootstrap CSS CDN -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

<!-- jQuery and Bootstrap JS CDN -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</head>
@extends('admin.layout.master')
@section('title')
Template
@endsection

@section('content')
<main id="main" class="main">
    {{-- @if(Auth::user())
    <div class="col-lg-4" style="margin-top: 14px;">
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
            view_cv
          </button>
    </div>
    @endif --}}

    @if(Auth::user())
    <div class="container">
     <div class="row">
        <div class="col-lg-3" style="margin-top: 10px;">
            <div class="card hover-card" style="height: 300px; width: 230px; position: relative;">
                <div class="card-img-container" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                    <img src="img/2.png" style="height: 100%; width: 100%;" class="card-img-top" alt="Template 1 Image">
                    <div class="download-button" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        <a href="{{ route('generate-pdf', ['template' => 'template_1']) }}" class="btn btn-primary" style="margin-left: 25px;"><i class="fa fa-download"  aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3" style="margin-top: 10px;">
            <div class="card hover-card" style="height: 300px; width: 230px; position: relative;">
                <div class="card-img-container" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                    <img src="img/3.png" style="height: 100%; width: 100%;" class="card-img-top" alt="Template 2 Image">
                    <div class="download-button" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        <a href="{{ route('generate-pdf', ['template' => 'template_2']) }}" class="btn btn-primary"><i class="fa fa-download"  aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
         <div class="col-lg-3" style="margin-top: 10px;">
            <div class="card hover-card" style="height: 300px; width: 230px; position: relative;">
                <div class="card-img-container" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                    <img src="img/1.png" style="height: 100%; width: 100%;" class="card-img-top" alt="Template 3 Image">
                    <div class="download-button" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        <a href="{{ route('generate-pdf', ['template' => 'template_3']) }}" class="btn btn-primary"><i class="fa fa-download"  aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
     </div>
 </div>
 
 @endif

</main>
@endsection
{{-- 
@if(Auth::user())
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">CV-view</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container mt-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        @if(Auth::user())
                                            <h2>{{ Auth::user()->name }}'s CV </h2>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <a href="/template" class="btn btn-primary">Select CV Template</a>
                                    </div>

                                    <!-- Personal Details -->
                                    <div class="card-body">
                                        <h3>Personal Details</h3>
                                        <ul class="list-group">
                                            <li class="list-group-item"><b>Name:</b> {{ $information->first }} {{ $information->last }}</li>
                                            <li class="list-group-item"><b>Email:</b> {{ $information->email }}</li>
                                            <li class="list-group-item"><b>Date-Of-Birth:</b> {{ $information->dob }}</li>
                                            <li class="list-group-item"><b>Address:</b> {{ $information->address }}</li>
                                            <li class="list-group-item"><b>Phone:</b> {{ $information->phone }}</li>
                                            <li class="list-group-item"><b>Age:</b> {{ $information->age }}</li>
                                        </ul>
                                    </div>

                                    <!-- Education Details -->
                                    <div class="card-body">
                                        @if($education && count($education) > 0)
                                            <h3>Education Details</h3>
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Degree</th>
                                                        <th>Institute</th>
                                                        <th>G_year</th>
                                                        <th>Duration</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($education as $item)
                                                        <tr>
                                                            <td>{{ $item->Degree }}</td>
                                                            <td>{{ $item->Institute }}</td>
                                                            <td>{{ $item->G_year }}</td>
                                                            <td>{{ $item->Duration }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>

                                    <!-- Experience Details -->
                                    <div class="card-body">
                                        @if($experience && count($experience) > 0)
                                            <h3>Experience Details</h3>
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Job Title</th>
                                                        <th>Company</th>
                                                        <th>Start Date</th>
                                                        <th>End Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($experience as $item)
                                                        <tr>
                                                            <td>{{ $item->Job_title }}</td>
                                                            <td>{{ $item->Company }}</td>
                                                            <td>{{ $item->start_date }}</td>
                                                            <td>{{ $item->End_date }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>

                                    <!-- Skills Details -->
                                    <div class="card-body">
                                        @if($skill && count($skill) > 0)
                                            <h3>Skills Details</h3>
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Skills</th>
                                                        <th>Level</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($skill as $item)
                                                        <tr>
                                                            <td>{{ $item->skill }}</td>
                                                            <td>{{ $item->level }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>

                                    <!-- Certificates Details -->
                                    <div class="card-body">
                                        @if($certificate && count($certificate) > 0)
                                            <h3>Certificates Details</h3>
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Organization</th>
                                                        <th>Issue Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($certificate as $item)
                                                        <tr>
                                                            <td>{{ $item->Name }}</td>
                                                            <td>{{ $item->organization }}</td>
                                                            <td>{{ $item->issue_date }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>

                                    <!-- Activities Details -->
                                    <div class="card-body">
                                        @if($activities && count($activities) > 0)
                                            <h3>Activities Details</h3>
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Level</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($activities as $item)
                                                        <tr>
                                                            <td>{{ $item->Name }}</td>
                                                            <td>{{ $item->level }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif --}}
