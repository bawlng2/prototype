<?php
require_once '../auth/session-check.php';
// Only allow department evaluators; redirect president/vp to leaders dashboard
if(!in_array($_SESSION['role'], ['dean', 'principal', 'chairperson', 'subject_coordinator'])) {
    if(in_array($_SESSION['role'], ['president', 'vice_president'])) {
        header("Location: ../leaders/dashboard.php");
        exit();
    } else {
        header("Location: ../login.php");
        exit();
    }
}

require_once '../config/database.php';
require_once '../models/Teacher.php';
require_once '../models/Evaluation.php';

$database = new Database();
$db = $database->getConnection();

$teacher = new Teacher($db);
$evaluation = new Evaluation($db);

$department_teachers = $teacher->getByDepartment($_SESSION['department']);
$stats = $evaluation->getAdminStats($_SESSION['user_id']);
$recent_evals = $evaluation->getRecentEvaluations($_SESSION['user_id'], 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Dashboard - AI Classroom Evaluation</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Dashboard - <?php echo $_SESSION['department']; ?></h3>
                <span>Welcome, <?php echo $_SESSION['name']; ?></span>
            </div>
            
            <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-6">
                    <div class="dashboard-stat stat-1">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <div class="number"><?php echo $department_teachers->rowCount(); ?></div>
                        <div>Teachers</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-stat stat-2">
                        <i class="fas fa-clipboard-check"></i>
                        <div class="number"><?php echo $stats['completed_evaluations']; ?></div>
                        <div>Completed Evaluations</div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions & Prototype Evaluation -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Quick Actions</h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#evalModal"><i class="fas fa-plus me-1"></i> Start Evaluation</button>
                        </div>
                        <div class="card-body">
                            <a href="#" class="btn btn-outline-primary me-2 disabled">
                                <i class="fas fa-users me-2"></i>Manage Teachers
                            </a>
                            <a href="#" class="btn btn-outline-primary disabled">
                                <i class="fas fa-chart-bar me-2"></i>View Reports
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Evaluations (Prototype)</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Allen Salar</h6>
                                            <small class="text-muted">Nov 20, 2025</small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-success">4.8</span>
                                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Cyrlyn Cagande</h6>
                                            <small class="text-muted">Nov 19, 2025</small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary">4.2</span>
                                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Desiree Abian</h6>
                                            <small class="text-muted">Nov 18, 2025</small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-info">3.9</span>
                                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Arvin Vicente</h6>
                                            <small class="text-muted">Nov 17, 2025</small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-warning text-dark">3.2</span>
                                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Evaluation Modal (Prototype) -->
            <div class="modal fade" id="evalModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Evaluate a Teacher (Prototype)</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form onsubmit="event.preventDefault(); alert('Evaluation submitted! (Prototype only)'); document.getElementById('evalModalClose').click();">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Teacher Name</label>
                                    <input type="text" class="form-control" placeholder="Enter teacher name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <input type="date" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" placeholder="e.g. Math, Science" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Score (1-5)</label>
                                    <input type="number" class="form-control" min="1" max="5" step="0.1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Remarks</label>
                                    <textarea class="form-control" rows="2" placeholder="Enter remarks"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="evalModalClose">Cancel</button>
                                <button type="submit" class="btn btn-primary">Submit Evaluation</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>