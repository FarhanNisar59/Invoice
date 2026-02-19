@extends('admin.layout.master')
@section('title')
certificates
@endsection

@section('content')
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">ADD CERTIFICATES</h5>
    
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
            <form role="form" method="POST" action="{{ route('certificates') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="skill-container">
                    <div class="skill-section"> 
                        <div class="form-group">
                            <label>Name:</label>
                            <input type="text" id="name[]" name="name[]" placeholder="Enter Name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Organization:</label>
                            <input type="text" id="Organization[]" name="Organization[]" placeholder="Enter Organization Name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Issue Date:</label>
                            <input type="date" id="date[]" name="date[]" placeholder="Enter issue date" class="form-control">
                        </div>
                        <div class="button-container" style="margin-top: 8px;">
                            <button class="btn btn-sm btn-primary remove-degree" type="button"style="background-color: #6776f4; border:none;"><strong>-</strong></button>
                            <button type="button" class="btn btn-sm btn-primary add-degree"style="background-color: #6776f4; border:none;"><strong>+</strong></button>
                        </div>                        
                    </div>
                </div> 
                <div class="text-end">
                    <button class="btn btn-primary" type="submit" style="background-color: #6776f4; border:none;"><strong>ADD</strong></button>
                </div>
            </form>
        </div>
    </div>
</main>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function () {
        
        $('.add-degree').click(function () {
            var clone = $('.skill-section:first').clone(true);
            clone.find('input').val('');
            clone.find('select').val(''); 
            $('.skill-container').append(clone);
        });

        // Remove skill section
        $('.skill-container').on('click', '.remove-degree', function () {
            if ($('.skill-section').length > 1) {
                $(this).closest('.skill-section').remove();
            }
        });
    });
</script>

@endsection
