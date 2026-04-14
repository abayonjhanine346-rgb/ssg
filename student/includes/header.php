<?php require_once 'auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - SSG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            backdrop-filter: blur(10px);
            background: 
                linear-gradient(rgba(62,148,47,0.7), rgba(62,148,47,0.7)),
                url('../assets/bg-image.jpg'); /* image path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed; /* keeps it from scrolling */
        }
        .glass-sidebar {
            background: rgba(87, 205, 87, 0.8);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(231, 235, 229, 0.5);
        }
        .feed-container {
            max-width: 680px;
            margin: 0 auto;
        }
        .post-card {
            background: white;
            border: 1px solid #fcfcfc;
            border-radius: 12px;
        }
        .social-active {
            color: #4f46e5;
            position: relative;
        }
        .social-active::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #4f46e5;
            border-radius: 2px;
        }
    </style>
</head>