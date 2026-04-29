<?php
require_once 'auth.php';
redirect_if_not_logged_in();

$pdo = db_connect();

// Pagination settings
$perPage = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

// Get total number of flights
$totalStmt = $pdo->query("SELECT COUNT(*) FROM flights");
$totalFlights = $totalStmt->fetchColumn();
$totalPages = ceil($totalFlights / $perPage);

// Get flights for current page
$stmt = $pdo->prepare("SELECT * FROM flights LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Flight Management System</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
    <link rel='stylesheet' href='style.css'>
</head>
<body>
    <nav class='navbar navbar-expand-lg navbar-dark bg-custom-primary mb-4'>
        <div class='container'>
            <a class='navbar-brand' href='connection.php'>
                <i class='fas fa-plane me-2'></i>Flight Management
            </a>
            <div class='navbar-nav ms-auto'>
                <span class='navbar-text me-3'>Welcome, " . htmlspecialchars($_SESSION['username']) . "</span>
                <a class='nav-link' href='logout.php'><i class='fas fa-sign-out-alt'></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class='container'>
        <div class='d-flex justify-content-between align-items-center mb-4'>
            <h1><i class='fas fa-plane-departure me-2'></i>Flight Schedule</h1>
            <button class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#addFlightModal'>
                <i class='fas fa-plus me-1'></i> Add Flight
            </button>
        </div>

        <!-- Add Flight Modal (same as before) -->
        <!-- ... -->

        <div class='table-responsive'>
            <table class='table table-striped table-hover'>
                <!-- Table headers (same as before) -->
                <!-- ... -->
                <tbody>";

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <!-- Table row content (same as before) -->
            <!-- ... -->
          </tr>";
}

echo "</tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav aria-label='Page navigation'>
            <ul class='pagination justify-content-center mt-4'>";
                
// Previous page link
if ($page > 1) {
    echo "<li class='page-item'><a class='page-link' href='?page=" . ($page - 1) . "'>&laquo; Previous</a></li>";
}

// Page number links
for ($i = 1; $i <= $totalPages; $i++) {
    $active = $i == $page ? ' active' : '';
    echo "<li class='page-item$active'><a class='page-link' href='?page=$i'>$i</a></li>";
}

// Next page link
if ($page < $totalPages) {
    echo "<li class='page-item'><a class='page-link' href='?page=" . ($page + 1) . "'>Next &raquo;</a></li>";
}

echo "</ul>
        </nav>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>";