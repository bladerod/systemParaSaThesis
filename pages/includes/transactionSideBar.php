<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 fixed-start" 
id="sidenav-main" style="width: 60px; margin: 0; z-index: 1; background: linear-gradient(180deg, #ffffffff 0%, #ffffffff 100%); box-shadow: 2px 0 10px rgba(0,0,0,0.1);">
    <div class="sidenav-header" style="padding: 20px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div style="text-align: center;">
            <i class="fa fa-coffee" style="font-size: 28px; color: #000000ff;"></i>
        </div>
    </div>
    <div class="collapse navbar-collapse h-auto w-auto" id="sidenav-collapse-main" style="padding: 15px 0;">
        <?php 
        $allowedRoles = ['Admin', 'Owner'];
        if(in_array($_SESSION['role'], $allowedRoles)){
            echo '
                <li style="list-style: none; margin-bottom: 10px;">
                    <a class="sidebar-link" href="../pages/dashboard" title="Dashboard" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px;">
                        <i class="fa fa-area-chart" aria-hidden="true" style="font-size: 22px; color: #000000ff;"></i>
                    </a>
                </li>
            ';
        }
        ?>
        <!-- <li style="list-style: none; margin-bottom: 10px;">
            <a class="sidebar-link" id="showTransactionHistoryBtn" title="Transaction History" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px; cursor: pointer;">
                <i class="fa fa-history" aria-hidden="true" style="font-size: 22px; color: #000000ff;"></i> 
            </a>
        </li> -->
        <li style="list-style: none; margin-bottom: 10px;">
            <a class="sidebar-link" id="showHeldOrdersBtn" title="Held Orders" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px; cursor: pointer;">
                <i class="fa fa-tags" aria-hidden="true" style="font-size: 22px; color: #000000ff;"></i> 
            </a>
        </li>
        <li style="list-style: none; margin-bottom: 10px;">
            <a class="sidebar-link" id="membership" title="Membership Card" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px; cursor: pointer;">
                <i class="fa fa-id-card" aria-hidden="true" style="font-size: 22px; color: #000000ff;"></i>
            </a>
        </li>
        <li style="list-style: none; margin-bottom: 10px;">
            <a class="sidebar-link" data-bs-toggle="modal" data-bs-target="#addMemberModal" title="Add Member" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px; cursor: pointer;">
                <i class="fas fa-plus" aria-hidden="true" style="font-size: 22px; color: #000000ff;"></i> 
            </a>
        </li>
        <li style="list-style: none; margin-bottom: 10px;">
            <a class="sidebar-link" id="renewMembership" title="Renew Membership" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px; cursor: pointer;">
                <i class="fas fa-sync-alt" aria-hidden="true" style="font-size: 22px; color: #000000ff;"></i> 
            </a>
        </li>
        <li style="list-style: none; margin-bottom: 10px;">
            <a class="sidebar-link" id="cashBalanceBtn" title="Cash Balance Management" style="display: flex; align-items: center; justify-content: center; padding: 15px; transition: all 0.3s ease; border-radius: 12px; margin: 0 10px; cursor: pointer;">
                <i class="fas fa-cash-register me-1" style="font-size: 22px; color: #000000ff;"></i>
            </a>
        </li>
        
    </div>
    
    <style>
        .sidebar-link {
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar-link:hover i {
            color: #ffffffff;
            transform: scale(1.1);
        }
        
        .sidebar-link i {
            transition: all 0.3s ease;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: #D4A574;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        
        .sidebar-link:hover::before {
            transform: scaleY(1);
        }
    </style>
</aside>