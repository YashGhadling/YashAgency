<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  
  <style>
    body {
      background-color: #f8f9fa; 
    }
    
    .login-container {
      max-width: 400px;
      margin: 100px auto;
      padding: 20px;
      border: 1px solid #ced4da; 
      border-radius: 5px;
      background-color: #fff; 
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    } 
    
    .login-container h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #007bff; 
    }
    
    .login-container .form-group {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="login-container">
    <font style="font:bold 44px 'Aleo'; text-shadow:1px 1px 15px #000; color:red;"><center>Yash Agency</center></font>
    <br>
    
      <form method="POST" action="login1.php">
        <div class="mb-3">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control" name="uname" placeholder="Username" required>
          </div>
        </div>
        <div class="mb-3">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" name="pass" placeholder="Password" required>
          </div>
        </div>
        <div class="mb-3 d-grid">
          <button type="submit" class="btn btn-primary">Login</button>
        </div>
        <div class="text-center">
          <a href="forgot.php" class="text-decoration-none">Forgot password?</a>
        </div>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
