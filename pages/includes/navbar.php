<nav class="sticky top-0 z-10 bg-white shadow-sm rounded-xl px-0 mx-3 mt-3" id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-3 px-4">
        <div class="flex items-center justify-between">
            <!-- Left side - Search bar -->
            <div class="flex items-center flex-1 md:mr-4">
                <div class="relative w-full max-w-md">
                    <input type="text" class="w-full pl-4 pr-12 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Search..." aria-label="Search">
                    <button class="absolute right-0 top-0 h-full px-3 text-gray-500 hover:text-blue-600 transition" type="button">
                        <i class="bx bx-search text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Right side - User Profile Dropdown -->
            <div class="flex items-center space-x-4">
                <!-- User Profile Dropdown -->
                <div class="relative" id="profileDropdown">
                    <button class="flex items-center space-x-2 focus:outline-none" id="profileDropdownButton" aria-expanded="false">
                        <div class="flex items-center space-x-2">
                            <img src="../assets/img/team-2.jpg" class="rounded-full w-8 h-8 object-cover" width="32" height="32">
                            <div class="hidden md:block text-left">
                                <span class="font-semibold text-sm">Name</span>
                                <span class="text-gray-400 mx-1">/</span>
                                <small class="text-gray-500 text-xs">Role</small>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 hidden" id="profileDropdownMenu">
                        <a href="profile.php" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                            <i class="fa fa-user mr-3 text-gray-500" aria-hidden="true"></i>
                            <span>My Profile</span>
                        </a>
                        <a href="settings.php" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                            <i class="fas fa-cog mr-3 text-gray-500"></i>
                            <span>Settings</span>
                        </a>
                        <hr class="my-1 border-t border-gray-200">
                        <a href="logout.php" class="flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            <i class="fas fa-sign-out-alt mr-3 text-red-500"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- JavaScript for dropdown toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownButton = document.getElementById('profileDropdownButton');
        const dropdownMenu = document.getElementById('profileDropdownMenu');
        
        if (dropdownButton && dropdownMenu) {
            dropdownButton.addEventListener('click', function(e) {
                e.preventDefault();
                dropdownMenu.classList.toggle('hidden');
                const expanded = dropdownButton.getAttribute('aria-expanded') === 'true' ? 'false' : 'true';
                dropdownButton.setAttribute('aria-expanded', expanded);
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!dropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                    dropdownMenu.classList.add('hidden');
                    dropdownButton.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>