<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>{{ Auth::user()->name }}'s CV</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
            max-width: 21cm;
            margin: 0 auto;
        }

        header {
            background-color: #3498db;
            color: #fff;
            text-align: center;
            padding: 1em 0;
        }

        section {
            padding: 12px;
            margin: 15px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            color: #3498db;
        }

        h2 {
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
        }

        .experience-item, .certificate-item, .activity-item {
            margin-bottom: 15px;
        }

        footer {
            text-align: center;
            padding: 1em 0;
            background-color: #3498db;
            color: #fff;
            bottom: 0;
            width: 100%;
            position: fixed;
        }

        .progress-container {
            width: 150px;
            background-color: #eee;
            border-radius: 4px;
            overflow: hidden;
            margin-top: -15px;
        }

        .progress-bar {
            width: 0;
            height: 5px;
            background-color: #0eb6e9;
            transition: width 0.3s ease-in-out;
        }

        .progress-text {
            text-align: center;
            padding: 2px;
            font-size: 1px;
            color: #333;
        }

        .activity-item .badge {
            margin-right: 5px;
        }
    </style>
</head>
<body>

    <header>
        <h1 class="ml-3" style="color: #eee; margin-right:2px; text-align:left; ">{{ $information->first }} {{ $information->last }}</h1>
        <p class="ml-3" style="text-align: left;">Web Developer</p>
    </header>

    <section id="personal">
        <h2>Personal Information</h2>
        <ul>
            <li><strong>Email:</strong> {{ $information->email }}</li>
            <li><strong>Phone:</strong> {{ $information->phone }}</li>
            <li><strong>Date Of Birth:</strong> {{ $information->dob }}</li>
            <li><strong>Age:</strong> {{ $information->age }}</li>
            <li><strong>Address:</strong> {{ $information->address }}</li>
        </ul>
    </section>
    @if($education && count($education) > 0)

    <section id="education">
        <h2>Education</h2>
        <div class="education-item">
            @foreach($education as $item)
                <h3>{{ $item->Institute }}</h3>
                <p>{{ $item->Degree }}</p>
                <p>{{ $item->G_year }}</p>
            @endforeach
        </div>
    </section>
    @endif
    @if($experience && count($experience) > 0)

    <section id="experience">
        <h2>Work Experience</h2>
        <div class="experience-item">
            @foreach($experience as $item)
                <h3>{{ $item->Company }}</h3>
                <p>{{ $item->Job_title }}</p>
                <p>{{ $item->start_date }} - {{ $item->End_date }}</p>
            @endforeach
        </div>
    </section>
@endif


    @if($certificate && count($certificate) > 0)
    <section id="certificates">
        <h2>Certificates</h2>
        <div class="certificate-item">
            @foreach($certificate as $item)
                <h3>{{ $item->Name }}</h3>
                <p>{{ $item->organization }}</p>
                <p>{{ $item->issue_date }}</p>
            @endforeach
        </div>
    </section>
    @endif
 
    @if($skill && count($skill) > 0)

    <section id="skills">
        <h2>Skills</h2>
        <ul>
            @foreach($skill as $item)
                <p style="margin-top: 5px;">{{ $item->skill }}</p>
                <div class="progress-container">
                    @if($item->level == 'Entry')
                        <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    @elseif($item->level == 'Intermediate')
                        <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                    @elseif($item->level == 'Experienced')
                        <div class="progress-bar" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    @elseif($item->level == 'Senior')
                        <div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    @else
                        <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    @endif
                </div>
            @endforeach
        </ul>
    </section>
    @endif

    @if($activities && count($activities) > 0)

    <section id="activities">
        <h2>Activities</h2>
        <div class="activity-item">
            @foreach($activities as $item)
                <span class="badge badge-pill badge-secondary">{{ $item->Name }}</span>
            @endforeach
        </div>
    </section>
    @endif

   

</body>
</html>
