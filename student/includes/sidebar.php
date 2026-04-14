<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<!-- Top Sticky Navigation Bar -->
<header class="fixed top-0 left-0 right-0 h-16 bg-white border-b border-gray-100 z-50 shadow-sm flex items-center px-4 md:px-8">
    <div class="max-w-7xl mx-auto w-full flex items-center justify-between">

        <!-- Logo -->
<div class="flex items-center space-x-3 min-w-max">

    <img src="../assets/ssg-logo.png"
         alt="SSG Logo"
         class="h-12 w-12 object-contain">

    <span class="font-black text-2xl tracking-tighter text-green-900 hidden sm:inline-block">
        SSG
    </span>

</div>

        <!-- Navigation -->
        <nav class="hidden md:flex items-center space-x-1">

            <a href="index.php"
               class="px-6 py-2 rounded-xl transition-all flex flex-col items-center group
               <?php echo $current == 'index.php' ? 'text-green-900' : 'text-green-900 hover:bg-gray-50'; ?>">
                <i class="fas fa-home text-xl"></i>
                <div class="w-8 h-1 bg-green-900 rounded-full mt-1
                <?php echo $current == 'index.php' ? 'opacity-100' : 'opacity-0 group-hover:opacity-20'; ?>"></div>
            </a>

            <a href="calendar.php"
               class="px-6 py-2 rounded-xl transition-all flex flex-col items-center group
               <?php echo $current == 'calendar.php' ? 'text-green-900' : 'text-green-900 hover:bg-gray-50'; ?>">
                <i class="fas fa-calendar-days text-xl"></i>
                <div class="w-8 h-1 bg-green-600 rounded-full mt-1
                <?php echo $current == 'calendar.php' ? 'opacity-100' : 'opacity-0 group-hover:opacity-20'; ?>"></div>
            </a>

            <a href="violations.php"
               class="px-6 py-2 rounded-xl transition-all flex flex-col items-center group
               <?php echo $current == 'violations.php' ? 'text-green-900' : 'text-green-900 hover:bg-gray-50'; ?>">
                <i class="fas fa-user-shield text-xl"></i>
                <div class="w-8 h-1 bg-green-600 rounded-full mt-1
                <?php echo $current == 'violations.php' ? 'opacity-100' : 'opacity-0 group-hover:opacity-20'; ?>"></div>
            </a>

            <a href="feedback.php"
               class="px-6 py-2 rounded-xl transition-all flex flex-col items-center group
               <?php echo $current == 'feedback.php' ? 'text-green-900' : 'text-green-900 hover:bg-gray-50'; ?>">
                <i class="fas fa-comments text-xl"></i>
                <div class="w-8 h-1 bg-green-600 rounded-full mt-1
                <?php echo $current == 'feedback.php' ? 'opacity-100' : 'opacity-0 group-hover:opacity-20'; ?>"></div>
            </a>

            <a href="org-structure.php"
               class="px-6 py-2 rounded-xl transition-all flex flex-col items-center group
               <?php echo $current == 'org-structure.php' ? 'text-green-900' : 'text-green-900 hover:bg-gray-50'; ?>">
                <i class="fas fa-user-group text-xl"></i>
                <div class="w-8 h-1 bg-green-600 rounded-full mt-1
                <?php echo $current == 'org-structure.php' ? 'opacity-100' : 'opacity-0 group-hover:opacity-20'; ?>"></div>
            </a>

        </nav>

        <!-- Profile / Logout -->
        <div class="flex items-center space-x-4">
            <div class="hidden sm:flex items-center space-x-3 bg-gray-50 p-1 pr-4 rounded-full border border-gray-100">
                <img class="h-8 w-8 rounded-full border border-white shadow-sm"
                     src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['student_name']); ?>&background=random"
                     alt="">
                <span class="text-xs font-bold text-green-900">
                    <?php echo explode(' ', $_SESSION['student_name'])[0]; ?>
                </span>
            </div>

            <a href="logout.php"
   class="w-10 h-10 rounded-full bg-gray-50 hover:bg-red-50 text-green-900 hover:text-red-600 flex items-center justify-center transition-all border border-gray-100">
    <i class="fas fa-arrow-right-from-bracket"></i>
</a>
        </div>

    </div>
</header>

<div class="h-16"></div>