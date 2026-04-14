<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/db_connect.php';

/* =========================
   LOAD ALL FEEDBACK THREADS
========================= */
$stmt = $pdo->query("
    SELECT f.id AS feedback_id,
           a.title,
           s.first_name,
           s.last_name
    FROM feedback f
    JOIN announcements a ON f.announcement_id = a.id
    JOIN students s ON f.student_id = s.id
    ORDER BY f.created_at DESC
");
$threads = $stmt->fetchAll();

/* =========================
   SELECT THREAD
========================= */
$selected_feedback_id = $_GET['thread'] ?? ($threads[0]['feedback_id'] ?? null);

/* =========================
   SEND ADMIN REPLY
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {

    $message = trim($_POST['message']);

    if (!empty($message) && $selected_feedback_id) {
        $stmt = $pdo->prepare("
            INSERT INTO feedback_messages (feedback_id, message, sender)
            VALUES (?, ?, 'Admin')
        ");
        $stmt->execute([$selected_feedback_id, $message]);
    }

    header("Location: feedback.php?thread=".$selected_feedback_id);
    exit();
}

/* =========================
   LOAD MESSAGES
========================= */
$messages = [];

if ($selected_feedback_id) {
    $stmt = $pdo->prepare("
        SELECT * FROM feedback_messages
        WHERE feedback_id = ?
        ORDER BY created_at ASC
    ");
    $stmt->execute([$selected_feedback_id]);
    $messages = $stmt->fetchAll();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="p-8">

<h2 class="text-2xl font-bold text-green-900 mb-6">
    Feedback Management
</h2>

<div class="flex bg-white rounded shadow overflow-hidden">

<!-- LEFT THREAD LIST -->
<div class="w-1/3 bg-green-900 overflow-y-auto">
    <div class="p-4 font-bold text-lg text-green-50 text-xs uppercase font-medium border-green-400">
        Student Feedback Threads
    </div>

    <?php foreach ($threads as $thread): ?>
        <a href="?thread=<?php echo $thread['feedback_id']; ?>"
           class="block p-4 text-white hover:bg-green-800
           <?php if ($selected_feedback_id == $thread['feedback_id']) echo 'bg-green-700'; ?>">

            <div class="font-semibold text-white">
                <?php echo htmlspecialchars($thread['title']); ?>
            </div>

            <div class="text-xs text-green-200">
                <?php echo htmlspecialchars($thread['first_name'].' '.$thread['last_name']); ?>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<!-- RIGHT CHAT -->
<div class="w-2/3 flex flex-col">

    <div class="flex-1 p-6 overflow-y-auto space-y-4">

        <?php foreach ($messages as $msg): ?>
            <div class="<?php echo $msg['sender'] == 'Admin' ? 'text-right' : 'text-left'; ?>">
                <div class="inline-block px-4 py-2 rounded-lg
                    <?php echo $msg['sender'] == 'Admin'
                        ? 'bg-green-600 text-green-50'
                        : 'bg-green-100 text-green-900'; ?>">
                    <?php echo htmlspecialchars($msg['message']); ?>
                </div>

                <div class="text-xs text-green-700 mt-1">
                    <?php echo $msg['sender']; ?> • 
                    <?php echo date('h:i A', strtotime($msg['created_at'])); ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <form method="POST" class="p-4 bg-green-900 border-green-400 flex">
        <input type="text" name="message" required
               class="flex-1 border rounded px-3 py-2"
               placeholder="Reply to student...">
        <button type="submit" name="reply"
                class="ml-2 bg-green-700 text-white px-4 py-2 rounded">
            Reply
        </button>
    </form>

</div>

<?php include 'includes/footer.php'; ?>
