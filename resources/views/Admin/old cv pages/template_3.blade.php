<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>
    {{ Auth::user()->name }}'s CV 
       </title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        header {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 50px 0;
        }

        h1, h2 {
            color: #333;
        }

        section {
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
            padding: 30px;
            border-radius: 8px;
        }

        h2 {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #333;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            margin-bottom: 10px;
        }

        .education, .experience, .skills, .activities, .certificates {
            margin-left: 20px;
        }

        .section-title {
            background-color: #333;
            color: #fff;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .section-content {
            margin-top: 20px;
        }

        .highlight {
            color: #ff8c00;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <h1 style="color: #eee;">{{ $information->first }} {{ $information->last }}</h1>
        <p>Web Developer</p>
    </header>

    <section>
        <div class="section-title">Contact Information</div>
        <div class="section-content">
            <ul>
                {{-- <li>Name: {{ $information->first }} {{ $information->last }}</li> --}}
                <li>Email: {{ $information->email }}</li>
                <li>Phone: {{ $information->phone }}</li>
                <li>Date of Birth: {{ $information->dob }}</li>
                <li>Age: {{ $information->age }}</li>
                <li>Address: {{ $information->address }}</li>
            </ul>
        </div>
    </section>

    <section class="education">
        <div class="section-title">Education</div>
        <div class="section-content">
            <ul>
                @foreach($education as $item)
                <li>
                    <strong>{{ $item->Degree }}</strong> <br>
                    <em>{{ $item->Institute }}</em><br>
                    <em>{{ $item->G_year }}</em><br>
                    {{-- <em>Study Duration: {{ $item->Duration }}</em> --}}
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="experience">
        <div class="section-title">Work Experience</div>
        <div class="section-content">
            <ul style="margin-bottom: 5px;">
                @foreach($experience as $item)
                <li>
                    <strong> {{ $item->Company }}</strong><br>
                    <em> {{ $item->Job_title }}</em><br>
                    <em>{{ $item->start_date }} - {{ $item->End_date }}</em><br>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="skills">
        <div class="section-title">Skills</div>
        <div class="section-content">
            <ul>
                <style>
                    body {
                      font-family: Arial, sans-serif;
                      display: flex;
                      justify-content: center;
                      align-items: center;
                      height: 100vh;
                      margin: 0;
                    }
                
                    .progress-container {
                      width: 150px;
                      background-color: #eee;
                      border-radius: 4px;
                      overflow: hidden;
                    }
                
                    .progress-bar {
                      width: 0;
                      height: 5px;
                      background-color: #4caf50;
                      transition: width 0.3s ease-in-out;
                    }
                
                    .progress-text {
                      text-align: center;
                      padding: 2px;
                      font-size: 1px;
                      color: #333;
                    }
                  </style>
                @foreach($skill as $item)
                   
                <p style="margin-top: 5px;">{{ $item->skill }}</p>
                <div  class="progress-container" style="margin-top:-15px;">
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
        </div>
    </section>

    
    @if($certificate && count($certificate) > 0)
    <section class="certificates">
        <div class="section-title">Certificates</div>
        <div class="section-content">
            <ul>
                @foreach($certificate as $item)
                <li>
                    <strong>{{ $item->Name }}</strong> <br>
                    <em>{{ $item->organization }}</em> <br>
                    <em>{{ $item->issue_date }}</em> <br>
                </li>
                @endforeach
            </ul>
        </div>   
    </section>
    @endif

    <section class="activities">
        <div class="section-title">Activities</div>
        <div class="section-content">
            <ul>
                @foreach($activities as $item)
                    <span class="badge badge-pill badge-secondary">{{$item->Name}}</span>
                    @endforeach
            </ul>
        </div>
    </section>
</body>
</html>

