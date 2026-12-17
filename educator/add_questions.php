<?php
include '../config.php';
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header("location:login.php");
}

// Get exam details
$exam_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$exam_query = "SELECT e.*, tn.test_name, tn.subject 
               FROM exams e 
               LEFT JOIN test_names tn ON e.test_name_id = tn.id 
               WHERE e.id = '$exam_id' AND e.educator_id = '".$_SESSION['id']."'";
$exam_result = $admin->ret($exam_query);
$exam = $exam_result->fetch(PDO::FETCH_ASSOC);

if(!$exam) {
    header("location:manage_tests.php");
}

// Calculate marks distribution for each difficulty
$easy_marks = $exam['total_marks'];
$intermediate_marks = $exam['total_marks'];
$hard_marks = $exam['total_marks'];

// Get current marks sum for each difficulty
function getCurrentMarksSum($admin, $exam_id, $difficulty) {
    $query = "SELECT SUM(marks) as total FROM question WHERE exam_id = '$exam_id' AND difficulty = '$difficulty'";
    $result = $admin->ret($query);
    $row = $result->fetch(PDO::FETCH_ASSOC);
    return $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Question Papers - <?php echo $exam['exam_name']; ?></title>
    <link href="public/assets/vendor/owl-carousel/owl.carousel.css" rel="stylesheet" type="text/css"/>    
    <link href="public/assets/vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet" type="text/css"/>        
    <link href="public/assets/css/style.css" rel="stylesheet" type="text/css"/>
</head>
<body>
    <div id="preloader">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div>
    
    <div id="main-wrapper">
        <?php include 'includes/header.php'?>
        <?php include 'includes/sidebar.php';?>
        
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="manage_tests.php">Tests</a></li>
                        <li class="breadcrumb-item active"><?php echo $exam['exam_name']; ?></li>
                    </ol>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Exam Details</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Exam Name:</strong> <?php echo $exam['exam_name']; ?></p>
                                        <p><strong>Test Type:</strong> <?php echo $exam['test_name'] . ' (' . $exam['subject'] . ')'; ?></p>
                                        <p><strong>Duration:</strong> <?php echo $exam['duration']; ?> minutes</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Total Marks:</strong> <?php echo $exam['total_marks']; ?></p>
                                        <p><strong>Pass Marks:</strong> <?php echo $exam['pass_marks']; ?></p>
                                        <p><strong>Exam Type:</strong> <?php echo $exam['exam_type']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question Paper Tabs -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Question Papers</h4>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#easy">
                                            Easy Question Paper 
                                            <span class="badge badge-primary">
                                                <?php echo getCurrentMarksSum($admin, $exam_id, 'easy'); ?>/<?php echo $easy_marks; ?>
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#intermediate">
                                            Intermediate Question Paper
                                            <span class="badge badge-primary">
                                                <?php echo getCurrentMarksSum($admin, $exam_id, 'intermediate'); ?>/<?php echo $intermediate_marks; ?>
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#hard">
                                            Hard Question Paper
                                            <span class="badge badge-primary">
                                                <?php echo getCurrentMarksSum($admin, $exam_id, 'hard'); ?>/<?php echo $hard_marks; ?>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <!-- Easy Questions Tab -->
                                    <div class="tab-pane fade show active" id="easy">
                                        <div class="pt-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h4>Easy Question Paper</h4>
                                                <button class="btn btn-primary" onclick="addQuestion('easy')">Add Question</button>
                                            </div>
                                            <?php
                                            $easy_query = "SELECT * FROM question WHERE exam_id = '$exam_id' AND difficulty = 'easy' ORDER BY question_number";
                                            $easy_result = $admin->ret($easy_query);
                                            if($easy_result->rowCount() > 0) {
                                                while($question = $easy_result->fetch(PDO::FETCH_ASSOC)) {
                                                    echo '<div class="question-item card mb-3">';
                                                    echo '<div class="card-body">';
                                                    echo '<div class="d-flex justify-content-between align-items-center">';
                                                    echo '<h5>Q'.$question['question_number'].' ('.$question['marks'].' marks)</h5>';
                                                    echo '<div class="actions">';
                                                    echo '<button class="btn btn-warning btn-sm me-2" onclick="editQuestion('.$question['id'].')"><i class="fa fa-edit"></i> Edit</button>';
                                                    echo '<button class="btn btn-danger btn-sm" onclick="deleteQuestion('.$question['id'].')"><i class="fa fa-trash"></i> Delete</button>';
                                                    echo '</div></div>';
                                                    echo '<p class="mt-3">'.$question['question_text'].'</p>';
                                                    $options = json_decode($question['options'], true);
                                                    echo '<div class="options mt-2">';
                                                    foreach($options as $index => $option) {
                                                        $isCorrect = ($index + 1) == $question['correct_answer'];
                                                        echo '<div class="option '.($isCorrect ? 'text-success' : '').'">';
                                                        echo ($index + 1).') '.$option;
                                                        if($isCorrect) echo ' ✓';
                                                        echo '</div>';
                                                    }
                                                    echo '</div>';
                                                    echo '</div></div>';
                                                }
                                            } else {
                                                echo '<div class="alert alert-info">No questions added yet.</div>';
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Intermediate Questions Tab -->
                                    <div class="tab-pane fade" id="intermediate">
                                        <div class="pt-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h4>Intermediate Question Paper</h4>
                                                <button class="btn btn-primary" onclick="addQuestion('intermediate')">Add Question</button>
                                            </div>
                                            <?php
                                            $int_query = "SELECT * FROM question WHERE exam_id = '$exam_id' AND difficulty = 'intermediate' ORDER BY question_number";
                                            $int_result = $admin->ret($int_query);
                                            if($int_result->rowCount() > 0) {
                                                while($question = $int_result->fetch(PDO::FETCH_ASSOC)) {
                                                    echo '<div class="question-item card mb-3">';
                                                    echo '<div class="card-body">';
                                                    echo '<div class="d-flex justify-content-between align-items-center">';
                                                    echo '<h5>Q'.$question['question_number'].' ('.$question['marks'].' marks)</h5>';
                                                    echo '<div class="actions">';
                                                    echo '<button class="btn btn-warning btn-sm me-2" onclick="editQuestion('.$question['id'].')"><i class="fa fa-edit"></i> Edit</button>';
                                                    echo '<button class="btn btn-danger btn-sm" onclick="deleteQuestion('.$question['id'].')"><i class="fa fa-trash"></i> Delete</button>';
                                                    echo '</div></div>';
                                                    echo '<p class="mt-3">'.$question['question_text'].'</p>';
                                                    $options = json_decode($question['options'], true);
                                                    echo '<div class="options mt-2">';
                                                    foreach($options as $index => $option) {
                                                        $isCorrect = ($index + 1) == $question['correct_answer'];
                                                        echo '<div class="option '.($isCorrect ? 'text-success' : '').'">';
                                                        echo ($index + 1).') '.$option;
                                                        if($isCorrect) echo ' ✓';
                                                        echo '</div>';
                                                    }
                                                    echo '</div>';
                                                    echo '</div></div>';
                                                }
                                            } else {
                                                echo '<div class="alert alert-info">No questions added yet.</div>';
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Hard Questions Tab -->
                                    <div class="tab-pane fade" id="hard">
                                        <div class="pt-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h4>Hard Question Paper</h4>
                                                <button class="btn btn-primary" onclick="addQuestion('hard')">Add Question</button>
                                            </div>
                                            <?php
                                            $hard_query = "SELECT * FROM question WHERE exam_id = '$exam_id' AND difficulty = 'hard' ORDER BY question_number";
                                            $hard_result = $admin->ret($hard_query);
                                            if($hard_result->rowCount() > 0) {
                                                while($question = $hard_result->fetch(PDO::FETCH_ASSOC)) {
                                                    echo '<div class="question-item card mb-3">';
                                                    echo '<div class="card-body">';
                                                    echo '<div class="d-flex justify-content-between align-items-center">';
                                                    echo '<h5>Q'.$question['question_number'].' ('.$question['marks'].' marks)</h5>';
                                                    echo '<div class="actions">';
                                                    echo '<button class="btn btn-warning btn-sm me-2" onclick="editQuestion('.$question['id'].')"><i class="fa fa-edit"></i> Edit</button>';
                                                    echo '<button class="btn btn-danger btn-sm" onclick="deleteQuestion('.$question['id'].')"><i class="fa fa-trash"></i> Delete</button>';
                                                    echo '</div></div>';
                                                    echo '<p class="mt-3">'.$question['question_text'].'</p>';
                                                    $options = json_decode($question['options'], true);
                                                    echo '<div class="options mt-2">';
                                                    foreach($options as $index => $option) {
                                                        $isCorrect = ($index + 1) == $question['correct_answer'];
                                                        echo '<div class="option '.($isCorrect ? 'text-success' : '').'">';
                                                        echo ($index + 1).') '.$option;
                                                        if($isCorrect) echo ' ✓';
                                                        echo '</div>';
                                                    }
                                                    echo '</div>';
                                                    echo '</div></div>';
                                                }
                                            } else {
                                                echo '<div class="alert alert-info">No questions added yet.</div>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Question Modal -->
    <div class="modal fade" id="questionModal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="questionForm" action="controller/question_paper.php" method="post">
                    <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                    <input type="hidden" name="question_id" id="question_id">
                    <input type="hidden" name="difficulty" id="difficulty">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Question Number</label>
                            <input type="number" class="form-control" name="question_number" id="question_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Question Text</label>
                            <textarea class="form-control" name="question_text" id="question_text" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Marks</label>
                            <input type="number" class="form-control" name="marks" id="marks" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Options</label>
                            <div id="options-container">
                                <div class="option-row mb-2">
                                    <input type="text" class="form-control mb-2" name="options[]" placeholder="Option 1" required>
                                    <input type="text" class="form-control mb-2" name="options[]" placeholder="Option 2" required>
                                    <input type="text" class="form-control mb-2" name="options[]" placeholder="Option 3" required>
                                    <input type="text" class="form-control" name="options[]" placeholder="Option 4" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correct Answer</label>
                            <select class="form-control" name="correct_answer" id="correct_answer" required>
                                <option value="1">Option 1</option>
                                <option value="2">Option 2</option>
                                <option value="3">Option 3</option>
                                <option value="4">Option 4</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_question" class="btn btn-primary">Save Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="public/assets/vendor/global/global.min.js"></script>
    <script src="public/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script>
    <script src="public/assets/js/custom.min.js"></script>
    <script src="public/assets/js/dlabnav-init.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    function addQuestion(difficulty) {
        $('#questionForm')[0].reset();
        $('#question_id').val('');
        $('#difficulty').val(difficulty);
        $('.modal-title').text('Add ' + difficulty.charAt(0).toUpperCase() + difficulty.slice(1) + ' Question');
        $('#questionModal').modal('show');
    }

    function editQuestion(id) {
        $.ajax({
            url: 'controller/question_paper.php',
            type: 'POST',
            data: {get_question: id},
            dataType: 'json',
            success: function(response) {
                $('#question_id').val(response.id);
                $('#difficulty').val(response.difficulty);
                $('#question_number').val(response.question_number);
                $('#question_text').val(response.question_text);
                $('#marks').val(response.marks);
                $('#correct_answer').val(response.correct_answer);
                
                // Set options
                const options = JSON.parse(response.options);
                const optionInputs = document.getElementsByName('options[]');
                options.forEach((option, index) => {
                    optionInputs[index].value = option;
                });
                
                $('.modal-title').text('Edit Question');
                $('#questionModal').modal('show');
            }
        });
    }

    function deleteQuestion(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'controller/question_paper.php',
                    type: 'POST',
                    data: {delete_question: id},
                    success: function(response) {
                        if(response === 'success') {
                            Swal.fire('Deleted!', 'Question has been deleted.', 'success')
                            .then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    }
                });
            }
        });
    }
    </script>
</body>
</html>