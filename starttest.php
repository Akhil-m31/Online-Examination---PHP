<?php include 'inc/header.php'; ?>
<?php
  Session::checkSession();
  $question = $exam->getQuestion();
  $total    = $exam->getTotalRows();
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
    
    .exam-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    
    .exam-card {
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
    
    .exam-card h1 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
    }
    
    .exam-card .lead {
        font-size: 1.15rem;
        color: #555;
    }
    
    .exam-card b {
        color: #1d3557;
        font-size: 1.25rem;
    }
    
    .btn-success {
        background-color: #28a745;
        color: #fff;
        padding: 12px 28px;
        font-size: 1.1rem;
        border-radius: 5px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn-success:hover {
        background-color: #218838;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
    }
    
    .fa-arrow-right {
        margin-left: 8px;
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

<div class="exam-wrapper">
    <div class="exam-card">
        <h1>You can start your exam</h1>
        <p class="lead mt-3">Take your time. Click Start Exam when you are ready.</p>
        <br>
        <p class="lead">Total Number Of Questions: <b><?php echo $total; ?></b></p>
        <p><strong>Question Type:</strong> Multiple Choice (MCQ)</p>
        <br>
        <a href="test.php?q=<?php echo $question['quesNo']; ?>" class="btn btn-success btn-lg">
            Start Exam Now! <span class="fa fa-arrow-right"></span>
        </a>
    </div>
</div>

<?php include 'inc/footer.php'; ?>