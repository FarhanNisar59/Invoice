{{-- @if(Auth::user())
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="/dashboard">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class=" bi bi-journal-text"></i><span>Create Cv</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        @if(Auth::user() && Auth::user()->Role == 1)
        <li>
            <a href="/personal" class="@if(request()->is('personal')) active @endif">
              <i class="bi bi-circle"></i><span>Personal Detail</span>
            </a>
          </li>
          @else

          @endif
          <li>
            <a href="/personaldetail" class="@if(request()->is('personaldetail')) active @endif">
              <i class="bi bi-circle "></i><span>User Detail</span>
            </a>
          </li>
          <li>
            <a href="/education" class="@if(request()->is('education')) active @endif">
              <i class="bi bi-circle"></i><span>Add Education</span>
            </a>
          </li>
          <li>
            <a href="/educationdetail" class="@if(request()->is('educationdetail')) active @endif">
              <i class="bi bi-circle"></i><span>Education Detail</span>
            </a>
          </li>
          <li>
            <a href="/experience" class="@if(request()->is('experience')) active @endif">
              <i class="bi bi-circle"></i><span>Add Experience</span>
            </a>
          </li>
          <li>
            <a href="/experiencedetail" class="@if(request()->is('experiencedetail')) active @endif">
              <i class="bi bi-circle"></i><span>Experience Detail</span>
            </a>
          </li>
          <li>
            <a href="/skills" class="@if(request()->is('skills')) active @endif">
              <i class="bi bi-circle"></i><span>Add skills</span>
            </a>
          </li>
          <li>
            <a href="/skilldetail" class="@if(request()->is('skilldetail')) active @endif">
              <i class="bi bi-circle"></i><span>Skills Detail</span>
            </a>
          </li>
          <li>
            <a href="/certificates" class="@if(request()->is('certificates')) active @endif">
              <i class="bi bi-circle"></i><span>Add Certificates</span>
            </a>
          </li>
          <li>
            <a href="/certificatedetail" class="@if(request()->is('certificatedetail')) active @endif">
              <i class="bi bi-circle"></i><span>Certificates Detail</span>
            </a>
          </li>
          <li>
            <a href="/activities" class="@if(request()->is('activities')) active @endif">
              <i class="bi bi-circle"></i><span>Add Activities</span>
            </a>
          </li>
          <li>
            <a href="/activitiesdetail" class="@if(request()->is('activitiesdetail')) active @endif">
              <i class="bi bi-circle"></i><span>Activities Detail</span>
            </a>
          </li>
        </ul>
      </li> --}}

      {{-- <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="/template">
          <i class="bi bi-menu-button-wide"></i><span>Templates</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{ route('generate-pdf', ['template' => 'template_1']) }}">
              <i class="bi bi-circle"></i><span>Template 1</span>
            </a>
          </li>
          <li>
            <a href="{{ route('generate-pdf', ['template' => 'template_2']) }}">
              <i class="bi bi-circle"></i><span>Template 2</span>
            </a>
          </li>
          <li>
            <a href="{{ route('generate-pdf', ['template' => 'template_3']) }}">
              <i class="bi bi-circle"></i><span>Template 3</span>
            </a>
          </li>
          <li>
            <a href="{{ route('generate-pdf', ['template' => 'template_4']) }}">
              <i class="bi bi-circle"></i><span>Template 4</span>
            </a>
          </li>
        </ul>
      </li> 

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-layout-text-window-reverse"></i><span>Invoice</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="/invoice">
              <i class="bi bi-circle"></i><span>Create Invoice</span>
            </a>
          </li>
          <li>
            <a href="/showinvoice">
              <i class="bi bi-circle"></i><span>show Invoice</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="/profile">
          <i class="bi bi-person"></i>
          <span>Profile</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="/error">
          <i class="bi bi-dash-circle"></i>
          <span>Error 404</span>
        </a>
      </li>
    </ul>
  </aside>
  @endif --}}
@if(Auth::user())
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link @if(request()->is('dashboard')) active @endif" href="/dashboard">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed @if(request()->is('invoice') || request()->is('showinvoice') || request()->is('editinvoice/*')) active @endif" 
         data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-layout-text-window-reverse"></i>
        <span>Invoice</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>

      <ul id="tables-nav" 
          class="nav-content collapse @if(request()->is('invoice') || request()->is('showinvoice') || request()->is('editinvoice/*')) show @endif" 
          data-bs-parent="#sidebar-nav">

        <li>
          <a href="/invoice" class="@if(request()->is('invoice')) active @endif">
            <i class="bi bi-circle"></i><span>Create Invoice</span>
          </a>
        </li>

        <li>
          <a href="/showinvoice" class="@if(request()->is('showinvoice') || request()->is('editinvoice/*')) active @endif">
            <i class="bi bi-circle"></i><span>Show Invoice</span>
          </a>
        </li>
      </ul>
    </li>

    <li class="nav-heading">Pages</li>

    <li class="nav-item">
      <a class="nav-link collapsed @if(request()->is('profile')) active @endif" href="/profile">
        <i class="bi bi-person"></i>
        <span>Profile</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed @if(request()->is('error')) active @endif" href="/error">
        <i class="bi bi-dash-circle"></i>
        <span>Error 404</span>
      </a>
    </li>

  </ul>
</aside>
@endif
