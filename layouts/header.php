<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Dashboard - Fixed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#3e2723',
                        background: '#f0f9f0',
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style type="text/css">
        body {
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }

        /* Sidebar Smooth Transitions */
        .sidebar-transition {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s ease-in-out;
        }

        .sidebar-item.active {
            background-color: #f0f9f0;
            color: #3e2723 !important;
            border-left: 4px solid #d4a373;
        }

        .sidebar-item.active i,
        .sidebar-item.active span {
            color: #3e2723 !important;
        }

        /* Hide text smoothly when sidebar is collapsed */
        .collapsed-text {
            transition: opacity 0.2s ease;
            white-space: nowrap;
        }

        .sidebar-collapsed .collapsed-text {
            opacity: 0;
            pointer-events: none;
            display: none;
        }

        /* Custom scrollbar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        /* Mobile Overlay */
        #sidebar-overlay {
            display: none;
        }

        #sidebar-overlay.active {
            display: block;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-800 font-poppins text-gray-900 dark:text-gray-100">

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 md:hidden"></div>

    <div class="flex h-screen overflow-hidden">

        <aside id="sidebar" class="sidebar-transition bg-primary text-white w-64 fixed h-full z-50 flex flex-col -translate-x-full md:translate-x-0">
            <div>
                <div class="p-5 flex items-center justify-between border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-chart-pie text-2xl text-yellow-500"></i>
                        <h1 class="text-xl font-bold collapsed-text">Dashboard</h1>
                    </div>
                    <button id="mobile-close" class="md:hidden text-white focus:outline-none">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="sidebar-scroll overflow-y-auto h-[calc(100vh-180px)]">
                    <ul class="mt-6 px-3">
                        <li class="sidebar-item active mb-1 rounded-lg transition-all overflow-hidden">
                            <a href="index.php" class="flex items-center px-4 py-3 hover:bg-white/10">
                                <i class="fas fa-home w-6 text-center"></i>
                                <span class="ml-3 collapsed-text">Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item mb-1 rounded-lg transition-all overflow-hidden text-gray-300">
                            <a href="members.php" class="flex items-center px-4 py-3 hover:bg-white/10">
                                <i class="fas fa-users-cog w-6 text-center"></i>
                                <span class="ml-3 collapsed-text">Manage Members</span>
                            </a>
                        </li>
                        <li class="sidebar-item mb-1 rounded-lg transition-all overflow-hidden text-gray-300">
                            <a href="upload.php" class="flex items-center px-4 py-3 hover:bg-white/10">
                                <i class="fas fa-chart-bar w-6 text-center"></i>
                                <span class="ml-3 collapsed-text">Upload File</span>
                            </a>
                        </li>

                        <li class="mt-6 px-4 mb-2 collapsed-text">
                            <div class="text-xs uppercase text-gray-400 font-semibold tracking-wider">Options</div>
                        </li>
                        <li class="dropdown group px-3">
                            <button onclick="toggleSidebarDropdown()" class="flex items-center justify-between w-full px-4 py-3 text-gray-300 hover:bg-white/10 rounded-lg transition-all">
                                <div class="flex items-center">
                                    <i class="fas fa-plug w-6 text-center"></i>
                                    <span class="ml-3 collapsed-text">Plugins</span>
                                </div>
                                <i id="dropdown-arrow" class="fas fa-chevron-down text-xs collapsed-text transition-transform"></i>
                            </button>
                            <div id="plugin-dropdown" class="hidden mt-2 pl-10 space-y-1">
                                <a href="#" class="block py-2 text-sm text-gray-400 hover:text-white transition-colors">Plugin 1</a>
                                <a href="#" class="block py-2 text-sm text-gray-400 hover:text-white transition-colors">Plugin 2</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="p-4 border-t border-white/10 bg-black/10">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-yellow-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-tie text-white"></i>
                    </div>
                    <div class="ml-3 collapsed-text overflow-hidden">
                        <p class="text-sm font-medium truncate">John Doe</p>
                        <p class="text-xs text-gray-400 truncate">Manager</p>
                    </div>
                </div>
            </div>
        </aside>
        <div id="main-content" class="flex-1 flex flex-col md:ml-64 transition-all duration-300 ease-in-out min-w-0">
            <header class="bg-white dark:bg-gray-900 shadow-sm z-40 sticky top-0">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center gap-4">
                        <button id="sidebar-toggle" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <i class="fas fa-bars text-xl text-gray-600 dark:text-gray-300"></i>
                        </button>
                        <h1 class="text-xl font-bold text-primary hidden md:block">Family Admin Panel</h1>
                    </div>

                    <div class="flex items-center space-x-3">
                        <button id="theme-toggle" class="p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">
                            <i class="fas fa-moon text-gray-600 dark:text-yellow-400"></i>
                        </button>

                        <div class="relative">
                            <button id="profile-menu-button" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-gray-100 transition-all focus:outline-none">
                                <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['user_name']; ?>&background=3e2723&color=fff"
                                    class="w-8 h-8 rounded-lg shadow-sm" alt="Admin">

                                <div class="hidden sm:flex flex-col items-start leading-tight">
                                    <span class="font-bold text-xs text-gray-800"><?php echo $_SESSION['user_name']; ?></span>
                                    <span class="text-[9px] text-amber-600 uppercase font-black tracking-tighter">Family Head</span>
                                </div>

                                <i class="fas fa-chevron-down text-[10px] text-gray-400 ml-1"></i>
                            </button>

                            <div id="profile-menu" class="absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-2xl py-2 hidden border border-gray-100 z-[100] animate-fade-in">

                                <a href="admin_profile.php" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-all font-medium">
                                    <i class="fas fa-user-shield mr-3 text-[#3e2723] opacity-70 w-4 text-center"></i>
                                    My Profile
                                </a>

                                <div class="h-px bg-gray-50 my-1"></div>

                                <a href="logout.php" class="flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-all font-bold">
                                    <i class="fas fa-sign-out-alt mr-3 opacity-70 w-4 text-center"></i>
                                    Logout
                                </a>
                            </div>
                        </div>




                    </div>
                </div>
            </header>