<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>{{ Auth::user()->name }}'s CV</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-img {
            text-align: center;
        }

        .profile-img img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #333;
        }

        .section {
            margin-bottom: 15px;
        }

        .section h2 {
            color: #555;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }

        .info {
            margin-bottom: 10px;
        }

        .info p {
            margin: 0;
        }

        .skills {
            display: flex;
            flex-wrap: wrap;
        }

        .skills div {
            flex: 1;
            margin: 5px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }

        .section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .section ul li {
            margin-bottom: 10px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }

            .profile-img img {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        {{-- <div class="profile-img">
            <img src="{{ asset('uploads/' . $information->profile_image) }}" alt="Your Name">
        </div> --}}

        <div class="header" >
            <h1 style="text-align:right;">{{ $information->first }} {{ $information->last }}</h1>
            <p style="text-align:right;">Web Developer</p>
        </div>

        <div class="section" style="margin-bottom: 15px;">
            <h2>Personal Information</h2>
            <div class="info">
                <p><strong>Email:</strong> {{ $information->email }}</p>
                <p><strong>Phone:</strong> {{ $information->phone }}</p>
                <p><strong>Date Of Birth:</strong> {{ $information->dob }}</p>
                <p><strong>Age:</strong> {{ $information->age }}</p>
                <p><strong>Address:</strong> {{ $information->address }}</p>
            </div>
        </div>
        @if($education && count($education) > 0)
        <div class="section">
            <h2>Education</h2>
            <div class="info">
                @foreach($education as $item)
                <p>{{ $item->Degree }} -<strong>{{ $item->Institute }}</strong></p>
                <p>{{ $item->G_year }}</p>
                @endforeach
            </div>
        </div>
        @endif
        @if($experience && count($experience) > 0)

        <div class="section">
            <h2>Experience</h2>
            <ul>
                @foreach($experience as $item)
                <p> {{ $item->Job_title }} </p>
                <p><strong>{{ $item->Company }}</strong></p>
                <p>{{ $item->start_date }} - {{ $item->End_date }}</p>
                @endforeach
            </ul>
        </div>
        @endif
        @if($skill && count($skill) > 0)
       
        <div class="section">
            <h2>Skills</h2>
            <div class="skills">
                @foreach($skill as $item)
                <p>{{ $item->skill }}     -{{ $item->level }}</p>
                @endforeach
            </div>
        </div>
        @endif
        @if($certificate && count($certificate) > 0)
        <div class="section">
            <h2>Certificates</h2>
            <ul>
                @foreach($certificate as $item)
                <p>{{ $item->Name }} - {{ $item->organization }}</p>
                <p>{{ $item->issue_date }}</p>
                @endforeach
            </ul>
        </div>
        @endif
    @if($activities && count($activities) > 0)
        <div class="section">
            <h2>Activities</h2>
            <ul>
                @foreach($activities as $item)
                <span class="badge badge-pill badge-secondary">{{ $item->Name }}</span>
            @endforeach
            </ul>
        </div>
    @endif
    </div>

</body>
</html>
