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

      @include('layouts.header')

      {{-- slide bar  --}}
      @include('layouts.slidebar')
  <!-- My Account Section -->

<main id="myTab " class="opacity-75">

  <!-- Profile Header -->
  <div class="container">
    <div class="card text-white border border-white mb-3 mt-5" style="border-radius:15px; background: transparent;">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3 text-white">
        <img src="https://via.placeholder.com/60" class="rounded-circle border border-light" alt="User" width="60" height="60">
        <div>
          <h6 class="mb-0">0309337...</h6>
          <small class="text-light">My wallet</small>
        </div>
      </div>
      <i class="fa-solid fa-wallet fs-4 text-light"></i>
    </div>
  </div>

  <!-- Wallets -->
  <div class="text-center mb-3 text-white">
    <p class="mb-1">Main Wallet (PKR)</p>
    <h3 class="text-warning fw-bold">0</h3>
    <p class="mb-1">Commission Wallet (PKR)</p>
    <h5 class="text-warning fw-bold">0</h5>
  </div>

  <!-- Earnings Grid -->
  <div class="row text-center g-2 mb-3">
    <div class="col-6">
      <div class="p-3 text-white rounded-3 border border-white">
        Yesterday's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 text-white rounded-3 border border-white">
        Today's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 text-white rounded-3 border border-white">
        This month's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 text-white rounded-3 border border-white">
        This week's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-4">
      <div class="p-3 text-white rounded-3 border border-white">
        Total revenue <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-4">
      <div class="p-3 text-white rounded-3 border border-white">
        Subordinate task <br>commission <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-4">
      <div class="p-3 text-white rounded-3 border border-white">
        Referral rebate <br><span class="text-warning">0.00</span>
      </div>
    </div>
  </div>

  <!-- Bottom Menu -->
  <div class="list-group container">
    <a href="./personalInfo.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-user text-primary me-2"></i> Personal information</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./tastRecords.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-clipboard-list text-info me-2"></i> Task records</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./dailyStatement.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-file-invoice text-primary me-2"></i> Daily statement</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./teamReport.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-people-group text-primary me-2"></i> Team Report</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./inviteFriend.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-envelope-open-text text-primary me-2"></i> Invite Friends</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./FinancialRecord.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-book text-primary me-2"></i> Financial Records</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./loan.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-coins text-primary me-2"></i> Interest-free-loan</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./funds.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-chart-simple text-primary me-2"></i> Wealth Fund</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./lukcyDraw.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-arrows-spin text-primary me-2"></i> Lucky Draw</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./points.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-coins text-primary me-2"></i> Point System</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./mystery.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-gift text-primary me-2"></i> Mystery Box</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./download.php" class="list-group-item d-flex justify-content-between align-items-center text-white border border-white px-md-5" style="background: transparent;">
      <span><i class="fa-solid fa-file-invoice text-primary me-2"></i> Download APP</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
  </div>

  <br><br><br><br><br><br>
  </div>
</main>


@include('layouts.footer')
    
</body>
</html>
