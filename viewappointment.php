<?php
// Start session (only if not already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dmw";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$appointments = [];
$doctorName = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['doctorName']) && !empty($_POST['doctorName'])) {
    $doctorName = $_POST['doctorName'];

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT Full_Name, Email, Contact, Doctor, Date, Message FROM drappointment WHERE Doctor = ?");
    $stmt->bind_param("s", $doctorName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: Arial, sans-serif; }
        .dashboard-title { text-align: center; margin-bottom: 20px; font-weight: bold; color: #2c3e50; }
        .doctor-selection, .appointments-section { padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0px 2px 6px rgba(0,0,0,0.1); margin-bottom: 40px; max-width: 800px; margin-left:auto; margin-right:auto; }
        .table th, .table td { text-align: center; vertical-align: middle; }

        .appointments-section {
    margin-top: 40px;
    padding: 20px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
    height: 600px; /* Increase this value as needed */
    overflow-y: auto; /* Adds scroll if content exceeds height */
}

    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Doctor Dashboard</a>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="alldoctors.html">All Doctors</a></li>
            <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
            <li class="nav-item"><a class="nav-link" href="login_doctor.html">Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-4">
        <h2 class="dashboard-title">Welcome to Your Dashboard</h2>

        <!-- Doctor Selection Form -->
        <div class="doctor-selection">
            <form method="post" action="">
                <label for="doctorName" class="form-label">Select Doctor</label>
                <select class="form-select" name="doctorName" id="doctorName" required>
                    <option value="" disabled selected>Select a doctor</option>
                    <option>Dr. Anderson - Cardiologist</option>
                    <option>Dr. Williams - Cardiologist</option>
                    <option>Dr. Thomas - Cardiologist</option>
                    <option>Dr. Johnson - Cardiologist</option>
                    <option>Dr. Martinez - Cardiologist</option>
                    <option>Dr. Brown - Neurology</option>
                    <option>Dr. Lee - Neurology</option>
                    <option>Dr. Harris - Neurology</option>
                    <option>Dr. Scott - Neurology</option>
                    <option>Dr. Clark - Neurology</option>
                    <option>Dr. Taylor - Pediatric</option>
                    <option>Dr. Miller - Pediatric</option>
                    <option>Dr. Adams - Pediatric</option>
                    <option>Dr. Garcia - Pediatric</option>
                    <option>Dr. Evans - Pediatric</option>
                    <option>Dr. Swift - Dermatology</option>
                    <option>Dr. Bobby - Dermatology</option>
                    <option>Dr. Grande - Dermatology</option>
                    <option>Dr. Liam - Dermatology</option>
                    <option>Dr. Olivia - Dermatology</option>
                </select>
                <button class="btn btn-primary mt-3" type="submit">View Appointments</button>
            </form>
        </div>

        <!-- Appointment Table -->
        <?php if (!empty($appointments)) : ?>
            <div class="appointments-section">
                <h4 class="text-center">Appointments for <?php echo htmlspecialchars($doctorName); ?></h4>
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $row) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['Full_Name']); ?></td>
                                <td><?php echo htmlspecialchars($row['Email']); ?></td>
                                <td><?php echo htmlspecialchars($row['Contact']); ?></td>
                                <td><?php echo htmlspecialchars($row['Date']); ?></td>
                                <td><?php echo htmlspecialchars($row['Message']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
            <p class="text-center mt-3">No appointments found for <?php echo htmlspecialchars($doctorName); ?>.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
