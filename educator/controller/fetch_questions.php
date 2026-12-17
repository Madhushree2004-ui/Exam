<?php
include '../../config.php';
$admin = new Admin();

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
            $options = json_decode($row['options'], true);
            $options_text = is_array($options) ? implode(', ', $options) : '';
            
            $output .= '<tr>
                <td>' . $counter . '</td>
                <td>' . substr($row['question_text'], 0, 100) . (strlen($row['question_text']) > 100 ? '...' : '') . '</td>
                <td>' . $row['question_type'] . '</td>
                <td>' . $row['marks'] . '</td>
                <td>
                    <div class="d-flex">
                        <a href="controller/question.php?delete_question=' . $row['id'] . '&exam_id=' . $exam_id . '" class="btn btn-danger shadow btn-xs sharp" onclick="return confirm(\'Are you sure you want to delete this question?\')"><i class="fa fa-trash"></i></a>
                    </div>
                </td>
            </tr>';
            
            // Add hidden modal for editing each question
            $output .= '
            <div class="modal fade" id="editQuestionModal' . $row['id'] . '">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Question</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="controller/question.php" method="post" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="question_id" value="' . $row['id'] . '">
                                <input type="hidden" name="exam_id" value="' . $exam_id . '">
                                
                                <div class="mb-3">
                                    <label class="form-label">Question Type</label>
                                    <select class="form-control question-type" name="question_type" required>
                                        <option value="Multiple Choice" ' . ($row['question_type'] == 'Multiple Choice' ? 'selected' : '') . '>Multiple Choice</option>
                                        <option value="True/False" ' . ($row['question_type'] == 'True/False' ? 'selected' : '') . '>True/False</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Question Text</label>
                                    <textarea class="form-control" name="question_text" rows="3" required>' . $row['question_text'] . '</textarea>
                                </div>';
            
            // Different options based on question type
            if ($row['question_type'] == 'Multiple Choice') {
                $options_string = implode("\n", $options);
                $output .= '
                                <div class="options-container">
                                    <div class="mb-3">
                                        <label class="form-label">Options (One per line)</label>
                                        <textarea class="form-control" name="options" rows="4">' . $options_string . '</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Correct Answer</label>
                                        <input type="text" class="form-control" name="correct_answer" value="' . $row['correct_answer'] . '" placeholder="Enter the correct answer exactly as in options">
                                    </div>
                                </div>';
            } else if ($row['question_type'] == 'True/False') {
                $output .= '
                                <div class="tf-container">
                                    <div class="mb-3">
                                        <label class="form-label">Correct Answer</label>
                                        <select class="form-control" name="true_false_answer">
                                            <option value="True" ' . ($row['correct_answer'] == 'True' ? 'selected' : '') . '>True</option>
                                            <option value="False" ' . ($row['correct_answer'] == 'False' ? 'selected' : '') . '>False</option>
                                        </select>
                                    </div>
                                </div>';
            }
            
            $output .= '
                                <div class="mb-3">
                                    <label class="form-label">Marks</label>
                                    <input type="number" class="form-control" name="marks" value="' . $row['marks'] . '" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Difficulty</label>
                                    <input type="text" class="form-control" name="difficulty" value="' . $row['difficulty'] . '" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Explanation (Optional)</label>
                                    <textarea class="form-control" name="explanation" rows="2">' . (isset($row['explanation']) ? $row['explanation'] : '') . '</textarea>
                                </div>';
            
            // Show current attachment if any
            
            $output .= '
                                <div class="mb-3">
                                    <label class="form-label">Replace Attachment (Optional)</label>
                                    <input type="file" class="form-control" name="attachment" accept="image/*,application/pdf">
                                    <small class="text-muted">Supported formats: Images, PDF (Max 2MB)</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" name="edit_question" class="btn btn-primary">Update Question</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
            
            $counter++;
        }
    } else {
        $output = '<tr><td colspan="5" class="text-center">No questions found for this difficulty level</td></tr>';
    }
    
    echo $output;
} else {
    echo '<tr><td colspan="5" class="text-center">Invalid request</td></tr>';
}
?>