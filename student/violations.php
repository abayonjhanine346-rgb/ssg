<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['student_db_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_db_id'];

/* =========================
   FETCH ONLY OWN VIOLATIONS
========================= */
$stmt = $pdo->prepare("SELECT * FROM violations WHERE student_id = ? AND status != 'Resolved' ORDER BY created_at DESC");
$stmt->execute([$student_id]);
$violations = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<script>
    document.getElementById('page-title').innerText = 'My Violations';
    document.getElementById('page-subtitle').innerText = 'View your recorded violations and their statuses.';
    document.getElementById('page-icon').innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
</script>

<div class="max-w-7xl mx-auto px-3 sm:px-5 py-6">

    <h2 class="text-2xl font-bold mb-6 text-green-900">My Violations</h2>

    <?php if(empty($violations)): ?>
        <div class="bg-green-300 text-green-900 p-6 rounded shadow text-center">
            You have no violations.
        </div>
    <?php else: ?>
        <div class="bg-green-200 rounded shadow overflow-hidden">

            <table class="w-full text-left border-collapse">
                <thead class="bg-green-500">
                    <tr>
                        <th class="p-3 text-white">Violation</th>
                        <th class="p-3 text-white">Penalty</th>
                        <th class="p-3 text-white">Date</th>
                        <th class="p-3 text-white">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($violations as $row): ?>
                        <tr class="border-t border-green-400 hover:bg-green-100 transition-colors">
                            <td class="p-3"><?php echo htmlspecialchars($row['violation']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($row['penalty']); ?></td>
                            <td class="p-3"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td class="p-3">
                                <span class="<?php echo $row['status']=='Resolved'?'text-green-700':'text-red-700'; ?> font-bold">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>