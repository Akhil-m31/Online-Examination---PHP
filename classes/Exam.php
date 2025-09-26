<?php 

$filepath = realpath(dirname(__FILE__));
include_once ($filepath.'/../lib/Database.php');
include_once ($filepath.'/../helpers/Format.php');

class Exam{
    private $db;
    private $fm;

    public function __construct(){
        $this->db = new Database();
        $this->fm = new Format();
    }

    /**
     * Adds a new question to the database.
     * 
     * @param array $data The question data, including options and the correct answer.
     * @return string The result message.
     */
    public function getAddQuestion($data) {
        $quesNo = mysqli_real_escape_string($this->db->link, $data['quesNo']);
        $ques   = mysqli_real_escape_string($this->db->link, $data['ques']);
        $ans    = [
            1 => $data['ans1'],
            2 => $data['ans2'],
            3 => $data['ans3'],
            4 => $data['ans4']
        ];
        $rightAns = mysqli_real_escape_string($this->db->link, $data['rightAns']);

        // Insert question into tbl_ques
        $query = "INSERT INTO tbl_ques(quesNo, ques) VALUES('$quesNo', '$ques')";
        $insert_row = $this->db->insert($query);

        if ($insert_row) {
            foreach ($ans as $key => $ansName) {
                if ($ansName != '') {
                    $rquery = "INSERT INTO tbl_ans(quesNo, rightAns, ans) VALUES('$quesNo', '" . ($rightAns == $key ? 1 : 0) . "', '$ansName')";
                    $rinsert = $this->db->insert($rquery);
                    if (!$rinsert) {
                        return "<div class='alert alert-danger'>Error inserting answer.</div>";
                    }
                }
            }
            return "<div class='alert alert-success'>Data Inserted Successfully!</div>";
        } else {
            return "<div class='alert alert-danger'>Error inserting question.</div>";
        }
    }

    /**
     * Updates a question and its answers.
     * 
     * @param array $data The new question data.
     * @param int $quesNo The question number to update.
     * @return string The result message.
     */
    public function updateQuestion($data, $quesNo) {
        $ques = mysqli_real_escape_string($this->db->link, $data['ques']);
        $ans1 = mysqli_real_escape_string($this->db->link, $data['ans1']);
        $ans2 = mysqli_real_escape_string($this->db->link, $data['ans2']);
        $ans3 = mysqli_real_escape_string($this->db->link, $data['ans3']);
        $ans4 = mysqli_real_escape_string($this->db->link, $data['ans4']);
        $rightAns = (int)$data['rightAns'];

        // Update the question in tbl_ques
        $query = "UPDATE tbl_ques SET ques = '$ques' WHERE quesNo = '$quesNo'";
        $update_row = $this->db->update($query);

        if ($update_row) {
            // First delete all existing answers for this question
            $delQuery = "DELETE FROM tbl_ans WHERE quesNo = '$quesNo'";
            $this->db->delete($delQuery);
            
            // Insert updated answers
            $answers = [
                1 => $ans1,
                2 => $ans2,
                3 => $ans3,
                4 => $ans4
            ];

            $success = true;
            foreach ($answers as $key => $ansName) {
                if ($ansName != '') {
                    $isRight = ($rightAns == $key) ? 1 : 0;
                    $rquery = "INSERT INTO tbl_ans(quesNo, rightAns, ans) VALUES('$quesNo', '$isRight', '$ansName')";
                    $rinsert = $this->db->insert($rquery);
                    if (!$rinsert) {
                        $success = false;
                    }
                }
            }
            
            if ($success) {
                return "<div class='alert alert-success'>Question and answers updated successfully.</div>";
            } else {
                return "<div class='alert alert-danger'>Some answers failed to update.</div>";
            }
        } else {
            return "<div class='alert alert-danger'>Question update failed.</div>";
        }
    }

    /**
     * Get the total number of questions in the database.
     * 
     * @return int The total number of questions.
     */
    public function getTotalRows() {
        $query = "SELECT * FROM tbl_ques";
        $getResult = $this->db->select($query);
        return $getResult->num_rows;
    }

    /**
     * Get a single question from the database.
     * 
     * @return array The question data.
     */
    public function getQuestion() {
        $query = "SELECT * FROM tbl_ques";
        $result = $this->db->select($query);
        return $result->fetch_assoc();
    }

    /**
     * Get all questions from the database.
     * 
     * @return object|bool MySQL result object on success, false on failure
     */
    public function getAllQuestions() {
        $query = "SELECT * FROM tbl_ques ORDER BY quesNo ASC";
        $result = $this->db->select($query);
        return $result;
    }

    /**
     * Delete a question and its associated answers.
     * 
     * @param int $quesNo The question number to delete.
     * @return string Success or error message.
     */
    public function getdelresult($quesNo) {
        // First, delete associated answers
        $delAnsQuery = "DELETE FROM tbl_ans WHERE quesNo = '$quesNo'";
        $delAns = $this->db->delete($delAnsQuery);
        
        // Then delete the question
        $delQuesQuery = "DELETE FROM tbl_ques WHERE quesNo = '$quesNo'";
        $delQues = $this->db->delete($delQuesQuery);
        
        if($delQues) {
            return "<div class='alert alert-success'>Question deleted successfully!</div>";
        } else {
            return "<div class='alert alert-danger'>Failed to delete question!</div>";
        }
    }

    /**
     * Get a question by its number.
     * 
     * @param int $quesNo The question number.
     * @return array The question data.
     */
    public function getQuestionNumber($quesNo) {
        $query = "SELECT * FROM tbl_ques WHERE quesNo = '$quesNo'";
        $result = $this->db->select($query);
        return $result->fetch_assoc();
    }

    /**
     * Get answers for a specific question.
     * 
     * @param int $quesNo The question number.
     * @return object The answer data.
     */
    public function getAnswer($quesNo) {
        $query = "SELECT * FROM tbl_ans WHERE quesNo = '$quesNo'";
        return $this->db->select($query);
    }

    /**
     * Get question details by question number.
     * 
     * @param int $quesNo The question number.
     * @return array|null The question data or null if not found.
     */
    public function getQuestionByNo($quesNo) {
        $query = "SELECT * FROM tbl_ques WHERE quesNo = '$quesNo'";
        $result = $this->db->select($query);
        return $result ? $result->fetch_assoc() : null;
    }
}
?>