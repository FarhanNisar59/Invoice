@extends('admin.layout.master')

@section('title')
    personal-detail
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
                <h5 class="card-title">User Detail</h5>

                <table class="table table-hover">
                    <thead>
                        <tr style="font-size:15px;">
                        @if(Auth::user()->Role == 1)
                            <th scope="col">#</th>
                            @endif
                            <th scope="col">Image</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Age</th>
                            <th scope="col">Address</th>
                            <th scope="col">D-O-B</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($information as $item)
                            <tr>
                            @if(Auth::user()->Role == 1)
                            <td>{{$item->id}}</td>
                            @endif
                                <td>
                                    @if ($item->profile_image)
                                        <img style="height: 60px; width:60px;"
                                            src="{{ asset('uploads').'/'.$item->profile_image }}">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->email}}</td>
                                <td>{{$item->age}}</td>
                                <td>{{$item->address}}</td>
                                <td>{{$item->dob}}</td>
                                <td>{{$item->phone}}</td>
                                <td>
                                    <div style="display: flex; gap:20px;">

                                        <a href="{{ URL::to('deletepersonal', $item->id) }}"
                                            data-toggle="modal" data-target="#deleteModal"
                                            style="cursor: pointer; color:black;">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        <a href="{{ route('EditpersonalDetail', $item->id) }}">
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
