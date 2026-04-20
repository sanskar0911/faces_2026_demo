<?php
// php/get_events.php
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY sport_name ASC");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Map sport names to high-quality Unsplash images for a premium look
    $image_map = [
        'Football' => 'images/football.jpg', // Local image
        'Cricket' => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?auto=format&fit=crop&w=800&q=80',
        'Basketball' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=800&q=80',
        'Badminton' => 'https://images.unsplash.com/photo-1626225967045-9410f1c67001?auto=format&fit=crop&w=800&q=80',
        'Volleyball' => 'https://images.unsplash.com/photo-1592656094267-764a4515571a?auto=format&fit=crop&w=800&q=80',
        'Table Tennis' => 'https://images.unsplash.com/photo-1534158914592-062992fbe900?auto=format&fit=crop&w=800&q=80',
        'Chess' => 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?auto=format&fit=crop&w=800&q=80',
        'Athletics' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=80'
    ];

    if ($events) {
        foreach ($events as $event) {
            $image = isset($image_map[$event['sport_name']]) ? $image_map[$event['sport_name']] : 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=800&q=80';
            
            echo "
            <div class='event-card glass'>
                <img src='{$image}' alt='{$event['sport_name']}'>
                <div class='event-content'>
                    <h3>{$event['sport_name']}</h3>
                    <p style='color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;'>{$event['description']}</p>
                    
                    <div class='event-details' style='margin: 1rem 0; padding: 1.2rem; background: rgba(255,255,255,0.03); border-radius: 12px; font-size: 0.85rem; border: 1px solid var(--glass-border);'>
                        <div style='display:flex; justify-content:space-between; margin-bottom: 0.6rem;'>
                            <span style='color: var(--text-muted);'>Venue</span>
                            <span style='font-weight:600; color:var(--primary);'>" . ($event['venue'] ?? 'TBD') . "</span>
                        </div>
                        <div style='display:flex; justify-content:space-between; margin-bottom: 0.6rem;'>
                            <span style='color: var(--text-muted);'>Team Size</span>
                            <span style='font-weight:600;'>{$event['team_size']}</span>
                        </div>
                        <div style='display:flex; justify-content:space-between;'>
                            <span style='color: var(--text-muted);'>Prize Pool</span>
                            <span style='font-weight:600; color:var(--accent);'>" . ($event['prize_pool'] ?? 'TBD') . "</span>
                        </div>
                    </div>

                    <div style='margin-top: 1.5rem;'>
                        <a href='register.html?sport=" . urlencode($event['sport_name']) . "' class='btn-primary' style='width: 100%; display: block; text-align:center;'>Register Now</a>
                    </div>
                </div>
            </div>";
        }
    } else {
        echo "<p style='text-align:center; grid-column: 1/-1;'>No events found in the database.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error loading events: " . $e->getMessage() . "</p>";
}
?>
