<?php
require_once '../auth/session-check.php';
if(!in_array($_SESSION['role'], ['dean', 'principal', 'chairperson', 'subject_coordinator'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/Evaluation.php';
require_once '../models/Teacher.php';

$database = new Database();
$db = $database->getConnection();

$evaluation = new Evaluation($db);
$teacher = new Teacher($db);

// Get filter parameters
$academic_year = $_GET['academic_year'] ?? '2023-2024';
$semester = $_GET['semester'] ?? '';
$teacher_id = $_GET['teacher_id'] ?? '';

// Get evaluations for reporting
$evaluations = $evaluation->getEvaluationsForReport($_SESSION['user_id'], $academic_year, $semester, $teacher_id);
$teachers = $teacher->getByDepartment($_SESSION['department']);

// Calculate statistics
$stats = $evaluation->getDepartmentStats($_SESSION['department'], $academic_year, $semester);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo $_SESSION['department']; ?></title>
    <?php include '../includes/header.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Evaluation Reports - <?php echo $_SESSION['department']; ?></h3>
                <div>
                    <button class="btn btn-success me-2" onclick="exportToPDF()">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </button>
                    <button class="btn btn-primary" onclick="exportToExcel()">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Report Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <select class="form-select" id="academic_year" name="academic_year">
                                
                                <option value="2025-2026" <?php echo $academic_year == '2025-2026' ? 'selected' : ''; ?>>2025-2026</option>
                                <option value="2024-2025" <?php echo $academic_year == '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="semester" class="form-label">Semester</label>
                            <select class="form-select" id="semester" name="semester">
                                <option value="">All Semesters</option>
                                <option value="1st" <?php echo $semester == '1st' ? 'selected' : ''; ?>>1st Semester</option>
                                <option value="2nd" <?php echo $semester == '2nd' ? 'selected' : ''; ?>>2nd Semester</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="teacher_id" class="form-label">Teacher</label>
                            <select class="form-select" id="teacher_id" name="teacher_id">
                                <option value="">All Teachers</option>
                                <?php while($teacher_row = $teachers->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $teacher_row['id']; ?>" 
                                    <?php echo $teacher_id == $teacher_row['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($teacher_row['name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>



            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Evaluation Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="reportTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Name of Teacher Observed</th>
                                    <th>Subject/Class Schedule</th>
                                    <th>Strength</th>
                                    <th>Areas of Improvement</th>
                                    <th>Recommendation</th>
                                    <th>Rating</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nov 20, 2025</td>
                                    <td>Allen Salar</td>
                                    <td>SocSci / 8:00-9:00AM</td>
                                    <td>Clear explanations, engaging delivery</td>
                                    <td>More visual aids</td>
                                    <td>Use more multimedia in lessons</td>
                                    <td>Very Satisfactory (4.8)</td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                                <tr>
                                    <td>Nov 19, 2025</td>
                                    <td>Cyrlyn Cagande</td>
                                    <td>Science / 9:00-10:00AM</td>
                                    <td>Interactive activities</td>
                                    <td>Classroom management</td>
                                    <td>Set clear rules and routines</td>
                                    <td>Very Satisfactory (4.2)</td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                                <tr>
                                    <td>Nov 18, 2025</td>
                                    <td>Desiree Abian</td>
                                    <td>English / 10:00-11:00AM</td>
                                    <td>Good rapport with students</td>
                                    <td>Lesson pacing</td>
                                    <td>Practice time management</td>
                                    <td>Satisfactory (3.9)</td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                                <tr>
                                    <td>Nov 17, 2025</td>
                                    <td>Arvin Vicente</td>
                                    <td>Filipino / 11:00-12:00NN</td>
                                    <td>Friendly, approachable</td>
                                    <td>Needs to improve time management</td>
                                    <td>Attend classroom management seminar</td>
                                    <td>Satisfactory (3.2)</td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Rating Distribution Chart
        const ratingCtx = document.getElementById('ratingChart').getContext('2d');
        const ratingChart = new Chart(ratingCtx, {
            type: 'doughnut',
            data: {
                labels: ['Excellent (4.8-5.0)', 'Very Satisfactory (3.6-4.8)', 'Satisfactory (2.9-3.5)', 'Below Satisfactory (1.8-2.5)', 'Needs Improvement (1.0-1.5)'],
                datasets: [{
                    data: [12, 8, 5, 2, 1], // Sample data - replace with actual data
                    backgroundColor: [
                        '#007bff',
                        '#007bff',
                        '#17a2b8',
                        '#ffc107',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Category Averages Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: ['Communications', 'Management', 'Assessment'],
                datasets: [{
                    label: 'Average Rating',
                    data: [4.2, 4.0, 3.8], // Sample data - replace with actual data
                    backgroundColor: [
                        'rgba(52, 152, 219, 0.8)',
                        'rgba(155, 89, 182, 0.8)',
                        'rgba(46, 204, 113, 0.8)'
                    ],
                    borderColor: [
                        'rgb(52, 152, 219)',
                        'rgb(155, 89, 182)',
                        'rgb(46, 204, 113)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 5
                    }
                }
            }
        });

        // Export functions
        function exportToPDF() {
            alert('PDF export functionality would be implemented here. This would generate a comprehensive report.');
            // In a real implementation, this would call a PHP script to generate PDF
        }

        function exportToExcel() {
            alert('Excel export functionality would be implemented here. This would download an Excel file of the report.');
            // In a real implementation, this would call a PHP script to generate Excel
        }
    </script>
</body>
</html>