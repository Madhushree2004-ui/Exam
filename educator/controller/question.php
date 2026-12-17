<?php
include '../../config.php';
$admin = new Admin();

// Add new question
if (isset($_POST['add_question'])) {
    $exam_id = $_POST['exam_id'];
    $question_type = $_POST['question_type'];
    $question_text = addslashes($_POST['question_text']);
    $marks = $_POST['marks'];
    $difficulty = $_POST['difficulty'];
    $explanation = isset($_POST['explanation']) ? addslashes($_POST['explanation']) : '';
    
    // Get the next question number
    $question_number_query = $admin->ret("SELECT MAX(question_number) as max_num FROM questions WHERE exam_id = '$exam_id'");
    $max_num = $question_number_query->fetch(PDO::FETCH_ASSOC)['max_num'];
    $question_number = $max_num ? $max_num + 1 : 1;
    
    // Handle options and correct answer based on question type
    if ($question_type == 'Multiple Choice') {
        $options = isset($_POST['options']) ? $_POST['options'] : '';
        $correct_answer = isset($_POST['correct_answer']) ? $_POST['correct_answer'] : '';
        
        // Convert options to array, then to JSON
        $options_array = array_map('trim', explode("\n", $options));
        $options_json = json_encode($options_array);
    } else if ($question_type == 'True/False') {
        // For True/False, options are always True and False
        $options_array = ['True', 'False'];
        $options_json = json_encode($options_array);
        $correct_answer = $_POST['true_false_answer'];
    }
    
    $query = $admin->cud("INSERT INTO questions 
        (exam_id, question_number, question_type, question_text, options, correct_answer, marks, difficulty, explanation) 
        VALUES 
        ('$exam_id', '$question_number', '$question_type', '$question_text', '$options_json', '$correct_answer', '$marks', '$difficulty', '$explanation')", 
        "Inserted");
        
    if ($query) {
        echo "<script>alert('Question added successfully!'); window.location.href='../add_qp.php?id=$exam_id';</script>";
    } else {
        echo "<script>alert('Error adding question. Try again!'); window.location.href='../add_qp.php?id=$exam_id';</script>";
    }
}

// Delete question
if (isset($_GET['delete_question'])) {
    $id = $_GET['delete_question'];
    $exam_id = $_GET['exam_id'];
    
    $query = $admin->cud("DELETE FROM questions WHERE id = '$id'", "Deleted");
    
    if ($query) {
        echo "<script>alert('Question deleted successfully!'); window.location.href='../add_qp.php?id=$exam_id';</script>";
    } else {
        echo "<script>alert('Error deleting question. Try again!'); window.location.href='../add_qp.php?id=$exam_id';</script>";
    }
}

// Edit question
if (isset($_POST['edit_question'])) {
    $id = $_POST['question_id'];
    $exam_id = $_POST['exam_id'];
    $question_type = $_POST['question_type'];
    $question_text = trim($_POST['question_text']);
    $marks = $_POST['marks'];
    $difficulty = $_POST['difficulty'];
    $explanation = isset($_POST['explanation']) ? trim($_POST['explanation']) : '';
    
    // Handle options and correct answer based on question type
    if ($question_type == 'Multiple Choice') {
        $options = isset($_POST['options']) ? $_POST['options'] : '';
        $correct_answer = isset($_POST['correct_answer']) ? $_POST['correct_answer'] : '';
        
        // Convert options to array, then to JSON
        $options_array = array_map('trim', explode("\n", $options));
        $options_json = json_encode($options_array);
    } else if ($question_type == 'True/False') {
        // For True/False, options are always True and False
        $options_array = ['True', 'False'];
        $options_json = json_encode($options_array);
        $correct_answer = $_POST['true_false_answer'];
    }
    
    $query = $admin->cud("UPDATE questions SET 
        question_type = '$question_type',
        question_text = '$question_text',
        options = '$options_json',
        correct_answer = '$correct_answer',
        marks = '$marks',
        difficulty = '$difficulty',
        explanation = '$explanation'
        WHERE id = '$id'", 
        "Updated");
        
    if ($query) {
        echo "<script>alert('Question updated successfully!'); window.location.href='../add_qp.php?id=$exam_id';</script>";
    } else {
        echo "<script>alert('Error updating question. Try again!'); window.location.href='../add_qp.php?id=$exam_id';</script>";
    }
}

// For fetching questions via AJAX
if (isset($_POST['exam_id']) && isset($_POST['difficulty'])) {
    $exam_id = $_POST['exam_id'];
    $difficulty = $_POST['difficulty'];
    
    $questions = $admin->ret("SELECT * FROM questions 
        WHERE exam_id = '$exam_id' 
        AND difficulty = '$difficulty' 
        ORDER BY question_number ASC");
    
    $output = '';
    $counter = 1;
    
    if ($questions->rowCount() > 0) {
        while ($row = $questions->fetch(PDO::FETCH_ASSOC)) {
            $output .= '<tr>
                <td>' . $counter . '</td>
                <td>' . substr($row['question_text'], 0, 100) . (strlen($row['question_text']) > 100 ? '...' : '') . '</td>
                <td>' . $row['question_type'] . '</td>
                <td>' . $row['marks'] . '</td>
                <td>
                    <div class="d-flex">
                        <a href="#" class="btn btn-primary shadow btn-xs sharp me-1" data-bs-toggle="modal" data-bs-target="#editQuestionModal' . $row['id'] . '"><i class="fas fa-pencil-alt"></i></a>
                        <a href="controller/question.php?delete_question=' . $row['id'] . '&exam_id=' . $exam_id . '" class="btn btn-danger shadow btn-xs sharp" onclick="return confirm(\'Are you sure you want to delete this question?\')"><i class="fa fa-trash"></i></a>
                    </div>
                </td>
            </tr>';
            $counter++;
        }
    } else {
        $output = '<tr><td colspan="5" class="text-center">No questions found for this difficulty level</td></tr>';
    }
    
    echo $output;
    exit;
}

?>