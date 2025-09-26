<?php include 'inc/header.php'; ?>
<?php
  Session::checkLogin();
?>
<style>
    body {
        background: linear-gradient(to right, #e0f7fa, #fff);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
        background-color: #ffffff;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-top: 60px;
    }

    .login-card h1 {
        font-weight: 700;
        color: #00796b;
    }

    .lead {
        font-size: 1.2rem;
        color: #555;
    }

    .form-control {
        border-radius: 10px;
    }

    .btn-success {
        border-radius: 10px;
        width: 100%;
        font-weight: 600;
    }

    .btn-outline-info {
        border-radius: 10px;
        width: 100%;
        font-weight: 600;
    }

    .error, .disable, .empty {
        display: block;
        margin-top: 15px;
        padding: 10px;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
    }

    .error {
        background-color: #f8d7da;
        color: #721c24;
    }

    .disable {
        background-color: #fff3cd;
        color: #856404;
    }

    .empty {
        background-color: #d1ecf1;
        color: #0c5460;
    }

    img {
        margin-top: 20px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <h1 class="mt-5">Online Examination System</h1>
            <p class="lead">Simple MCQ Based Online Examination System!</p>
            <img src="img/bgtest.png" width="130px" alt="Test Logo"/>				
        </div>

        <div class="col-lg-6">
            <div class="login-card">
                <form action="index.php" method="post"> 
                    <div class="form-group mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">
                    </div>
                    <div class="form-group mb-4">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                    </div>
                    <button type="submit" id="loginsubm" value="Signup" class="btn btn-success">Log In</button>
                </form>
                <br/>
                <p><a class="btn btn-outline-info btn-lg" href="register.php">New User? Signup for Free</a></p>

                <span class="empty" style="display: none;">Fields must not be empty</span>
                <span class="disable" style="display: none;">User ID Disable!</span>
                <span class="error" style="display: none;">Email or Password did not match.</span>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
