<?php include "../../layouts/navbar.php"; ?>


<link rel="stylesheet" href="login.css">
<link rel="stylesheet" href="../../assets/css/style.css">


<div class="main-content">
  <div class="wrapper">
    <div class="title-text">
      <div class="title login">Login as Owner</div>
    </div>

    <div class="form-container">
      <div class="slide-controls">

        <label for="login" class="slide login">Login</label>
      </div>


      <div class="form-inner">

        <form action="login_authenticate.php" method="post" class="login">
          <div class="field">
            <input type="text" placeholder="Email Address" name="email" required>
          </div>
          <div class="field">
            <input type="password" placeholder="Password" name="password" required>
          </div>
          <div class="pass-link"><a href="#">Forgot password?</a></div>
          <div class="field btn">
            <div class="btn-layer"></div>
            <input type="submit" value="Login">
          </div>
          <div class="signup-link">Not a member? <a href="">Signup now</a></div>
        </form>

      </div>
    </div>
  </div>
</div>

<?php include "../../layouts/footer.php"; ?>