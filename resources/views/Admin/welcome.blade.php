<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Your additional styles go here -->
    <style>
        body {
            padding-top: 54px; /* Adjust this value according to your header height */
        }

        /* Add your custom styles here */
        /* Example sidebar styles */
        .sidebar {
            height: 100vh;
            background-color: #99a5b1; /* Dark background color */
            color: #ffffff; /* Text color */
        }
        .nav-link{
            color: white;
        }
        /* Adjust color scheme based on your preference */
        header.navbar {
            background-color: #e7eaee; /* Navbar background color */
        }
        footer {
            background-color: #343a40; /* Footer background color */
            color: #ffffff; /* Text color */
        }
        /* Main content flex */
        main {
            display: flex;
            flex-direction: column;
            flex: 1;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="navbar navbar-dark bg-dark fixed-top">
        <div class="container d-flex">
            <div class="col-lg-3">
                <a href="#" class="navbar-brand mr-5" >Nwlogics</a>
            </div>
            <div class="col-lg-9">
            <button href="/register" class="btn btn-outline-success float-end ">Register</button>
            <button href="/login" class="btn btn-outline-success float-end ">Login</button>
             </div>
        </div>
    </header>

    <!-- Sidebar -->
    <div class="container-fluid">
        <div class="row">
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
                <div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Sidebar Item 1</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Sidebar Item 2</a>
                        </li>
                    </ul>
                </div>
            </nav>
        
    

    <!-- Main content area -->
    <main class="container col-lg-10">
        <h1>Main Content</h1>
        <p>Your page content goes here.</p>
    </main>
</div>
</div>

    <!-- Footer -->
    <footer class="fixed-bottom bg-dark text-light text-center p-2">
        <!-- Add your footer content here -->
        &copy; 2024 Your Company Name
    </footer>

    <!-- Bootstrap JS CDN (optional, depending on your requirements) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
