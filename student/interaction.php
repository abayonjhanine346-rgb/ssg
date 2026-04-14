<?php
require_once '../includes/db_connect.php';
session_start();

$student_id = $_SESSION['student_db_id'] ?? 0;
if(!$student_id){
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$post_id = $_POST['post_id'] ?? 0;
$action = $_POST['action'] ?? '';

if(!$post_id || !$action){
    echo json_encode(['status'=>'error','message'=>'Invalid request']);
    exit;
}

switch($action){
    case 'like':
        // Check if already liked
        $stmt = $pdo->prepare("SELECT id FROM post_likes WHERE post_id=? AND student_id=?");
        $stmt->execute([$post_id, $student_id]);
        if($stmt->fetch()){
            // Unlike
            $stmt = $pdo->prepare("DELETE FROM post_likes WHERE post_id=? AND student_id=?");
            $stmt->execute([$post_id, $student_id]);
            $liked = false;
        } else {
            // Like
            $stmt = $pdo->prepare("INSERT INTO post_likes (post_id, student_id) VALUES (?,?)");
            $stmt->execute([$post_id, $student_id]);
            $liked = true;
        }

        // Total likes
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM post_likes WHERE post_id=?");
        $stmt->execute([$post_id]);
        $count = $stmt->fetch()['total'];

        echo json_encode(['status'=>'ok','liked'=>$liked,'count'=>$count]);
        break;

    case 'bookmark':
        // Check if bookmarked
        $stmt = $pdo->prepare("SELECT id FROM post_bookmarks WHERE post_id=? AND student_id=?");
        $stmt->execute([$post_id, $student_id]);
        if($stmt->fetch()){
            // Remove bookmark
            $stmt = $pdo->prepare("DELETE FROM post_bookmarks WHERE post_id=? AND student_id=?");
            $stmt->execute([$post_id, $student_id]);
            $bookmarked = false;
        } else {
            // Add bookmark
            $stmt = $pdo->prepare("INSERT INTO post_bookmarks (post_id, student_id) VALUES (?,?)");
            $stmt->execute([$post_id, $student_id]);
            $bookmarked = true;
        }

        echo json_encode(['status'=>'ok','bookmarked'=>$bookmarked]);
        break;

    case 'comment':
        $comment = trim($_POST['comment'] ?? '');
        if($comment){
            $stmt = $pdo->prepare("INSERT INTO post_comments (post_id, student_id, comment) VALUES (?,?,?)");
            $stmt->execute([$post_id, $student_id, $comment]);
            echo json_encode(['status'=>'ok','comment'=>$comment]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Empty comment']);
        }
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Unknown action']);
        break;

    case 'feedback_comment':
    $comment = trim($_POST['comment'] ?? '');
    if($comment){
        $student_name = $_SESSION['student_name'] ?? 'Student';
        $student_id = $_SESSION['student_db_id'];

        // Get or create feedback thread
        $stmt = $pdo->prepare("SELECT id FROM feedback WHERE announcement_id=? AND student_id=?");
        $stmt->execute([$post_id, $student_id]);
        $feedback = $stmt->fetch();

        if($feedback){
            $feedback_id = $feedback['id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO feedback (announcement_id, student_id) VALUES (?, ?)");
            $stmt->execute([$post_id, $student_id]);
            $feedback_id = $pdo->lastInsertId();
        }

        // Insert comment
        $stmt = $pdo->prepare("INSERT INTO feedback_messages (feedback_id, message, sender) VALUES (?, ?, ?)");
        $stmt->execute([$feedback_id, $comment, $student_name]);

        echo json_encode(['status'=>'ok']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Empty comment']);
    }
    break;
}