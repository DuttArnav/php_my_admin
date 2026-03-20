<?php
// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to student_database successfully!";

// ============================================
// INSERT - Add new student record
// ============================================
function insertStudent($conn, $student_id, $name, $record, $gender) {
    $sql = "INSERT INTO students (Student, Name, Record, gender) 
            VALUES ('$student_id', '$name', '$record', '$gender')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        return true;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        return false;
    }
}

// ============================================
// FETCH - Get all students
// ============================================
function getAllStudents($conn) {
    $sql = "SELECT id, Student, Name, Record, gender FROM students";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $students = array();
        while($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        return $students;
    } else {
        return array();
    }
}

// ============================================
// FETCH - Get single student by ID
// ============================================
function getStudentById($conn, $id) {
    $sql = "SELECT id, Student, Name, Record, gender FROM students WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

// ============================================
// UPDATE - Modify student record
// ============================================
function updateStudent($conn, $id, $student_id, $name, $record, $gender) {
    $sql = "UPDATE students SET Student='$student_id', Name='$name', Record='$record', gender='$gender' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
        return true;
    } else {
        echo "Error updating record: " . $conn->error;
        return false;
    }
}

// ============================================
// DELETE - Remove student record
// ============================================
function deleteStudent($conn, $id) {
    $sql = "DELETE FROM students WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
        return true;
    } else {
        echo "Error deleting record: " . $conn->error;
        return false;
    }
}

?>
