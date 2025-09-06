<?php
include 'config.php';
requireLogin();

// Get user information
$user_id = $_SESSION['user_id'];

try {
    $user_stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $user_stmt->execute([$user_id]);
    $user = $user_stmt->fetch();

    // Get current enrollments
    $enrollment_stmt = $pdo->prepare("
        SELECT e.*, c.course_code, c.title, o.section_code, t.term_name 
        FROM enrollments e 
        JOIN offerings o ON e.offering_id = o.offering_id 
        JOIN courses c ON o.course_id = c.course_id 
        JOIN terms t ON o.term_id = t.term_id 
        WHERE e.student_id = ? AND e.status = 'enrolled'
    ");
    $enrollment_stmt->execute([$user_id]);
    $enrollments = $enrollment_stmt->fetchAll();

    // Get completed courses
    $completed_stmt = $pdo->prepare("
        SELECT cc.*, c.course_code, c.title 
        FROM completed_courses cc 
        JOIN courses c ON cc.course_id = c.course_id 
        WHERE cc.student_id = ?
    ");
    $completed_stmt->execute([$user_id]);
    $completed_courses = $completed_stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Course Enrollment System</title>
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
            max-width: 1200px;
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
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #eaeaea;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
        }
        
        .card-header i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .card-title {
            font-size: 1.4rem;
            margin: 0;
            font-weight: 600;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .welcome-card {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            padding: 25px;
        }
        
        .welcome-icon {
            font-size: 3rem;
            color: #4CAF50;
            margin-right: 20px;
        }
        
        .welcome-text h2 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .welcome-text p {
            color: #666;
            margin-bottom: 8px;
        }
        
        .user-detail {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .user-detail i {
            width: 24px;
            color: #4CAF50;
            margin-right: 10px;
        }
        
        .user-detail span {
            color: #555;
        }
        
        .table-container {
            overflow-x: auto;
            margin-top: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eaeaea;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
        }
        
        .btn:hover {
            background: #3e8e41;
            transform: translateY(-2px);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
        
        .no-data i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .grade-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .grade-a {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .grade-b {
            background: #f1f8e9;
            color: #689f38;
        }
        
        .grade-c {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .grade-d {
            background: #ffebee;
            color: #d32f2f;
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
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-card {
                flex-direction: column;
                text-align: center;
            }
            
            .welcome-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            th, td {
                padding: 8px 10px;
                font-size: 0.9rem;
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
            <h1 class="page-title">Student Dashboard</h1>
            
            <div class="dashboard-grid">
                <div class="card welcome-card">
                    <div class="welcome-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="welcome-text">
                        <h2>Welcome, <?php echo $user['first_name'] . ' ' . $user['last_name']; ?></h2>
                        <div class="user-detail">
                            <i class="fas fa-user-tag"></i>
                            <span><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></span>
                        </div>
                        <div class="user-detail">
                            <i class="fas fa-user"></i>
                            <span><strong>Username:</strong> <?php echo $user['username']; ?></span>
                        </div>
                        <div class="user-detail">
                            <i class="fas fa-envelope"></i>
                            <span><strong>Email:</strong> <?php echo $user['email']; ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-book"></i>
                        <h2 class="card-title">Current Enrollments</h2>
                    </div>
                    <div class="card-body">
                        <?php if (count($enrollments) > 0): ?>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Section</th>
                                            <th>Term</th>
                                            <th>Enrolled</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($enrollments as $enrollment): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo $enrollment['course_code']; ?></strong><br>
                                                    <small><?php echo $enrollment['title']; ?></small>
                                                </td>
                                                <td><?php echo $enrollment['section_code']; ?></td>
                                                <td><?php echo $enrollment['term_name']; ?></td>
                                                <td><?php echo date('M j, Y', strtotime($enrollment['enrollment_date'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="no-data">
                                <i class="fas fa-book-open"></i>
                                <p>You are not currently enrolled in any courses.</p>
                                <a href="courses.php" class="btn">Browse Courses</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-check-circle"></i>
                        <h2 class="card-title">Completed Courses</h2>
                    </div>
                    <div class="card-body">
                        <?php if (count($completed_courses) > 0): ?>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Grade</th>
                                            <th>Completed</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($completed_courses as $course): 
                                            $grade_class = '';
                                            if ($course['grade'] >= 90) $grade_class = 'grade-a';
                                            elseif ($course['grade'] >= 80) $grade_class = 'grade-b';
                                            elseif ($course['grade'] >= 70) $grade_class = 'grade-c';
                                            else $grade_class = 'grade-d';
                                        ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo $course['course_code']; ?></strong><br>
                                                    <small><?php echo $course['title']; ?></small>
                                                </td>
                                                <td>
                                                    <span class="grade-badge <?php echo $grade_class; ?>">
                                                        <?php echo $course['grade']; ?>%
                                                    </span>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($course['completion_date'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="no-data">
                                <i class="fas fa-tasks"></i>
                                <p>You haven't completed any courses yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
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