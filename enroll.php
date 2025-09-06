<?php
include 'config.php';
requireLogin();
requireRole('student');

$user_id = $_SESSION['user_id'];
$offering_id = isset($_GET['offering_id']) ? intval($_GET['offering_id']) : 0;

try {
    // Validate offering
    $offering_stmt = $pdo->prepare("
        SELECT o.*, c.course_code, c.title, c.credits, t.term_name,
               CONCAT(u.first_name, ' ', u.last_name) AS faculty_name
        FROM offerings o
        JOIN courses c ON o.course_id = c.course_id
        JOIN terms t ON o.term_id = t.term_id
        JOIN users u ON o.faculty_id = u.user_id
        WHERE o.offering_id = ? AND o.is_active = TRUE
    ");
    $offering_stmt->execute([$offering_id]);
    
    if ($offering_stmt->rowCount() === 0) {
        die("Invalid course offering.");
    }
    
    $offering = $offering_stmt->fetch();

    // Check if already enrolled
    $enrollment_check = $pdo->prepare("
        SELECT * FROM enrollments 
        WHERE student_id = ? AND offering_id = ? AND status = 'enrolled'
    ");
    $enrollment_check->execute([$user_id, $offering_id]);
    
    if ($enrollment_check->rowCount() > 0) {
        $already_enrolled = true;
    } else {
        $already_enrolled = false;
    }

    // Check prerequisites
    $prereq_stmt = $pdo->prepare("
        SELECT p.required_course_id, c.course_code, c.title, p.minimum_grade
        FROM prerequisites p
        JOIN courses c ON p.required_course_id = c.course_id
        WHERE p.course_id = (
            SELECT course_id FROM offerings WHERE offering_id = ?
        )
    ");
    $prereq_stmt->execute([$offering_id]);
    $prerequisites = $prereq_stmt->fetchAll();

    $missing_prerequisites = [];
    foreach ($prerequisites as $prereq) {
        $completion_check = $pdo->prepare("
            SELECT grade FROM completed_courses 
            WHERE student_id = ? AND course_id = ?
        ");
        $completion_check->execute([$user_id, $prereq['required_course_id']]);
        
        if ($completion_check->rowCount() === 0) {
            $missing_prerequisites[] = $prereq['course_code'] . ' - ' . $prereq['title'];
        } else {
            $completion = $completion_check->fetch();
            if ($completion['grade'] < $prereq['minimum_grade']) {
                $missing_prerequisites[] = $prereq['course_code'] . ' - ' . $prereq['title'] . 
                                         ' (minimum grade: ' . $prereq['minimum_grade'] . '%, your grade: ' . $completion['grade'] . '%)';
            }
        }
    }

    // Check seat availability
    if ($offering['seats_available'] <= 0) {
        $no_seats = true;
    } else {
        $no_seats = false;
    }

    // Process enrollment if form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll'])) {
        if (!$already_enrolled && !$no_seats && empty($missing_prerequisites)) {
            $enroll_stmt = $pdo->prepare("
                INSERT INTO enrollments (student_id, offering_id) 
                VALUES (?, ?)
            ");
            
            if ($enroll_stmt->execute([$user_id, $offering_id])) {
                $message = "Successfully enrolled in " . $offering['course_code'] . " - " . $offering['title'];
                $success = true;
                $already_enrolled = true;
                
                // Update seats available
                $update_seats = $pdo->prepare("
                    UPDATE offerings SET seats_available = seats_available - 1 
                    WHERE offering_id = ?
                ");
                $update_seats->execute([$offering_id]);
            } else {
                $message = "Enrollment failed. Please try again.";
                $success = false;
            }
        }
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment - Course Enrollment System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #1a2530);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            width: 90%;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: #4CAF50;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
        }
        
        .nav-menu li {
            margin-left: 25px;
        }
        
        .nav-menu a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s ease;
            padding: 8px 12px;
            border-radius: 4px;
        }
        
        .nav-menu a:hover {
            color: #4CAF50;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .main-content {
            flex: 1;
            padding: 40px 0;
        }
        
        .page-title {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #4CAF50, #2E7D32);
            border-radius: 2px;
        }
        
        .enrollment-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .course-header {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            padding: 20px;
            margin: -30px -30px 25px -30px;
            border-radius: 12px 12px 0 0;
        }
        
        .course-title {
            font-size: 1.6rem;
            margin: 0 0 10px 0;
            font-weight: 600;
        }
        
        .course-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .detail-item i {
            font-size: 1.5rem;
            color: #4CAF50;
            margin-right: 15px;
            width: 30px;
            text-align: center;
        }
        
        .detail-content h3 {
            font-size: 0.9rem;
            color: #6c757d;
            margin: 0 0 5px 0;
        }
        
        .detail-content p {
            font-size: 1.1rem;
            color: #2c3e50;
            margin: 0;
            font-weight: 500;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }
        
        .alert-error {
            background: #ffebee;
            color: #d32f2f;
            border-left: 4px solid #d32f2f;
        }
        
        .alert-warning {
            background: #fff3e0;
            color: #f57c00;
            border-left: 4px solid #f57c00;
        }
        
        .alert i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .prerequisites-list {
            margin: 20px 0;
            padding-left: 20px;
        }
        
        .prerequisites-list li {
            margin-bottom: 10px;
            color: #d32f2f;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 25px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .btn:hover {
            background: #3e8e41;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-disabled {
            background: #cccccc;
            cursor: not-allowed;
        }
        
        .btn-disabled:hover {
            background: #cccccc;
            transform: none;
            box-shadow: none;
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .footer {
            background: #2c3e50;
            color: #fff;
            padding: 30px 0;
            text-align: center;
            margin-top: 40px;
        }
        
        .footer p {
            margin: 0;
            font-size: 1rem;
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
            }
            
            .nav-menu {
                margin-top: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-menu li {
                margin: 5px 10px;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .course-details {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container header-content">
            <div class="logo"><i class="fas fa-graduation-cap"></i>Course Enrollment System</div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <h1 class="page-title">Course Enrollment</h1>
            
            <div class="enrollment-card">
                <div class="course-header">
                    <h2 class="course-title"><?php echo $offering['course_code'] . ' - ' . $offering['title']; ?></h2>
                    <p><?php echo $offering['section_code']; ?> • <?php echo $offering['credits']; ?> Credits</p>
                </div>
                
                <div class="course-details">
                    <div class="detail-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div class="detail-content">
                            <h3>Term</h3>
                            <p><?php echo $offering['term_name']; ?></p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <div class="detail-content">
                            <h3>Faculty</h3>
                            <p><?php echo $offering['faculty_name']; ?></p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <i class="fas fa-clock"></i>
                        <div class="detail-content">
                            <h3>Schedule</h3>
                            <p><?php echo $offering['schedule_days'] . ' ' . $offering['start_time'] . ' - ' . $offering['end_time']; ?></p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="detail-content">
                            <h3>Location</h3>
                            <p><?php echo $offering['location']; ?></p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <i class="fas fa-users"></i>
                        <div class="detail-content">
                            <h3>Seats Available</h3>
                            <p><?php echo $offering['seats_available']; ?> / <?php echo $offering['seat_limit']; ?></p>
                        </div>
                    </div>
                </div>
                
                <?php if (isset($message)): ?>
                    <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>">
                        <i class="fas <?php echo $success ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i> 
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($already_enrolled): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> 
                        You are already enrolled in this course.
                    </div>
                <?php elseif ($no_seats): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> 
                        No seats available in this course.
                    </div>
                <?php elseif (!empty($missing_prerequisites)): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Cannot enroll due to missing prerequisites.
                    </div>
                    
                    <h3>Missing Prerequisites:</h3>
                    <ul class="prerequisites-list">
                        <?php foreach ($missing_prerequisites as $prereq): ?>
                            <li><?php echo $prereq; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="action-buttons">
                        <?php if (!$already_enrolled && !$no_seats && empty($missing_prerequisites)): ?>
                            <button type="submit" name="enroll" class="btn">
                                <i class="fas fa-bookmark"></i> Enroll Now
                            </button>
                        <?php elseif ($already_enrolled): ?>
                            <button type="button" class="btn btn-disabled" disabled>
                                <i class="fas fa-check"></i> Already Enrolled
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-disabled" disabled>
                                <i class="fas fa-times"></i> Cannot Enroll
                            </button>
                        <?php endif; ?>
                        
                        <a href="courses.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Courses
                        </a>
                        
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Course Enrollment System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>