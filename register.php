<?php
header('Content-Type: application/json');
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        $lname = isset($_POST['lname']) ? trim($_POST['lname']) : '';
        $fname = isset($_POST['fname']) ? trim($_POST['fname']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $adresse = isset($_POST['adresse']) ? trim($_POST['adresse']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    } else {
        $lname = isset($input['lname']) ? trim($input['lname']) : '';
        $fname = isset($input['fname']) ? trim($input['fname']) : '';
        $phone = isset($input['phone']) ? trim($input['phone']) : '';
        $adresse = isset($input['adresse']) ? trim($input['adresse']) : '';
        $email = isset($input['email']) ? trim($input['email']) : '';
    }
    
    if (empty($lname) || empty($fname) || empty($phone) || empty($adresse) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Email invalide']);
        exit;
    }
    
    try {
        $conn = connexionBD();
        $created_at = date('Y-m-d H:i:s');
        $sql = "INSERT INTO users (first_name, last_name, phone, address, email, created_at) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            throw new Exception("Erreur dans la préparation de la requête : " . $conn->error);
        }
        
        $stmt->bind_param("ssssss", $fname, $lname, $phone, $adresse, $email, $created_at);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Inscription réussie !']);
             
        } else {
            throw new Exception("Erreur lors de l'inscription : " . $stmt->error);
        }
        
        $stmt->close();
        $conn->close();
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>
