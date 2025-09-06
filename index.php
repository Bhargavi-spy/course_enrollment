<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment System</title>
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
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80') no-repeat center center/cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            background: rgba(41, 57, 89, 0.95);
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
            padding: 60px 0;
            text-align: center;
        }
        
        .page-title {
            font-size: 3.5rem;
            color: #fff;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .main-content p {
            font-size: 1.2rem;
            color: #f8f8f8;
            max-width: 800px;
            margin: 0 auto 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin: 10px 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            border: 2px solid #4CAF50;
        }
        
        .btn:hover {
            background: transparent;
            color: #4CAF50;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
        }
        
        .btn-secondary:hover {
            background: #fff;
            color: #333;
        }
        
        .welcome-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin: 40px auto;
            max-width: 800px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .welcome-box h2 {
            font-size: 2.2rem;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 60px 0;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            width: 280px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
        }
        
        .feature-card i {
            font-size: 3rem;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 15px;
        }
        
        .feature-card p {
            color: #e0e0e0;
            font-size: 1rem;
        }
        
        .footer {
            background: rgba(20, 30, 48, 0.95);
            color: #fff;
            padding: 30px 0;
            text-align: center;
            margin-top: auto;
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
                font-size: 2.5rem;
            }
            
            .features {
                flex-direction: column;
                align-items: center;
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
                <?php if (isLoggedIn()): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <h1 class="page-title">Welcome to Course Enrollment System</h1>
            <p>This system allows students to browse courses, check prerequisites, and enroll in available sections.</p>
            
            <div class="features">
                <div class="feature-card">
                    <i class="fas fa-book-open"></i>
                    <h3>Browse Courses</h3>
                    <p>Explore our extensive catalog of courses across various disciplines.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-clipboard-check"></i>
                    <h3>Check Prerequisites</h3>
                    <p>Ensure you meet requirements before enrolling in advanced courses.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-user-graduate"></i>
                    <h3>Track Progress</h3>
                    <p>Monitor your academic journey and completion status.</p>
                </div>
            </div>
            
            <?php if (!isLoggedIn()): ?>
                <div class="welcome-box">
                    <h2>Get Started</h2>
                    <p>If you're a new student, please register for an account. If you already have an account, log in to access the course enrollment system.</p>
                    <div style="margin-top: 30px;">
                        <a href="register.php" class="btn"><i class="fas fa-user-plus"></i> Register Now</a>
                        <a href="login.php" class="btn btn-secondary"><i class="fas fa-sign-in-alt"></i> Login</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="welcome-box">
                    <h2>Welcome back, <?php echo $_SESSION['first_name']; ?>!</h2>
                    <p>You can now browse courses, enroll in available sections, and manage your academic profile.</p>
                    <div style="margin-top: 30px;">
                        <a href="courses.php" class="btn"><i class="fas fa-book"></i> Browse Courses</a>
                        <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-tachometer-alt"></i> Go to Dashboard</a>
                    </div>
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