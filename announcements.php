<?php 
require_once 'includes/db_connect.php';

// Handle Edit Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_announcement'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    
    // Get existing image path
    $stmt = $pdo->prepare("SELECT image_path FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch();
    $image_path = $current['image_path'];

    // Handle Image Upload if new one provided
    if (isset($_FILES['announcement_image']) && $_FILES['announcement_image']['error'] == 0) {
        $target_dir = "uploads/announcements/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_extension = pathinfo($_FILES["announcement_image"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["announcement_image"]["tmp_name"], $target_file)) {
            // Delete old file if exists
            if ($image_path && file_exists($image_path)) unlink($image_path);
            $image_path = $target_file;
        }
    }

    $stmt = $pdo->prepare("UPDATE announcements SET title = ?, category = ?, content = ?, image_path = ? WHERE id = ?");
    $stmt->execute([$title, $category, $content, $image_path, $id]);
    header("Location: announcements.php?success=edited");
    exit();
}

// Handle Delete Request
if (isset($_GET['delete_announcement'])) {
    $id = $_GET['delete_announcement'];
    
    // Delete associated image file
    $stmt = $pdo->prepare("SELECT image_path FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row['image_path'] && file_exists($row['image_path'])) {
        unlink($row['image_path']);
    }

    $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: announcements.php?success=deleted");
    exit();
}
// Handle Post Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_announcement'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $image_path = null;

    // Handle Image Upload
    if (isset($_FILES['announcement_image']) && $_FILES['announcement_image']['error'] == 0) {
        $target_dir = "uploads/announcements/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES["announcement_image"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        // Check if file is an actual image
        $check = getimagesize($_FILES["announcement_image"]["tmp_name"]);
        if($check !== false) {
            if (move_uploaded_file($_FILES["announcement_image"]["tmp_name"], $target_file)) {
                $image_path = $target_file;
            }
        }
    }

    $stmt = $pdo->prepare("INSERT INTO announcements (title, category, content, image_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $category, $content, $image_path]);
    header("Location: announcements.php?success=1");
    exit();
}

// Fetch Announcements
$stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
$announcements = $stmt->fetchAll();

include 'includes/header.php'; 
?>
<script>document.getElementById('page-title').innerText = 'Announcements';</script>
<?php include 'includes/sidebar.php'; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-green-900 rounded-xl border border-green-400 shadow-sm p-6 sticky top-8">
            <h3 class="font-bold text-green-50 text-lg mb-4">Post New Announcement</h3>
            <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-900 rounded-lg text-sm">Announcement posted successfully!</div>
            <?php endif; ?>
            <?php if(isset($_GET['success']) && $_GET['success'] == 'edited'): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-900 rounded-lg text-sm">Announcement updated successfully!</div>
            <?php endif; ?>
            <?php if(isset($_GET['success']) && $_GET['success'] == 'deleted'): ?>
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">Announcement deleted successfully!</div>
            <?php endif; ?>
            <form action="announcements.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-green-900 mb-1">Title</label>
                    <input type="text" name="title" required placeholder="Announcement Title" class="w-full px-4 py-2 border border-green-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-900 mb-1">Category</label>
                    <select name="category" class="w-full px-4 py-2 border border-green-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none text-sm">
                        <option value="General">General</option>
                        <option value="Academic">Academic</option>
                        <option value="Events">Events</option>
                        <option value="Emergency">Emergency</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-50 mb-1">Upload Image (Optional)</label>
                    <input type="file" name="announcement_image" accept="image/*" class="w-full text-sm text-green-50 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-900 hover:file:bg-green-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-900 mb-1">Content</label>
                    <textarea name="content" required rows="4" placeholder="Write your announcement here..." class="w-full px-4 py-2 border border-green-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none text-sm"></textarea>
                </div>
                <button type="submit" name="post_announcement" class="w-full bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                    Post Announcement
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <?php if(empty($announcements)): ?>
            <div class="bg-green-300 p-8 rounded-xl border border-green-400 text-center text-green-900">
                No announcements posted yet.
            </div>
        <?php else: ?>
            <?php foreach($announcements as $row): ?>
                <?php 
                $bg_color = 'bg-green-50';
                $badge_color = 'bg-green-600';
                if($row['category'] == 'Emergency') { $bg_color = 'bg-red-400'; $badge_color = 'bg-red-600'; }
                if($row['category'] == 'Academic') { $bg_color = 'bg-blue-400'; $badge_color = 'bg-blue-600'; }
                if($row['category'] == 'Events') { $bg_color = 'bg-green-400'; $badge_color = 'bg-green-600'; }
                if($row['category'] == 'General') { $bg_color = 'bg-yellow-400'; $badge_color = 'bg-yellow-600'; }
                ?>
                <div class="bg-white rounded-xl border border-green-400 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-green-400 <?php echo $bg_color; ?> flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="px-2 py-1 <?php echo $badge_color; ?> text-white text-[10px] font-bold rounded uppercase mr-3"><?php echo htmlspecialchars($row['category']); ?></span>
                            <span class="text-xs text-green-900">Posted <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick='editAnnouncement(<?php echo json_encode($row); ?>)' class="text-green-900 hover:text-green-900 transition-colors">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <a href="announcements.php?delete_announcement=<?php echo $row['id']; ?>" onclick="return confirm('Delete this announcement?')" class="text-green-900 hover:text-red-600 transition-colors">
                                <i class="fas fa-trash text-sm"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="font-bold text-green-900 text-lg mb-2"><?php echo htmlspecialchars($row['title']); ?></h4>
                        <?php if($row['image_path']): ?>
                            <div class="mb-4">
                                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Announcement Image" class="rounded-lg max-h-64 w-auto object-cover border border-green-400">
                            </div>
                        <?php endif; ?>
                        <p class="text-green-900 text-sm leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($row['content'])); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Modal for Edit Announcement -->
<div id="editAnnouncementModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-green-300 rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-xl font-bold text-green-900 mb-4">Edit Announcement</h3>
        <form action="announcements.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="edit_ann_id">
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Title</label>
                <input type="text" name="title" id="edit_ann_title" required class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Category</label>
                <select name="category" id="edit_ann_category" class="w-full px-4 py-2 border border-green-400 rounded-lg text-sm">
                    <option value="General">General</option>
                    <option value="Academic">Academic</option>
                    <option value="Events">Events</option>
                    <option value="Emergency">Emergency</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Change Image (Optional)</label>
                <input type="file" name="announcement_image" accept="image/*" class="w-full text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900 mb-1">Content</label>
                <textarea name="content" id="edit_ann_content" required rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm"></textarea>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('editAnnouncementModal').classList.add('hidden')" class="px-4 py-2 text-green-900 hover:text-green-900">Cancel</button>
                <button type="submit" name="edit_announcement" class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editAnnouncement(ann) {
    document.getElementById('edit_ann_id').value = ann.id;
    document.getElementById('edit_ann_title').value = ann.title;
    document.getElementById('edit_ann_category').value = ann.category;
    document.getElementById('edit_ann_content').value = ann.content;
    document.getElementById('editAnnouncementModal').classList.remove('hidden');
}
</script>
