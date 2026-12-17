<?php
include '../config.php';
$admin=new Admin();

if(!isset($_SESSION['id'])){
    header("location:login.php");
}

if(!isset($_GET['id'])) {
    header("location:manage_tests.php");
}

$exam_id = $_GET['id'];
$educator_id = $_SESSION['id'];

// Get exam details
$exam_query = "SELECT e.*, tn.test_name, tn.subject 
               FROM exams e 
               LEFT JOIN test_names tn ON e.test_name_id = tn.id 
               WHERE e.id = '$exam_id' AND e.educator_id = '$educator_id'";
$exam_result = $admin->ret($exam_query);

if($exam_result->rowCount() == 0) {
    header("location:manage_tests.php");
}

$exam = $exam_result->fetch(PDO::FETCH_ASSOC);

// Get question counts for each difficulty
$easy_count_query = "SELECT COUNT(*) as count FROM questions WHERE exam_id = '$exam_id' AND difficulty = 'Easy'";
$intermediate_count_query = "SELECT COUNT(*) as count FROM questions WHERE exam_id = '$exam_id' AND difficulty = 'Intermediate'";
$hard_count_query = "SELECT COUNT(*) as count FROM questions WHERE exam_id = '$exam_id' AND difficulty = 'Hard'";

$easy_count = $admin->ret($easy_count_query)->fetch(PDO::FETCH_ASSOC)['count'];
$intermediate_count = $admin->ret($intermediate_count_query)->fetch(PDO::FETCH_ASSOC)['count'];
$hard_count = $admin->ret($hard_count_query)->fetch(PDO::FETCH_ASSOC)['count'];

// Calculate completion percentage
$total_needed = 3; // One set for each difficulty
$completed = 0;
if($easy_count > 0) $completed++;
if($intermediate_count > 0) $completed++;
if($hard_count > 0) $completed++;
$completion_percentage = ($completed / $total_needed) * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Questions - <?php echo $exam['exam_name']; ?></title>
    <link href="public/assets/vendor/owl-carousel/owl.carousel.css" rel="stylesheet" type="text/css"/>    
    <link href="public/assets/vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css"/>    
    <link href="public/assets/vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet" type="text/css"/>        
    <link href="public/assets/css/style.css" rel="stylesheet" type="text/css"/>
    <style>
        .difficulty-card {
            transition: all 0.3s;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
            height: 100%;
        }
        .difficulty-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .difficulty-card .card-header {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0,0,0,0.125);
        }
        .difficulty-card .card-body {
            padding: 20px;
        }
        .difficulty-card .card-footer {
            border-top: 1px solid rgba(0,0,0,0.125);
            padding: 15px 20px;
            background-color: rgba(0,0,0,0.03);
        }
        .easy-header {
            background-color: rgba(40, 199, 111, 0.1);
            border-left: 4px solid #28c76f;
        }
        .intermediate-header {
            background-color: rgba(255, 159, 67, 0.1);
            border-left: 4px solid #ff9f43;
        }
        .hard-header {
            background-color: rgba(234, 84, 85, 0.1);
            border-left: 4px solid #ea5455;
        }
        .question-count {
            font-size: 2.5rem;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
        }
        .question-count-label {
            font-size: 0.9rem;
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }
        .difficulty-icon {
            font-size: 2rem;
            margin-right: 15px;
            color: #666;
        }
        .exam-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .exam-summary-heading {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        .exam-info-item {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        .exam-info-label {
            font-weight: 600;
            min-width: 150px;
        }
        .question-list {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 15px;
        }
        .question-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .question-item:last-child {
            border-bottom: none;
        }
        .empty-questions {
            text-align: center;
            padding: 30px 0;
            color: #666;
        }
        .empty-questions i {
            display: block;
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ccc;
        }
    </style>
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
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Add Questions</a></li>
                    </ol>
                </div>
                
                <!-- Exam Summary -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="exam-summary">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="exam-summary-heading"><?php echo $exam['exam_name']; ?> (Code: <?php echo $exam['exam_code']; ?>)</h4>
                                <span class="badge badge-<?php echo $exam['status'] == 1 ? 'success' : 'danger'; ?>">
                                    <?php echo $exam['status'] == 1 ? 'Active' : 'Inactive'; ?>
                                </span>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="exam-info-item">
                                        <span class="exam-info-label">Test Type:</span>
                                        <span><?php echo $exam['test_name'] . ' (' . $exam['subject'] . ')'; ?></span>
                                    </div>
                                    <div class="exam-info-item">
                                        <span class="exam-info-label">Duration:</span>
                                        <span><?php echo $exam['duration']; ?> minutes</span>
                                    </div>
                                    <div class="exam-info-item">
                                        <span class="exam-info-label">Marks:</span>
                                        <span>Total: <?php echo $exam['total_marks']; ?> | Pass: <?php echo $exam['pass_marks']; ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="exam-info-item">
                                        <span class="exam-info-label">Exam Type:</span>
                                        <span><?php echo $exam['exam_type']; ?></span>
                                    </div>
                                    <div class="exam-info-item">
                                        <span class="exam-info-label">Question Sets:</span>
                                        <div class="progress w-50 ms-3">
                                            <div class="progress-bar bg-success" style="width: <?php echo $completion_percentage; ?>%;" role="progressbar">
                                                <?php echo $completed; ?>/3
                                            </div>
                                        </div>
                                    </div>
                                    <div class="exam-info-item">
                                        <span class="exam-info-label">Created On:</span>
                                        <span><?php echo date('M d, Y', strtotime($exam['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Difficulty Cards -->
                <div class="row">
                    <!-- Easy Difficulty -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card difficulty-card">
                            <div class="card-header easy-header d-flex align-items-center">
                                <i class="fa fa-smile difficulty-icon"></i>
                                <h4 class="card-title mb-0">Easy Level</h4>
                            </div>
                            <div class="card-body">
                                <div class="question-count"><?php echo $easy_count; ?></div>
                                <div class="question-count-label">Questions Added</div>
                                
                                <p>Suitable for beginners who are just starting to learn the subject. Basic concepts and straightforward questions.</p>
                                
                                <?php if($easy_count > 0): ?>
                                <div class="question-list">
                                    <?php
                                    $easy_questions_query = "SELECT * FROM questions WHERE exam_id = '$exam_id' AND difficulty = 'Easy' ORDER BY id DESC LIMIT 5";
                                    $easy_questions = $admin->ret($easy_questions_query);
                                    while($question = $easy_questions->fetch(PDO::FETCH_ASSOC)): ?>
                                        <div class="question-item">
                                            <div class="d-flex justify-content-between">
                                                <div class="fw-bold"><?php echo substr($question['question_text'], 0, 50); ?>...</div>
                                                <div>(<?php echo $question['marks']; ?> marks)</div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                    <?php if($easy_count > 5): ?>
                                        <div class="text-center mt-2">
                                            <small class="text-muted">Showing 5 of <?php echo $easy_count; ?> questions</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php else: ?>
                                <div class="empty-questions">
                                    <i class="fa fa-file-alt"></i>
                                    <p>No easy questions added yet</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <?php if($easy_count > 0): ?>
                                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#viewQuestionsModal" onclick="loadQuestions('Easy')">
                                        <i class="fa fa-eye"></i> View All
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addQuestionModal" onclick="setDifficulty('Easy')">
                                        <i class="fa fa-plus"></i> Add Questions
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Intermediate Difficulty -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card difficulty-card">
                            <div class="card-header intermediate-header d-flex align-items-center">
                                <i class="fa fa-meh difficulty-icon"></i>
                                <h4 class="card-title mb-0">Intermediate Level</h4>
                            </div>
                            <div class="card-body">
                                <div class="question-count"><?php echo $intermediate_count; ?></div>
                                <div class="question-count-label">Questions Added</div>
                                
                                <p>For students with a basic understanding of the subject. Requires application of concepts and moderate problem-solving skills.</p>
                                
                                <?php if($intermediate_count > 0): ?>
                                <div class="question-list">
                                    <?php
                                    $intermediate_questions_query = "SELECT * FROM questions WHERE exam_id = '$exam_id' AND difficulty = 'Intermediate' ORDER BY id DESC LIMIT 5";
                                    $intermediate_questions = $admin->ret($intermediate_questions_query);
                                    while($question = $intermediate_questions->fetch(PDO::FETCH_ASSOC)): ?>
                                        <div class="question-item">
                                            <div class="d-flex justify-content-between">
                                                <div class="fw-bold"><?php echo substr($question['question_text'], 0, 50); ?>...</div>
                                                <div>(<?php echo $question['marks']; ?> marks)</div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                    <?php if($intermediate_count > 5): ?>
                                        <div class="text-center mt-2">
                                            <small class="text-muted">Showing 5 of <?php echo $intermediate_count; ?> questions</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php else: ?>
                                <div class="empty-questions">
                                    <i class="fa fa-file-alt"></i>
                                    <p>No intermediate questions added yet</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <?php if($intermediate_count > 0): ?>
                                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#viewQuestionsModal" onclick="loadQuestions('Intermediate')">
                                        <i class="fa fa-eye"></i> View All
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addQuestionModal" onclick="setDifficulty('Intermediate')">
                                        <i class="fa fa-plus"></i> Add Questions
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hard Difficulty -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card difficulty-card">
                            <div class="card-header hard-header d-flex align-items-center">
                                <i class="fa fa-dizzy difficulty-icon"></i>
                                <h4 class="card-title mb-0">Hard Level</h4>
                            </div>
                            <div class="card-body">
                                <div class="question-count"><?php echo $hard_count; ?></div>
                                <div class="question-count-label">Questions Added</div>
                                
                                <p>For advanced students. Requires deep understanding, critical thinking, and complex problem-solving abilities.</p>
                                
                                <?php if($hard_count > 0): ?>
                                <div class="question-list">
                                    <?php
                                    $hard_questions_query = "SELECT * FROM questions WHERE exam_id = '$exam_id' AND difficulty = 'Hard' ORDER BY id DESC LIMIT 5";
                                    $hard_questions = $admin->ret($hard_questions_query);
                                    while($question = $hard_questions->fetch(PDO::FETCH_ASSOC)): ?>
                                        <div class="question-item">
                                            <div class="d-flex justify-content-between">
                                                <div class="fw-bold"><?php echo substr($question['question_text'], 0, 50); ?>...</div>
                                                <div>(<?php echo $question['marks']; ?> marks)</div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                    <?php if($hard_count > 5): ?>
                                        <div class="text-center mt-2">
                                            <small class="text-muted">Showing 5 of <?php echo $hard_count; ?> questions</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php else: ?>
                                <div class="empty-questions">
                                    <i class="fa fa-file-alt"></i>
                                    <p>No hard questions added yet</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <?php if($hard_count > 0): ?>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#viewQuestionsModal" onclick="loadQuestions('Hard')">
                                        <i class="fa fa-eye"></i> View All
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addQuestionModal" onclick="setDifficulty('Hard')">
                                        <i class="fa fa-plus"></i> Add Questions
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- Add Question Modal -->
    <div class="modal fade" id="addQuestionModal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Question - <span id="difficultyLabel">Level</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="controller/question.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                        <input type="hidden" name="difficulty" id="difficultyInput">
                        
                        <div class="mb-3">
                            <label class="form-label">Question Type</label>
                            <select class="form-control" name="question_type" id="questionType" required>
                                <option value="">Select Question Type</option>
                                <option value="Multiple Choice">Multiple Choice</option>
                                <option value="True/False">True/False</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Question Text</label>
                            <textarea class="form-control" name="question_text" rows="3" required></textarea>
                        </div>
                        
                        <div id="optionsContainer" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">Options (One per line)</label>
                                <textarea class="form-control" name="options" rows="4"></textarea>
                            </div>
                        </div>
                        
                        <div id="trueFalseContainer" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">Correct Answer</label>
                                <select class="form-control" name="true_false_answer">
                                    <option value="True">True</option>
                                    <option value="False">False</option>
                                </select>
                            </div>
                        </div>
                        
                        <div id="mcqContainer" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">Correct Answer</label>
                                <input type="text" class="form-control" name="correct_answer" placeholder="Enter the correct answer exactly as in options">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Marks</label>
                            <input type="number" class="form-control" name="marks" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Explanation (Optional)</label>
                            <textarea class="form-control" name="explanation" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_question" class="btn btn-primary">Add Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- View Questions Modal -->
    <div class="modal fade" id="viewQuestionsModal">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span id="viewDifficultyLabel">Level</span> Questions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="questionsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Question</th>
                                    <th>Type</th>
                                    <th>Marks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="questionsTableBody">
                                <!-- Questions will be loaded here dynamically -->
                                <tr>
                                    <td colspan="5" class="text-center">Loading questions...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bulk Upload Modal -->
    <div class="modal fade" id="bulkUploadModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Upload Questions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="controller/question.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Excel File</label>
                            <input type="file" class="form-control" name="question_file" accept=".xlsx, .xls" required>
                            <small class="text-muted">Upload Excel file with questions</small>
                        </div>
                        
                        <div class="alert alert-warning">
                            <p class="mb-0"><i class="fa fa-exclamation-triangle"></i> Make sure you've followed the template format. Incorrect formats may cause upload errors.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="bulk_upload" class="btn btn-primary">Upload Questions</button>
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
    $(document).ready(function() {
        // Initialize nice select
        $('select').niceSelect();
        
        // Question type change handler
        $('#questionType').on('change', function() {
            var questionType = $(this).val();
            
            // Hide all containers first
            $('#optionsContainer, #trueFalseContainer, #mcqContainer').hide();
            
            // Show relevant containers based on question type
            if (questionType === 'Multiple Choice') {
                $('#optionsContainer, #mcqContainer').show();
            } else if (questionType === 'True/False') {
                $('#trueFalseContainer').show();
            }
        });
    });
    
    // Set difficulty level for modal
    function setDifficulty(difficulty) {
        $('#difficultyLabel').text(difficulty + ' Level');
        $('#difficultyInput').val(difficulty);
        
        // Set a class on the modal header based on difficulty
        const modalHeader = document.querySelector('#addQuestionModal .modal-header');
        modalHeader.className = 'modal-header';
        
        if (difficulty === 'Easy') {
            modalHeader.classList.add('easy-header');
        } else if (difficulty === 'Intermediate') {
            modalHeader.classList.add('intermediate-header');
        } else if (difficulty === 'Hard') {
            modalHeader.classList.add('hard-header');
        }
    }
    
    // Load questions for view modal
  // Load questions for view modal
function loadQuestions(difficulty) {
    $('#viewDifficultyLabel').text(difficulty + ' Level');
    
    // Set header color based on difficulty
    const modalHeader = document.querySelector('#viewQuestionsModal .modal-header');
    modalHeader.className = 'modal-header';
    
    if (difficulty === 'Easy') {
        modalHeader.classList.add('easy-header');
    } else if (difficulty === 'Intermediate') {
        modalHeader.classList.add('intermediate-header');
    } else if (difficulty === 'Hard') {
        modalHeader.classList.add('hard-header');
    }
    
    // Ajax call to fetch questions
    $.ajax({
        url: 'controller/fetch_questions.php',
        type: 'POST',
        data: {
            exam_id: '<?php echo $exam_id; ?>',
            difficulty: difficulty
        },
        success: function(response) {
            $('#questionsTableBody').html(response);
        },
        error: function() {
            $('#questionsTableBody').html('<tr><td colspan="5" class="text-center">Error loading questions. Please try again.</td></tr>');
        }
    });
}

    </script>
</body>
</html>