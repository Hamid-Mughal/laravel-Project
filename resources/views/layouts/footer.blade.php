
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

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
 <footer class="d-flex justify-content-around border-top text-light">
  <a href="{{ url('/') }}" 
     class="btn custom-button {{ request()->is('/') ? 'active' : '' }}">
    <i class="fa-solid fa-house"></i><br>Task
  </a>

  <a href="{{ url('task') }}" 
     class="btn custom-button {{ request()->is('task') ? 'active' : '' }}">
    <i class="fa-solid fa-tasks"></i><br>Task
  </a>

  <a href="{{ url('vip') }}" 
     class="btn custom-button {{ request()->is('vip') ? 'active' : '' }}">
    <i class="fa-solid fa-gem"></i><br>VIP
  </a>

  <a href="{{ url('profit') }}" 
     class="btn custom-button {{ request()->is('profit') ? 'active' : '' }}">
    <i class="fa-solid fa-chart-line"></i><br>Profit
  </a>

  <a href="{{ url('my') }}" 
     class="btn custom-button {{ request()->is('my') ? 'active' : '' }}">
    <i class="fa-solid fa-user"></i><br>My
  </a>
</footer>



  </main>




</body>
</html>
