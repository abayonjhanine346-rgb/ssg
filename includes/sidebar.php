<?php
session_start();
$current = basename($_SERVER['PHP_SELF']);

// Safe defaults
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin User';
$admin_position = isset($_SESSION['admin_position']) ? $_SESSION['admin_position'] : 'Administrator';

// Extract only first and last name initials
$name_parts = explode(' ', $admin_name);
$initials = '';
if(count($name_parts) >= 2){
    // First and last name
    $initials = strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[count($name_parts)-1], 0, 1));
} else {
    // If only one word in name, use first letter twice
    $initials = strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[0], 0, 1));
}
?>

<aside class="w-64 bg-green-900 text-white flex-shrink-0 hidden md:flex flex-col">
    <div class="p-6 flex flex-col items-center justify-center space-y-3">
        <img src="./assets/ssg-logo.png"
             alt="SSG Logo"
             class="h-16 w-16 object-contain">

        <h1 class="text-2xl font-bold tracking-wider text-white">
            SSG ADMIN
        </h1>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <!-- Sidebar navigation (unchanged) -->
        <a href="index.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'index.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-home w-6 text-center mr-3"></i>
            <span>Dashboard</span>
        </a>

        <a href="students.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'students.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-users w-6 text-center mr-3"></i>
            <span>Students List</span>
        </a>

        <a href="announcements.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'announcements.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-bullhorn w-6 text-center mr-3"></i>
            <span>Announcements</span>
        </a>

        <a href="calendar.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'calendar.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-calendar-alt w-6 text-center mr-3"></i>
            <span>Calendar</span>
        </a>

        <a href="violations.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'violations.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-gavel w-6 text-center mr-3"></i>
            <span>Violations</span>
        </a>

        <a href="feedback.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'feedback.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-comments w-6 text-center mr-3"></i>
            <span>Feedback</span>
        </a>

        <a href="org-structure.php"
           class="flex items-center px-4 py-3 rounded-lg transition-colors group
           <?php echo $current == 'org-structure.php' ? 'bg-green-800 text-white border-l-4 border-yellow-400' : 'text-green-100 hover:bg-green-800'; ?>">
            <i class="fas fa-sitemap w-6 text-center mr-3"></i>
            <span>Org Structure</span>
        </a>
    </nav>

    <div class="p-4 border-t border-green-800">
        <a href="logout.php"
           class="w-full flex items-center px-4 py-2 text-green-100 hover:bg-green-800 rounded-lg transition-colors">
            <i class="fas fa-sign-out-alt w-6 text-center mr-3"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<div class="flex-1 flex flex-col overflow-hidden">
    <header class="h-16 bg-green-900 border-b border-gray-200 flex items-center justify-between px-8">
        <div class="flex items-center">
            <button class="md:hidden mr-4 text-gray-500">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
        <div class="flex items-center space-x-4">
            <!-- Welcome, Position + Full Name -->
            <span class="text-sm text-green-50">
                Welcome, <?php echo $admin_position . ' ' . $admin_name; ?>
            </span>

            <!-- Avatar showing first and last name initials -->
            <img class="h-8 w-8 rounded-full bg-gray-200"
                 src="https://ui-avatars.com/api/?name=<?php echo urlencode($initials); ?>&background=16a34a&color=fff"
                 alt="Admin Avatar">
        </div>
    </header>

    <main class="flex-1 overflow-y-auto p-8 bg-green-200"> <!-- bg body color-->