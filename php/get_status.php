<?php
// php/get_status.php
require_once 'config.php';

if (isset($_GET['email'])) {
    $email = htmlspecialchars($_GET['email']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($registrations) {
            foreach ($registrations as $row) {
                echo "
                <div class='glass' style='padding: 1.5rem; border-top: 4px solid var(--primary); display: flex; flex-direction: column; justify-content: space-between;'>
                    <div>
                        <div style='display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;'>
                            <h3 style='color: var(--primary); font-size: 1.2rem; margin:0;'>{$row['selected_sport']}</h3>
                            <span style='font-size: 0.7rem; color: var(--text-muted);'>" . date('d M, Y', strtotime($row['registration_date'])) . "</span>
                        </div>
                        <p style='margin-bottom: 0.5rem;'>Status: <span style='font-weight:bold; color: " . ($row['payment_status'] == 'Completed' ? 'var(--primary)' : '#fbbf24') . ";'>{$row['payment_status']}</span></p>
                        <p style='font-size: 0.9rem;'><strong>{$row['full_name']}</strong></p>
                    </div>
                    <div style='margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.05);'>
                        <p style='font-size: 0.8rem; color: var(--text-muted);'>College: {$row['college_name']}</p>
                    </div>
                </div>";
            }
        } else {
            echo "<p style='text-align:center;'>No registrations found for this email.</p>";
        }
    } catch(PDOException $e) {
        echo "<p style='color:red;'>Error fetching status.</p>";
    }
}
?>
