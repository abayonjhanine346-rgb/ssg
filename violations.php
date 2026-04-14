<?php
require_once 'includes/db_connect.php';

/* =========================
   DELETE VIOLATION
========================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM violations WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: violations.php?success=deleted");
    exit();
}

/* =========================
   MARK AS RESOLVED
========================= */
if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];
    $stmt = $pdo->prepare("UPDATE violations SET status='Resolved' WHERE id=?");
    $stmt->execute([$id]);
    header("Location: violations.php?success=resolved");
    exit();
}

/* =========================
   INSERT NEW VIOLATION
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['record'])) {

    $student_id = $_POST['student_id'];
    $violation  = $_POST['violation'];
    $penalty    = $_POST['penalty'];

    $stmt = $pdo->prepare("
        INSERT INTO violations (student_id, violation, penalty, status)
        VALUES (?, ?, ?, 'Pending')
    ");
    $stmt->execute([$student_id, $violation, $penalty]);

    header("Location: violations.php?success=added");
    exit();
}

/* =========================
   FETCH STUDENTS
========================= */
$students = $pdo->query("
    SELECT id, first_name, last_name, student_id, course, year, section
    FROM students
    ORDER BY last_name ASC
")->fetchAll();

/* =========================
   FETCH VIOLATIONS (ONLY PENDING)
========================= */
$stmt = $pdo->query("
    SELECT v.*, s.first_name, s.last_name, s.student_id AS sid, s.course, s.year, s.section
    FROM violations v
    JOIN students s ON v.student_id = s.id
    WHERE v.status='Pending'
    ORDER BY v.created_at DESC
");
$violations = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="p-8">

<h2 class="text-2xl font-bold text-green-900 mb-6">Violations Management</h2>

<!-- POPUP MESSAGE -->
<?php if(isset($_GET['success'])): ?>
<div id="popupMessage" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
<div class="bg-white rounded-xl shadow-lg p-6 w-80 text-center">

<h3 class="text-lg font-bold text-green-900 mb-3">
<?php
if($_GET['success'] == 'added') echo "Violation recorded successfully!";
if($_GET['success'] == 'deleted') echo "Violation deleted!";
if($_GET['success'] == 'resolved') echo "Violation resolved!";
?>
</h3>

<div class="flex justify-center space-x-4 mt-4">
<button onclick="closePopup()" class="bg-green-600 text-white px-4 py-2 rounded">OK</button>
<button onclick="closePopup()" class="bg-gray-400 text-white px-4 py-2 rounded">X</button>
</div>

</div>
</div>

<script>
function closePopup(){
document.getElementById('popupMessage').style.display='none';
}
</script>
<?php endif; ?>

<!-- RECORD FORM -->
<div class="bg-green-900 p-6 rounded-xl border border-green-400 shadow-sm mb-8">
<h3 class="font-bold mb-4 text-white px-4 py-2 rounded">Record New Violation</h3>

<form method="POST" class="space-y-4">

<div class="grid grid-cols-3 gap-3">

<select id="filterCourse" class="border border-green-400 px-2 py-2 rounded text-sm">
<option value="">Course</option>
<option>BSIT</option>
<option>BSAB</option>
<option>BEED</option>
<option>BSHM</option>
</select>

<select id="filterYear" class="border border-green-400 px-2 py-2 rounded text-sm">
<option value="">Year</option>
<option>1st Year</option>
<option>2nd Year</option>
<option>3rd Year</option>
<option>4th Year</option>
</select>

<select id="filterSection" class="border border-green-400 px-2 py-2 rounded text-sm">
<option value="">Section</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
</select>

</div>

<select id="studentSelect" name="student_id" required
class="w-full border border-green-400 px-4 py-2 rounded-lg text-sm">

<option value="">Select Student</option>

<?php foreach($students as $st): ?>
<option
value="<?php echo $st['id']; ?>"
data-course="<?php echo $st['course']; ?>"
data-year="<?php echo $st['year']; ?>"
data-section="<?php echo $st['section']; ?>">
<?php echo $st['last_name'] . ', ' . $st['first_name'] . ' (' . $st['student_id'] . ')'; ?>
</option>
<?php endforeach; ?>

</select>

<input type="text" name="violation" required placeholder="Violation"
class="w-full border border-green-400 px-4 py-2 rounded-lg text-sm">

<textarea name="penalty" placeholder="Penalty"
class="w-full border border-green-400 px-4 py-2 rounded-lg text-sm"></textarea>

<button type="submit" name="record"
class="bg-red-600 text-white px-4 py-2 rounded">
Record Violation
</button>

</form>
</div>

<!-- TABLE -->
<div class="bg-white rounded shadow overflow-hidden">

<table class="w-full text-left">

<thead class="bg-green-900 text-green-50 text-xs uppercase font-medium">
<tr>
<th class="p-3">Student</th>
<th class="p-3">Violation</th>
<th class="p-3">Date</th>
<th class="p-3">Status</th>
<th class="p-3">Action</th>
</tr>
</thead>

<tbody>

<?php foreach($violations as $row): ?>

<tr class="border-t">

<td class="p-3">
<?php echo $row['first_name'].' '.$row['last_name']; ?><br>
<small><?php echo $row['sid']; ?></small>
</td>

<td class="p-3">
<?php echo htmlspecialchars($row['violation']); ?>
</td>

<td class="p-3">
<?php echo date('M d, Y', strtotime($row['created_at'])); ?>
</td>

<td class="p-3">
<?php echo $row['status']; ?>
</td>

<td class="p-3 space-x-2">

<a href="?resolve=<?php echo $row['id']; ?>" class="text-green-900">
Resolve
</a>

<a href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this record?')"
class="text-red-600">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<script>
// Filter Students
const courseFilter = document.getElementById('filterCourse');
const yearFilter = document.getElementById('filterYear');
const sectionFilter = document.getElementById('filterSection');
const studentSelect = document.getElementById('studentSelect');

function filterStudents(){
let course = courseFilter.value;
let year = yearFilter.value;
let section = sectionFilter.value;

Array.from(studentSelect.options).forEach(option=>{
let show=true;
if(course && option.dataset.course!==course) show=false;
if(year && option.dataset.year!==year) show=false;
if(section && option.dataset.section!==section) show=false;
option.style.display = show ? "block" : "none";
});
}

courseFilter.onchange=filterStudents;
yearFilter.onchange=filterStudents;
sectionFilter.onchange=filterStudents;
</script>

<?php include 'includes/footer.php'; ?>