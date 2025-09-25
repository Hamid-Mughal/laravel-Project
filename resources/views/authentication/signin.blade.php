<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign in Page</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery for password toggle -->
<scrip src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
 

@include('layouts.slidebar')

</head>
<body>
<div class="wrapper">
  <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
    <div class="container-fluid">
      <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
        <div class="col mx-auto">
          <div class="mb-5"></div>
          <div class="p-3 custom-card">
			<div class="card">
            <div class="card-body">
              <div class="border-0 p-4 rounded">
       <div class="text-center">
  <h3>Sign in</h3>
  <p>
  Don't have an account yet? 
  <a href="{{ route('signup') }}" class="custom-button me-4 {{ request()->routeIs('signup') ? 'active' : '' }}">
    Sign up here
  </a>
</p>

</div>


                <!-- Social login buttons -->
                <button class="btn w-100 mb-2 social-btn"><i class="fab fa-google me-2"></i> Sign in with Google</button>
                <button class="btn w-100 mb-3 social-btn"><i class="fab fa-facebook me-2"></i> Sign in with Facebook</button>

                <!-- Divider -->
                <div class="login-separater text-center mb-4">
                  <span>OR SIGN IN WITH EMAIL</span>
                  <hr/>
                </div>

                <!-- Form -->
                <div class="form-body">
                  <form class="row g-3">
                    <div class="col-12">
                      <label for="inputEmailAddress" class="form-label">Email Address</label>
                      <input type="email" class="form-control" id="inputEmailAddress" placeholder="Email Address">
                    </div>
					<div class="col-12">
              <label for="inputChoosePassword" class="form-label">Enter Password</label>
            <div class="input-group" id="show_hide_password">
           <input type="password" class="form-control border-end-0" id="inputChoosePassword" value="12345678" placeholder="Enter Password">
          <a href="javascript:;" class="input-group-text bg-transparent"><i class="fa fa-eye-slash"></i></a>
    </div>
    </div>

                    <div class="col-md-6">
                      <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" checked>
                        <label class="form-check-label" for="flexSwitchCheckChecked">Remember Me</label>
                      </div>
                    </div>
                    <div class="col-md-6 text-end">
                       <a href="{{ route('forgotpassword') }}" 
                         class="custom-button me-4 {{ request()->routeIs('forgotpassword') ? 'active' : '' }}">
                         Forgot Password?</a>
                    </div>
                    <div class="col-12">
                      <div class="d-grid">
                        <button type="submit" class="btn btn-light"><i class="bx bxs-lock-open"></i> Sign in</button>
                      </div>
                    </div>
                  </form>
                </div>

              </div>
            </div>
          </div>
		  </div>
        </div>
      </div>
      <!--end row-->
    </div>
  </div>
</div>
<script>
$(document).ready(function () {
    $("#show_hide_password a").on('click', function (event) {
        event.preventDefault();
        let input = $("#show_hide_password input");
        let icon = $("#show_hide_password i");

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        }
    });
});
</script>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/footer.js"></script>
</body>
</html>
