@extends('admin.layout.master')
@section('title')
Edit-experience
@endsection

@section('content')
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">EDIT EDUCATION DETAIL</h5>
    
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
                              
            <form method="POST" action="{{ route('updateexperience', ['id' => $experienceData->id]) }}">

                @csrf
                
                <div class="experience-container">
                    <div class="experience-section">
                        <div class="form-group">
                            <label>Job Title:</label>
                            <input type="text" id="job[]" name="job[]" placeholder="Enter Job Title" class="form-control"value="{{$experienceData->Job_title}}">
                        </div>
                        <div class="form-group">
                            <label>Company:</label>
                            <input type="text" id="Company[]" name="Company[]" placeholder="Enter Company Name" class="form-control" value="{{$experienceData->Company}}">
                        </div>
                        <div class="form-group">
                            <label>Start Date:</label>
                            <input type="date" id="start[]" name="start[]" placeholder="Enter start date" class="form-control"value="{{$experienceData->start_date}}">
                        </div>
                        <div class="form-group">
                            <label>End Date:</label>
                            <input type="date" id="end[]" name="end[]" placeholder="Enter end date" class="form-control"value="{{$experienceData->End_date}}">
                        </div>
                    </div>
                </div>
                <div class="text-end" style="margin-top: 10px;">
                <button class="btn btn-primary" type="submit" style="background-color: #6776f4; border:none;"><strong>Update</strong></button>
                </div>
            </form>                        
    </div>
</div>
</main>
@endsection