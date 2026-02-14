<?php
// app/controllers/MainController.php

require_once '../app/models/ResumeModel.php';
require_once '../app/config/Database.php'; // Include our new DB connection

class MainController {
    
    public function index() {
        $resumeModel = new ResumeModel();
        
        $profile = $resumeModel->getProfile();
        $experience = $resumeModel->getExperience();
        $skills = $resumeModel->getSkills();
        $projects = $resumeModel->getProjects(); 
        
        require_once '../app/views/home.php';
    }

    public function submitContact() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = htmlspecialchars(trim($_POST['name'] ?? ''));
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
            $message = htmlspecialchars(trim($_POST['message'] ?? ''));

            if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                
                // 1. Get the database connection
                $database = new Database();
                $db = $database->getConnection();

                if ($db) {
                    // 2. Prepare the SQL statement to prevent SQL Injection attacks
                    $query = "INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)";
                    $stmt = $db->prepare($query);

                    // 3. Bind our clean data to the SQL statement
                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':message', $message);

                    // 4. Execute the query
                    if ($stmt->execute()) {
                        header("Location: index.php?page=home&status=success#contact");
                        exit;
                    }
                }
            } 
            
            // If validation fails or DB fails, redirect with error
            header("Location: index.php?page=home&status=error#contact");
            exit;
        }
    }
}
?>