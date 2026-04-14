<?php 
require_once 'includes/db_connect.php';

// Handle Edit Student Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_student'])) {
    $id = $_POST['id'];
    $student_id = $_POST['student_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE students SET student_id = ?, first_name = ?, last_name = ?, course = ?, year = ?, section = ?, status = ? WHERE id = ?");
    $stmt->execute([$student_id, $first_name, $last_name, $course, $year, $section, $status, $id]);
    header("Location: students.php?success=edited");
    exit();
}

// Handle Delete Student Request
if (isset($_GET['delete_student'])) {
    $id = $_GET['delete_student'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: students.php?success=deleted");
    exit();
}
// Handle Add Student Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $student_id = $_POST['student_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO students (student_id, first_name, last_name, course, year, section, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $first_name, $last_name, $course, $year, $section, $status]);
    header("Location: students.php?success=1");
    exit();
}

// Handle Bulk Upload Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_upload'])) {
    if (isset($_FILES['student_file']) && $_FILES['student_file']['error'] == 0) {
        $filename = $_FILES['student_file']['tmp_name'];
        $handle = fopen($filename, "r");
        
        // Skip header row if exists
        fgetcsv($handle); 
        
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO students (student_id, first_name, last_name, course, year, section, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($data) >= 7) {
                    $stmt->execute([$data[0], $data[1], $data[2], $data[3], $data[4], $data[5], $data[6]]);
                }
            }
            $pdo->commit();
            header("Location: students.php?success=bulk");
        } catch (Exception $e) {
            $pdo->rollBack();
            header("Location: students.php?error=bulk");
        }
        fclose($handle);
        exit();
    }
}

// Search + Filter Logic
$search = $_GET['search'] ?? '';
$course = $_GET['course'] ?? '';
$year = $_GET['year'] ?? '';
$section = $_GET['section'] ?? '';

$query = "SELECT * FROM students WHERE 
        (student_id LIKE :search 
        OR first_name LIKE :search 
        OR last_name LIKE :search)";

$params = [
    ':search' => "%$search%"
];

if (!empty($course)) {
    $query .= " AND course = :course";
    $params[':course'] = $course;
}

if (!empty($year)) {
    $query .= " AND year = :year";
    $params[':year'] = $year;
}

if (!empty($section)) {
    $query .= " AND section = :section";
    $params[':section'] = $section;
}

$query .= " ORDER BY last_name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();
include 'includes/header.php'; 
?>
<script>document.getElementById('page-title').innerText = 'Students List';</script>
<?php include 'includes/sidebar.php'; ?>

<div class="bg-white rounded-xl border border-green-400 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-green-400 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <h3 class="font-bold text-green-900 text-xl">Student Directory</h3>
        <div class="flex items-center space-x-3">
           <form action="students.php" method="GET" class="flex items-center space-x-2">

    <div class="relative">
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search students..." class="pl-10 pr-4 py-2 border border-green-400 rounded-lg text-sm">
        <i class="fas fa-search absolute left-3 top-3 text-green-900 text-sm"></i>
    </div>

    <select name="course" class="px-3 py-2 border border-green-900 rounded-lg text-sm">
        <option value="">Department</option>
        <option value="BSIT">BSIT</option>
        <option value="BSAB">BSAB</option>
        <option value="BEED">BEED</option>
        <option value="BSHM">BSHM</option>
    </select>

    <select name="year" class="px-3 py-2 border border-green-900 rounded-lg text-sm">
        <option value="">Year</option>
        <option>1st Year</option>
        <option>2nd Year</option>
        <option>3rd Year</option>
        <option>4th Year</option>
    </select>

    <select name="section" class="px-3 py-2 border border-green-900 rounded-lg text-sm">
        <option value="">Section</option>
        <option>A</option>
        <option>B</option>
        <option>C</option>
        <option>D</option>
    </select>

    <button type="submit" class="bg-green-900 text-white px-4 py-2 rounded-lg text-sm">
        Filter
    </button>

</form>
            <button onclick="document.getElementById('bulkUploadModal').classList.remove('hidden')" class="bg-green-900 text-green-50 px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm font-medium flex items-center">
                <i class="fas fa-file-upload mr-2"></i> Bulk Upload
            </button>
            <button onclick="document.getElementById('addStudentModal').classList.remove('hidden')" class="bg-green-900 text-green-50 px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm font-medium flex items-center">
                <i class="fas fa-plus mr-2"></i> Add Student
            </button>
        </div>
    </div>
    <div class="p-4 px-6">
        <?php if(isset($_GET['success']) && $_GET['success'] == 'bulk'): ?>
            <div class="p-3 bg-green-100 text-green-900 rounded-lg text-sm mb-4">Students imported successfully!</div>
        <?php endif; ?>
        <?php if(isset($_GET['success']) && $_GET['success'] == 'edited'): ?>
            <div class="p-3 bg-green-100 text-green-900 rounded-lg text-sm mb-4">Student information updated!</div>
        <?php endif; ?>
        <?php if(isset($_GET['success']) && $_GET['success'] == 'deleted'): ?>
            <div class="p-3 bg-red-100 text-red-700 rounded-lg text-sm mb-4">Student record deleted!</div>
        <?php endif; ?>
        <?php if(isset($_GET['error']) && $_GET['error'] == 'bulk'): ?>
            <div class="p-3 bg-red-100 text-red-700 rounded-lg text-sm mb-4">Error importing students. Please check your CSV format.</div>
        <?php endif; ?>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-green-900 text-green-50 text-xs uppercase font-medium">
                <tr>
                    <th class="px-6 py-4">Student ID</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Course, Year & Section</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if(empty($students)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-900">No students found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($students as $row): ?>
                        <tr class="hover:bg-yellow-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-green-900"><?php echo htmlspecialchars($row['student_id']); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <img class="h-8 w-8 rounded-full mr-3" src="https://ui-avatars.com/api/?name=<?php echo $row['first_name'].'+'.$row['last_name']; ?>&background=random" alt="">
                                    <span class="text-sm text-green-900"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-green-900"><?php echo htmlspecialchars($row['course'] . ' - ' . $row['year'] . ' (' . $row['section'] . ')'); ?></td>
                            <td class="px-6 py-4">
                                <?php 
                                $status_class = 'bg-green-100 text-green-900';
                                if($row['status'] == 'Probation') $status_class = 'bg-yellow-100 text-yellow-700';
                                if($row['status'] == 'Inactive') $status_class = 'bg-red-100 text-red-700';
                                ?>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <button onclick='editStudent(<?php echo json_encode($row); ?>)' class="text-green-900 hover:text-green-900"><i class="fas fa-edit"></i></button>
                                <a href="students.php?delete_student=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?')" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Simple Modal for Add Student -->
<div id="addStudentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-green-300 rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-xl font-bold text-green-900 mb-4">Add New Student</h3>
        <form action="students.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-green-900">Student ID</label>
                <input type="text" name="student_id" required class="w-full px-4 py-2 border rounded-lg text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-green-900">First Name</label>
                    <input type="text" name="first_name" required class="w-full px-4 py-2 border rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-900">Last Name</label>
                    <input type="text" name="last_name" required class="w-full px-4 py-2 border rounded-lg text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900">Course</label>
                <select name="course" required class="w-full px-4 py-2 border rounded-lg text-sm">
    
    <option>BSIT</option>
    <option>BSAB</option>
    <option>BEED</option>
    <option>BSHM</option>
</select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-green-900">Year</label>
                    <select name="year" class="w-full px-4 py-2 border rounded-lg text-sm">
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-900">Section</label>
                    <select name="section" required class="w-full px-4 py-2 border rounded-lg text-sm">
   
    <option>A</option>
    <option>B</option>
    <option>C</option>
    <option>D</option>
</select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg text-sm">
                    <option>Enrolled</option>
                    <option>Probation</option>
                    <option>Inactive</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('addStudentModal').classList.add('hidden')" class="px-4 py-2 text-green-900 hover:text-green-900">Cancel</button>
                <button type="submit" name="add_student" class="bg-green-700 text-white px-6 py-2 rounded-lg font-medium">Add Student</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal for Edit Student -->
<div id="editStudentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-green-300 rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-xl font-bold text-green-900 mb-4">Edit Student</h3>
        <form action="students.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_id">
            <div>
                <label class="block text-sm font-medium text-green-900">Student ID</label>
                <input type="text" name="student_id" id="edit_student_id" required class="w-full px-4 py-2 border rounded-lg text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-green-900">First Name</label>
                    <input type="text" name="first_name" id="edit_first_name" required class="w-full px-4 py-2 border rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-900">Last Name</label>
                    <input type="text" name="last_name" id="edit_last_name" required class="w-full px-4 py-2 border rounded-lg text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900">Course</label>
                <select name="course" id="edit_course" class="w-full px-4 py-2 border rounded-lg text-sm">
    <option>BSIT</option>
    <option>BSAB</option>
    <option>BEED</option>
    <option>BSHM</option>
</select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-green-900">Year</label>
                    <select name="year" id="edit_year" class="w-full px-4 py-2 border rounded-lg text-sm">
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-900">Section</label>
                    <select name="section" id="edit_section" class="w-full px-4 py-2 border rounded-lg text-sm">
    <option>A</option>
    <option>B</option>
    <option>C</option>
    <option>D</option>
</select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-green-900">Status</label>
                <select name="status" id="edit_status" class="w-full px-4 py-2 border rounded-lg text-sm">
                    <option>Enrolled</option>
                    <option>Probation</option>
                    <option>Inactive</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('editStudentModal').classList.add('hidden')" class="px-4 py-2 text-green-900 hover:text-green-900">Cancel</button>
                <button type="submit" name="edit_student" class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editStudent(student) {
    document.getElementById('edit_id').value = student.id;
    document.getElementById('edit_student_id').value = student.student_id;
    document.getElementById('edit_first_name').value = student.first_name;
    document.getElementById('edit_last_name').value = student.last_name;
    document.getElementById('edit_course').value = student.course;
    document.getElementById('edit_year').value = student.year;
    document.getElementById('edit_section').value = student.section;
    document.getElementById('edit_status').value = student.status;
    document.getElementById('editStudentModal').classList.remove('hidden');
}
</script>

<!-- Modal for Bulk Upload -->
<div id="bulkUploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-green-900">Bulk Upload Students</h3>
            <button onclick="document.getElementById('bulkUploadModal').classList.add('hidden')" class="text-green-900 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="students.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="p-8 border-2 border-dashed border-green-400 rounded-xl text-center hover:border-green-500 transition-colors cursor-pointer" onclick="document.getElementById('student_file').click()">
                <i class="fas fa-file-csv text-4xl text-green-900 mb-3"></i>
                <p class="text-sm text-green-900">Click to select CSV file</p>
                <p class="text-[10px] text-green-900 mt-1">Format: ID, First Name, Last Name, Course, Year, Section, Status</p>
                <input type="file" name="student_file" id="student_file" accept=".csv" class="hidden" required onchange="this.previousElementSibling.innerText = this.files[0].name">
            </div>
            <div class="flex flex-col space-y-2">
                <button type="submit" name="bulk_upload" class="w-full bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700">Upload and Process</button>
                <a href="students_template.csv" download class="text-center text-xs text-green-900 hover:underline">Download CSV Template</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
