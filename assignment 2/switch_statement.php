<?php
// Course to Student Type Classifier

// Example course - You can change this to test (e.g., "BSc IT", "BBA", "LLB", etc.)
$course = "BSc IT";

// Convert input to uppercase to make it case-insensitive (optional)
$course = strtoupper($course);

// Determine student type based on course
switch ($course) {
    case "BSC IT":
        echo "Technology Student";
        break;

    case "BBA":
        echo "Business Student";
        break;

    case "LLB":
        echo "Law Student";
        break;

    case "BED":
        echo "Education Student";
        break;

    case "BSC NURSING":
        echo "Health Science Student";
        break;

    default:
        echo "Invalid course entry. Please enter a valid course.";
        break;
}
?>
