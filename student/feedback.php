<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_db_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_db_id'];
$student_name = $_SESSION['student_name'];

/* =========================
   LOAD ALL ANNOUNCEMENTS
========================= */
$stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
$announcements = $stmt->fetchAll();

if (!$announcements) {
    die("No announcements found.");
}

/* =========================
   SELECT ANNOUNCEMENT
========================= */
$announcement_id = $_GET['thread'] ?? $announcements[0]['id'];

/* =========================
   CREATE OR GET FEEDBACK THREAD
========================= */
$stmt = $pdo->prepare("
    SELECT id FROM feedback
    WHERE announcement_id = ? AND student_id = ?
");
$stmt->execute([$announcement_id, $student_id]);
$feedback = $stmt->fetch();

if ($feedback) {
    $feedback_id = $feedback['id'];
} else {
    $stmt = $pdo->prepare("
        INSERT INTO feedback (announcement_id, student_id)
        VALUES (?, ?)
    ");
    $stmt->execute([$announcement_id, $student_id]);
    $feedback_id = $pdo->lastInsertId();
}

/* =========================
   SEND MESSAGE
   ⚠ Must be BEFORE HTML output
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {

    $message = trim($_POST['message']);

    if (!empty($message)) {
        $stmt = $pdo->prepare("
            INSERT INTO feedback_messages (feedback_id, message, sender)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$feedback_id, $message, $student_name]);
    }

    header("Location: feedback.php?thread=".$announcement_id);
    exit();
}

/* =========================
   LOAD MESSAGES
========================= */
$stmt = $pdo->prepare("
    SELECT * FROM feedback_messages
    WHERE feedback_id = ?
    ORDER BY created_at ASC
");
$stmt->execute([$feedback_id]);
$messages = $stmt->fetchAll();

/* =========================
   HTML OUTPUT STARTS
========================= */
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<div class="max-w-7xl mx-auto px-3 sm:px-5 py-6 h-screen">

    <div class="flex h-full border rounded-lg overflow-hidden shadow">

        <!-- LEFT SIDE: Announcements -->
        <div class="w-1/3 bg-green-900 overflow-y-auto">
            <div class="p-4 font-bold text-lg border-b text-white">
                Announcements
            </div>

            <?php foreach ($announcements as $ann): ?>
                <a href="?thread=<?php echo $ann['id']; ?>"
                   class="block p-4 hover:bg-green-800 
                   <?php if ($announcement_id == $ann['id']) echo 'bg-green-900'; ?>">
                    <div class="font-semibold text-green-50">
                        <?php echo htmlspecialchars($ann['title']); ?>
                    </div>
                    <div class="text-xs text-green-50">
                        <?php echo date('M d, Y', strtotime($ann['created_at'])); ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- RIGHT SIDE: Chat -->
        <div class="w-2/3 flex flex-col bg-white">

            <div class="flex-1 p-6 overflow-y-auto space-y-4">
                <?php foreach ($messages as $msg): ?>
                    <div class="<?php echo $msg['sender'] == $student_name ? 'text-right' : 'text-left'; ?>">
                        <div class="inline-block px-4 py-2 rounded-lg
                            <?php echo $msg['sender'] == $student_name
                                ? 'bg-green-500 text-white'
                                : 'bg-green-200 text-green-900'; ?>">
                            <?php echo htmlspecialchars($msg['message']); ?>
                        </div>
                        <div class="text-xs text-green-900 mt-1">
                            <?php echo $msg['sender']; ?> • 
                            <?php echo date('h:i A', strtotime($msg['created_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- SEND FORM -->
            <form method="POST" class="p-4 border-t flex bg-green-900">
                <input type="text" name="message" required
                       class="flex-1 border rounded px-3 py-2"
                       placeholder="Type your feedback...">
                <button type="submit" name="send"
                        class="ml-2 bg-green-600 text-white px-4 py-2 rounded">
                    Send
                </button>
            </form>

        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>