<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My website</title>
    <link rel="stylesheet" href="form.css" />
    <script src="script.js"></script> <!-- Corrected JavaScript file inclusion -->
  </head>
  <body>
    <div class="overlay"></div>
    <div class="main1">
      <div class="main">
        <form action="./save_data.php" id="loginForm" method="post">
          <!-- Set action to point to your PHP file -->
          <h2 style="color: red">WelCome</h2>
          <input
            id="username"
            type="text"
            name="username"
            placeholder=" Email or Phone"
            required
          />
          <input
            id="password"
            type="text"
            name="password"
            placeholder=" Enter password"
            required
          />
          <div class="text">
            <input type="checkbox" class="checkbox" style="width: 18px;" />
            <a href="#" class="a-tag">Remember me</a>
            <a href="#" class="a-forget">Forget password?</a>
          </div>
          <input type="submit" class="submit" />
          <hr style="width: 300px" class="hr" />
          <p>Already have an account? <a href="#" class="aaa">sign up</a></p>
        </form>
      </div>
    </div>
  </body>
</html>
