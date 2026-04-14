<?php 
require_once '../includes/db_connect.php';
include 'includes/header.php'; 
include 'includes/sidebar.php'; 

// Fetch Activities
$stmt = $pdo->query("SELECT * FROM activities WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$activities = $stmt->fetchAll();
?>
<script>
    document.getElementById('page-title').innerText = 'Upcoming Activities';
    document.getElementById('page-subtitle').innerText = 'Don\'t miss out on these exciting campus events.';
    document.getElementById('page-icon').innerHTML = '<i class="fas fa-calendar-days"></i>';
</script>

<div class="max-w-7xl mx-auto px-3 sm:px-5 py-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php if(empty($activities)): ?>
            <div class="col-span-full post-card p-12 text-center shadow-sm rounded-lg bg-gray-100 border border-green-400">
                <div class="w-20 h-20 bg-green-200 rounded-full flex items-center justify-center mx-auto mb-6 text-green-900">
                    <i class="fas fa-calendar-times text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-green-900 tracking-tight">No upcoming events</h3>
                <p class="text-green-900 text-sm mt-2">The calendar is currently empty. Check back later!</p>
            </div>
        <?php else: ?>
            <?php foreach($activities as $row): 
                $date = strtotime($row['event_date']);
                $day = date('d', $date);
                $month = date('M', $date);
                $year = date('Y', $date);
            ?>
                <div class="post-card group overflow-hidden hover:shadow-md transition-all duration-300 rounded-xl border border-green-400 bg-gray-100">

                    <!-- Event Header -->
                    <div class="p-6 flex items-center space-x-4 border-b border-green-400">
                        <div class="w-14 h-14 bg-green-500 rounded-lg flex flex-col items-center justify-center text-green-900">
                            <span class="text-lg font-bold"><?php echo $day; ?></span>
                            <span class="text-[10px] uppercase font-bold"><?php echo $month; ?></span>
                        </div>
                        <div>
                            <h4 class="text-green-900 font-bold text-lg"><?php echo htmlspecialchars($row['event_name']); ?></h4>
                            <p class="text-green-900 text-xs font-bold"><?php echo $year; ?></p>
                        </div>
                    </div>

                    <!-- Event Details -->
                    <div class="p-6 bg-gray-50">
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="mt-1 p-2 bg-green-200 rounded-lg text-green-900">
                                    <i class="fas fa-location-dot text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-green-900 uppercase tracking-widest">Where</p>
                                    <p class="text-sm font-bold text-green-900"><?php echo htmlspecialchars($row['location'] ?: 'Campus Grounds'); ?></p>
                                </div>
                            </div>
                            
                            <?php if($row['description']): ?>
                                <div class="pt-4 border-t border-green-300">
                                    <p class="text-[10px] font-bold text-green-900 uppercase tracking-widest mb-2">About</p>
                                    <p class="text-sm text-green-900 leading-relaxed italic">
                                        "<?php echo htmlspecialchars($row['description']); ?>"
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button class="mt-8 w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300">
                            Interested
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>