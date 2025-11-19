<?php
header('Content-Type: application/json');
require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

function logAction($mysqli, $action, $incident_id, $user = 'Anonyme', $description = '') {
    $stmt = $mysqli->prepare("INSERT INTO logs (action, incident_id, user, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $action, $incident_id, $user, $description);
    $stmt->execute();
}

if ($action === 'add') {
    $stmt = $mysqli->prepare("INSERT INTO incidents (incident_id, date_incident, location, type_incident, severity, description, reporter, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Nouveau')");
    $incident_id = 'SMMC-' . time();
    $stmt->bind_param("sssssss", $incident_id, $data['date'], $data['location'], $data['type'], $data['severity'], $data['description'], $data['reporter']);
    $success = $stmt->execute();
    if ($success) {
        logAction($mysqli, "Création d'incident", $incident_id, $data['reporter'], "Incident créé avec ID $incident_id");
    }
    echo json_encode(['success' => $success, 'message' => 'Incident déclaré avec succès.']);
}
elseif ($action === 'update') {
    $stmt = $mysqli->prepare("UPDATE incidents SET date_incident=?, location=?, type_incident=?, severity=?, description=?, reporter=? WHERE incident_id=?");
    $stmt->bind_param("sssssss", $data['date'], $data['location'], $data['type'], $data['severity'], $data['description'], $data['reporter'], $data['incident_id']);
    $success = $stmt->execute();
    if ($success) {
        logAction($mysqli, "Modification d'incident", $data['incident_id'], $data['reporter'], "Incident modifié ID ".$data['incident_id']);
    }
    echo json_encode(['success' => $success, 'message' => 'Incident mis à jour avec succès.']);
}
elseif ($action === 'delete') {
    $stmt = $mysqli->prepare("DELETE FROM incidents WHERE incident_id=?");
    $stmt->bind_param("s", $data['incident_id']);
    $success = $stmt->execute();
    if ($success) {
        logAction($mysqli, "Suppression d'incident", $data['incident_id'], 'Anonyme', "Incident supprimé ID ".$data['incident_id']);
    }
    echo json_encode(['success' => $success, 'message' => 'Incident supprimé avec succès.']);
}
elseif ($action === 'fetch') {
    $result = $mysqli->query("SELECT * FROM incidents ORDER BY created_at DESC");
    $incidents = [];
    while ($row = $result->fetch_assoc()) {
        $incidents[] = $row;
    }
    echo json_encode(['success' => true, 'incidents' => $incidents]);
}
elseif ($action === 'fetch_logs') {
    $result = $mysqli->query("SELECT * FROM logs ORDER BY created_at DESC LIMIT 50");
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    echo json_encode(['success' => true, 'logs' => $logs]);
}
else {
    echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
}
?>
