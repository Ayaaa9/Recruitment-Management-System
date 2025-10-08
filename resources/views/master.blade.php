<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->
    <meta name="description" content="Digi Recrute - Espace collaborateur, recrute">
    <meta name="author" content="Digiup">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <title>Digi Recrute</title>
     @yield('css')
    <!-- vendor css -->
    <link href="{{ asset('lib/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/dashforge.css') }}">
   
  </head>
<body>
   
    <div class="wrapper">
       <div class="section">
        <div class="top_navbar">
          <div class="hamburger float-left">
            <a href="#">
            <i class="fas fa-bars"></i>
            </a>
          </div>
          <div class="float-right mt-2">
            @if (Auth::check())
            <div class="dropdown dropdown-profile">
              <a href="" class="dropdown-link" data-toggle="dropdown" data-display="static">
                <div class="avatar avatar-sm"><img src="https://cdn1.iconfinder.com/data/icons/marketing-19/100/Profile-512.png" class="rounded-circle" alt=""></div>
              </a><!-- dropdown-link -->
              <div class="dropdown-menu dropdown-menu-right tx-13">
                <div class="avatar avatar-lg mg-b-15"><img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="rounded-circle" alt=""></div>
                <h6 class="tx-semibold mg-b-5">{{ Auth::user()->name }}</h6>
                <p class="mg-b-25 tx-12 tx-color-03">{{ Auth::user()->type == "admin" ? 'Client' : 'Administrateur'}}</p>
                <a href="{{ route('settings' )}}" class="dropdown-item"><i data-feather="edit-3"></i> Modifier votre profil</a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item"><i data-feather="log-out"></i>Se déconnecter</a>
              </div><!-- dropdown-menu -->
            </div><!-- dropdown -->
            @endif
          </div>
        </div>
        <div class="content content-fixed">
          <div class="container pd-x-0 pd-lg-x-10 pd-xl-x-0">
            @include("messages")
            @yield('content')
          </div><!-- container -->
        </div>
      </div>
        <div class="sidebar">
            <div class="profile">
                <img src="{{ asset('assets/img/logo_digi.png') }}" alt="profile_picture">
                
            </div>
            @if (Auth::check())
            <ul>

                @if(in_array(Auth::user()->type, ['super_admin']))
                  <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link"><i data-feather="activity"></i> Dashboard</a>
                  </li>
                @endif
                <li class="nav-item">
                  <a href="{{ route("listcandidates") }}" class="nav-link"><i data-feather="user"></i>Candidats</a>
                </li>

                @if(in_array(Auth::user()->type, ['super_admin']))
                <li class="nav-item">
                  <a href="{{ route("listUsers") }}" class="nav-link"><i data-feather="user"></i>Utilisateurs</a>
                </li>
                  <li class="nav-item">
                    <a href="{{ route("listCategories") }}" class="nav-link {{ in_array(Auth::user()->type, ['super_admin']) ? '' : 'disabled' }}"><i data-feather="archive"></i> Catégories</a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route("listOrganizations") }}"class="nav-link"><i data-feather="home"></i>Clients</a>
                  </li>

                  <li class="nav-item">
                    <a href="{{ route("listSkills") }}"class="nav-link"><i data-feather="shopping-bag"></i> Compétences</a>
                  </li>
                @endif
                <li class="nav-item">
                  <a href="{{ route("listOffers") }}"class="nav-link"><i data-feather="shopping-bag"></i> Offres</a>
                </li>
                <li class="nav-item">
                  <a href="{{ route("settings") }}" class="nav-link"><i data-feather="sliders"></i> Paramètres</a>
                </li>
            </ul>
            @endif
        </div>
        
    </div>

    <script src="{{ asset('lib/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('lib/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('lib/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashforge.js') }}"></script>
 
    <script type="text/javascript">
      feather.replace();
      $(document).on( 'ajaxComplete', function () {
            $('[data-toggle="tooltip"]').tooltip();
            feather.replace();
      });
        var hamburger = document.querySelector(".hamburger");
        hamburger.addEventListener("click", function(){
          document.querySelector("body").classList.toggle("active");
        })
    </script>

    @yield('deps')
 
</body>
</html>