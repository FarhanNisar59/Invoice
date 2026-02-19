@extends('admin.layout.master')

@section('title')
Edit Education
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
                              
    <form method="POST" action="{{ route('updateducation', ['id' => $educationData->id]) }}">
        {{ csrf_field() }}
        
        <div class="col-12">
            <label class="form-label">Degree</label>
            <input type="text" id="Degree" name="Degree" placeholder="Enter First Name" class="form-control" value="{{$educationData->Degree}}">
        </div>
        <div class="col-12">
            <label class="form-label">Institute</label>
            <input type="text" id="Institute" name="Institute" placeholder="Enter Last Name" class="form-control"value="{{$educationData->Institute}}">
        </div>
        <div class="col-12">
            <label class="form-label">Graduation Year</label>
            <input type="text" id="G_year" name="G_year" placeholder="Enter email" class="form-control"value="{{$educationData->G_year}}">
        </div>
        <div class="col-12">
            <label class="form-label">Duration</label>
            <input type="text" id="Duration" name="Duration" placeholder="Enter Age" class="form-control"value="{{$educationData->Duration}}">
        </div>
        <div class="text-end" style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary" style="background-color: #6776f4; border:none;">Update</button>
        </div>
    </form>
        </div>
    </div>
    </main>                      
                        
@endsection