<?php
$filepath = realpath(dirname(__FILE__));
include_once ($filepath.'/inc/header.php');
include_once ($filepath.'/../classes/Exam.php');
$exam = new Exam();
?>

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h1 class="mt-5">Edit Question</h1>
            <br/>
        </div>

        <?php
        // Check if question number is provided
        if (!isset($_GET['quesNo']) || $_GET['quesNo'] == NULL) {
            echo "<script>window.location = 'queslist.php';</script>";
        } else {
            $quesNo = (int)$_GET['quesNo'];
            
            // Handle form submission
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $updateQues = $exam->updateQuestion($_POST, $quesNo);
                if (isset($updateQues)) {
                    echo $updateQues;
                }
            }
            
            // Get current question data
            $question = $exam->getQuestionByNo($quesNo);
            if (!$question) {
                echo "<div class='alert alert-danger'>Question not found!</div>";
                echo "<script>window.location = 'queslist.php';</script>";
                exit;
            }
            
            // Get answers for this question
            $answers = $exam->getAnswer($quesNo);
            $answerData = [];
            $rightAnswer = 0;
            
            if ($answers) {
                $i = 0;
                while ($result = $answers->fetch_assoc()) {
                    $i++;
                    $answerData[$i] = $result['ans'];
                    if ($result['rightAns'] == 1) {
                        $rightAnswer = $i;
                    }
                }
            }
        ?>

        <div class="col-lg-8 mx-auto">
            <form action="" method="post">
                <div class="form-group">
                    <label for="question">Question</label>
                    <textarea name="ques" class="form-control" id="question" rows="3" required><?php echo isset($question['ques']) ? htmlspecialchars($question['ques']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="ans1">Choice 1</label>
                    <input type="text" name="ans1" class="form-control" id="ans1" value="<?php echo isset($answerData[1]) ? htmlspecialchars($answerData[1]) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="ans2">Choice 2</label>
                    <input type="text" name="ans2" class="form-control" id="ans2" value="<?php echo isset($answerData[2]) ? htmlspecialchars($answerData[2]) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="ans3">Choice 3</label>
                    <input type="text" name="ans3" class="form-control" id="ans3" value="<?php echo isset($answerData[3]) ? htmlspecialchars($answerData[3]) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="ans4">Choice 4</label>
                    <input type="text" name="ans4" class="form-control" id="ans4" value="<?php echo isset($answerData[4]) ? htmlspecialchars($answerData[4]) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="rightAns">Correct Answer Number</label>
                    <select name="rightAns" class="form-control" id="rightAns" required>
                        <option value="">Select Correct Answer</option>
                        <option value="1" <?php echo ($rightAnswer == 1) ? 'selected' : ''; ?>>Choice 1</option>
                        <option value="2" <?php echo ($rightAnswer == 2) ? 'selected' : ''; ?>>Choice 2</option>
                        <option value="3" <?php echo ($rightAnswer == 3) ? 'selected' : ''; ?>>Choice 3</option>
                        <option value="4" <?php echo ($rightAnswer == 4) ? 'selected' : ''; ?>>Choice 4</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update Question</button>
                <a href="queslist.php" class="btn btn-secondary">Back to Question List</a>
            </form>
        </div>
        <?php } ?>
    </div>
</div>

<?php include '../inc/footer.php'; ?>