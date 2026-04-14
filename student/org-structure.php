<?php 
require_once '../includes/db_connect.php';
include 'includes/header.php'; 
include 'includes/sidebar.php'; 

// Fetch all org charts
$stmt = $pdo->query("SELECT * FROM org_structure ORDER BY id DESC");
$org_charts = $stmt->fetchAll();
?>
<script>
    document.getElementById('page-title').innerText = 'The Leadership';
    document.getElementById('page-subtitle').innerText = 'Meet the students serving your campus.';
    document.getElementById('page-icon').innerHTML = '<i class="fas fa-user-group"></i>';
</script>

<div class="max-w-5xl mx-auto px-3 sm:px-5 pb-20">

    <div class="text-center mb-16">
        <h3 class="text-3xl font-black text-green-900 tracking-tight">SSG Organization Chart</h3>
        <p class="text-green-900 text-sm mt-2 font-medium">Visualizing our leadership and commitment.</p>
    </div>

    <?php if(!empty($org_charts)): ?>
        <div class="relative overflow-hidden">
            <!-- Carousel -->
            <div id="orgCarousel" class="flex space-x-6 overflow-x-auto scroll-smooth snap-x snap-mandatory p-6">
                
                <?php foreach($org_charts as $index => $chart): ?>
                <div class="flex-shrink-0 w-80 snap-start border-2 border-green-400 rounded-2xl overflow-hidden shadow-2xl bg-green-300 cursor-pointer">
                    <img src="../<?php echo htmlspecialchars($chart['photo_url']); ?>" 
                         class="w-full h-auto"
                         onclick="openZoomGallery(<?php echo $index; ?>)">
                    <div class="p-6 bg-green-50 rounded-xl border border-green-400 mt-2">
                        <h4 class="font-bold text-green-900 mb-3 uppercase">Description</h4>
                        <p class="text-gray-700 whitespace-pre-line">
                            <?php echo htmlspecialchars($chart['description']); ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <!-- Carousel arrows -->
            <button onclick="scrollCarousel(-1)" 
                    class="absolute top-1/2 -left-4 transform -translate-y-1/2 bg-green-700 bg-opacity-50 text-white p-3 rounded-full shadow-lg hover:bg-opacity-80 z-20">
                &lt;
            </button>
            <button onclick="scrollCarousel(1)" 
                    class="absolute top-1/2 -right-4 transform -translate-y-1/2 bg-green-700 bg-opacity-50 text-white p-3 rounded-full shadow-lg hover:bg-opacity-80 z-20">
                &gt;
            </button>
        </div>

        <!-- Zoom Gallery Modal -->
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
    <?php else: ?>
        <!-- Placeholder if no org chart -->
        <div class="post-card p-20 text-center opacity-40">
            <i class="fas fa-sitemap text-5xl mb-6"></i>
            <p class="text-sm font-bold uppercase tracking-widest">Organization structure is being updated.</p>
        </div>
    <?php endif; ?>

</div>

<script>
let orgImages = <?php echo json_encode(array_map(fn($o) => '../'.$o['photo_url'], $org_charts)); ?>;
let currentZoomIndex = 0;

function scrollCarousel(direction){
    const carousel = document.getElementById('orgCarousel');
    const cardWidth = carousel.querySelector('div').offsetWidth + 24; // width + spacing
    carousel.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
}

function openZoomGallery(index){
    currentZoomIndex = index;
    document.getElementById('zoomImage').src = orgImages[index];
    document.getElementById('zoomModal').classList.remove('hidden');
}

// Close zoom modal
function closeZoom(){
    document.getElementById('zoomModal').classList.add('hidden');
}

// Previous / Next image navigation
function prevZoom(){
    currentZoomIndex = (currentZoomIndex - 1 + orgImages.length) % orgImages.length;
    document.getElementById('zoomImage').src = orgImages[currentZoomIndex];
}

function nextZoom(){
    currentZoomIndex = (currentZoomIndex + 1) % orgImages.length;
    document.getElementById('zoomImage').src = orgImages[currentZoomIndex];
}

// Connect modal arrows
document.getElementById('zoomPrev').addEventListener('click', prevZoom);
document.getElementById('zoomNext').addEventListener('click', nextZoom);

</script>

<?php include 'includes/footer.php'; ?>