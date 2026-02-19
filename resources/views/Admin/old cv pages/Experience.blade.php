@extends('admin.layout.master')
@section('title')
Experience
@endsection

@section('content')
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">ADD EXPERIENCE</h5>
    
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
            <form role="form" method="POST" action="{{ route('Experience') }}" enctype="multipart/form-data">

                {{ csrf_field() }}
                <div class="experience-container">
                    <div class="experience-section">
                        <div class="col-12">
                            <label class="form-label">Job Title</label>
                            <input type="text" id="job[]" name="job[]" placeholder="Enter Job Title" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Company</label>
                            <input type="text" id="Company[]" name="Company[]" placeholder="Enter Company Name" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Start Date</label>
                            <input type="date" id="start[]" name="start[]" placeholder="Enter start date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">End Date</label>
                            <input type="date" id="end[]" name="end[]" placeholder="Enter end date" class="form-control">
                        </div>
                        <div class="button-container" style="margin-top: 5px;">
                            <button class="btn btn-sm btn-primary remove-degree" type="button" style="background-color: #6776f4;border:none;"><strong>-</strong></button>
                            <button type="button" class="btn btn-sm btn-primary add-degree" style="background-color: #6776f4;border:none;"><strong>+</strong></button>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button class="btn btn-primary" type="submit" style="background-color: #6776f4; border:none;"><strong>ADD</strong></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function () {
        // Add new experience section
        $('.add-degree').click(function () {
            var clone = $('.experience-section:first').clone(true);
            clone.find('input').val('');
            $('.experience-container').append(clone);
        });

        // Remove experience section
        $('.experience-container').on('click', '.remove-degree', function () {
            if ($('.experience-section').length > 1) {
                $(this).closest('.experience-section').remove();
            }
        });
    });
</script>

@endsection
