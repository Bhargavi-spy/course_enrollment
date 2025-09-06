<?php
include 'config.php';
requireLogin();

try {
    // Get available courses
    $course_stmt = $pdo->prepare("
        SELECT c.*, o.offering_id, o.section_code, o.faculty_id, o.seat_limit, o.seats_available, 
               o.schedule_days, o.start_time, o.end_time, o.location, t.term_name,
               CONCAT(u.first_name, ' ', u.last_name) AS faculty_name
        FROM courses c
        JOIN offerings o ON c.course_id = o.course_id
        JOIN terms t ON o.term_id = t.term_id
        JOIN users u ON o.faculty_id = u.user_id
        WHERE o.is_active = TRUE AND t.is_current = TRUE
        ORDER BY c.course_code, o.section_code
    ");
    $course_stmt->execute();
    $courses = $course_stmt->fetchAll();
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Course Enrollment System</title>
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
        
        .courses-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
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
        }
        
        .card-title {
            font-size: 1.4rem;
            margin: 0;
            font-weight: 600;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .card-detail {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .card-detail i {
            width: 24px;
            color: #4CAF50;
            margin-right: 10px;
        }
        
        .card-detail span {
            color: #555;
        }
        
        .seats-info {
            display: flex;
            align-items: center;
            margin-top: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .seats-available {
            color: #28a745;
            margin-right: 15px;
        }
        
        .seats-total {
            color: #6c757d;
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
            width: 100%;
        }
        
        .btn:hover {
            background: #3e8e41;
            transform: translateY(-2px);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .no-courses {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            grid-column: 1 / -1;
        }
        
        .no-courses i {
            font-size: 3rem;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .no-courses p {
            font-size: 1.2rem;
            color: #6c757d;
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
            
            .courses-container {
                grid-template-columns: 1fr;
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
            <h1 class="page-title">Available Courses</h1>
            
            <?php if (count($courses) > 0): ?>
                <div class="courses-container">
                <?php foreach ($courses as $course): ?>
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title"><?php echo $course['course_code'] . ' - ' . $course['title']; ?></h2>
                        </div>
                        <div class="card-body">
                            <div class="card-detail">
                                <i class="fas fa-code"></i>
                                <span><strong>Section:</strong> <?php echo $course['section_code']; ?></span>
                            </div>
                            <div class="card-detail">
                                <i class="fas fa-award"></i>
                                <span><strong>Credits:</strong> <?php echo $course['credits']; ?></span>
                            </div>
                            <div class="card-detail">
                                <i class="fas fa-calendar-alt"></i>
                                <span><strong>Term:</strong> <?php echo $course['term_name']; ?></span>
                            </div>
                            <div class="card-detail">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span><strong>Faculty:</strong> <?php echo $course['faculty_name']; ?></span>
                            </div>
                            <div class="card-detail">
                                <i class="fas fa-clock"></i>
                                <span><strong>Schedule:</strong> <?php echo $course['schedule_days'] . ' ' . $course['start_time'] . ' - ' . $course['end_time']; ?></span>
                            </div>
                            <div class="card-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><strong>Location:</strong> <?php echo $course['location']; ?></span>
                            </div>
                            
                            <div class="seats-info">
                                <i class="fas fa-users"></i>
                                <span class="seats-available"><?php echo $course['seats_available']; ?> seats available</span>
                                <span class="seats-total">of <?php echo $course['seat_limit']; ?> total</span>
                            </div>
                            
                            <a href="enroll.php?offering_id=<?php echo $course['offering_id']; ?>" class="btn">
                                <i class="fas fa-bookmark"></i> Enroll Now
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-courses">
                    <i class="fas fa-book-open"></i>
                    <p>No courses are currently available for enrollment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Course Enrollment System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>