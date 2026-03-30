<?php
/**
 * Requirements Analysis - Diagrams for Current Technical Situation
 * This application provides comprehensive visualization of system architecture
 */

// Get current diagram view from URL parameter
$view = isset($_GET['view']) ? $_GET['view'] : 'context';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Requirements Analysis - Technical Diagrams</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <!-- Navigation Header -->
    <header class="header">
        <div class="container">
            <h1 class="header-title">📊 Requirements Analysis</h1>
            <p class="header-subtitle">Technical System Diagrams & Documentation</p>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="?view=context" class="nav-link <?php echo $view === 'context' ? 'active' : ''; ?>">
                        📍 Context Diagram
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?view=dfd" class="nav-link <?php echo $view === 'dfd' ? 'active' : ''; ?>">
                        🔄 Data Flow Diagram
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?view=child" class="nav-link <?php echo $view === 'child' ? 'active' : ''; ?>">
                        📈 Child Diagrams
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?view=documentation" class="nav-link <?php echo $view === 'documentation' ? 'active' : ''; ?>">
                        📄 Documentation
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php
                // Include the appropriate diagram file based on view
                switch ($view) {
                    case 'dfd':
                        include 'includes/dfd.php';
                        break;
                    case 'child':
                        include 'includes/child_diagrams.php';
                        break;
                    case 'documentation':
                        include 'includes/documentation.php';
                        break;
                    case 'context':
                    default:
                        include 'includes/context_diagram.php';
                        break;
                }
            ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Requirements Analysis System | Technical Documentation</p>
        </div>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>
