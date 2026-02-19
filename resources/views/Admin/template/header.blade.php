<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/dashboard" class="logo d-flex align-items-center">
        <img src="{{asset('/')}}assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Nwlogics</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

    {{-- <div class="search-bar" style="margin-bottom: -15px;">
      <form class="search-form d-flex " method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar --> --}}

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li>
          @guest
          <!-- Login Icon and Link -->
          <li class="nav-item pe-3">
          <a class="nav-link nav-icon" href="/login" title="Login">
            <i class="bi bi-box-arrow-in-right"></i>
          </a>
          </li>

          <!-- Register Icon and Link -->
          <li class="nav-item pe-3">
          <a class="nav-link nav-icon" href="/register" title="Register">
            <i class="bi bi-person-plus"></i>
          </a>
          </li>
          @endguest

        <li class="nav-item dropdown pe-3">
          @if(Auth::user())
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('uploads/' . Auth::user()->profile_image) }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name}}</span>
          </a><!-- End Profile Iamge Icon -->
          @endif
           <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          {{-- @if(Auth::user())
            <li class="dropdown-header">
              <h6>{{ Auth::user()->name}}</h6>
            </li>
            @endif
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li> --}}
            <li>
              <a class="dropdown-item d-flex align-items-center" href="/profile">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{'/logout'}}">
                <i class=" bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->