{{-- resources/views/components/sidebar.blade.php --}}
<aside id="sidebar" class="fixed left-0 top-0 z-40 h-screen w-64 bg-white border-r border-gray-200 transition-transform -translate-x-full lg:translate-x-0">
    <div class="h-full px-3 py-4 overflow-y-auto">
        {{-- Logo/Brand --}}
        <div class="flex items-center justify-between mb-6 px-3">
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">2</span>
                </div>
                <span class="text-xl font-semibold text-gray-800">Sidebar</span>
            </a>
            <button id="closeSidebar" class="lg:hidden p-2 text-gray-500 rounded-lg hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Menu --}}
        <ul class="space-y-2 font-medium">
            <li>
                <a href="#" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-gray-100 group {{ request()->is('dashboard') ? 'bg-gray-100' : '' }}">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            {{-- Collapsible Users Menu --}}
            <li>
                <button type="button" class="flex items-center w-full p-3 text-gray-900 rounded-lg hover:bg-gray-100 group" data-collapse-toggle="users-menu">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="flex-1 ml-3 text-left whitespace-nowrap">Users</span>
                    <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <ul id="users-menu" class="hidden py-2 space-y-2">
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('users') ? 'bg-gray-100 text-blue-600' : '' }}">
                            All Users
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('users/create') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Add User
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('users/roles') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Roles & Permissions
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Collapsible Projects Menu --}}
            <li>
                <button type="button" class="flex items-center w-full p-3 text-gray-900 rounded-lg hover:bg-gray-100 group" data-collapse-toggle="projects-menu">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    <span class="flex-1 ml-3 text-left whitespace-nowrap">Projects</span>
                    <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <ul id="projects-menu" class="hidden py-2 space-y-2">
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('projects') ? 'bg-gray-100 text-blue-600' : '' }}">
                            All Projects
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('projects/create') ? 'bg-gray-100 text-blue-600' : '' }}">
                            New Project
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('projects/archived') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Archived
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('projects/templates') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Templates
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Regular Analytics Item --}}
            <li>
                <a href="#" class="flex items-center p-3 text-gray-900 rounded-lg hover:bg-gray-100 group {{ request()->is('analytics*') ? 'bg-gray-100' : '' }}">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="ml-3">Analytics</span>
                </a>
            </li>

            {{-- Collapsible Settings Menu --}}
            <li>
                <button type="button" class="flex items-center w-full p-3 text-gray-900 rounded-lg hover:bg-gray-100 group" data-collapse-toggle="settings-menu">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="flex-1 ml-3 text-left whitespace-nowrap">Settings</span>
                    <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <ul id="settings-menu" class="hidden py-2 space-y-2">
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('settings/profile') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Profile
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('settings/security') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Security
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center p-2 pl-11 text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->is('settings/notifications') ? 'bg-gray-100 text-blue-600' : '' }}">
                            Notifications
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        {{-- Bottom Section --}}
        <div class="absolute bottom-4 left-0 right-0 px-3">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Need help?</p>
                <a href="#" class="text-sm font-medium text-blue-600 hover:underline">Contact Support</a>
            </div>
        </div>
    </div>
</aside>

{{-- Backdrop for mobile --}}
<div id="sidebarBackdrop" class="hidden fixed inset-0 z-30 bg-gray-900 bg-opacity-50 lg:hidden"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('toggleSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        // Sidebar toggle functionality
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });
        }

        // Collapsible menu functionality
        const collapseButtons = document.querySelectorAll('[data-collapse-toggle]');
        
        collapseButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-collapse-toggle');
                const targetMenu = document.getElementById(targetId);
                const chevron = this.querySelector('svg:last-child');
                
                if (targetMenu) {
                    // Toggle visibility
                    targetMenu.classList.toggle('hidden');
                    
                    // Rotate chevron
                    if (targetMenu.classList.contains('hidden')) {
                        chevron.style.transform = 'rotate(0deg)';
                    } else {
                        chevron.style.transform = 'rotate(180deg)';
                    }
                }
            });
        });
    });
</script>