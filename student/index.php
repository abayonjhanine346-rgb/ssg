<?php 
require_once '../includes/db_connect.php';
include 'includes/header.php'; 
include 'includes/sidebar.php'; 

$student_id = $_SESSION['student_db_id'] ?? 0;

// Fetch Announcements
$stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
$announcements = $stmt->fetchAll();
?>
<script>
    document.getElementById('page-title').innerText = 'Recent Announcements';
    document.getElementById('page-subtitle').innerText = 'Stay updated with the latest news and bulletins.';
    document.getElementById('page-icon').innerHTML = '<i class="fas fa-bullhorn"></i>';
</script>

<div class="feed-container max-w-7xl mx-auto px-3 sm:px-5 py-6 space-y-6">

    <?php if(empty($announcements)): ?>
        <div class="post-card w-full p-12 text-center shadow-sm rounded-lg bg-white">
            <div class="w-20 h-20 bg-green-300 rounded-full flex items-center justify-center mx-auto mb-6 text-green-900">
                <i class="fas fa-camera-retro text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-green-900 tracking-tight">No posts yet</h3>
            <p class="text-green-900 text-sm mt-2">When the SSG posts updates, they'll appear here in your feed.</p>
        </div>
    <?php else: ?>
        <?php foreach($announcements as $row): ?>
            <?php 
            $badge_color = 'text-green-900 bg-green-300';
            if($row['category'] == 'Emergency') $badge_color = 'text-red-600 bg-red-50';
            if($row['category'] == 'Academic') $badge_color = 'text-blue-600 bg-blue-50';
            if($row['category'] == 'Events') $badge_color = 'text-green-600 bg-green-50';
            if($row['category'] == 'General') $badge_color = 'text-yellow-600 bg-yellow-50';

            // Fetch like and comment counts
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM post_likes WHERE post_id=?");
            $stmt->execute([$row['id']]);
            $like_count = $stmt->fetch()['total'];

            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM post_comments WHERE post_id=?");
            $stmt->execute([$row['id']]);
            $comment_count = $stmt->fetch()['total'];

            // Check if liked/bookmarked by current user
            $stmt = $pdo->prepare("SELECT id FROM post_likes WHERE post_id=? AND student_id=?");
            $stmt->execute([$row['id'],$student_id]);
            $liked = $stmt->fetch() ? true : false;

            $stmt = $pdo->prepare("SELECT id FROM post_bookmarks WHERE post_id=? AND student_id=?");
            $stmt->execute([$row['id'],$student_id]);
            $bookmarked = $stmt->fetch() ? true : false;
            ?>
            <div class="post-card w-full bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300">

                <!-- Post Header -->
                <div class="p-4 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <img class="h-10 w-10 rounded-full ring-2 ring-green-50 p-0.5" src="https://ui-avatars.com/api/?name=Admin&background=4f46e5&color=fff" alt="">
                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-300 border-2 border-green-400 rounded-full"></div>
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-bold text-sm text-green-900">SSG Administrator</span>
                                <i class="fas fa-check-circle text-green-500 text-[10px]"></i>
                            </div>
                            <p class="text-[10px] text-green-900 font-medium"><?php echo date('M d \a\t h:i A', strtotime($row['created_at'])); ?></p>
                        </div>
                    </div>
                    <span class="px-3 py-1 <?php echo $badge_color; ?> text-[9px] font-black rounded-full uppercase tracking-tighter">
                        <?php echo htmlspecialchars($row['category']); ?>
                    </span>
                </div>

                <!-- Post Content -->
                <div class="px-4 pb-4">
                    <h3 class="text-lg font-bold text-green-900 mb-3 leading-snug"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p class="text-sm text-green-900 leading-relaxed whitespace-pre-line"><?php echo htmlspecialchars($row['content']); ?></p>
                </div>

                <?php if($row['image_path']): ?>
                    <div class="aspect-auto bg-green-300 border-y border-green-400 overflow-hidden">
                        <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="Post image" class="w-full h-auto object-contain max-h-[400px] hover:scale-[1.01] transition-transform duration-500">
                    </div>
                <?php endif; ?>

                <!-- Interaction Bar -->
                <div class="p-2 px-4 flex items-center justify-between border-t border-green-400">

                    <div class="flex items-center space-x-6">

                    <!-- Inline Comment Form -->
<div class="px-4 pb-4 comment-form-container hidden" id="comment-form-<?php echo $row['id']; ?>">
    <form class="flex space-x-2 comment-form" data-post="<?php echo $row['id']; ?>">
        <input type="text" name="comment" placeholder="Write a comment..." class="flex-1 border rounded px-3 py-1 text-sm" required>
        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm">Send</button>
    </form>
</div>

                        <!-- Like -->
                        <button class="flex items-center space-x-2 text-green-900 group like-btn" data-post="<?php echo $row['id']; ?>">
                            <div class="p-2 rounded-full group-hover:bg-red-50 transition-colors">
                                <i class="<?php echo $liked?'fas':'far'; ?> fa-heart text-xl"></i>
                            </div>
                            <span class="text-xs font-bold like-count"><?php echo $like_count; ?></span>
                        </button>

                        <!-- Comment -->
                        <button class="flex items-center space-x-2 text-green-900 group comment-btn" data-post="<?php echo $row['id']; ?>">
                            <div class="p-2 rounded-full group-hover:bg-green-300 transition-colors">
                                <i class="far fa-comment text-xl"></i>
                            </div>
                            <span class="text-xs font-bold comment-count"><?php echo $comment_count; ?></span>
                        </button>


                    </div>

                    <!-- Bookmark -->
                    <button class="text-green-900 hover:text-green-900 p-2 bookmark-btn" data-post="<?php echo $row['id']; ?>">
                        <i class="<?php echo $bookmarked?'fas':'far'; ?> fa-bookmark text-xl"></i>
                    </button>

                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>

<script>
document.querySelectorAll('.like-btn').forEach(btn=>{
    btn.addEventListener('click', function(){
        let postId = this.dataset.post;
        fetch('interaction.php', {
            method:'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body:'post_id='+postId+'&action=like'
        }).then(res=>res.json()).then(data=>{
            if(data.status==='ok'){
                this.querySelector('.like-count').innerText = data.count;
                this.querySelector('i').classList.toggle('fas',data.liked);
                this.querySelector('i').classList.toggle('far',!data.liked);
            }
        });
    });
});

document.querySelectorAll('.bookmark-btn').forEach(btn=>{
    btn.addEventListener('click', function(){
        let postId = this.dataset.post;
        fetch('interaction.php', {
            method:'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body:'post_id='+postId+'&action=bookmark'
        }).then(res=>res.json()).then(data=>{
            if(data.status==='ok'){
                this.querySelector('i').classList.toggle('fas',data.bookmarked);
                this.querySelector('i').classList.toggle('far',!data.bookmarked);
            }
        });
    });
});

document.querySelectorAll('.comment-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        let postId = this.dataset.post;
        let formContainer = document.getElementById('comment-form-' + postId);
        formContainer.classList.toggle('hidden'); // show/hide form
        formContainer.querySelector('input').focus();
    });
});

document.querySelectorAll('.comment-form').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();
        let postId = this.dataset.post;
        let input = this.querySelector('input[name="comment"]');
        let comment = input.value.trim();
        if(!comment) return;

        fetch('interaction.php', {
            method:'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body:'post_id='+postId+'&action=feedback_comment&comment='+encodeURIComponent(comment)
        }).then(res=>res.json()).then(data=>{
            if(data.status==='ok'){
                // Update comment count in the post
                let countEl = document.querySelector('.comment-btn[data-post="'+postId+'"] .comment-count');
                countEl.innerText = parseInt(countEl.innerText)+1;
                input.value = ''; // clear input
            }
        });
    });
});
</script>