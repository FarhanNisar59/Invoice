@extends('admin.layout.master')
@section('title')
Education
@endsection

@section('content')
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">ADD EDUCATION</h5>
    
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

            <form class="row g-3" method="POST" enctype="multipart/form-data" action="{{ url('/education/create') }}">
                {{ csrf_field() }}

                <div class="degree-container">
                    <div class="degree-section">
    
                <div class="col-12">
                    <label class="form-label">Degree</label>
                    <input type="text" name="Degree[]" placeholder="Enter Degree" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Institute</label>
                    <input type="text" name="Institute[]" placeholder="Enter Institute Name" class="form-control">
                </div>
    
                <div class="col-12">
                    <label class="form-label">Graduation Year</label>
                    <input type="text" name="G_year[]" placeholder="Enter Graduation Year" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Duration</label>
                    <input type="text" name="Duration[]" placeholder="Enter duration" class="form-control">
                </div>

                <div class="button-container" style="margin-top: 5px; margin-bottom:10px;">
                    <button class="btn btn-sm btn-primary remove-degree" type="button" style="background-color: #4154f1;border:none;"><strong>-</strong></button>
                    <button type="button" class="btn btn-sm btn-primary add-degree" style="background-color: #4154f1;border:none;"><strong>+</strong></button>
                </div>
                </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary" style="background-color: #4154f1;border:none;">Submit</button>
                </div>
            </form>
        </div>
    </div>
           
</main>
           
  
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function () {
        // Add new education section
        $('.add-degree').click(function () {
            var clone = $('.degree-section:first').clone(true);
            clone.find('input').val('');
            $('.degree-container').append(clone);
        });

        // Remove education section
        $('.degree-container').on('click', '.remove-degree', function () {
            if ($('.degree-section').length > 1) {
                $(this).closest('.degree-section').remove();
            }
        });
    });
</script>
@endsection
