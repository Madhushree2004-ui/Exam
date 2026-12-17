<?php
include '../config.php';
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header("location:login.php");
}

$educator_id = $_SESSION['id']; // Get current educator ID from session

// Stats for dashboard cards
$myStudents = $admin->ret("SELECT COUNT(DISTINCT u.u_id) as total 
                          FROM users u 
                          JOIN test_results tr ON u.u_id = tr.user_id 
                          JOIN exams e ON tr.exam_id = e.id 
                          WHERE e.educator_id = $educator_id")->fetch(PDO::FETCH_ASSOC);

$myExams = $admin->ret("SELECT COUNT(*) as total FROM exams WHERE educator_id = $educator_id")->fetch(PDO::FETCH_ASSOC);

$myExamTakers = $admin->ret("SELECT COUNT(*) as total FROM test_results 
                            JOIN exams ON test_results.exam_id = exams.id 
                            WHERE exams.educator_id = $educator_id")->fetch(PDO::FETCH_ASSOC);

$avgScore = $admin->ret("SELECT AVG(percentage) as avg_score FROM test_results 
                        JOIN exams ON test_results.exam_id = exams.id 
                        WHERE exams.educator_id = $educator_id")->fetch(PDO::FETCH_ASSOC);

// Get exam pass/fail statistics for graph
$examStats = $admin->ret("
SELECT 
    e.exam_name, 
    COUNT(CASE WHEN tr.percentage >= (e.pass_marks/e.total_marks*100) THEN 1 END) AS passed,
    COUNT(CASE WHEN tr.percentage < (e.pass_marks/e.total_marks*100) THEN 1 END) AS failed
FROM exams e
LEFT JOIN test_results tr ON e.id = tr.exam_id
WHERE e.educator_id = $educator_id
GROUP BY e.id, e.exam_name
")->fetchAll(PDO::FETCH_ASSOC);

// Get student progress over time
// Modified student progress query
$studentProgress = $admin->ret("
SELECT 
    DATE_FORMAT(tr.completion_time, '%Y-%m') as month,
    AVG(tr.percentage) as avg_score
FROM test_results tr
JOIN exams e ON tr.exam_id = e.id
WHERE e.educator_id = $educator_id
  AND YEAR(tr.completion_time) = YEAR(CURDATE())
GROUP BY DATE_FORMAT(tr.completion_time, '%Y-%m')
ORDER BY tr.completion_time ASC
LIMIT 12
")->fetchAll(PDO::FETCH_ASSOC);

// Modified exam stats query
$examStats = $admin->ret("
SELECT 
    e.exam_name, 
    COUNT(CASE WHEN tr.pass_status = 1 THEN 1 END) AS passed,
    COUNT(CASE WHEN tr.pass_status = 0 THEN 1 END) AS failed
FROM exams e
LEFT JOIN test_results tr ON e.id = tr.exam_id
WHERE e.educator_id = $educator_id
GROUP BY e.id, e.exam_name
")->fetchAll(PDO::FETCH_ASSOC);

// Modified student history query
$studentHistory = $admin->ret("
SELECT 
    u.u_name,
    COUNT(tr.id) as total_attempts,
    AVG(tr.percentage) as avg_score
FROM test_results tr
JOIN users u ON tr.user_id = u.u_id
JOIN exams e ON tr.exam_id = e.id
WHERE e.educator_id = $educator_id
GROUP BY u.u_id, u.u_name
ORDER BY total_attempts DESC
LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// Get subject-wise performance
$subjectPerformance = $admin->ret("
SELECT 
    tn.subject, 
    AVG(tr.percentage) as avg_score,
    COUNT(tr.id) as attempts
FROM test_results tr
JOIN exams e ON tr.exam_id = e.id
JOIN test_names tn ON e.test_name_id = tn.id
WHERE e.educator_id = $educator_id
GROUP BY tn.subject	
")->fetchAll(PDO::FETCH_ASSOC);

// Get student history - Most active students
$studentHistory = $admin->ret("
SELECT 
    u.u_name,
    COUNT(tr.id) as total_attempts,
    AVG(tr.percentage) as avg_score
FROM test_results tr
JOIN users u ON tr.user_id = u.u_id
JOIN exams e ON tr.exam_id = e.id
WHERE e.educator_id = $educator_id
GROUP BY u.u_id, u.u_name
ORDER BY total_attempts DESC
LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for charts
$examLabels = [];
$passData = [];
$failData = [];

foreach($examStats as $stat) {
    $examLabels[] = $stat['exam_name'];
    $passData[] = $stat['passed'];
    $failData[] = $stat['failed'];
}

$progressMonths = [];
$progressScores = [];

foreach($studentProgress as $prog) {
    $progressScores[] = round($prog['avg_score'], 2);
}

$subjectLabels = [];
$subjectScores = [];
$subjectAttempts = [];

foreach($subjectPerformance as $subj) {
    $subjectLabels[] = $subj['subject'];
    $subjectScores[] = round($subj['avg_score'], 2);
    $subjectAttempts[] = $subj['attempts'];
}

$studentNames = [];
$studentScores = [];
$studentAttempts = [];

foreach($studentHistory as $stud) {
    $studentNames[] = $stud['u_name'];
    $studentScores[] = round($stud['avg_score'], 2);
    $studentAttempts[] = $stud['total_attempts'];
}

// Get educator details
$educatorDetails = $admin->ret("SELECT * , image as eduimage FROM educators WHERE id = $educator_id")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Educator Dashboard</title>
    <link href="public/assets/css/style.css" rel="stylesheet" type="text/css"/>
</head>
<body>
    <div id="main-wrapper">
        <?php include 'includes/header.php'?>
        <?php include 'includes/sidebar.php';?>
        
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Educator Dashboard</a></li>
                    </ol>
                </div>
                
                <!-- Educator Info -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="ms-4">
                                        <h2><?= $educatorDetails['name'] ?? 'Educator' ?></h2>
                                        <p>Specialization: <?= $educatorDetails['specialization'] ?? 'N/A' ?></p>
                                        <p>Experience: <?= $educatorDetails['experience'] ?? '0' ?> years</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Row -->
                <div class="row">
                    <!-- Total Students -->
                    <div class="col-xl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span style="font-size: 40px;">👨‍🎓</span>
                                    <div class="ms-4">
                                        <h2 class="mb-0 font-w600"><?= $myStudents['total'] ?? 0; ?></h2>
                                        <h3 class="mb-0">My Students</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Exams -->
                    <div class="col-xl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span style="font-size: 40px;">📝</span>
                                    <div class="ms-4">
                                        <h2 class="mb-0 font-w600"><?= $myExams['total'] ?? 0; ?></h2>
                                        <h3 class="mb-0">My Exams</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Exam Takers -->
                    <div class="col-xl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span style="font-size: 40px;">✍️</span>
                                    <div class="ms-4">
                                        <h2 class="mb-0 font-w600"><?= $myExamTakers['total'] ?? 0; ?></h2>
                                        <h3 class="mb-0">Exam Attempts</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Average Score -->
                    <div class="col-xl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span style="font-size: 40px;">🎯</span>
                                    <div class="ms-4">
                                        <h2 class="mb-0 font-w600"><?= round($avgScore['avg_score'] ?? 0, 2); ?>%</h2>
                                        <h3 class="mb-0">Avg Score</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 1 -->
                <div class="row">
                    <!-- Exam Performance Chart -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Exam Performance</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="examPerformanceChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Student Progress Chart -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Student Progress Over Time</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="studentProgressChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Row 2 -->
                <div class="row">
                    <!-- Subject Performance Chart -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Subject-wise Performance</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="subjectPerformanceChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Student History Chart -->
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Student History</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="studentHistoryChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Exams -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">My Recent Exams</h4>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-responsive-md">
                                        <thead>
                                            <tr>
                                                <th><strong>Exam Name</strong></th>
                                                <th><strong>Subject</strong></th>
                                                <th><strong>Duration</strong></th>
                                                <th><strong>Total Marks</strong></th>
                                                <th><strong>Pass Marks</strong></th>
                                                <th><strong>Attempts</strong></th>
                                                <th><strong>Status</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $recentExams = $admin->ret("SELECT e.*, tn.subject, COUNT(tr.id) as attempts 
                                                        FROM exams e
                                                        JOIN test_names tn ON e.test_name_id = tn.id
                                                        LEFT JOIN test_results tr ON e.id = tr.exam_id
                                                        WHERE e.educator_id = $educator_id
                                                        GROUP BY e.id
                                                        ORDER BY e.created_at DESC
                                                        LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                                            
                                            foreach($recentExams as $exam) {
                                                echo '<tr>
                                                    <td>'.$exam['exam_name'].'</td>
                                                    <td>'.$exam['subject'].'</td>
                                                    <td>'.$exam['duration'].' min</td>
                                                    <td>'.$exam['total_marks'].'</td>
                                                    <td>'.$exam['pass_marks'].'</td>
                                                    <td>'.$exam['attempts'].'</td>
                                                    <td>'.($exam['status'] == 1 ? '<span class="badge light badge-success">Active</span>' : '<span class="badge light badge-danger">Inactive</span>').'</td>
                                                </tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Top Performing Students -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Top Performing Students</h4>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-responsive-md">
                                        <thead>
                                            <tr>
                                                <th><strong>Student Name</strong></th>
                                                <th><strong>Total Attempts</strong></th>
                                                <th><strong>Average Score</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach($studentHistory as $student) {
                                                echo '<tr>
                                                    <td>'.$student['u_name'].'</td>
                                                    <td>'.$student['total_attempts'].'</td>
                                                    <td>'.round($student['avg_score'], 2).'%</td>
                                           </tr>';
                                            }
                                            ?>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Chart.js for Exam Performance
        var ctx1 = document.getElementById('examPerformanceChart').getContext('2d');
        var examPerformanceChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?= json_encode($examLabels) ?>,
                datasets: [
                    {
                        label: 'Passed',
                        data: <?= json_encode($passData) ?>,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Failed',
                        data: <?= json_encode($failData) ?>,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
        
        // Chart.js for Student Progress
        var ctx2 = document.getElementById('studentProgressChart').getContext('2d');
        var studentProgressChart = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: <?= json_encode($progressMonths) ?>,
                datasets: [
                    {
                        label: 'Average Score (%)',
                        data: <?= json_encode($progressScores) ?>,
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 2,
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
        
        // Chart.js for Subject Performance
        var ctx3 = document.getElementById('subjectPerformanceChart').getContext('2d');
        var subjectPerformanceChart = new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: <?= json_encode($subjectLabels) ?>,
                datasets: [
                    {
                        label: 'Average Score (%)',
                        data: <?= json_encode($subjectScores) ?>,
                        backgroundColor: 'rgba(153, 102, 255, 0.5)',
                        borderColor: 'rgba(153, 102, 255, 1)',
                        borderWidth: 1,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Number of Attempts',
                        data: <?= json_encode($subjectAttempts) ?>,
                        backgroundColor: 'rgba(255, 159, 64, 0.5)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1,
                        yAxisID: 'y1',
                        type: 'line'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Average Score (%)'
                        },
                        max: 100
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Number of Attempts'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
        
        // Chart.js for Student History
        var ctx4 = document.getElementById('studentHistoryChart').getContext('2d');
        var studentHistoryChart = new Chart(ctx4, {
            type: 'bar',
            data: {
                labels: <?= json_encode($studentNames) ?>,
                datasets: [
                    {
                        label: 'Average Score (%)',
                        data: <?= json_encode($studentScores) ?>,
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Number of Attempts',
                        data: <?= json_encode($studentAttempts) ?>,
                        backgroundColor: 'rgba(255, 206, 86, 0.5)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1,
                        yAxisID: 'y1',
                        type: 'line'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Average Score (%)'
                        },
                        max: 100
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Number of Attempts'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>