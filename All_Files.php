<?php
// setup.php - Run this once to create database tables
$host = 'localhost'; // Assuming localhost; change if needed (e.g., for cloud DB)
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    job_title VARCHAR(255),
    summary TEXT,
    profile_pic VARCHAR(255)
)");

// Create education table
$conn->query("CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    school VARCHAR(255),
    degree VARCHAR(255),
    field VARCHAR(255),
    start_year INT,
    end_year INT
)");

// Create experience table
$conn->query("CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    company VARCHAR(255),
    position VARCHAR(255),
    description TEXT,
    start_year INT,
    end_year INT
)");

// Create skills table
$conn->query("CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    skill VARCHAR(255)
)");

// Create connections table
$conn->query("CREATE TABLE IF NOT EXISTS connections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id1 INT,
    user_id2 INT,
    status ENUM('pending', 'accepted') DEFAULT 'pending'
)");

// Create posts table
$conn->query("CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    content TEXT,
    type ENUM('update', 'article', 'job'),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create likes table
$conn->query("CREATE TABLE IF NOT EXISTS likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT,
    user_id INT
)");

// Create comments table
$conn->query("CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT,
    user_id INT,
    comment TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create jobs table
$conn->query("CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(255),
    description TEXT,
    location VARCHAR(255),
    industry VARCHAR(255),
    experience_level VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create applications table
$conn->query("CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    user_id INT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create messages table
$conn->query("CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_user INT,
    to_user INT,
    message TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

echo "Tables created successfully!";
$conn->close();
?>
php<?php
// signup.php
session_start();
$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);
    if ($stmt->execute()) {
        echo "<script>window.location.href = 'login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 100px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #0073b1; }
        form { display: flex; flex-direction: column; }
        input { margin: 10px 0; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #0073b1; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005582; }
        @media (max-width: 600px) { .container { margin: 20px; padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sign Up for LinkedIn Clone</h1>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
php<?php
// login.php
session_start();
$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            echo "<script>window.location.href = 'index.php';</script>";
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found.";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 100px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #0073b1; }
        form { display: flex; flex-direction: column; }
        input { margin: 10px 0; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #0073b1; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005582; }
        @media (max-width: 600px) { .container { margin: 20px; padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login to LinkedIn Clone</h1>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p><a href="signup.php">Sign Up</a></p>
    </div>
</body>
</html>
php<?php
// logout.php
session_start();
session_destroy();
echo "<script>window.location.href = 'login.php';</script>";
?>
php<?php
// index.php - Homepage
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);

// Fetch posts
$posts_result = $conn->query("SELECT posts.*, users.name FROM posts JOIN users ON posts.user_id = users.id ORDER BY timestamp DESC LIMIT 10");

// Fetch jobs
$jobs_result = $conn->query("SELECT jobs.*, users.name FROM jobs JOIN users ON jobs.user_id = users.id ORDER BY timestamp DESC LIMIT 5");

// Handle new post
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['content'])) {
    $content = $_POST['content'];
    $type = $_POST['type'];
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO posts (user_id, content, type) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $content, $type);
    $stmt->execute();
    echo "<script>window.location.href = 'index.php';</script>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        header { background: #0073b1; color: white; padding: 10px; text-align: center; }
        .container { max-width: 1200px; margin: 20px auto; display: grid; grid-template-columns: 1fr 2fr 1fr; gap: 20px; }
        .sidebar { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .feed { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .post { margin-bottom: 20px; padding: 10px; border-bottom: 1px solid #ddd; }
        form { display: flex; flex-direction: column; }
        textarea { margin: 10px 0; padding: 10px; }
        button { background: #0073b1; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: #005582; }
        @media (max-width: 900px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <h1>LinkedIn Clone</h1>
        <a href="profile.php" style="color: white;">Profile</a> | <a href="connections.php" style="color: white;">Connections</a> | <a href="jobs.php" style="color: white;">Jobs</a> | <a href="messages.php" style="color: white;">Messages</a> | <a href="logout.php" style="color: white;">Logout</a>
    </header>
    <div class="container">
        <div class="sidebar">
            <h2>Trending Articles</h2>
            <p>Article 1</p>
            <p>Article 2</p>
        </div>
        <div class="feed">
            <h2>Create a Post</h2>
            <form method="POST">
                <textarea name="content" placeholder="Share an update..." required></textarea>
                <select name="type">
                    <option value="update">Update</option>
                    <option value="article">Article</option>
                    <option value="job">Job</option>
                </select>
                <button type="submit">Post</button>
            </form>
            <h2>Feed</h2>
            <?php while ($post = $posts_result->fetch_assoc()): ?>
                <div class="post">
                    <p><strong><?php echo $post['name']; ?></strong> - <?php echo $post['type']; ?></p>
                    <p><?php echo $post['content']; ?></p>
                    <a href="like.php?post_id=<?php echo $post['id']; ?>">Like</a> | <a href="comment.php?post_id=<?php echo $post['id']; ?>">Comment</a> | <a href="share.php?post_id=<?php echo $post['id']; ?>">Share</a>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="sidebar">
            <h2>Job Postings</h2>
            <?php while ($job = $jobs_result->fetch_assoc()): ?>
                <div class="job">
                    <p><strong><?php echo $job['title']; ?></strong> at <?php echo $job['name']; ?></p>
                    <p><?php echo $job['location']; ?> - <?php echo $job['industry']; ?></p>
                    <a href="apply.php?job_id=<?php echo $job['id']; ?>">Apply</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
php<?php
// profile.php - View and edit profile
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$user_id = $_SESSION['user_id'];

// Fetch user data
$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_result->fetch_assoc();

// Fetch education
$education_result = $conn->query("SELECT * FROM education WHERE user_id = $user_id");

// Fetch experience
$experience_result = $conn->query("SELECT * FROM experience WHERE user_id = $user_id");

// Fetch skills
$skills_result = $conn->query("SELECT * FROM skills WHERE user_id = $user_id");

// Handle updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['job_title'])) {
        $job_title = $_POST['job_title'];
        $summary = $_POST['summary'];
        // Handle profile pic upload
        if (isset($_FILES['profile_pic'])) {
            $target = "uploads/" . basename($_FILES['profile_pic']['name']);
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);
            $profile_pic = $target;
            $conn->query("UPDATE users SET job_title='$job_title', summary='$summary', profile_pic='$profile_pic' WHERE id=$user_id");
        } else {
            $conn->query("UPDATE users SET job_title='$job_title', summary='$summary' WHERE id=$user_id");
        }
    }
    // Add education
    if (isset($_POST['school'])) {
        $school = $_POST['school'];
        $degree = $_POST['degree'];
        $field = $_POST['field'];
        $start_year = $_POST['start_year'];
        $end_year = $_POST['end_year'];
        $stmt = $conn->prepare("INSERT INTO education (user_id, school, degree, field, start_year, end_year) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssii", $user_id, $school, $degree, $field, $start_year, $end_year);
        $stmt->execute();
    }
    // Add experience
    if (isset($_POST['company'])) {
        $company = $_POST['company'];
        $position = $_POST['position'];
        $description = $_POST['description'];
        $start_year = $_POST['start_year'];
        $end_year = $_POST['end_year'];
        $stmt = $conn->prepare("INSERT INTO experience (user_id, company, position, description, start_year, end_year) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssii", $user_id, $company, $position, $description, $start_year, $end_year);
        $stmt->execute();
    }
    // Add skill
    if (isset($_POST['skill'])) {
        $skill = $_POST['skill'];
        $stmt = $conn->prepare("INSERT INTO skills (user_id, skill) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $skill);
        $stmt->execute();
    }
    echo "<script>window.location.href = 'profile.php';</script>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        img { max-width: 150px; border-radius: 50%; }
        form { margin: 20px 0; }
        input, textarea { display: block; margin: 10px 0; padding: 10px; width: 100%; box-sizing: border-box; }
        button { background: #0073b1; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: #005582; }
        .section { margin: 20px 0; }
        @media (max-width: 600px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $user['name']; ?>'s Profile</h1>
        <?php if ($user['profile_pic']): ?>
            <img src="<?php echo $user['profile_pic']; ?>" alt="Profile Pic">
        <?php endif; ?>
        <p>Job Title: <?php echo $user['job_title']; ?></p>
        <p>Summary: <?php echo $user['summary']; ?></p>

        <h2>Update Profile</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="job_title" placeholder="Job Title" value="<?php echo $user['job_title']; ?>">
            <textarea name="summary" placeholder="Summary"><?php echo $user['summary']; ?></textarea>
            <input type="file" name="profile_pic">
            <button type="submit">Update</button>
        </form>

        <div class="section">
            <h2>Education</h2>
            <?php while ($edu = $education_result->fetch_assoc()): ?>
                <p><?php echo $edu['degree']; ?> in <?php echo $edu['field']; ?> from <?php echo $edu['school']; ?> (<?php echo $edu['start_year']; ?> - <?php echo $edu['end_year']; ?>)</p>
            <?php endwhile; ?>
            <h3>Add Education</h3>
            <form method="POST">
                <input type="text" name="school" placeholder="School" required>
                <input type="text" name="degree" placeholder="Degree" required>
                <input type="text" name="field" placeholder="Field of Study" required>
                <input type="number" name="start_year" placeholder="Start Year" required>
                <input type="number" name="end_year" placeholder="End Year" required>
                <button type="submit">Add</button>
            </form>
        </div>

        <div class="section">
            <h2>Experience</h2>
            <?php while ($exp = $experience_result->fetch_assoc()): ?>
                <p><?php echo $exp['position']; ?> at <?php echo $exp['company']; ?> (<?php echo $exp['start_year']; ?> - <?php echo $exp['end_year']; ?>)</p>
                <p><?php echo $exp['description']; ?></p>
            <?php endwhile; ?>
            <h3>Add Experience</h3>
            <form method="POST">
                <input type="text" name="company" placeholder="Company" required>
                <input type="text" name="position" placeholder="Position" required>
                <textarea name="description" placeholder="Description" required></textarea>
                <input type="number" name="start_year" placeholder="Start Year" required>
                <input type="number" name="end_year" placeholder="End Year" required>
                <button type="submit">Add</button>
            </form>
        </div>

        <div class="section">
            <h2>Skills</h2>
            <?php while ($skill = $skills_result->fetch_assoc()): ?>
                <p><?php echo $skill['skill']; ?></p>
            <?php endwhile; ?>
            <h3>Add Skill</h3>
            <form method="POST">
                <input type="text" name="skill" placeholder="Skill" required>
                <button type="submit">Add</button>
            </form>
        </div>
    </div>
</body>
</html>
php<?php
// view_profile.php - View other user's profile
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$view_id = $_GET['id']; // Get user ID from URL

// Fetch user data
$user_result = $conn->query("SELECT * FROM users WHERE id = $view_id");
$user = $user_result->fetch_assoc();

// Fetch education, experience, skills similar to profile.php

$education_result = $conn->query("SELECT * FROM education WHERE user_id = $view_id");
$experience_result = $conn->query("SELECT * FROM experience WHERE user_id = $view_id");
$skills_result = $conn->query("SELECT * FROM skills WHERE user_id = $view_id");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Profile</title>
    <style>
        /* Similar CSS as profile.php, but without edit forms */
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        img { max-width: 150px; border-radius: 50%; }
        .section { margin: 20px 0; }
        @media (max-width: 600px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $user['name']; ?>'s Profile</h1>
        <?php if ($user['profile_pic']): ?>
            <img src="<?php echo $user['profile_pic']; ?>" alt="Profile Pic">
        <?php endif; ?>
        <p>Job Title: <?php echo $user['job_title']; ?></p>
        <p>Summary: <?php echo $user['summary']; ?></p>
        <a href="send_connection.php?to_id=<?php echo $view_id; ?>">Send Connection Request</a>

        <div class="section">
            <h2>Education</h2>
            <?php while ($edu = $education_result->fetch_assoc()): ?>
                <p><?php echo $edu['degree']; ?> in <?php echo $edu['field']; ?> from <?php echo $edu['school']; ?> (<?php echo $edu['start_year']; ?> - <?php echo $edu['end_year']; ?>)</p>
            <?php endwhile; ?>
        </div>

        <div class="section">
            <h2>Experience</h2>
            <?php while ($exp = $experience_result->fetch_assoc()): ?>
                <p><?php echo $exp['position']; ?> at <?php echo $exp['company']; ?> (<?php echo $exp['start_year']; ?> - <?php echo $exp['end_year']; ?>)</p>
                <p><?php echo $exp['description']; ?></p>
            <?php endwhile; ?>
        </div>

        <div class="section">
            <h2>Skills</h2>
            <?php while ($skill = $skills_result->fetch_assoc()): ?>
                <p><?php echo $skill['skill']; ?></p>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
php<?php
// connections.php - Manage connections
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$user_id = $_SESSION['user_id'];

// Fetch pending requests
$pending = $conn->query("SELECT users.id, users.name FROM connections JOIN users ON connections.user_id1 = users.id WHERE user_id2 = $user_id AND status = 'pending'");

// Fetch accepted connections
$connections = $conn->query("SELECT users.id, users.name FROM connections JOIN users ON (connections.user_id1 = users.id OR connections.user_id2 = users.id) WHERE (user_id1 = $user_id OR user_id2 = $user_id) AND status = 'accepted' AND users.id != $user_id");

// Suggested connections (simple: random users not connected)
$suggested = $conn->query("SELECT id, name FROM users WHERE id != $user_id AND id NOT IN (SELECT user_id1 FROM connections WHERE user_id2 = $user_id UNION SELECT user_id2 FROM connections WHERE user_id1 = $user_id) LIMIT 5");

// Handle accept
if (isset($_GET['accept_id'])) {
    $from_id = $_GET['accept_id'];
    $conn->query("UPDATE connections SET status = 'accepted' WHERE user_id1 = $from_id AND user_id2 = $user_id");
    echo "<script>window.location.href = 'connections.php';</script>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connections</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .section { margin: 20px 0; }
        a { color: #0073b1; text-decoration: none; }
        a:hover { text-decoration: underline; }
        @media (max-width: 600px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Connections</h1>

        <div class="section">
            <h2>Pending Requests</h2>
            <?php while ($req = $pending->fetch_assoc()): ?>
                <p><?php echo $req['name']; ?> <a href="connections.php?accept_id=<?php echo $req['id']; ?>">Accept</a></p>
            <?php endwhile; ?>
        </div>

        <div class="section">
            <h2>Your Connections</h2>
            <?php while ($conn_user = $connections->fetch_assoc()): ?>
                <p><a href="view_profile.php?id=<?php echo $conn_user['id']; ?>"><?php echo $conn_user['name']; ?></a></p>
            <?php endwhile; ?>
        </div>

        <div class="section">
            <h2>Suggested Connections</h2>
            <?php while ($sug = $suggested->fetch_assoc()): ?>
                <p><?php echo $sug['name']; ?> <a href="send_connection.php?to_id=<?php echo $sug['id']; ?>">Connect</a></p>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
php<?php
// send_connection.php - Send connection request
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$from_id = $_SESSION['user_id'];
$to_id = $_GET['to_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = $_POST['message'];
    // Insert connection request
    $stmt = $conn->prepare("INSERT INTO connections (user_id1, user_id2) VALUES (?, ?)");
    $stmt->bind_param("ii", $from_id, $to_id);
    $stmt->execute();
    // Send message
    $stmt_msg = $conn->prepare("INSERT INTO messages (from_user, to_user, message) VALUES (?, ?, ?)");
    $stmt_msg->bind_param("iis", $from_id, $to_id, $message);
    $stmt_msg->execute();
    echo "<script>window.location.href = 'connections.php';</script>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Connection Request</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 100px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        form { display: flex; flex-direction: column; }
        textarea { margin: 10px 0; padding: 10px; }
        button { background: #0073b1; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: #005582; }
        @media (max-width: 600px) { .container { margin: 20px; padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Send Connection Request</h1>
        <form method="POST">
            <textarea name="message" placeholder="Personalized message" required></textarea>
            <button type="submit">Send</button>
        </form>
    </div>
</body>
</html>
php<?php
// like.php - Handle like
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$user_id = $_SESSION['user_id'];
$post_id = $_GET['post_id'];

$stmt = $conn->prepare("INSERT IGNORE INTO likes (post_id, user_id) VALUES (?, ?)");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();

echo "<script>window.location.href = 'index.php';</script>";
$conn->close();
?>
php<?php
// comment.php - Handle comment
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$post_id = $_GET['post_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $post_id, $user_id, $comment);
    $stmt->execute();
    echo "<script>window.location.href = 'index.php';</script>";
}

// Fetch existing comments
$comments_result = $conn->query("SELECT comments.*, users.name FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = $post_id");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Comment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        form { display: flex; flex-direction: column; }
        textarea { margin: 10px 0; padding: 10px; }
        button { background: #0073b1; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: #005582; }
        .comment { margin: 10px 0; border-bottom: 1px solid #ddd; }
        @media (max-width: 600px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Comment</h1>
        <form method="POST">
            <textarea name="comment" placeholder="Your comment" required></textarea>
            <button type="submit">Comment</button>
        </form>
        <h2>Comments</h2>
        <?php while ($com = $comments_result->fetch_assoc()): ?>
            <div class="comment">
                <p><strong><?php echo $com['name']; ?></strong>: <?php echo $com['comment']; ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
php<?php
// share.php - Handle share (simple redirect or copy link)
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$post_id = $_GET['post_id'];
// For simplicity, just alert the share link
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; text-align: center; margin: 100px; }
    </style>
    <script>
        alert('Share this link: https://yourdomain.com/post.php?id=<?php echo $post_id; ?>');
        window.location.href = 'index.php';
    </script>
</head>
<body>
    <p>Sharing post...</p>
</body>
</html>
php<?php
// jobs.php - Job posting and searching
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);

// Handle new job post
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $industry = $_POST['industry'];
    $experience_level = $_POST['experience_level'];
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO jobs (user_id, title, description, location, industry, experience_level) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $user_id, $title, $description, $location, $industry, $experience_level);
    $stmt->execute();
    echo "<script>window.location.href = 'jobs.php';</script>";
}

// Search jobs
$search_query = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $search_query = "WHERE title LIKE '%$search%' OR location LIKE '%$search%' OR industry LIKE '%$search%' OR experience_level LIKE '%$search%'";
}
$jobs_result = $conn->query("SELECT jobs.*, users.name FROM jobs JOIN users ON jobs.user_id = users.id $search_query ORDER BY timestamp DESC");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        form { margin: 20px 0; }
        input, select, textarea { display: block; margin: 10px 0; padding: 10px; width: 100%; box-sizing: border-box; }
        button { background: #0073b1; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: #005582; }
        .job { margin: 20px 0; border-bottom: 1px solid #ddd; }
        @media (max-width: 600px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Jobs</h1>

        <h2>Post a Job</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Job Title" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="text" name="location" placeholder="Location" required>
            <input type="text" name="industry" placeholder="Industry" required>
            <select name="experience_level">
                <option value="Entry">Entry</option>
                <option value="Mid">Mid</option>
                <option value="Senior">Senior</option>
            </select>
            <button type="submit">Post Job</button>
        </form>

        <h2>Search Jobs</h2>
        <form method="GET">
            <input type="text" name="search" placeholder="Search by title, location, etc.">
            <button type="submit">Search</button>
        </form>

        <h2>Job Listings</h2>
        <?php while ($job = $jobs_result->fetch_assoc()): ?>
            <div class="job">
                <p><strong><?php echo $job['title']; ?></strong> by <?php echo $job['name']; ?></p>
                <p><?php echo $job['description']; ?></p>
                <p>Location: <?php echo $job['location']; ?> | Industry: <?php echo $job['industry']; ?> | Level: <?php echo $job['experience_level']; ?></p>
                <a href="apply.php?job_id=<?php echo $job['id']; ?>">Apply</a>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
php<?php
// apply.php - Apply for job
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$user_id = $_SESSION['user_id'];
$job_id = $_GET['job_id'];

$stmt = $conn->prepare("INSERT IGNORE INTO applications (job_id, user_id) VALUES (?, ?)");
$stmt->bind_param("ii", $job_id, $user_id);
$stmt->execute();

echo "<script>window.location.href = 'jobs.php';</script>";
$conn->close();
?>
php<?php
// messages.php - Messaging system
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$db = 'dbpi91aixytuoh';
$user = 'up0ghncfmfakv';
$pass = 'vznwqmh2glra';

$conn = new mysqli($host, $user, $pass, $db);
$user_id = $_SESSION['user_id'];

// Fetch conversations (unique users messaged)
$conversations = $conn->query("SELECT DISTINCT u.id, u.name FROM messages m JOIN users u ON (m.from_user = u.id OR m.to_user = u.id) WHERE (m.from_user = $user_id OR m.to_user = $user_id) AND u.id != $user_id");

// If viewing a specific conversation
$to_id = isset($_GET['to_id']) ? $_GET['to_id'] : null;
if ($to_id) {
    // Fetch messages
    $messages_result = $conn->query("SELECT messages.*, from_u.name AS from_name, to_u.name AS to_name FROM messages JOIN users from_u ON messages.from_user = from_u.id JOIN users to_u ON messages.to_user = to_u.id WHERE (from_user = $user_id AND to_user = $to_id) OR (from_user = $to_id AND to_user = $user_id) ORDER BY timestamp");

    // Handle new message
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $message = $_POST['message'];
        $stmt = $conn->prepare("INSERT INTO messages (from_user, to_user, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $to_id, $message);
        $stmt->execute();
        echo "<script>window.location.href = 'messages.php?to_id=$to_id';</script>";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; display: grid; grid-template-columns: 1fr 3fr; gap: 20px; }
        .sidebar { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .chat { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .message { margin: 10px 0; padding: 10px; border-radius: 4px; }
        .sent { background: #0073b1; color: white; text-align: right; }
        .received { background: #e9e9e9; text-align: left; }
        form { display: flex; }
        input { flex: 1; padding: 10px; }
        button { background: #0073b1; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: #005582; }
        @media (max-width: 600px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>Conversations</h2>
            <?php while ($conv = $conversations->fetch_assoc()): ?>
                <p><a href="messages.php?to_id=<?php echo $conv['id']; ?>"><?php echo $conv['name']; ?></a></p>
            <?php endwhile; ?>
        </div>
        <div class="chat">
            <?php if ($to_id): ?>
                <h2>Chat with User</h2>
                <?php while ($msg = $messages_result->fetch_assoc()): ?>
                    <div class="message <?php echo ($msg['from_user'] == $user_id) ? 'sent' : 'received'; ?>">
                        <p><strong><?php echo ($msg['from_user'] == $user_id) ? 'You' : $msg['from_name']; ?>:</strong> <?php echo $msg['message']; ?></p>
                    </div>
                <?php endwhile; ?>
                <form method="POST">
                    <input type="text" name="message" placeholder="Type a message" required>
                    <button type="submit">Send</button>
                </form>
            <?php else: ?>
                <h2>Select a conversation</h2>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
