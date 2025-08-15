 <?php
session_start();
include 'db.php';

if (!isset($_SESSION['userID']) || !isset($_SESSION['year'])) {
    header("Location: login.php");
    exit();
}

// Submit grievance if POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_SESSION['userID'];
    $year = $_SESSION['year'];
    $grievance = trim($_POST['grievance']);

    $table = ($year == 2) ? "grievances_2nd_academic" : (($year == 3) ? "grievances_3rd_academic" : null);
    if (!$table) {
        echo "Invalid year.";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO $table (user_id, grievance, timestamp, status) VALUES (?, ?, NOW(), 'Pending')");
    $stmt->bind_param("ss", $userID, $grievance);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: thankyou.php"); // Redirect after successful submission
        exit();
    } else {
        echo "Error: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
}

// Fetch user's pending grievances
$userID = $_SESSION['userID'];
$year = $_SESSION['year'];
$table = ($year == 2) ? "grievances_2nd_academic" : "grievances_3rd_academic";

$query = $conn->prepare("SELECT grievance, timestamp FROM $table WHERE user_id = ? AND status = 'Pending' ORDER BY timestamp DESC");
$query->bind_param("s", $userID);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Grievance</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 20px;
            min-height: 100vh;
            margin: 0;
        }

        .form-box {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        h2, h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        textarea {
            width: 100%;
            height: 150px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            resize: vertical;
            font-size: 15px;
            margin-bottom: 20px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #388e3c;
        }

        .grievance-tile {
            margin-top: 40px;
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            max-width: 450px;
            margin-left: auto;
            margin-right: auto;
        }

        .arrow-btn {
            padding: 5px 12px;
            font-size: 14px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        .arrow-btn:hover {
            background-color: #388e3c;
        }

        .grievance-meta {
            text-align: left;
            font-size: 13px;
            color: #777;
            margin-bottom: 6px;
        }

        .grievance-message {
            text-align: center;
            font-size: 15px;
        }

        #grievanceCounter {
            text-align: center;
            margin-top: 8px;
            font-size: 14px;
            color: #555;
        }

        @media (max-width: 480px) {
            .form-box {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Submit Grievance</h2>
        <form method="POST">
            <textarea name="grievance" placeholder="Describe your grievance..." required></textarea>
            <button type="submit">Submit</button>
        </form>

        <!-- Grievance Tile Section -->
        <div class="grievance-tile" id="grievanceBox">
            <h3>Pending Grievance</h3>
            <div id="grievanceContent" style="min-height: 60px; margin-bottom: 10px;"></div>
            <div style="display: flex; justify-content: center; gap: 10px;">
                <button onclick="prevGrievance()" class="arrow-btn">&#8592;</button>
                <button onclick="nextGrievance()" class="arrow-btn">&#8594;</button>
            </div>
            <p id="grievanceCounter"></p>
        </div>
    </div>

    <script>
        const grievances = <?php
            $all = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $all[] = [
                        'timestamp' => $row['timestamp'],
                        'grievance' => $row['grievance']
                    ];
                }
            }
            echo json_encode($all);
        ?>;

        let index = 0;
        function showGrievance(i) {
            const box = document.getElementById('grievanceContent');
            const counter = document.getElementById('grievanceCounter');

            if (grievances.length === 0) {
                box.innerHTML = "<p style='color:gray; text-align:center;'>No pending grievances.</p>";
                counter.innerText = "";
                return;
            }

            index = (i + grievances.length) % grievances.length;
            const g = grievances[index];
            box.innerHTML = `
                <div class="grievance-meta"><strong>${g.timestamp}</strong></div>
                <div class="grievance-message">${g.grievance}</div>
            `;
            counter.innerText = `Showing ${index + 1} of ${grievances.length}`;
        }

        function nextGrievance() {
            showGrievance(index + 1);
        }

        function prevGrievance() {
            showGrievance(index - 1);
        }

        showGrievance(0);
    </script>
</body>
</html>