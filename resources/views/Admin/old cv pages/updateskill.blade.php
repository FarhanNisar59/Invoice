@extends('admin.layout.master')
@section('title')
Update-educationdetail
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
                              

            <form method="POST" action="{{ route('updateskill', ['id' => $skillsData->id]) }}">

                {{ csrf_field() }}
                
                <div class="form-group">
                    <label>Skill</label>
                    <input type="text" id="skill[]" name="skill[]" placeholder="Enter skill " class="form-control" value="{{$skillsData->skill}}">
                </div>
                <div class="form-group">
                    {{-- <label>level:</label> --}}
                    {{-- <input type="text" id="level[]" name="level[]" placeholder="Enter Level" class="form-control" value="{{$skillsData->level}}"> --}}
                    <label>Level</label>
                            <select id="level[]" name="level[]" class="form-control">
                                <option value="Entry" {{ $skillsData->level}}>Entry</option>
                                <option value="Intermediate" {{ $skillsData->level}}>Intermediate</option>
                                <option value="Experienced" {{ $skillsData->level }}>Experienced</option>
                                <option value="Senior" {{ $skillsData->level}}>Senior</option>
                            </select>
                </div> 
                <div class="text-end" style="margin-top: 10px;">
                    <button type="submit" class="btn btn-primary" style="background-color: #6776f4; border:none;">Update</button>                    
                </div>    
            </form>
    </div>                        
</div>
</main>
          
@endsection
