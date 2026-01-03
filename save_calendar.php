<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['status' => 'error', 'message' => 'Invalid request']));
}

try {
    // Clear old calendar data before saving
    $conn->query("DELETE FROM work_calendar");
    
    if (isset($_POST['calendar'])) {
        $calendar = $_POST['calendar'];
        
        foreach ($calendar as $day => $weeks) {
            foreach ($weeks as $week => $info) {
                $is_working = isset($info['work']) ? 1 : 0;
                $half_type = isset($info['half']) ? $info['half'] : 'Full Day';
                
                // If not working, force Full Day
                if ($is_working == 0) {
                    $half_type = 'Full Day';
                }
                
                $stmt = $conn->prepare(
                    "INSERT INTO work_calendar (day_name, week_no, is_working, half_type) 
                     VALUES (?, ?, ?, ?)"
                );
                
                $stmt->bind_param("ssis", $day, $week, $is_working, $half_type);
                
                if (!$stmt->execute()) {
                    throw new Exception("Failed to insert data: " . $stmt->error);
                }
                
                $stmt->close();
            }
        }
    }
    
    // Also handle half_day toggle if needed
    $half_day = isset($_POST['half_day']) ? 1 : 0;
    
    // You might want to save this to another table or add a column
    // For now, let's just save it in a settings table or log it
    $stmt = $conn->prepare("INSERT INTO calendar_settings (setting_name, setting_value) VALUES ('half_day_enabled', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("ii", $half_day, $half_day);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['status' => 'success', 'message' => 'Calendar saved successfully']);
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
exit;