<?php include 'inc/header.php'; ?>
<?php
 Session::checkSession();
 if (isset($_GET['q'])) {
     $quesnumber = (int) $_GET['q'];
 } else {
     header("Location: exam.php");
 }
 $total    = $exam->getTotalRows();
 $question = $exam->getQuestionNumber($quesnumber);
?>

<?php
 if ($_SERVER['REQUEST_METHOD'] == 'POST') {
     $process = $pro->getProcessData($_POST);
 }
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
    
    .exam-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    
    .question-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 40px 30px;
        width: 100%;
        position: relative;
        z-index: 10;
    }
    
    .question-card h2 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 30px;
    }
    
    .question-card h4 {
        color: #1d3557;
        font-size: 1.25rem;
        margin-bottom: 25px;
    }
    
    .form-check {
        margin-bottom: 15px;
        padding-left: 30px;
    }
    
    .form-check-input {
        margin-top: 6px;
        margin-left: -30px;
        width: 18px;
        height: 18px;
    }
    
    .form-check-label {
        font-size: 1.1rem;
        padding-left: 10px;
        color: #333;
    }
    
    .btn-primary {
        background-color: #28a745;
        border: none;
        padding: 12px 28px;
        font-size: 1.1rem;
        border-radius: 5px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        background-color: #218838;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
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

<div class="exam-container">
    <div class="question-card">
        <h2 class="text-center">Question <?php echo $question['quesNo'] . " of " . $total; ?></h2>
        <form method="post" action="">
            <div class="mb-4">
                <h4 class="fw-semibold">Q<?php echo $question['quesNo']; ?>: <?php echo $question['ques']; ?></h4>
            </div>
            <?php
            $answer = $exam->getAnswer($quesnumber);
            if ($answer) {
                while ($result = $answer->fetch_assoc()) {
            ?>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="ans" id="ans<?php echo $result['id']; ?>" value="<?php echo $result['id']; ?>">
                    <label class="form-check-label" for="ans<?php echo $result['id']; ?>">
                        <?php echo $result['ans']; ?>
                    </label>
                </div>
            <?php } } ?>
            
            <div class="d-flex justify-content-between align-items-center mt-5">
                <input type="hidden" name="quesnumber" value="<?php echo $quesnumber; ?>" />
                <button type="submit" name="submit" class="btn btn-primary">Continue</button>
            </div>
        </form>
    </div>
</div>

<?php include 'inc/footer.php'; ?>