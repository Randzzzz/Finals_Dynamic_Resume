<?php
require_once 'database.php';
header('Content-Type: application/json');

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);

if (!$input || !is_array($input)) {
    $input = $_POST;
}
$action = $input['action'] ?? null;
if (!$action) {
    $action = $_GET['action'] ?? null;
}

// Helper function to require session user
function requireUser() {
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    return $user_id;
}

if ($action === 'register') {
    $username = $input['username'] ;
    $first_name = $input['first_name'];
    $last_name = $input['last_name'];
    $password = $input['password'] ;
    $confirm_password = $input['confirm_password'] ;
    $verification_code = $input['verification_code'];
    

    if (empty($username) || empty($first_name) || empty($last_name) || empty($password) || empty($verification_code)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required.'
        ]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Username already exists.'
        ]);
        exit;
    }

    if (strlen($password) < 8) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Password must be at least 8 characters long.'
        ]);
        exit;
    }

    if ($password !== $confirm_password) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Passwords do not match.'
        ]);
        exit;
    }

    if ($verification_code !== 'code123') {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid verification code.'
        ]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, first_name, last_name, password) VALUES (?, ?, ?, ?)");
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $stmt->execute([$username, $first_name, $last_name, $hashed_password]);
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully.'
        ]);
        exit;
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
        exit;
    }
}

if ($action === 'login') {
    $username = $input['username'];
    $password = $input['password'];

    if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false,'message' => 'Username and password are required.']);
    exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
        exit;
    }

    // Regenerate session id for security
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];

    echo json_encode(['success' => true, 'message' => 'Login successful.']);
    exit;
}

if ($action === 'get_about') {
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (!$user_id) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM about_content WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $content = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($content) {
        echo json_encode(['success' => true, 'data' => $content]);
    } else {
        echo json_encode(['success' => true, 'data' => null]);
    }
    exit;
}

// Projects
if ($action === 'get_projects') {
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT project_id, title, description, link, image_url, date_added FROM projects WHERE user_id = ? ORDER BY date_added DESC");
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'create_project') {
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $title = $input['title'] ?? '';
    $description = $input['description'] ?? '';
    $link = $input['link'] ?? '';
    $image_url = $input['image_url'] ?? '';


    if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../images/projects';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $tmp = $_FILES['image_file']['tmp_name'];
        $orig = basename($_FILES['image_file']['name']);
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        $name = strtolower(pathinfo($orig, PATHINFO_FILENAME));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid image type.']);
            exit;
        }

        $filename = preg_replace('/[^a-z0-9_-]/', '', $name) . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;
        if (move_uploaded_file($tmp, $dest)) {
            $image_url = 'images/projects/' . $filename;
        } else {
            error_log('Failed to move uploaded file');
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO projects (user_id, title, description, link, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $description, $link, $image_url]);
        echo json_encode(['success' => true, 'message' => 'Project created.']);
        exit;
    } catch (Exception $e) {
        error_log('API create_project error: ' . $e->getMessage());
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Server error creating project.']);
        exit;
    }
}

if ($action === 'update_project') {
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $project_id = $input['project_id'] ?? null;
    if (!$project_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing project_id']);
        exit;
    }

    $title = $input['title'] ?? '';
    $description = $input['description'] ?? '';
    $link = $input['link'] ?? '';
    $image_url = $input['image_url'] ?? '';

    if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../images/projects';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $tmp = $_FILES['image_file']['tmp_name'];
        $orig = basename($_FILES['image_file']['name']);
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        $name = strtolower(pathinfo($orig, PATHINFO_FILENAME));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid image type.']);
            exit;
        }

        $filename = preg_replace('/[^a-z0-9_-]/', '', $name) . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;
        if (move_uploaded_file($tmp, $dest)) {
            $image_url = 'images/projects/' . $filename;
        } else {
            error_log('Failed to move uploaded file');
        }
    } else {
        if (!empty($input['existing_image'])) {
            $image_url = $input['existing_image'];
        }
    }

    try {
        $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, link = ?, image_url = ? WHERE project_id = ? AND user_id = ?");
        $stmt->execute([$title, $description, $link, $image_url, $project_id, $user_id]);
        echo json_encode(['success' => true, 'message' => 'Project updated.']);
        exit;
    } catch (Exception $e) {
        error_log('API update_project error: ' . $e->getMessage());
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Server error updating project.']);
        exit;
    }
}

if ($action === 'delete_project') {
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $project_id = $input['project_id'] ?? null;
    if (!$project_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing project_id']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM projects WHERE project_id = ? AND user_id = ?");
        $stmt->execute([$project_id, $user_id]);
        echo json_encode(['success' => true, 'message' => 'Project deleted.']);
        exit;
    } catch (Exception $e) {
        error_log('API delete_project error: ' . $e->getMessage());
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Server error deleting project.']);
        exit;
    }
}

//Skills
if ($action === 'get_technical_skills') {
    $user_id = requireUser();
    $stmt = $pdo->prepare("SELECT tech_id as id, description FROM technical_skills WHERE user_id = ? ORDER BY date_added DESC");
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'create_technical_skill') {
    $user_id = requireUser();
    $description = $input['description'] ?? '';

    try {
        $stmt = $pdo->prepare("INSERT INTO technical_skills (user_id, description) VALUES (?, ?)");
        $stmt->execute([$user_id, $description]);
        echo json_encode(['success' => true, 'message' => 'Technical skill created.']);
        exit;
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Server error creating skill.']);
        exit;
    }
}

if ($action === 'update_technical_skill') {
    $user_id = requireUser();
    $id = $input['id'] ?? null;
    $description = $input['description'] ?? '';

    if (!$id) { http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    }
    try {
        $stmt = $pdo->prepare("UPDATE technical_skills SET description = ? WHERE tech_id = ? AND user_id = ?");
        $stmt->execute([$description, $id, $user_id]);
        echo json_encode(['success' => true, 'message' => 'Technical skill updated.']);
        exit;
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Server error updating skill.']);
        exit;
    }
}

if ($action === 'delete_technical_skill') {
    $user_id = requireUser();
    $id = $input['id'] ?? null;

    if (!$id) { http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    }
    try {
        $stmt = $pdo->prepare("DELETE FROM technical_skills WHERE tech_id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        echo json_encode(['success' => true, 'message' => 'Technical skill deleted.']);
        exit;
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Server error deleting skill.']);
        exit;
    }
}

// Soft skills
if ($action === 'get_soft_skills') {
    $user_id = requireUser();
    $stmt = $pdo->prepare("SELECT soft_id as id, description FROM soft_skills WHERE user_id = ? ORDER BY date_added DESC");
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'create_soft_skill') {
    $user_id = requireUser();
    $description = $input['description'] ?? '';

    try { 
        $stmt = $pdo->prepare("INSERT INTO soft_skills (user_id, description) VALUES (?, ?)"); 
        $stmt->execute([$user_id, $description]); 
        echo json_encode(['success'=>true,'message'=>'Soft skill created.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    }
}

if ($action === 'update_soft_skill') {
    $user_id = requireUser();
    $id = $input['id'] ?? null;
    $description = $input['description'] ?? '';

    if (!$id) { http_response_code(400);
        echo json_encode(['success'=>false,'message'=>'Missing id']);
        exit;
    } try {
        $stmt = $pdo->prepare("UPDATE soft_skills SET description = ? WHERE soft_id = ? AND user_id = ?");
        $stmt->execute([$description, $id, $user_id]);
        echo json_encode(['success'=>true,'message'=>'Soft skill updated.']); 
        exit; 
    } catch(Exception $e){
        http_response_code(400);
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    }
}

if ($action === 'delete_soft_skill') {
    $user_id = requireUser();
    $id = $input['id'] ?? null; 
    if (!$id) { http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    } try { 
        $stmt = $pdo->prepare("DELETE FROM soft_skills WHERE soft_id = ? AND user_id = ?"); 
        $stmt->execute([$id, $user_id]); 
        echo json_encode(['success'=>true,'message'=>'Soft skill deleted.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    }
}

// Languages
if ($action === 'get_languages') {
    $user_id = requireUser();
    $stmt = $pdo->prepare("SELECT language_id as id, description FROM languages WHERE user_id = ? ORDER BY date_added DESC");
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'create_language') {
    $user_id = requireUser();
    $description = $input['description'] ?? ''; 

    try { 
        $stmt = $pdo->prepare("INSERT INTO languages (user_id, description) VALUES (?, ?)"); 
        $stmt->execute([$user_id, $description]); 
        echo json_encode(['success'=>true,'message'=>'Language created.']); 
        exit; 
    } catch(Exception $e){ 

        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    }
}
if ($action === 'update_language') {
    $user_id = requireUser();
    $id = $input['id'] ?? null; 
    $description = $input['description'] ?? ''; 

    if (!$id) { 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    } try { 
        $stmt = $pdo->prepare("UPDATE languages SET description = ? WHERE language_id = ? AND user_id = ?"); 
        $stmt->execute([$description, $id, $user_id]); 
        echo json_encode(['success'=>true,'message'=>'Language updated.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    } 
}

if ($action === 'delete_language') {
    $user_id = requireUser();
    $id = $input['id'] ?? null; 
    if (!$id) { 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    } try { 
        $stmt = $pdo->prepare("DELETE FROM languages WHERE language_id = ? AND user_id = ?"); 
        $stmt->execute([$id, $user_id]); 
        echo json_encode(['success'=>true,'message'=>'Language deleted.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    } 
}

// Certifications
if ($action === 'get_certifications') {
    $user_id = requireUser();
    $stmt = $pdo->prepare("SELECT certificate_id as id, description FROM certifications WHERE user_id = ? ORDER BY date_added DESC");
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

if ($action === 'create_certification') {
    $user_id = requireUser();
    $description = $input['description'] ?? ''; 

    try { 
        $stmt = $pdo->prepare("INSERT INTO certifications (user_id, description) VALUES (?, ?)"); 
        $stmt->execute([$user_id, $description]); 
        echo json_encode(['success'=>true,'message'=>'Certification created.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    } 
}

if ($action === 'update_certification') {
    $user_id = requireUser();
    $id = $input['id'] ?? null; 
    $description = $input['description'] ?? ''; 

    if (!$id) { 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    } try { 
        $stmt = $pdo->prepare("UPDATE certifications SET description = ? WHERE certificate_id = ? AND user_id = ?"); $stmt->execute([$description, $id, $user_id]); 
        echo json_encode(['success'=>true,'message'=>'Certification updated.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    } 
}
if ($action === 'delete_certification') {
    $user_id = requireUser();
    $id = $input['id'] ?? null; 
    
    if (!$id) { 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Missing id']); 
        exit; 
    } try { 
        $stmt = $pdo->prepare("DELETE FROM certifications WHERE certificate_id = ? AND user_id = ?"); 
        $stmt->execute([$id, $user_id]); 
        echo json_encode(['success'=>true,'message'=>'Certification deleted.']); 
        exit; 
    } catch(Exception $e){ 
        http_response_code(400); 
        echo json_encode(['success'=>false,'message'=>'Server error']); 
        exit; 
    } 
}


?>