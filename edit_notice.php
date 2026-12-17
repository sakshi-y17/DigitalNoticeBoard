<?php
require_once __DIR__ . '/bootstrap.php';
require_admin();

$notice_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$notice_title = "";
$notice_content = "";
$current_cat = "General"; // Default
$is_checked = ""; 

if ($notice_id > 0) {
    try {
        $conn = db_connection();
    } catch (mysqli_sql_exception $exception) {
        http_response_code(500);
        exit('The notice board database is unavailable.');
    }

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("SELECT title, content, is_pinned FROM notices WHERE id = ?");
        $stmt->bind_param("i", $notice_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $notice_title = $row['title'];
            $is_checked = ($row['is_pinned'] == 1) ? 'checked' : ''; 
            
            // --- LOGIC TO EXTRACT CATEGORY ---
            $full_content = $row['content'];
            $notice_content = $full_content;
            
            // Check for [Category] at the start
            if (preg_match('/^\[(.*?)\]/', $full_content, $matches)) {
                $current_cat = $matches[1]; // Found category (e.g., "Exams")
                // Remove [Category] from the content box
                $notice_content = trim(str_replace("[$current_cat]", "", $full_content));
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Edit Notice - College Digital Notice Board</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>

  <header class="main-header">
    <img src="logo.png" alt="College Logo" class="logo">
    <h1>College Digital Notice Board - Computer Department</h1>
    <button id="dark-mode-toggle" type="button" title="Toggle dark mode" aria-label="Toggle dark mode"></button>
  </header>

  <main>
    <div class="home-button-container">
        <a href="admin_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
    </div>

    <form class="form-card" action="api.php" method="POST">
      <h2>Edit Notice (ID: <?php echo $notice_id; ?>)</h2>
      
      <label for="title">Notice Title:</label>
      <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($notice_title, ENT_QUOTES, 'UTF-8'); ?>" maxlength="255" required>

      <label for="category">Category:</label>
      <select id="category" name="category">
          <option value="General" <?php if($current_cat == 'General') echo 'selected'; ?>>General</option>
          <option value="Exams" <?php if($current_cat == 'Exams') echo 'selected'; ?>>Exams</option>
          <option value="Events" <?php if($current_cat == 'Events') echo 'selected'; ?>>Events</option>
          <option value="Holidays" <?php if($current_cat == 'Holidays') echo 'selected'; ?>>Holidays</option>
      </select>

      <label for="message">Notice Content:</label>
      <textarea id="message" name="message" maxlength="1000" required><?php echo htmlspecialchars($notice_content, ENT_QUOTES, 'UTF-8'); ?></textarea>

      <div class="checkbox-container">
        <input type="checkbox" id="is_pinned" name="is_pinned" value="1" <?php echo $is_checked; ?>>
        <label for="is_pinned">Mark as Important (Pin to Top)</label>
      </div>

      <input type="hidden" name="action" value="update"> 
      <input type="hidden" name="notice_id" value="<?php echo $notice_id; ?>"> 
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

      <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
  </main>

  <footer class="main-footer">
    <p>© <?php echo date('Y'); ?> College Digital Notice Board</p>
  </footer>

  <script src="darkmode.js"></script>
</body>
</html>
