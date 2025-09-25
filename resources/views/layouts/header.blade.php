<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>

    {{-- Bootstrap links --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <main>
    <header class="border-bottom">
      <div class="bgnavbar">
        <nav class="navbar navbar-expand-lg text-light w-100">
          <div class="container">
            <ul class="navbar-nav d-flex flex-row justify-content-between w-100 align-items-center">
              
              <!-- Back/Home button -->
              <li class="nav-item">
                <a href="{{ url('/') }}" 
                   class="nav-link d-flex align-items-center text-light {{ request()->is('/') ? 'active' : '' }}">
                  <i class="fa-solid fa-house fa-lg ps-4 custom-navicon"></i>
                </a>
              </li>

              <!-- Center logo -->
              <li class="nav-item text-center">
                <a class="nav-link fw-bold text-light {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                  <i>
                    <span>i</span><span>t</span><span>v</span>
                  </i>
                </a>
              </li>

              
              <!-- Sign in button -->
<li class="nav-item">
  <a href="{{ route('signin') }}" 
     class=" custom-button me-4 {{ request()->routeIs('signin') ? 'active' : '' }}">
    <i class="fa-solid fa-right-to-bracket"></i> Sign in
  </a>
</li>


            </ul>
          </div>
        </nav>
      </div>
    </header>
  </main>
</body>
</html>
