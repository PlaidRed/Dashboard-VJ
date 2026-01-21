<?php
require_once 'include/Database.php';

echo "<h2>P R U E B A  &ensp;C O N E X I O N</h2>";
echo "<hr>";

// Create database instance
$database = new Database();

// Attempt to get connection
$conn = $database->getConnection();

if ($conn !== null) {
    echo "<p style='color: green;'> Ta buena la conexion </p>";
    
    // Test query to check if table exist
    try {
        $query = "SHOW TABLES";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<p><strong>Tablas encontradas:</strong></p>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>";
        }
        echo "</ul>";
        
        // Check if our required tables exist
        $requiredTables = ['users'];
        $missingTables = array_diff($requiredTables, $tables);
        
        if (empty($missingTables)) {
            echo "<p style='color: green;'> Se encontraron todas las tablas</p>";
        } else {
            echo "<p style='color: orange;'> Faltan estas tablas: " . implode(', ', $missingTables) . "</p>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'> Error checking tables: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    
    // Display connection info
    echo "<hr>";
    echo "<p><strong>Detalles de conexion:</strong></p>";
    echo "<ul>";
    echo "<li>Driver: " . $conn->getAttribute(PDO::ATTR_DRIVER_NAME) . "</li>";
    echo "<li>Version servidor: " . $conn->getAttribute(PDO::ATTR_SERVER_VERSION) . "</li>";
    echo "<li>Status conexion: Active</li>";
    echo "</ul>";
    
} else {
    echo "<p style='color: red;'> Fallo la conexion</p>";
}

// Clean up
$database->closeConnection();
echo "<hr>";
echo "<p>Conexion cerrada.</p>";

?>