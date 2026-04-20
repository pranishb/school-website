<?php
/**
 * Admission Form Page
 * Allows parents to submit student admission applications
 */

// Include database connection
include 'includes/db.php';

// Initialize message variable to display success or error messages
$message = '';

// CHECK IF FORM WAS SUBMITTED
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data from POST request
    $student_name = $_POST['student_name'];
    $parent_name = $_POST['parent_name'];
    $parent_phone = $_POST['parent_phone'];
    $previous_school = $_POST['previous_school'];

    // INSERT DATA INTO DATABASE
    // SQL query to insert new admission record into admissions table
    // WARNING: This uses direct SQL (vulnerable to SQL injection). Use prepared statements for security.
    $sql = "INSERT INTO admissions (student_name, parent_name, parent_phone, previous_school) VALUES ('$student_name', '$parent_name', '$parent_phone', '$previous_school')";

    // Try to execute the query
    if ($conn->query($sql) === TRUE) {
        // If successful, set success message
        $message = "Application submitted successfully!";
    } else {
        // If error, display error message
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<?php 
// Include header template (contains HTML opening tags and navigation menu)
include 'includes/header.php'; 
?>

        <!-- PAGE HEADING -->
        <h2>Admission Form</h2>
        
        <!-- DISPLAY MESSAGE if form was submitted -->
        <?php if($message): ?>
            <!-- Show success or error message in a styled paragraph -->
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <!-- ADMISSION FORM -->
        <form action="admission.php" method="post" class="admission-form">
            <!-- STUDENT NAME INPUT -->
            <div class="form-group">
                <label for="student_name">Student Name:</label>
                <!-- Text input field for student name (required field) -->
                <input type="text" id="student_name" name="student_name" required>
            </div>
            
            <!-- PARENT NAME INPUT -->
            <div class="form-group">
                <label for="parent_name">Parent Name:</label>
                <!-- Text input field for parent/guardian name (required field) -->
                <input type="text" id="parent_name" name="parent_name" required>
            </div>
            
            <!-- PARENT PHONE INPUT -->
            <div class="form-group">
                <label for="parent_phone">Parent Phone:</label>
                <!-- Text input field for parent contact number (required field) -->
                <input type="text" id="parent_phone" name="parent_phone" required>
            </div>
            
            <!-- PREVIOUS SCHOOL INPUT -->
            <div class="form-group">
                <label for="previous_school">Previous School (if any):</label>
                <!-- Text input field for previous school name (optional field) -->
                <input type="text" id="previous_school" name="previous_school">
            </div>
            
            <!-- SUBMIT BUTTON -->
            <div class="form-group">
                <!-- Button to submit the form -->
                <input type="submit" value="Submit Application">
            </div>
        </form>
<?php 
// Include footer template (contains closing tags and JavaScript links)
include 'includes/footer.php'; 
?>