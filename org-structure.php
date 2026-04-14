<?php 
require_once 'includes/db_connect.php';

// Handle Add/Edit Org Chart Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_org_chart'])) {
    $id = $_POST['id'] ?? null;
    $description = $_POST['description'];
    $photo_url = $_POST['current_photo'] ?? null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/org/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $new_filename = 'whole_org_chart_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            if ($photo_url && file_exists($photo_url)) unlink($photo_url);
            $photo_url = $target_file;
        } else {
            header("Location: org-structure.php?error=upload"); exit();
        }
    } elseif (!$id && (!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0)) {
        header("Location: org-structure.php?error=missing_file"); exit();
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE org_structure SET description = ?, photo_url = ? WHERE id = ?");
        $stmt->execute([$description, $photo_url, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO org_structure (name, position, description, photo_url) VALUES ('SSG', 'Chart', ?, ?)");
        $stmt->execute([$description, $photo_url]);
    }

    header("Location: org-structure.php?success=saved"); exit();
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("SELECT photo_url FROM org_structure WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    $res = $stmt->fetch();

    if ($res && $res['photo_url'] && file_exists($res['photo_url'])) unlink($res['photo_url']);

    $stmt = $pdo->prepare("DELETE FROM org_structure WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);

    header("Location: org-structure.php?success=deleted"); exit();
}

// Fetch org charts
$stmt = $pdo->query("SELECT * FROM org_structure ORDER BY id DESC");
$org_charts = $stmt->fetchAll();

include 'includes/header.php'; 
?>

<script>document.getElementById('page-title').innerText = 'Organizational Chart';</script>
<?php include 'includes/sidebar.php'; ?>

<div class="bg-green-300 rounded-xl border border-green-400 shadow-sm p-8 min-h-[600px]">
<div class="max-w-6xl mx-auto">

<?php if(!empty($org_charts)): ?>
<div class="relative overflow-hidden">

  <!-- Carousel -->
  <div id="orgCarousel" class="flex space-x-6 overflow-x-auto scroll-smooth snap-x snap-mandatory p-6">
    
    <?php foreach($org_charts as $org_chart): ?>
      <div class="relative group flex-shrink-0 w-80 snap-start border-2 border-green-400 rounded-2xl overflow-hidden shadow-2xl bg-green-300">

          <div class="absolute top-4 right-4 hidden group-hover:flex space-x-2 z-10">
              <button onclick='editOrgChart(<?php echo json_encode($org_chart); ?>)'
              class="bg-green-300 text-green-900 p-2 rounded-lg shadow-lg hover:bg-green-50 border border-green-400">
              <i class="fas fa-edit mr-2"></i> Edit </button>

              <a href="org-structure.php?delete_id=<?php echo $org_chart['id']; ?>" onclick="return confirm('Delete this organizational chart?')"
              class="bg-white text-red-600 p-2 rounded-lg shadow-lg hover:bg-red-50 border border-red-100">
              <i class="fas fa-trash mr-2"></i> Delete </a>
          </div>

          <!-- Image clickable to zoom -->
          <img src="<?php echo htmlspecialchars($org_chart['photo_url']); ?>" 
               class="w-full h-auto cursor-pointer"
               onclick="openZoom('<?php echo htmlspecialchars($org_chart['photo_url']); ?>')">

          <div class="mt-6 p-6 bg-green-50 rounded-xl border border-green-400">
              <h4 class="font-bold text-green-900 mb-3 uppercase">Description</h4>
              <p class="text-gray-700 whitespace-pre-line">
                  <?php echo htmlspecialchars($org_chart['description']); ?>
              </p>
          </div>

      </div>
    <?php endforeach; ?>

    <!-- + Button -->
    <div class="flex-shrink-0 w-80 flex items-center justify-center border-2 border-dashed border-green-400 rounded-2xl p-6 cursor-pointer hover:bg-green-100 snap-start"
         onclick="openAddModal()">
        <div class="text-green-600 text-4xl font-bold">+</div>
    </div>

  </div>

  <!-- Semi-transparent arrows -->
  <button onclick="scrollCarousel(-1)" 
      class="absolute top-1/2 -left-4 transform -translate-y-1/2 bg-green-700 bg-opacity-50 text-white p-3 rounded-full shadow-lg hover:bg-opacity-80 z-20">
      &lt;
  </button>
  <button onclick="scrollCarousel(1)" 
      class="absolute top-1/2 -right-4 transform -translate-y-1/2 bg-green-700 bg-opacity-50 text-white p-3 rounded-full shadow-lg hover:bg-opacity-80 z-20">
      &gt;
  </button>

</div>
<?php else: ?>
<div class="text-center py-20 border-2 border-dashed border-gray-200 rounded-3xl">
    <i class="fas fa-sitemap text-3xl text-gray-400 mb-4"></i>
    <h3 class="text-xl font-bold text-gray-800">No Organizational Chart Found</h3>
    <p class="text-gray-500 mt-2 mb-6">Upload your organization structure.</p>

    <button onclick="openAddModal()" class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-700">
    Upload Org Chart
    </button>
</div>
<?php endif; ?>

</div>
</div>

<!-- Zoom Lightbox / Gallery -->
<div id="zoomModal" class="fixed inset-0 bg-black bg-opacity-90 hidden flex items-center justify-center z-50 p-5">
    
    <!-- Left Arrow -->
    <button id="zoomPrev" 
        class="absolute left-6 top-1/2 transform -translate-y-1/2 text-white text-5xl z-50 opacity-50 hover:opacity-90">&lt;</button>

    <!-- Zoomed Image -->
    <img id="zoomImage" src="" 
         class="max-h-[calc(100%-40px)] max-w-[calc(100%-40px)] rounded-lg shadow-2xl object-contain">

    <!-- Right Arrow -->
    <button id="zoomNext" 
        class="absolute right-6 top-1/2 transform -translate-y-1/2 text-white text-5xl z-50 opacity-50 hover:opacity-90">&gt;</button>

    <!-- Close Button -->
    <button onclick="closeZoom()" 
        class="absolute top-6 right-6 text-white text-3xl font-bold z-50">&times;</button>
</div>
</div>

<!-- SUCCESS POPUP -->
<?php if(isset($_GET['success'])): ?>
<div id="popupMessage" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
<div class="bg-white rounded-xl shadow-lg p-6 w-80 text-center">
<h3 class="text-lg font-bold text-green-900 mb-4">
<?php 
if($_GET['success']=="saved") echo "Organizational chart edited successfully!";
if($_GET['success']=="deleted") echo "Organizational chart deleted successfully!";
?>
</h3>
<button onclick="closePopup()" class="bg-green-600 text-white px-6 py-2 rounded">OK</button>
</div>
</div>
<script>
function closePopup(){ document.getElementById("popupMessage").style.display="none"; }
</script>
<?php endif; ?>

<!-- MODAL -->
<div id="orgModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
<div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
<div class="bg-green-600 p-6 text-white">
<h3 id="modalTitle" class="text-xl font-bold">Upload Org Chart</h3>
</div>
<form action="org-structure.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
<input type="hidden" name="id" id="org_id">
<input type="hidden" name="current_photo" id="org_current_photo">
<div>
<label class="block text-xs font-bold text-gray-400 mb-2">Photo</label>
<input id="photo-upload" name="photo" type="file" accept="image/*"
class="w-full border rounded-lg p-2">
</div>
<div>
<label class="block text-xs font-bold text-gray-400 mb-2">Description</label>
<textarea name="description" id="org_description" rows="5" required
class="w-full px-4 py-3 border rounded-lg text-sm"></textarea>
</div>
<div class="flex justify-end space-x-3">
<button type="button" onclick="document.getElementById('orgModal').classList.add('hidden')" class="px-6 py-2 text-gray-500">Cancel</button>
<button type="submit" name="save_org_chart" class="bg-green-600 text-white px-8 py-2 rounded-lg">Save</button>
</div>
</form>
</div>
</div>

<script>
function openAddModal(){
    document.getElementById('modalTitle').innerText='Upload Org Chart';
    document.getElementById('org_id').value='';
    document.getElementById('org_current_photo').value='';
    document.getElementById('org_description').value='';
    document.getElementById('orgModal').classList.remove('hidden');
}

function editOrgChart(org){
    document.getElementById('modalTitle').innerText='Edit Org Chart';
    document.getElementById('org_id').value=org.id;
    document.getElementById('org_current_photo').value=org.photo_url;
    document.getElementById('org_description').value=org.description;
    document.getElementById('orgModal').classList.remove('hidden');
}

function scrollCarousel(direction){
    const carousel = document.getElementById('orgCarousel');
    const cardWidth = carousel.querySelector('div').offsetWidth + 24;
    carousel.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
}

// Collect all org chart image URLs from admin-side PHP
const orgImages = <?php echo json_encode(array_map(fn($o) => $o['photo_url'], $org_charts)); ?>;
let currentZoomIndex = 0;

function openZoom(src){
    currentZoomIndex = orgImages.indexOf(src);
    if(currentZoomIndex === -1) currentZoomIndex = 0;
    document.getElementById('zoomImage').src = orgImages[currentZoomIndex];
    document.getElementById('zoomModal').classList.remove('hidden');
}

function closeZoom(){
    document.getElementById('zoomModal').classList.add('hidden');
}

// Navigate to previous image
function prevZoom(){
    currentZoomIndex = (currentZoomIndex - 1 + orgImages.length) % orgImages.length;
    document.getElementById('zoomImage').src = orgImages[currentZoomIndex];
}

// Navigate to next image
function nextZoom(){
    currentZoomIndex = (currentZoomIndex + 1) % orgImages.length;
    document.getElementById('zoomImage').src = orgImages[currentZoomIndex];
}

// Connect arrows to navigation
document.getElementById('zoomPrev').addEventListener('click', prevZoom);
document.getElementById('zoomNext').addEventListener('click', nextZoom);
</script>

<?php include 'includes/footer.php'; ?>