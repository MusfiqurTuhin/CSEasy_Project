<?php
session_start();
require 'connection.php';
require 'members.php';

$message = '';

function enter_site($fullname)
{
    session_regenerate_id(true);
    $_SESSION['Fullname'] = $fullname;
    header('Location: index.php');
    exit();
}

if (isset($_POST['register'])) {
    if ($_POST['reg_pass'] !== $_POST['reg_pass_again']) {
        $message = 'The two passwords do not match.';
    } elseif (!register_member($dbh, $_POST['reg_id'], $_POST['reg_email'], $_POST['reg_pass'])) {
        $message = 'This email is already registered.';
    } else {
        enter_site($_POST['reg_id']);
    }
} elseif (isset($_POST['login'])) {
    $fullname = sign_in_member($dbh, $_POST['log_mail'], $_POST['log_pass']);
    if ($fullname !== null) {
        enter_site($fullname);
    }
    $message = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="shortcut icon" type="png" href="images/icon/android-chrome-512x512.png">
	<title>CSEasy/Login_SignUp</title>
	<link rel="stylesheet" type="text/css" href="loginStyle.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

  <!-- It will redirect to the Home Page after submitting the form -->
  <script>
  $(document).ready(function(){
    $("form").submit(function(){
      alert("Great Job !");
    });
  });
  </script>
</head>
<body>
		<div class="form-box">
			<div class="button-box">
				<div id="btn"></div>
				<button type="button" class="toggle-btn" id="log" onclick="login()" style="color: #fff;">Log In</button>
				<button type="button" class="toggle-btn" id="reg" onclick="register()">Register</button>
			</div>
			<div class="social-icons">
				<img src="images/icon/fb2.png">
				<img src="images/icon/insta2.png">
				<img src="images/icon/tt2.png">
			</div>
			
			<?php if ($message !== '') : ?>
			<p role="alert" style="text-align: center; color: #b00020;"><?php echo htmlspecialchars($message); ?></p>
			<?php endif; ?>
			<!-- Login Form -->
			<form id="login" class="input-group" method="post">
				<div class="inp">
					<img src="images/icon/user.png"><input type="text" id="email" class="input-field" placeholder="User Email" name="log_mail" style="width: 88%; border:none;" required="required">
				</div>
				<div class="inp">
					<img src="images/icon/password.png"><input type="password" id="password" class="input-field" placeholder="Password" name="log_pass" style="width: 88%; border: none;" required="required">
				</div>
				<input type="checkbox" class="check-box">Remember Password
				<button type="submit" class="submit-btn" name="login">Log In</button>
			</form>
<!--dhjfjhfjf-->

			<div class="other" id="other">
				<div class="instead">
					<h3>or</h3>
				</div>
				<button class="connect" onclick="google()">
					<img src="images/icon/google.png"><span>Sign in with Google</span>
				</button>
			</div>
			
			<!-- Registration Form -->
			<form id="register" class="input-group" method="post">
				<input type="text" class="input-field" placeholder="Full Name" name="reg_id" required="required">
				<input type="email" class="input-field" placeholder="Email Address" name="reg_email" required="required">
				<input type="password" class="input-field" placeholder="Create Password" name="reg_pass" required="required">
				<input type="password" class="input-field" placeholder="Confirm Password" name="reg_pass_again" required="required">
				<input type="checkbox" class="check-box" id="chkAgree" onclick="goFurther()">I agree to the Terms & Conditions
				<button type="submit" id="btnSubmit" class="submit-btn reg-btn" name="register">Register</button>
			</form>
		</div>
		<script type="text/javascript" src="script.js"></script>
</body>
</html>