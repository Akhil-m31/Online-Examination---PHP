<?php include 'inc/header.php'; ?>
<?php
  Session::checkSession();
?>
<style>
    body {
        background: url('img/student_exam_bg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
    }

    .overlay {
        background-color: rgba(0, 0, 0, 0.6);
        min-height: 100vh;
        padding-top: 80px;
        padding-bottom: 80px;
    }

    .exam-card {
        background-color: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        color: #333;
    }

    .btn-success {
        border-radius: 10px;
        padding: 12px 30px;
        font-size: 1.2rem;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }

    img {
        margin: 20px 0;
    }

    h1 {
        font-weight: 700;
    }

    .lead {
        font-size: 1.1rem;
        margin-bottom: 20px;
    }
</style>

<div class="overlay">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center exam-card">
                <h1 class="mb-3">You can start your exam</h1>
                <p class="lead">Take your time. Click Start Exam when you are ready.</p>
                <img src="img/takeTest.png" height="200" width="200" alt="Exam Image"/>
                <br/>
                <a href="starttest.php" class="btn btn-success btn-lg mt-3">
                    <span class="fa fa-arrow-right"></span> Start Exam Now!
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
