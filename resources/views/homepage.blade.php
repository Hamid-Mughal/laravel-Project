<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

  {{-- header  --}}
  @include('layouts.header')

   
    
      @include('layouts.slidebar')
      <!-- Hero Section -->
  <main id="homeTab">
    <!-- Hero / Banner -->
    <div class="hero">
      <div class='custom-bg'>
        <div class="container">
          <div class="row">
            <div class="col">
              <div class='d-flex flex-column align-items-start'>
                <div>
                  <i>
                    <span id='logot'>i</span>
                    <span id='logoi'>t</span>
                    <span id='logov'>v</span>
                  </i>
                </div>
                <div class='text-center '>
                  <p class='cusotm-p'>
                    long-term cooperation with famous film <br />
                    and television companies <br />
                    looking forward to someone joining
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
      
       <!-- Menu Grid -->
   <div class="menu-grid container">
  <div class="menu-item">
    <a href="./companyprofile.php" class="d-block p-2 text-decoration-none text-white">
      <i class="fas fa-building me-2"></i> Company Profile
    </a>
  </div>
  <div class="menu-item">
    <a href="./latestEvents.php" class="d-block p-2 text-decoration-none text-white">
      <i class="fas fa-calendar-alt me-2"></i> Latest Events
    </a>
  </div>
  <div class="menu-item">
    <a href="./inviteFriendshome.php" class="d-block p-2 text-decoration-none text-white">
      <i class="fas fa-user-plus me-2"></i> Invite Friends
    </a>
  </div>
  <div class="menu-item">
    <a href="./hiringManager.php" class="d-block p-2 text-decoration-none text-white">
      <i class="fas fa-user-tie me-2"></i> Hiring Manager
    </a>
  </div>
  <div class="menu-item">
    <a href="./myWallet.php" class="d-block p-2 text-decoration-none text-white">
      <i class="fas fa-wallet me-2"></i> My Wallet
    </a>
  </div>
  <div class="menu-item">
    <a href="./vipArea.php" class="d-block p-2 text-decoration-none text-white">
      <i class="fas fa-star me-2"></i> VIP Area
    </a>
  </div>
</div>
 <div class="invite-banner container">
      <i class="fa-solid fa-phone fa-2xl "></i>
      <p class="mt-3">Invite friends to join<br>Get more income</p>
    </div>
  
 
      <br><br><br>
    </main>

{{-- footer  --}}
@include('layouts.footer')

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/footer.js"></script>
</body>
</html>
