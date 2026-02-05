<?php
include('../includes/db.php');

$student_id = $_POST['student_id'];
$subject_id = $_POST['subject_id'];
$marks = $_POST['marks'];
$exam_type = $_POST['exam_type']; // e.g., 'Mid Term', 'Final', 'Quiz'

// Check if marks already assigned to prevent duplicates
$check = mysqli_query($conn, "SELECT * FROM marks WHERE student_id='$student_id' AND subject_id='$subject_id' AND exam_type='$exam_type'");

if (mysqli_num_rows($check) > 0) {
    // Update if already exists
    mysqli_query($conn, "UPDATE marks SET marks='$marks' WHERE student_id='$student_id' AND subject_id='$subject_id' AND exam_type='$exam_type'");
    header("Location: ../teacher/assign_marks.php?msg=updated");
} else {
    // Insert new entry
    $query = "INSERT INTO marks (student_id, subject_id, marks, exam_type) VALUES ('$student_id', '$subject_id', '$marks', '$exam_type')";
    mysqli_query($conn, $query);
    header("Location: ../teacher/assign_marks.php?msg=added");
}
?>
