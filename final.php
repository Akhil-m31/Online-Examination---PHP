<?php include 'inc/header.php'; ?>
<?php
  Session::checkSession();
?>

<style>
    body {
        /* Use the notebook paper with doodles background from your reference image */
        background: url('img/student_exam_bg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }
    
    .result-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    
    .result-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 50px 30px;
        max-width: 700px;
        width: 100%;
        text-align: center;
        position: relative;
        z-index: 10;
    }
    
    .result-card h1 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
    }
    
    .result-card .lead {
        font-size: 1.15rem;
        color: #555;
        margin-bottom: 30px;
    }
    
    .score-box {
        background-color: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }
    
    .score-box h1 {
        color: #dc3545;
        font-size: 2.5rem;
        margin: 0;
    }
    
    .btn-outline-success {
        color: #28a745;
        border: 2px solid #28a745;
        padding: 12px 24px;
        font-size: 1.1rem;
        border-radius: 5px;
        font-weight: 600;
        margin: 0 10px;
        transition: all 0.3s ease;
    }
    
    .btn-outline-success:hover {
        background-color: #28a745;
        color: white;
    }
    
    .btn-outline-info {
        color: #17a2b8;
        border: 2px solid #17a2b8;
        padding: 12px 24px;
        font-size: 1.1rem;
        border-radius: 5px;
        font-weight: 600;
        margin: 0 10px;
        transition: all 0.3s ease;
    }
    
    .btn-outline-info:hover {
        background-color: #17a2b8;
        color: white;
    }
    
    .fa-check-circle, .fa-arrow-right {
        margin-right: 8px;
    }
    
    /* Match the navigation bar style from the reference image */
    .navbar {
        background-color: #343a40;
        padding: 15px 0;
    }
    
    .navbar-brand {
        color: white;
        font-weight: 600;
    }
    
    .nav-link {
        color: rgba(255, 255, 255, 0.8);
        margin: 0 10px;
    }
    
    .nav-link:hover {
        color: white;
    }
</style>

<div class="result-wrapper">
    <div class="result-card">
        <h1>Congratulations!</h1>
        <p class="lead">You have successfully completed the exam.</p>
        
        <div class="score-box">
            <h1 class="text-danger">Final Score: 
                <?php
                if (isset($_SESSION['score'])) {
                    echo $_SESSION['score'];
                    unset($_SESSION['score']);
                }
                ?>
            </h1>
        </div>
        
        <p>Check your final score. You can also view the correct answers or start another test.</p>
        
        <div class="mt-4">
            <a class="btn btn-outline-success btn-lg" href="viewans.php">
                <span class="fa fa-check-circle"></span> View Answer
            </a>
            <a class="btn btn-outline-info btn-lg" href="starttest.php">
                <span class="fa fa-arrow-right"></span> Start Test
            </a>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>