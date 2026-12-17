<?php
include '../config.php';
$admin=new Admin();

if(!isset($_SESSION['id'])){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Tests</title>
    <link href="public/assets/vendor/owl-carousel/owl.carousel.css" rel="stylesheet" type="text/css"/>    
    <link href="public/assets/vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css"/>    
    <link href="public/assets/vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet" type="text/css"/>        
    <link href="public/assets/css/style.css" rel="stylesheet" type="text/css"/>
    <style>
        .exam-card {
            transition: all 0.3s;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        .exam-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .exam-card .card-header {
            border-bottom: 1px solid rgba(0,0,0,0.125);
            padding: 15px 20px;
        }
        .exam-card .card-body {
            padding: 20px;
        }
        .exam-card .card-footer {
            border-top: 1px solid rgba(0,0,0,0.125);
            padding: 15px 20px;
            background-color: rgba(0,0,0,0.03);
        }
        .exam-type-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .exam-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
            margin-right: 15px;
        }
        .exam-info-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .exam-info-icon {
            width: 18px;
            margin-right: 10px;
            text-align: center;
            color: #666;
        }
        .card-filters {
            margin-bottom: 30px;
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
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4 class="card-title">Manage Tests</h4>
                            </div>
                            <div class="card-body">
                                <div class="row mb-4 card-filters">
                                    <!-- <div class="col-md-3 mb-2"> -->
                                        <!-- <select class="form-control" id="filterExamType">
                                            <option value="">All Exam Types</option>
                                            <option value="Mock">Mock</option>
                                            <option value="Practise">practise</option>
                                        </select> -->
                                    <!-- </div> -->
                                    <!-- <div class="col-md-3 mb-2">
                                        <select class="form-control" id="filterStatus">
                                            <option value="">All Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div> -->
                                    <!-- <div class="col-md-6 mb-2">
                                        <input type="text" class="form-control" id="searchExam" placeholder="Search by exam name or code...">
                                    </div> -->
                                </div>

                                <div class="row" id="examCards">
                                    <?php
                                    $educator_id = $_SESSION['id'];
                                    $query = "SELECT e.*, tn.test_name, tn.subject,
                                            (SELECT COUNT(*) FROM questions WHERE exam_id = e.id) as question_count 
                                             FROM exams e 
                                             LEFT JOIN test_names tn ON e.test_name_id = tn.id 
                                             WHERE e.educator_id = '$educator_id' 
                                             ORDER BY e.created_at DESC";
                                    $result = $admin->ret($query);
                                    if ($result->rowCount() > 0) {
                                        while ($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="card exam-card">
                                                    <span class="badge exam-type-badge badge-<?php echo $row['exam_type'] == 'Mock' ? 'warning' : 'info'; ?>">
                                                        <?php echo $row['exam_type']; ?>
                                                    </span>
                                                    <div class="card-header d-flex align-items-center">
                                                        <?php if($row['image']): ?>
                                                            <img src="../admin/controller/uploads/exams/<?php echo $row['image']; ?>" class="exam-img" alt="">
                                                        <?php else: ?>
                                                            <div class="exam-img d-flex align-items-center justify-content-center bg-light">
                                                                <i class="fa fa-book fa-2x text-muted"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <h5 class="mb-0"><?php echo $row['exam_name']; ?></h5>
                                                            <span class="text-muted">Code: <?php echo $row['exam_code']; ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="exam-info-item">
                                                            <span class="exam-info-icon"><i class="fa fa-clipboard-list"></i></span>
                                                            <span class="badge badge-primary">
                                                                <?php echo $row['test_name'] . ' (' . $row['subject'] . ')'; ?>
                                                            </span>
                                                        </div>
                                                        <div class="exam-info-item">
                                                            <span class="exam-info-icon"><i class="fa fa-clock"></i></span>
                                                            <span><?php echo $row['duration']; ?> minutes</span>
                                                        </div>
                                                        <div class="exam-info-item">
                                                            <span class="exam-info-icon"><i class="fa fa-star"></i></span>
                                                            <span>
                                                                Total: <?php echo $row['total_marks']; ?> marks | 
                                                                Pass: <?php echo $row['pass_marks']; ?> marks
                                                            </span>
                                                        </div>
                                                        <div class="exam-info-item">
                                                            <span class="exam-info-icon"><i class="fa fa-circle"></i></span>
                                                            <span class="badge badge-<?php echo $row['status'] == 1 ? 'success' : 'danger'; ?>">
                                                                <?php echo $row['status'] == 1 ? 'Active' : 'Inactive'; ?>
                                                            </span>
                                                        </div>
                                                        <div class="exam-info-item">
                                                            <span class="exam-info-icon"><i class="fa fa-question"></i></span>
                                                            <span>
                                                                <?php echo $row['question_count'];?> questions
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer d-flex justify-content-between">
                                                        <a href="add_qp.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">
                                                            <i class="fa fa-plus"></i> Questions
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php }
                                    } else { ?>
                                        <div class="col-12">
                                            <div class="alert alert-info text-center">
                                                No exams found. Click on "Create New Test" to add your first exam.
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- Add Exam Modal -->

    <script src="public/assets/vendor/global/global.min.js"></script>
    <script src="public/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script>
    <script src="public/assets/js/custom.min.js"></script>
    <script src="public/assets/js/dlabnav-init.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function() {
        // Initialize nice select
        $('select').niceSelect();
        
        // Filter functionality
        $("#filterExamType, #filterStatus").on("change", function() {
            filterExams();
        });
        
        // Search functionality
        $("#searchExam").on("keyup", function() {
            filterExams();
        });
        
        function filterExams() {
            var examType = $("#filterExamType").val().toLowerCase();
            var status = $("#filterStatus").val();
            var searchText = $("#searchExam").val().toLowerCase();
            
            $(".exam-card").each(function() {
                var examCard = $(this);
                var cardExamType = examCard.find(".exam-type-badge").text().trim().toLowerCase();
                var cardStatus = examCard.find(".badge-success").length > 0 ? "1" : "0";
                var examName = examCard.find(".card-header h5").text().toLowerCase();
                var examCode = examCard.find(".card-header .text-muted").text().toLowerCase();
                
                var showByType = examType === "" || cardExamType.includes(examType);
                var showByStatus = status === "" || cardStatus === status;
                var showBySearch = searchText === "" || 
                                  examName.includes(searchText) || 
                                  examCode.includes(searchText);
                
                if (showByType && showByStatus && showBySearch) {
                    examCard.parent().show();
                } else {
                    examCard.parent().hide();
                }
            });
        }
    });

    function editExam(id) {
        $.ajax({
            url: 'controller/exam.php',
            type: 'POST',
            data: {get_exam: id},
            dataType: 'json',
            success: function(response) {
                $('#edit_exam_id').val(response.id);
                $('#edit_exam_name').val(response.exam_name);
                $('#edit_exam_code').val(response.exam_code);
                $('#edit_test_name_id').val(response.test_name_id);
                $('#edit_duration').val(response.duration);
                $('#edit_total_marks').val(response.total_marks);
                $('#edit_pass_marks').val(response.pass_marks);
                $('#edit_exam_type').val(response.exam_type);
                $('#edit_description').val(response.description);
                $('#edit_instructions').val(response.instructions);
                
                if(response.image) {
                    $('#current_image').html('<img src="uploads/exams/' + response.image + '" width="100">');
                } else {
                    $('#current_image').html('No image uploaded');
                }
                
                $('#editExamModal').modal('show');
            }
        });
    }
    </script>
</body>
</html>