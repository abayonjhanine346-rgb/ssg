<?php 
require_once 'includes/db_connect.php';

// Handle Edit Activity Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_activity'])) {
    $id = $_POST['id'];
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE activities SET event_name = ?, event_date = ?, location = ?, description = ? WHERE id = ?");
    $stmt->execute([$event_name, $event_date, $location, $description, $id]);
    header("Location: calendar.php?success=edited");
    exit();
}

// Handle Delete Activity Request
if (isset($_GET['delete_activity'])) {
    $id = $_GET['delete_activity'];
    $stmt = $pdo->prepare("DELETE FROM activities WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: calendar.php?success=deleted");
    exit();
}

// Handle Add Activity Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_activity'])) {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO activities (event_name, event_date, location, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$event_name, $event_date, $location, $description]);
    header("Location: calendar.php?success=1");
    exit();
}

// Fetch Activities
$stmt = $pdo->query("SELECT * FROM activities WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$activities = $stmt->fetchAll();

include 'includes/header.php'; 
?>
<script>document.getElementById('page-title').innerText = 'Calendar of Activities';</script>
<?php include 'includes/sidebar.php'; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 bg-white rounded-xl border border-green-400 shadow-sm p-6">
        <h3 class="text-xl font-bold text-green-900 mb-6">Upcoming Activities</h3>
        <div class="space-y-4">
            <?php if(empty($activities)): ?>
                <div class="p-8 text-center text-green-900">No upcoming activities found.</div>
            <?php else: ?>
                <?php foreach($activities as $row): ?>
                    <?php 
                    $date = strtotime($row['event_date']);
                    $day = date('d', $date);
                    $month = date('M', $date);
                    ?>
                    <div class="flex items-center p-4 border border-green-500 rounded-xl hover:shadow-md transition-shadow">
                        <div class="w-14 h-14 bg-green-500 rounded-lg flex flex-col items-center justify-center text-green-900 mr-4"> 
                            <span class="text-lg font-bold"><?php echo $day; ?></span>
                            <span class="text-[10px] uppercase font-bold"><?php echo $month; ?></span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-green-900"><?php echo htmlspecialchars($row['event_name']); ?></h4>
                            <p class="text-sm text-green-900"><?php echo htmlspecialchars($row['location'] ?: 'No location specified'); ?></p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick='editActivity(<?php echo json_encode($row); ?>)' class="text-green-900 hover:text-green-600 transition-colors">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <a href="calendar.php?delete_activity=<?php echo $row['id']; ?>" onclick="return confirm('Delete this activity?')" class="text-green-900 hover:text-red-600 transition-colors">
                                <i class="fas fa-trash text-sm"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-green-900 rounded-xl border border-green-400 shadow-sm p-6">
        <h3 class="font-bold text-green-50 mb-4">Add Activity</h3>
        <?php if(isset($_GET['success'])): ?>
            <?php if($_GET['success'] == '1'): ?>
                <div class="mb-4 p-3 bg-green-200 text-green-900 rounded-lg text-sm">Activity added!</div>
            <?php elseif($_GET['success'] == 'edited'): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-900 rounded-lg text-sm">Activity updated!</div>
            <?php elseif($_GET['success'] == 'deleted'): ?>
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">Activity deleted!</div>
            <?php endif; ?>
        <?php endif; ?>
        <form action="calendar.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-green-50 mb-1">Event Name</label>
                <input type="text" name="event_name" required class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-50 mb-1">Date</label>
                <input type="date" name="event_date" required class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-50 mb-1">Description</label>
                <input type="text" name="location" class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <button type="submit" name="add_activity" class="w-full bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700">Add Activity</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Modal for Edit Activity -->
<div id="editActivityModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-gray-300 rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-xl font-bold text-green-900 mb-4">Edit Activity</h3>
        <form action="calendar.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_id">
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Event Name</label>
                <input type="text" name="event_name" id="edit_event_name" required class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Date</label>
                <input type="date" name="event_date" id="edit_event_date" required class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Location</label>
                <input type="text" name="location" id="edit_location" class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Description</label>
                <textarea name="description" id="edit_description" rows="3" class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm"></textarea>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('editActivityModal').classList.add('hidden')" class="px-4 py-2 text-green-900 hover:text-green-900">Cancel</button>
                <button type="submit" name="edit_activity" class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editActivity(activity) {
    document.getElementById('edit_id').value = activity.id;
    document.getElementById('edit_event_name').value = activity.event_name;
    document.getElementById('edit_event_date').value = activity.event_date;
    document.getElementById('edit_location').value = activity.location;
    document.getElementById('edit_description').value = activity.description;
    document.getElementById('editActivityModal').classList.remove('hidden');
}
</script>
