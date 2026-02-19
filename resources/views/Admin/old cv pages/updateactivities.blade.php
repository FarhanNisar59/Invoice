@extends('admin.layout.master')
@section('title')
activities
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
            <form role="form" method="POST" action="{{ route('updateactivities', ['id' => $activitiesData->id]) }}"  enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="skill-container">
                    <div class="skill-section"> 
                        <div class="form-group">
                            <label>Name:</label>
                            <input type="text" id="name" name="name" value="{{ $activitiesData->Name }}" placeholder="Enter Name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Interest_Level:</label>
                            <select id="level" name="level" class="form-control">
                                <option value="Entry" {{ $activitiesData->level}}>Entry</option>
                                <option value="Intermediate" {{ $activitiesData->level}}>Intermediate</option>
                                <option value="Experienced" {{ $activitiesData->level }}>Experienced</option>
                                <option value="Senior" {{ $activitiesData->level}}>Senior</option>
                            </select>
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
