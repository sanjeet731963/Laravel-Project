<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduShield - Landing</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-light: #3b82f6;
            --dark: #0f172a;
            --gray: #64748b;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        body {
            background-color: #f8fafc;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: var(--primary-light);
        }
        .btn {
            padding: 10px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary {
            background-color: var(--primary-light);
            color: white;
        }
        .btn-primary:hover {
            background-color: var(--primary);
        }
        .btn-outline {
            border: 1px solid var(--gray);
            color: var(--dark);
        }
        .hero {
            display: flex;
            align-items: center;
            padding: 80px 50px;
            background: linear-gradient(to right, #f0fdf4, #e0f2fe);
            min-height: 500px;
            position: relative;
            overflow: hidden;
        }
        .hero-content {
            flex: 1;
            z-index: 2;
        }
        .hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 20px;
            line-height: 1.1;
        }
        .hero-content p {
            font-size: 1.2rem;
            color: var(--gray);
            margin-bottom: 40px;
            max-width: 600px;
            line-height: 1.6;
        }
        .hero-image {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            z-index: 2;
        }
        .hero-image img {
            width: 100%;
            max-width: 600px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .stats-section {
            display: flex;
            justify-content: center;
            gap: 40px;
            padding: 50px;
            background: white;
            margin-top: -50px;
            position: relative;
            z-index: 5;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .stat-item {
            text-align: center;
        }
        .stat-item h3 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 5px;
        }
        .stat-item p {
            color: var(--gray);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <div style="background-color: var(--primary-light); width: 36px; height: 36px; border-radius: 8px; display:flex; align-items:center; justify-content:center; color:white;">E</div>
            EduShield
        </div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Analysis</a></li>
            <li><a href="#">Interventions</a></li>
            <li><a href="#">Reports</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Admin Login</a>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Every Child Deserves Quality Education</h1>
            <p>Data-driven insights to analyze, identify and reduce student dropout rates across schools and regions.</p>
            <div style="display: flex; gap: 15px;">
                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="display:flex; align-items:center; gap:8px;">📊 Explore Dashboard</a>
                <a href="#" class="btn btn-outline">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Students in Classroom" style="object-fit: cover; height: 400px;">
        </div>
    </section>

    <section class="stats-section">
        <div class="stat-item">
            <h3>120</h3>
            <p>Total Schools</p>
        </div>
        <div class="stat-item">
            <h3>45,000</h3>
            <p>Total Students</p>
        </div>
        <div class="stat-item">
            <h3 style="color: #ef4444;">4,200</h3>
            <p>Dropout Students</p>
        </div>
        <div class="stat-item">
            <h3 style="color: #8b5cf6;">12</h3>
            <p>Critical Areas</p>
        </div>
    </section>
</body>
</html>
