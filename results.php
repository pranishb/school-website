<?php
/**
 * Check Results Page
 * Allows students to search and view their exam results using roll number and class
 */

// Include database connection
include 'includes/db.php';

// Initialize results variable - will store student results if found
$results = null;

// CHECK IF SEARCH FORM WAS SUBMITTED
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get roll number from form input
    $roll_number = $_POST['roll_number'];
    
    // Get class from form input
    $class = $_POST['class'];

    // SQL QUERY TO SEARCH FOR RESULTS
    // Joins results table with students table to get student name and results
    // WARNING: This uses direct SQL (vulnerable to SQL injection). Use prepared statements for security.
    $sql = "SELECT s.name, r.subject, r.marks, r.grade FROM results r JOIN students s ON r.student_id = s.id WHERE s.roll_number = '$roll_number' AND s.class = '$class'";
    
    // Execute the query
    $result = $conn->query($sql);

    // CHECK IF RESULTS WERE FOUND
    if ($result->num_rows > 0) {
        // Convert result rows into an associative array for easy access
        $results = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        // If no results found, set message
        $message = "No results found for the given details.";
    }
}
?>
<?php 
// Include header template (contains HTML opening tags and navigation menu)
include 'includes/header.php'; 
?>

        <!-- PAGE HEADING -->
        <h2>Check Your Result</h2>
        
        <!-- SEARCH FORM -->
        <form action="results.php" method="post" class="admission-form">
            <!-- ROLL NUMBER INPUT -->
            <div class="form-group">
                <label for="roll_number">Roll Number:</label>
                <!-- Text input for student roll number (required) -->
                <input type="text" id="roll_number" name="roll_number" required>
            </div>
            
            <!-- CLASS INPUT -->
            <div class="form-group">
                <label for="class">Class:</label>
                <!-- Text input for student class (required) -->
                <input type="text" id="class" name="class" required>
            </div>
            
            <!-- SEARCH BUTTON -->
            <div class="form-group">
                <!-- Submit button to search for results -->
                <input type="submit" value="Check Result">
            </div>
        </form>

        <!-- DISPLAY ERROR MESSAGE IF NO RESULTS FOUND -->
        <?php if (isset($message)): ?>
            <!-- Show "no results found" message -->
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <!-- DISPLAY RESULTS TABLE IF FOUND -->
        <?php if ($results): ?>
            <!-- Heading with student name -->
            <h3>Results for <?php echo $results[0]['name']; ?></h3>
            
            <!-- RESULTS TABLE -->
            <table class="results-table">
                <!-- TABLE HEADER -->
                <thead>
                    <tr>
                        <!-- Subject column header -->
                        <th>Subject</th>
                        <!-- Marks column header -->
                        <th>Marks</th>
                        <!-- Grade column header -->
                        <th>Grade</th>
                    </tr>
                </thead>
                
                <!-- TABLE BODY - displays each result -->
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <!-- Subject name -->
                            <td><?php echo $row['subject']; ?></td>
                            <!-- Marks obtained -->
                            <td><?php echo $row['marks']; ?></td>
                            <!-- Grade achieved -->
                            <td><?php echo $row['grade']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
<?php 
// Include footer template (contains closing tags and JavaScript links)
include 'includes/footer.php'; 
?>