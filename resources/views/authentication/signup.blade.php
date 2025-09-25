<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign up Page</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery for password toggle -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
 


</head>
<body>
  @include('layouts.slidebar')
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
                  <h3>Sign Up</h3>
                  <p>Already have an account?  <a href="{{ route('signin') }}" 
     class="custom-button me-4 {{ request()->routeIs('signin') ? 'active' : '' }}"> Sign in here
  </a></p>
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
											<div class="col-sm-6">
												<label for="inputFirstName" class="form-label">First Name</label>
												<input type="email" class="form-control" id="inputFirstName" placeholder="Jhon">
											</div>
											<div class="col-sm-6">
												<label for="inputLastName" class="form-label">Last Name</label>
												<input type="email" class="form-control" id="inputLastName" placeholder="Deo">
											</div>
											<div class="col-12">
												<label for="inputEmailAddress" class="form-label">Email Address</label>
												<input type="email" class="form-control" id="inputEmailAddress" placeholder="example@user.com">
											</div>
											 <div class="col-12">
                      <label for="inputChoosePassword" class="form-label">Enter Password</label>
                      <div class="input-group" id="show_hide_password">
                        <input type="password" class="form-control border-end-0" id="inputChoosePassword" placeholder="Enter Password">
                        <span class="input-group-text"><i class="fa fa-eye-slash"></i></span>
                      </div>
                    </div>
											<div class="col-12">
												<label for="inputSelectCountry" class="form-label">Country</label>
												<select class="form-select" id="inputSelectCountry" aria-label="Default select example">
													<option value="3">Pakistan</option>
													<option selected>India</option>
													<option value="1">United Kingdom</option>
													<option value="2">America</option>
													<option value="2">Dubai</option>
												</select>
											</div>
											<div class="col-12">
												<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked">
													<label class="form-check-label" for="flexSwitchCheckChecked">I read and agree to Terms & Conditions</label>
												</div>
											</div>
											<div class="col-12">
												<div class="d-grid">
													<button type="submit" class="btn btn-light"><i class='bx bx-user'></i>Sign up</button>
												</div>
											</div>
										</form>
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


<!--Password show & hide js -->
<script>
$(document).ready(function () {
    $("#show_hide_password span").on('click', function () {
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/footer.js"></script>
	</body>
</html>
