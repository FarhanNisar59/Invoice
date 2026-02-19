@extends('admin.layout.master')

@section('title')
    Experience-detail
@endsection

@section('content')
    <main id="main" class="main">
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

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Experience Detail</h5>

                <table class="table table-hover">
                    <thead>
                        <tr style="font-size:15px;">
                        @if(Auth::user()->Role == 1)
                            <th scope="col">#</th>
                            @endif
                            <th scope="col">Job Title</th>
                            <th scope="col">Company</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($experienceData as $item)
                            <tr>
                            @if(Auth::user()->Role == 1)
                            <td>{{$item->uid}}</td> 

                            @endif
                                <td>{{$item->Job_title}}</td> 
                                <td>{{$item->Company}}</td>
                                <td>{{$item->start_date}}</td>
                                <td>{{$item->End_date}}</td>
                                <td>
                                    <div style="display: flex; gap:20px;">

                                        <a href="{{ URL::to('deleteexperience', $item->id) }}"
                                            data-toggle="modal" data-target="#deleteModal"
                                            style="cursor: pointer; color:black;">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        <a href="{{ route('Editexperience', $item->id) }}">
                                            <i class="fas fa-edit" style="color: black;"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Hide success message after 2 seconds
            setTimeout(function () {
                var successMessage = document.querySelector('.alert.alert-success');
                if (successMessage) {
                    successMessage.style.display = 'none';
                }
            }, 2000);

            // Hide error message after 1 second
            setTimeout(function () {
                var errorMessage = document.querySelector('.alert.alert-danger');
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
            }, 1000);
        });
    </script>
@endsection
