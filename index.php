<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Reset and Font Styling */
        body, h1, h2, h3, p, ul, li, a {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }

        header {
            background: linear-gradient(to right, #F2003C, #d10034);
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .logo img {
            width: 60px;
            margin-right: 15px;
        }

        .logo h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        nav {
    display: flex;
    justify-content: center;
    background-color: #c4002b;
    padding: 2px 0; /* Reduced padding */
}


        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin: 0 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s, transform 0.2s;
        }

        nav ul li a:hover {
            color: #ffccd5;
            transform: scale(1.1);
        }

        main {
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            margin: 30px auto;
            max-width: 1200px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .hero {
            text-align: center;
            margin-bottom: 40px;
        }

        .hero img {
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .hero h2 {
            font-size: 2.5rem;
            color: #F2003C;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 1.2rem;
            color: #555;
        }

        .services {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .service {
            background: #ffe6e9;
            padding: 20px;
            border-radius: 8px;
            flex: 1 1 calc(45% - 20px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .service:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .service i {
            font-size: 2.5rem;
            color: #F2003C;
            margin-bottom: 15px;
        }

        .service h4 {
            color: #F2003C;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .service p {
            font-size: 1rem;
            color: #555;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: 30px;
            box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
        }

        .banner {
            background: #F2003C;
            color: white;
            padding: 10px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <img src="bloodlogo.png" alt="Blood Bank Logo">
            <h1>Blood Bank Management</h1>
        </div>
        <nav>
            <ul>
                <li><a href="adminlogin.php"><i class="fas fa-user-shield"></i> Admin Dashboard</a></li>
                <li><a href="donorlogin.php"><i class="fas fa-hand-holding-heart"></i> Donor Login</a></li>
                <li><a href="receiverlogin.php"><i class="fas fa-hand-holding-medical"></i> Receiver Login</a></li>
                <li><a href="about.html"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <img src="hero_image.jpg" alt="Blood Donation Banner">
            <h2>Welcome to the Blood Bank Management System</h2>
            <p>Our platform connects blood donors with people in need of blood. Your contribution can save lives.</p>
        </section>

        <div class="banner">Your donation can help someone in need. Sign up to get matched with a donor quickly.</div>

        <section class="services">
            <div class="service">
                <i class="fas fa-tint"></i>
                <h4>Donate Blood</h4>
                <p>If you are eligible, consider donating blood to save a life. Your donation can help someone in need.</p>
            </div>
            <div class="service">
                <i class="fas fa-heartbeat"></i>
                <h4>Need Blood</h4>
                <p>If you or someone you know needs blood, sign up on our platform to get matched with a donor quickly.</p>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; Rgukt Student Blood Bank Management System | All rights reserved.</p>
    </footer>

</body>
</html>
