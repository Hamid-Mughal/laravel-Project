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

  

    <!-- Settings Button -->
    <button id="settingsToggle" class="btn btn-dark translate-middle-y rounded-end">
        <i class="fa-solid fa-gear" id="settingTogler"></i>
    </button>

    <!-- Sidebar -->
    <div id="themeCustomizer" class="customizer-sidebar">
        <div class="d-flex justify-content-between align-items-center p-3">
            <h6 class="mb-0 text-light">THEME CUSTOMIZER</h6>
            <button id="closeCustomizer" class="btn btn-sm btn-light ">X</button>
        </div>

        <!-- Theme Options -->
        <div class="p-3 text-light">
            <div class="border-top border-bottom  p-2 my-1">
              <h6 class="mb-0">Gaussian Texture</h6>
            </div>
           <div class="d-flex flex-wrap gap-3">
    <div id="theme1" class="theme-box" style="background-image:url('../images/bg-themes/1.png');"></div>
    <div id="theme2" class="theme-box" style="background-image:url('../images/bg-themes/2.png');"></div>
    <div id="theme3" class="theme-box" style="background-image:url('../images/bg-themes/3.png');"></div>
    <div id="theme4" class="theme-box" style="background-image:url('../images/bg-themes/4.png');"></div>
    <div id="theme5" class="theme-box" style="background-image:url('../images/bg-themes/5.png');"></div>
    <div id="theme6" class="theme-box" style="background-image:url('../images/bg-themes/6.png');"></div>
          </div>
                <div class="border-top border-bottom  p-2 my-3">
                  <h6 class="mb-0">Gaussian Texture</h6>
                </div> 
                <div class="d-flex flex-wrap gap-3">
                <div id="theme7" class="theme-box" style="background:linear-gradient(45deg,#0c675e,#069e90)"></div>
                <div id="theme8" class="theme-box" style="background:linear-gradient(45deg,rgb(0,242,96),rgb(5,117,230))"></div>
                <div id="theme9" class="theme-box" style="background:linear-gradient(45deg,#29323c,#485563)"></div>
                <div id="theme10" class="theme-box" style="background:linear-gradient(45deg,#795548,#945c48)"></div>
                <div id="theme11" class="theme-box" style="background:linear-gradient(45deg,#1565C0,#1E88E5)"></div>
                <div id="theme12" class="theme-box" style="background:linear-gradient(45deg,#65379b,#886aea)"></div>
                </div>
            </div>
        </div>
    </div>
   


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/footer.js"></script>
</body>
</html>
