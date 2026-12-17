<?php
include '../config.php';
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header("location:login.php");
}

$educator_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Results</title>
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
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Test Results</a></li>
                    </ol>
                </div>
                
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">All Test Results</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="resultsTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>Test Name</th>
                                                <th>Difficulty</th>
                                                <th>Total Marks</th>
                                                <th>Obtained Marks</th>
                                                <th>Correct/Incorrect</th>
                                                <th>Unattempted</th>
                                                <th>Percentage</th>
                                                <th>Status</th>
                                                <th>Completion Time</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT tr.*, e.exam_name, u.u_name as student_name 
                                            FROM test_results tr 
                                            JOIN exams e ON tr.exam_id = e.id 
                                            JOIN users u ON tr.user_id = u.u_id 
                                            WHERE e.educator_id = '$educator_id' 
                                            ORDER BY tr.completion_time DESC";
                                            $results = $admin->ret($query);
                                            $counter = 1;
                                            
                                            while($row = $results->fetch(PDO::FETCH_ASSOC)) {
                                                $statusClass = $row['pass_status'] ? 'success' : 'danger';
                                                $status = $row['pass_status'] ? 'Pass' : 'Fail';
                                            ?>  
                                            <tr>
                                                <td><?php echo $counter++; ?></td>
                                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['difficulty']); ?></td>
                                                <td><?php echo $row['total_marks']; ?></td>
                                                <td><?php echo $row['obtained_marks']; ?></td>
                                                <td>    
                                                    <span class="text-success"><?php echo $row['correct_answers']; ?></span> / 
                                                    <span class="text-danger"><?php echo $row['incorrect_answers']; ?></span>
                                                </td>
                                                <td><?php echo $row['unattempted']; ?></td>
                                                <td><?php echo number_format($row['percentage'], 2); ?>%</td>
                                                <td><span class="badge badge-<?php echo $statusClass; ?>"><?php echo $status; ?></span></td>
                                                <td><?php echo $row['completion_time']; ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-info" 
                                                            onclick="viewDetails(<?php echo $row['id']; ?>)" 
                                                            data-bs-toggle="modal" data-bs-target="#detailsModal">
                                                        <i class="fas fa-eye"></i> View Details
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include 'includes/footer.php'; ?>
    </div>

    <script src="public/assets/vendor/global/global.min.js"></script>
    <script src="public/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script>
    <script src="public/assets/js/custom.min.js"></script>
    <script src="public/assets/js/dlabnav-init.js"></script>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detailed Answer Analysis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailsContent">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Add this before closing body tag -->
    <script>
    function viewDetails(resultId) {
        $.ajax({
            url: 'get_answer_details.php',
            type: 'POST',
            data: { result_id: resultId },
            success: function(response) {
                $('#detailsContent').html(response);
            }
        });
    }

    $(document).ready(function() {
        $('#resultsTable').DataTable({
            "order": [[10, "desc"]], // Sort by completion time by default
            "pageLength": 25,
            "responsive": true
        });
    });
    </script>
</body>
</html>