<?php
include '../config.php';
$admin = new Admin();

if(!isset($_SESSION['id']) || !isset($_POST['result_id'])) {
    exit('Invalid request');
}

$result_id = intval($_POST['result_id']);

// Fetch answer details
$query = "SELECT ad.*, q.question_text, q.correct_answer, q.marks 
          FROM answer_details ad
          JOIN questions q ON ad.question_id = q.id
          WHERE ad.result_id = $result_id";
$stmt = $admin->ret($query);
$answers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(!$answers) {
    echo '<div class="alert alert-info">No answer details found.</div>';
    exit;
}
?>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Question</th>
                <th>Student's Answer</th>
                <th>Correct Answer</th>
                <th>Marks</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $counter = 1;
            foreach($answers as $answer) {
                $statusClass = $answer['is_correct'] ? 'success' : 'danger';
                $status = $answer['is_correct'] ? 'Correct' : 'Incorrect';
            ?>
            <tr>
                <td><?php echo $counter++; ?></td>
                <td><?php echo htmlspecialchars($answer['question_text']); ?></td>
                <td><?php echo $answer['user_answer'] ? htmlspecialchars($answer['user_answer']) : '<span class="text-warning">Not attempted</span>'; ?></td>                <td><?php echo htmlspecialchars($answer['correct_answer']); ?></td>
                <td><?php echo $answer['marks']; ?></td>
                <td><span class="badge badge-<?php echo $statusClass; ?>"><?php echo $status; ?></span></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>