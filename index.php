<?php 
require_once 'includes/db_connect.php';

// Fetch Counts
$students_count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$announcements_count = $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
$events_count = $pdo->query("SELECT COUNT(*) FROM activities WHERE event_date >= CURDATE()")->fetchColumn();
$violations_count = $pdo->query("SELECT COUNT(*) FROM violations")->fetchColumn();
// Fetch Recent Announcements
$recent_announcements = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 2")->fetchAll();

// Fetch Calendar Preview
$calendar_preview = $pdo->query("SELECT * FROM activities WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3")->fetchAll();

include 'includes/header.php'; 
?>
<?php include 'includes/sidebar.php'; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Card 1 -->
    <div class="bg-white p-6 rounded-xl border border-green-100 shadow-sm">
        <div class="flex items-center">
            <div class="p-3 bg-emerald-50 rounded-lg text-green-700 mr-4">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-green-700 font-medium">Total Students</p>
                <h3 class="text-2xl font-bold text-green-700"><?php echo number_format($students_count); ?></h3>
            </div>
        </div>
    </div>
    <!-- Stat Card 2 -->
    <div class="bg-white p-6 rounded-xl border border-green-100 shadow-sm">
        <div class="flex items-center">
            <div class="p-3 bg-emerald-50 rounded-lg text-green-600 mr-4">
                <i class="fas fa-bullhorn text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-green-700 font-medium">Announcements</p>
                <h3 class="text-2xl font-bold text-green-700"><?php echo number_format($announcements_count); ?></h3>
            </div>
        </div>
    </div>
    <!-- Stat Card 3 -->
    <div class="bg-white p-6 rounded-xl border border-green-100 shadow-sm">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-lg text-yellow-800 mr-4">
                <i class="fas fa-calendar-check text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-green-700 font-medium">Upcoming Events</p>
                <h3 class="text-2xl font-bold text-green-700"><?php echo number_format($events_count); ?></h3>
            </div>
        </div>
    </div>
    <!-- Stat Card 4 -->
    <div class="bg-white p-6 rounded-xl border border-green-100 shadow-sm">
        <div class="flex items-center">
            <div class="p-3 bg-red-100 rounded-lg text-red-600 mr-4">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-green-700 font-medium">Active Violations</p>
                <h3 class="text-2xl font-bold text-green-700"><?php echo number_format($violations_count); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Announcements -->
    <div class="bg-gray-50 rounded-xl border border-green-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-green-100 flex justify-between items-center">
            <h3 class="font-bold text-green-700">Recent Announcements</h3>
            <a href="announcements.php" class="text-sm text-green-700 hover:text-green-700 hover:underline">View all</a>
        </div>
        <div class="p-6 space-y-4">
            <?php if(empty($recent_announcements)): ?>
                <p class="text-green-700 text-sm italic">No recent announcements.</p>
            <?php else: ?>
                <?php foreach($recent_announcements as $row): ?>
                    <div class="flex items-start pb-4 border-b border-green-100"> 
                        <div class="bg-green-50 text-green-700 p-2 rounded-md mr-4 text-xs font-bold w-12 text-center uppercase"> <!-- announcement date box -->
                            <?php echo date('M', strtotime($row['created_at'])); ?><br><?php echo date('d', strtotime($row['created_at'])); ?>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-700"><?php echo htmlspecialchars($row['title']); ?></h4>
                            <p class="text-sm text-green-700 line-clamp-2"><?php echo htmlspecialchars($row['content']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Calendar Preview -->
    <div class="bg-gray-50 rounded-xl border border-green-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-green-100 flex justify-between items-center">
            <h3 class="font-bold text-green-700">Calendar of Activities</h3>
            <a href="calendar.php" class="text-sm text-green-700 hover:text-green-700">Full calendar</a>
        </div>
        <div class="p-6">
            <?php if(empty($calendar_preview)): ?>
                <p class="text-green-700 text-sm italic">No upcoming events.</p>
            <?php else: ?>
                <ul class="space-y-4">
                    <?php foreach($calendar_preview as $row): ?>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-700 rounded-full mr-3"></span> <!-- calendar bullet-->
                            <span class="text-sm text-green-700 flex-1"><?php echo htmlspecialchars($row['event_name']); ?></span>
                            <span class="text-xs text-green-700"><?php echo date('M d', strtotime($row['event_date'])); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
