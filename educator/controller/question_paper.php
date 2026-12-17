<?php
include '../../config.php';
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header("location:../login.php");
    exit;
}

// Add/Edit Question
if(isset($_POST['add_question'])) {
    $exam_id = intval($_POST['exam_id']);
    $question_id = !empty($_POST['question_id']) ? intval($_POST['question_id']) : null;
    $difficulty = trim($_POST['difficulty']);
    $question_number = intval($_POST['question_number']);
    $question_text = trim($_POST['question_text']);
    $marks = intval($_POST['marks']);
    $options = json_encode($_POST['options']);
    $correct_answer = intval($_POST['correct_answer']);

    // Check if this is an edit or new question
    if($question_id) {
        $query = $admin->cud("UPDATE question SET 
            question_number = '$question_number',
            question_text = '$question_text',
            marks = '$marks',
            options = '$options',
            correct_answer = '$correct_answer',
            difficulty = '$difficulty'
            WHERE id = '$question_id'", "Updated");
    } else {
        $query = $admin->cud("INSERT INTO question
            (exam_id, question_number, question_text, marks, options, correct_answer, difficulty) 
            VALUES ('$exam_id', '$question_number', '$question_text', '$marks', '$options', '$correct_answer', '$difficulty')", 
            "Inserted");
    }

    if($query) {
        echo "<script>alert('Question saved successfully!'); window.location.href='../add_questions.php?id=".$exam_id."';</script>";
    } else {
        echo "<script>alert('Error saving question!'); window.location.href='../add_questions.php?id=".$exam_id."';</script>";
    }
}

// Get Question Details
if(isset($_POST['get_question'])) {
    $id = intval($_POST['get_question']);
    $query = $admin->ret("SELECT * FROM question WHERE id = '$id'");
    $question = $query->fetch(PDO::FETCH_ASSOC);
    echo json_encode($question);
    exit;
}

// Delete Question
if(isset($_POST['delete_question'])) {
    $id = intval($_POST['delete_question']);
    $query = $admin->cud("DELETE FROM question WHERE id = '$id'", "Deleted");
    if($query) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}
?>