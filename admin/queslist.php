<?php 
    $filepath = realpath(dirname(__FILE__));
    include_once ($filepath.'/inc/header.php');
    include_once ($filepath.'/../classes/Exam.php');
    $exam = new Exam();
?>

<?php
  // Deleting question if `delque` is passed in URL
  if (isset($_GET['delque'])) {
    $quesNo = (int)$_GET['delque']; // Ensure it's sanitized as an integer
    $delresult = $exam->getdelresult($quesNo); // Call delete method
  }
?>

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center">
            <?php
            // Show deletion result message
            if (isset($delresult)) {
                echo $delresult;
            }
            ?>
            <h1 class="mt-5">Question List</h1>
            <br/>
        </div>
        
        <div class="col-lg-12">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                <tr>
                    <th width="10%">#</th>
                    <th width="70%">Question</th>
                    <th width="20%">ACTION</th>
                </tr>
                </thead>
                <tbody>
                <?php
                // Fetch all questions
                $questionData = $exam->getAllQuestions(); // Changed from getqueData() to getAllQuestions()
                if ($questionData) {
                    $i = 0;
                    while ($result = $questionData->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $result['ques']; ?></td>
                            <td>
                                <a class="btn btn-warning btn-sm" href="quesedit.php?quesNo=<?php echo $result['quesNo']; ?>">Edit</a>
                                <a class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to Delete?')" href="?delque=<?php echo $result['quesNo']; ?>">Remove</a>
                            </td>
                        </tr>
                    <?php } } else { ?>
                        <tr>
                            <td colspan="3" class="text-center">No questions found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../inc/footer.php'; ?>