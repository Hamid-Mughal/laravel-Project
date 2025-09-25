<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP Page</title>

    {{-- Bootstrap links --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom CSS --}}
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
      @include('layouts.header')


      {{-- bg- themes  --}}
      @include('layouts.slidebar')

      <main id="vipTab">
  <div class="container ">
    
      <h2 class="text-white opacity-75  my-5">VIP Membership</h2>

    <!-- Identity Card -->
    <div class="card vip-card  identity px-md-5">
      <div class="card-body d-flex gap-5">
        <div>
          <div>
            <h5 class="card-title">Intern</h5>
            <p>Your identity</p>
          </div>
          <div>
            <p><strong>Daily Tasks:</strong> 5</p>
            <p><strong>Job bond:</strong> PKR 0</p>
          </div>
        </div>
        <div class="ms-auto text-end ">
          <p><strong>Effective date</strong></p>
          <p>2025-08-11 — 2025-08-14</p>
        </div>
      </div>
    </div>

    <!-- Intern Package -->
    <div class="card vip-card  text-light px-md-5">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-1">Intern</h6>
          <p class="mb-0">PKR 26.00 / Per order<br>Daily Tasks: 5<br>PKR 0</p>
        </div>
        <span class="badge bg-warning rounded-circle p-3"><i class="fas fa-fire"></i></span>
      </div>
    </div>

    <!-- P1 to P10 Packages -->
    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P1</h6>
          <p class="mb-0">PKR 26.00 / Per order<br>Daily Tasks: 5<br>PKR 3900</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P2</h6>
          <p class="mb-0">PKR 62.00 / Per order<br>Daily Tasks: 10<br>PKR 18000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P3</h6>
          <p class="mb-0">PKR 39.00 / Per order<br>Daily Tasks: 20<br>PKR 52000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P4</h6>
          <p class="mb-0">PKR 145.00 / Per order<br>Daily Tasks: 30<br>PKR 120000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P5</h6>
          <p class="mb-0">PKR 500.00 / Per order<br>Daily Tasks: 25<br>PKR 250000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P6</h6>
          <p class="mb-0">PKR 350.00 / Per order<br>Daily Tasks: 60<br>PKR 550000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P7</h6>
          <p class="mb-0">PKR 720.00 / Per order<br>Daily Tasks: 85<br>PKR 1100000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P8</h6>
          <p class="mb-0">PKR 1300.00 / Per order<br>Daily Tasks: 100<br>PKR 2200000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P9</h6>
          <p class="mb-0">PKR 2000.00 / Per order<br>Daily Tasks: 120<br>PKR 4000000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P10</h6>
          <p class="mb-0">PKR 2800.00 / Per order<br>Daily Tasks: 150<br>PKR 7000000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>
    <br><br><br><br>
  </div>
    

  </main>
@include('layouts.footer')
</body>
</html>
