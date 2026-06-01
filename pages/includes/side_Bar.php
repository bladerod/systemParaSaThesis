<style>
    /* Professional Sidebar Styling */
.sidenav {
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    z-index: 1000;
}

/* Header Styling */
.sidenav-header {
    padding: 1.25rem 1rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.navbar-brand {
    display: flex;
    align-items: center;
    padding: 0.5rem 0;
    transition: opacity 0.3s ease;
}

.navbar-brand:hover {
    opacity: 0.9;
}

.navbar-brand-img {
    width: 40px;
    height: 40px;
    object-fit: contain;
}

.navbar-brand span {
    color: #3e2723;
    font-weight: 600;
    letter-spacing: -0.5px;
}

/* Horizontal divider */
.horizontal.dark {
    background-image: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.1), transparent);
    height: 1px;
    margin: 0;
    border: none;
}

/* Navigation Items */
.navbar-nav {
    padding: 0.5rem 0;
}

.nav-item {
    margin: 0.15rem 0;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    margin: 0 0.75rem;
    border-radius: 10px;
    color: #000000ff;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    text-decoration: none;
}

.nav-link:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    color: #3e2723;
    transform: translateX(4px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

/* Icon Styling */
.nav-link .text-center {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.75rem;
}

.nav-link i,
.nav-link img {
    opacity: 0.8;
    transition: opacity 0.2s ease;
}

.nav-link:hover i,
.nav-link:hover img {
    opacity: 1;
}

/* Chevron Icon */
.ikaw {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0.6;
}

.nav-link:not(.collapsed) .ikaw {
    transform: rotate(180deg);
}

/* Dropdown/Collapse Sections */
.collapse {
    transition: all 0.3s ease-in-out;
}

.drop {
    padding: 0.25rem 0;
    margin-left: 2.5rem;
    position: relative;
}

.drop::before {
    content: '';
    position: absolute;
    left: -1rem;
    top: 0.5rem;
    bottom: 0.5rem;
    width: 2px;
    background: linear-gradient(180deg, #e0e0e0 0%, transparent 100%);
    border-radius: 2px;
}

/* Dropdown Items */
.drop .nav-item {
    margin: 0.1rem 0;
    list-style: none;
}

.drop .nav-link {
    padding: 0.6rem 1rem;
    margin: 0 0.5rem 0 0;
    font-size: 0.875rem;
    font-weight: 500;
    color: #030303ff;
    border-radius: 8px;
}

.drop .nav-link:hover,
.drop .nav-link.drophover:hover {
    background-color: #f5f5f5;
    color: #3e2723;
    transform: translateX(6px);
}

/* .drop .nav-link.active {
    background: linear-gradient(135deg, #966f61ff 0%, #966f61ff 100%);
    color: white !important;
} */

/* Smooth Animation for Collapsing */
.collapsing {
    transition: height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Mobile Sidebar Backdrop */
.sidenav-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5)  !important;
    z-index: 999;
    transition: opacity 0.3s ease;
}

.sidenav-backdrop.show {
    display: block;
    opacity: 1;
}

/* Mobile Sidebar */
#mobileSidenav {
    transform: translateX(-100%);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1001;
}

#mobileSidenav.show {
    transform: translateX(0);
}

/* Scrollbar Styling */
.sidenav::-webkit-scrollbar {
    width: 6px;
}

.sidenav::-webkit-scrollbar-track {
    background: transparent;
}

.sidenav::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 3px;
}

.sidenav::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.2);
}

/* Hover Effects Enhancement */
.nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 0;
    background: linear-gradient(180deg, #6d4c41 0%, #5d4037 100%);
    border-radius: 0 3px 3px 0;
    transition: height 0.3s ease;
}

.nav-link:hover::before {
    height: 60%;
}

.nav-link.active::before {
    height: 80%;
}

/* Text Styling */
.nav-link-text {
    color: #000;
    font-weight: 500;
    letter-spacing: 0.2px;
    transition: font-weight 0.2s ease;
}

.nav-link:hover .nav-link-text {
    font-weight: 600;
}

/* Responsive Adjustments */
@media (max-width: 1199.98px) {
    #sidenav-main {
        transform: translateX(-200%);
    }
    
    #mobileSidenav {
        display: block;
    }
}

@media (min-width: 1200px) {
    #mobileSidenav {
        display: none;
    }
    
    .sidenav-backdrop {
        display: none !important;
    }
}

/* Focus States for Accessibility */
.nav-link:focus {
    /* outline: 2px solid #6d4c41; */
    outline-offset: 2px;
}

/* Animation for Nav Items on Load */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.nav-item {
    animation: slideInLeft 0.4s ease forwards;
}

.nav-item:nth-child(1) { animation-delay: 0.05s; }
.nav-item:nth-child(2) { animation-delay: 0.1s; }
.nav-item:nth-child(3) { animation-delay: 0.15s; }
.nav-item:nth-child(4) { animation-delay: 0.2s; }
.nav-item:nth-child(5) { animation-delay: 0.25s; }
.nav-item:nth-child(6) { animation-delay: 0.3s; }
.nav-item:nth-child(7) { animation-delay: 0.35s; }
.nav-item:nth-child(8) { animation-delay: 0.4s; }
</style>



<!-- Sidebar for Desktop -->
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-white" id="sidenav-main">
    <div class="">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="dashboard" target="_self">
            <img src="../assets/img/logo.png" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold h5">Spot777Coffee</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse h-auto w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/dashboard" id="nav-dashboard">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-area-chart" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Dashboard</span>
                </a>
            </li>

            <!-- Products -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/product" id="nav-product">
                     <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-coffee" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Products</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../pages/members" id="nav-dashboard">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-id-card" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Membership</span>
                </a>
            </li>
            <!-- Inventory -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#inventoryCollapse" aria-expanded="false" onclick="toggleCollapse('inventoryCollapse')">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <img src="../assets/img/inventory.png" alt="Inventory" style="width: 15px; height: 15px; object-fit: contain;">
                    </div>
                    <span class="nav-link-text">Inventory</span>
                    
                </a>
                <div class="collapse" id="inventoryCollapse" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav nav-sm flex-column drop">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/purchaseOrder" id="nav-purchase">
                                <span class="nav-link-text">Purchase Order</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/ingredient" id="nav-ingredient">
                                <span class="nav-link-text">Ingredients</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/productRecipe" id="nav-unit">
                                <span class="nav-link-text">Products Recipe</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </li>

            <!-- POS -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/transaction" id="nav-pos">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <img src="../assets/img/cashier.png" alt="POS" style="width: 15px; height: 15px;; object-fit: contain;">
                    </div>
                    <span class="nav-link-text">POS</span>
                </a>
            </li>

            <!-- Sales Report -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#salesReportCollapse" aria-expanded="false" onclick="toggleCollapse('salesReportCollapse')">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-history" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">History</span>
                </a>
                <div class="collapse" id="salesReportCollapse" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav nav-sm flex-column drop">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/sale_report" id="nav-transaction-history">
                                <span class="nav-link-text">Transaction History</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/auditTrail" id="nav-audit">
                                <span class="nav-link-text">Audit Trail</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/membership_renewal_history" id="nav-void-history">
                                <span class="nav-link-text">Renewal History</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            
            
            <li class="nav-item">
                <a class="nav-link" href="../pages/reports">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-file-text" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Reports</span>
                </a>
            </li>

            <!-- Maintenance -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/fileMaintenance" onclick="closeMobileSidebar()">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-wrench" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">File Maintenance</span>
                </a>
            </li>

            <!-- Settings -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#settingsCollapse" aria-expanded="false" onclick="toggleCollapse('settingsCollapse')">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-sliders" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Settings</span>
                    
                </a>
                <div class="collapse" id="settingsCollapse" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav nav-sm flex-column drop">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/user" id="nav-users">
                                <span class="nav-link-text">Users</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/online_users" id="nav-online-users">
                                <span class="nav-link-text">Online Users</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/category" id="nav-category">
                                <span class="nav-link-text">Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/subCategory" id="nav-subcategory">
                                <span class="nav-link-text">Sub Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/addUnit" id="nav-unit">
                                <span class="nav-link-text">Units</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/suppliers" id="nav-supplier">
                                <span class="nav-link-text">Suppliers</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/supplier_ingredients" id="nav-users">
                                <span class="nav-link-text">Suppliers Ingredients</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/discount" id="nav-discount">
                                <span class="nav-link-text">Discount</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/settings" id="nav-settings">
                                <span class="nav-link-text">Other Settings</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</aside>

<!-- Backdrop for mobile sidebar -->
<div class="sidenav-backdrop" id="sidenavBackdrop" onclick="closeMobileSidebar()"></div>

<!-- Mobile Sidebar -->
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 fixed-start bg-white" id="mobileSidenav">
    <div class="">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="dashboard" target="_self">
            <img src="../assets/img/logo.png" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold h5">Spot777Coffee</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse h-auto w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/dashboard" id="nav-dashboard">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-area-chart" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Dashboard</span>
                </a>
            </li>

            <!-- Products -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/product" id="nav-product">
                     <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-coffee" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Products</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../pages/members" id="nav-dashboard">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-id-card" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Membership</span>
                </a>
            </li>
            <!-- Inventory -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#inventoryCollapse" aria-expanded="false" onclick="toggleCollapse('inventoryCollapse')">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <img src="../assets/img/inventory.png" alt="Inventory" style="width: 15px; height: 15px; object-fit: contain;">
                    </div>
                    <span class="nav-link-text">Inventory</span>
                    
                </a>
                <div class="collapse" id="inventoryCollapse" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav nav-sm flex-column drop">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/purchaseOrder" id="nav-purchase">
                                <span class="nav-link-text">Purchase Order</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/ingredient" id="nav-ingredient">
                                <span class="nav-link-text">Ingredients</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/productRecipe" id="nav-unit">
                                <span class="nav-link-text">Products Recipe</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </li>

            <!-- POS -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/transaction" id="nav-pos">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <img src="../assets/img/cashier.png" alt="POS" style="width: 15px; height: 15px;; object-fit: contain;">
                    </div>
                    <span class="nav-link-text">POS</span>
                </a>
            </li>

            <!-- Sales Report -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#salesReportCollapse" aria-expanded="false" onclick="toggleCollapse('salesReportCollapse')">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-history" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">History</span>
                    
                </a>
                <div class="collapse" id="salesReportCollapse" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav nav-sm flex-column drop">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/sale_report" id="nav-transaction-history">
                                <span class="nav-link-text">Transaction History</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/auditTrail" id="nav-audit">
                                <span class="nav-link-text">Audit Trail</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/membership_renewal_history" id="nav-void-history">
                                <span class="nav-link-text">Renewal History</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            
            
            <li class="nav-item">
                <a class="nav-link" href="../pages/reports">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-file-text" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Reports</span>
                </a>
            </li>

            <!-- Maintenance -->
            <li class="nav-item">
                <a class="nav-link" href="../pages/fileMaintenance" onclick="closeMobileSidebar()">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-wrench" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">File Maintenance</span>
                </a>
            </li>

            <!-- Settings -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#settingsCollapse" aria-expanded="false" onclick="toggleCollapse('settingsCollapse')">
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-sliders" aria-hidden="true"></i>
                    </div>
                    <span class="nav-link-text">Settings</span>
                    
                </a>
                <div class="collapse" id="settingsCollapse" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav nav-sm flex-column drop">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/user" id="nav-users">
                                <span class="nav-link-text">Users</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/online_users" id="nav-online-users">
                                <span class="nav-link-text">Online Users</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/category" id="nav-category">
                                <span class="nav-link-text">Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/subCategory" id="nav-subcategory">
                                <span class="nav-link-text">Sub Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/addUnit" id="nav-unit">
                                <span class="nav-link-text">Units</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/suppliers" id="nav-supplier">
                                <span class="nav-link-text">Suppliers</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/supplier_ingredients" id="nav-users">
                                <span class="nav-link-text">Suppliers Ingredients</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/discount" id="nav-discount">
                                <span class="nav-link-text">Discount</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/settings" id="nav-settings">
                                <span class="nav-link-text">Other Settings</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</aside>

<script>
// Toggle collapse and handle chevron rotation
function toggleCollapse(collapseId) {
    const collapseElement = document.getElementById(collapseId);
    const trigger = document.querySelector(`[href="#${collapseId}"]`);
    const chevron = trigger?.querySelector('.ikaw');
    
    // Close other collapses
    const allCollapses = document.querySelectorAll('.collapse.show');
    allCollapses.forEach(collapse => {
        if (collapse.id !== collapseId) {
            const otherTrigger = document.querySelector(`[href="#${collapse.id}"]`);
            const otherChevron = otherTrigger?.querySelector('.ikaw');
            if (otherChevron) {
                otherChevron.style.transform = 'rotate(0deg)';
            }
        }
    });
}

// Mobile Sidebar Functions
function openMobileSidebar() {
    const mobileSidebar = document.getElementById('mobileSidenav');
    const backdrop = document.getElementById('sidenavBackdrop');
    
    if (mobileSidebar && backdrop) {
        mobileSidebar.classList.add('show');
        backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeMobileSidebar() {
    const mobileSidebar = document.getElementById('mobileSidenav');
    const backdrop = document.getElementById('sidenavBackdrop');
    
    if (mobileSidebar && backdrop) {
        mobileSidebar.classList.remove('show');
        backdrop.classList.remove('show');
        document.body.style.overflow = '';
    }
}

// Set active navigation based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.includes(currentPage)) {
            link.classList.add('active');
            
            // If it's inside a collapse, expand the parent
            const parentCollapse = link.closest('.collapse');
            if (parentCollapse) {
                parentCollapse.classList.add('show');
                const trigger = document.querySelector(`[href="#${parentCollapse.id}"]`);
                if (trigger) {
                    trigger.classList.remove('collapsed');
                    trigger.setAttribute('aria-expanded', 'true');
                    const chevron = trigger.querySelector('.ikaw');
                    if (chevron) {
                        chevron.style.transform = 'rotate(180deg)';
                    }
                }
            }
        }
    });
    
    // Handle chevron rotation on collapse toggle
    const collapseTriggers = document.querySelectorAll('[data-bs-toggle="collapse"]');
    collapseTriggers.forEach(trigger => {
        const targetId = trigger.getAttribute('href').substring(1);
        const targetCollapse = document.getElementById(targetId);
        
        if (targetCollapse) {
            targetCollapse.addEventListener('show.bs.collapse', function() {
                const chevron = trigger.querySelector('.ikaw');
                if (chevron) {
                    chevron.style.transform = 'rotate(180deg)';
                }
            });
            
            targetCollapse.addEventListener('hide.bs.collapse', function() {
                const chevron = trigger.querySelector('.ikaw');
                if (chevron) {
                    chevron.style.transform = 'rotate(0deg)';
                }
            });
        }
    });
});

// Add hamburger menu button handler (if you have one)
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburgerMenu');
    if (hamburger) {
        hamburger.addEventListener('click', openMobileSidebar);
    }
});
</script>