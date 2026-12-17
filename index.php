<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$searchTerm = trim((string) ($_GET['search'] ?? ''));
$selectedCategory = (string) ($_GET['category'] ?? '');
$categories = ['Exams', 'Events', 'Holidays'];
if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $selectedCategory = '';
}

$tickerNotices = [];
$notices = [];
$databaseAvailable = true;

try {
    $conn = db_connection();

    $tickerResult = $conn->query('SELECT title FROM notices WHERE is_pinned = 1 ORDER BY created_at DESC');
    $tickerNotices = $tickerResult->fetch_all(MYSQLI_ASSOC);

    $sql = 'SELECT id, title, content, created_at, is_pinned FROM notices';
    $conditions = [];
    $params = [];
    $types = '';

    if ($selectedCategory !== '') {
        $conditions[] = 'content LIKE ?';
        $params[] = '[' . $selectedCategory . ']%';
        $types .= 's';
    }
    if ($searchTerm !== '') {
        $conditions[] = '(title LIKE ? OR content LIKE ?)';
        $params[] = '%' . $searchTerm . '%';
        $params[] = '%' . $searchTerm . '%';
        $types .= 'ss';
    }
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY is_pinned DESC, created_at DESC';

    $statement = $conn->prepare($sql);
    if ($params) {
        $statement->bind_param($types, ...$params);
    }
    $statement->execute();
    $notices = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (mysqli_sql_exception $exception) {
    $databaseAvailable = false;
}

function notice_category(string $content): array
{
    if (preg_match('/^\[(Exams|Events|Holidays|General)\]\s*/', $content, $matches)) {
        return [$matches[1], preg_replace('/^\[(?:Exams|Events|Holidays|General)\]\s*/', '', $content)];
    }

    return ['General', $content];
}

function category_class(string $category): string
{
    return match ($category) {
        'Exams' => 'cat-exam',
        'Events' => 'cat-event',
        'Holidays' => 'cat-holiday',
        default => 'cat-general',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="College Digital Notice Board — campus announcements, events, holidays, and examination updates.">
  <title>College Digital Notice Board</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
  <header class="main-header">
    <a href="index.php" class="brand-link" aria-label="College Digital Notice Board home">
      <img src="logo.png" alt="College logo" class="logo">
      <h1>College Digital Notice Board <span>Computer Department</span></h1>
    </a>
    <button id="dark-mode-toggle" type="button" title="Toggle dark mode" aria-label="Toggle dark mode"></button>
  </header>

  <main>
    <?php if ($tickerNotices): ?>
      <section class="ticker-wrap" aria-label="Important announcements">
        <div class="ticker" aria-live="polite">
          <?php foreach ($tickerNotices as $tickerNotice): ?>
            <span class="ticker-item">📢 <?php echo htmlspecialchars($tickerNotice['title'], ENT_QUOTES, 'UTF-8'); ?></span>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <section class="notice-list-container" aria-labelledby="announcements-heading">
      <?php if (($_GET['msg'] ?? '') === 'logout'): ?>
        <p class="status-message" role="status">You have been signed out securely.</p>
      <?php endif; ?>

      <form action="index.php" method="GET" class="search-container" role="search">
        <?php if ($selectedCategory !== ''): ?>
          <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategory, ENT_QUOTES, 'UTF-8'); ?>">
        <?php endif; ?>
        <label class="sr-only" for="search-input">Search announcements</label>
        <input type="search" id="search-input" name="search" placeholder="Search announcements..." autocomplete="off" maxlength="100" value="<?php echo htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit" class="btn btn-primary search-btn">Search</button>
      </form>

      <nav class="filter-nav" aria-label="Notice categories">
        <a href="index.php" class="btn btn-primary <?php echo $selectedCategory === '' ? 'is-active' : ''; ?>">All notices</a>
        <?php foreach ($categories as $category): ?>
          <a href="index.php?category=<?php echo urlencode($category); ?>" class="btn btn-primary <?php echo $selectedCategory === $category ? 'is-active' : ''; ?>"><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
      </nav>

      <div class="section-heading">
        <div>
          <p class="eyebrow">Campus updates</p>
          <h2 id="announcements-heading" class="page-title">Latest announcements</h2>
        </div>
        <a href="admin_login.php" class="admin-link">Admin access →</a>
      </div>

      <?php if ($searchTerm !== ''): ?>
        <p class="search-summary" role="status">
          Results for <strong>“<?php echo htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8'); ?>”</strong>
          <a href="<?php echo $selectedCategory === '' ? 'index.php' : 'index.php?category=' . urlencode($selectedCategory); ?>">Clear search</a>
        </p>
      <?php endif; ?>

      <div id="notice-container" aria-live="polite">
        <?php if (!$databaseAvailable): ?>
          <article class="notice-card empty-state">
            <h3>Notice board is temporarily unavailable</h3>
            <p>Please try again shortly.</p>
          </article>
        <?php elseif (!$notices): ?>
          <article class="notice-card empty-state">
            <h3>No announcements found</h3>
            <p>Try a different search or category.</p>
          </article>
        <?php else: ?>
          <?php foreach ($notices as $notice): ?>
            <?php
              [$category, $content] = notice_category($notice['content']);
              $createdAt = new DateTimeImmutable($notice['created_at']);
              $ageInHours = max(0, (time() - $createdAt->getTimestamp()) / 3600);
              $isNew = $ageInHours < 24;
            ?>
            <article class="notice-card <?php echo (int) $notice['is_pinned'] === 1 ? 'pinned' : ''; ?>">
              <div class="notice-card-heading">
                <span class="category-badge <?php echo category_class($category); ?>"><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php if ((int) $notice['is_pinned'] === 1): ?><span class="pinned-label">Pinned</span><?php endif; ?>
              </div>
              <h3>
                <?php echo htmlspecialchars($notice['title'], ENT_QUOTES, 'UTF-8'); ?>
                <?php if ($ageInHours < 1): ?><span class="pulse-badge">JUST NOW</span>
                <?php elseif ($isNew): ?><span class="new-badge">NEW</span><?php endif; ?>
              </h3>
              <p class="notice-content"><?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="card-footer-line">
                <time datetime="<?php echo htmlspecialchars($createdAt->format(DateTimeInterface::ATOM), ENT_QUOTES, 'UTF-8'); ?>">Posted <?php echo htmlspecialchars($createdAt->format('d M Y, h:i A'), ENT_QUOTES, 'UTF-8'); ?></time>
                <button type="button" class="print-btn" aria-label="Print <?php echo htmlspecialchars($notice['title'], ENT_QUOTES, 'UTF-8'); ?>">Print notice</button>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="main-footer">
    <p>© <?php echo date('Y'); ?> College Digital Notice Board</p>
  </footer>

  <button id="back-to-top-btn" type="button" title="Back to top" aria-label="Back to top">↑</button>
  <script src="script.js" defer></script>
  <script src="darkmode.js" defer></script>
</body>
</html>
