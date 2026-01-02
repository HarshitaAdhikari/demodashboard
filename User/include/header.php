     <?php
$queryAccess = mysqli_query($con, "SELECT name,user_id,member_id,topup_flag,wallet,fundWallet,email_id,phone FROM meddolic_user_details WHERE user_id='$_SESSION[member_user_id]'");
if ($valAccess = mysqli_fetch_array(result: $queryAccess)) {
  $userName = $valAccess['name'];
  $userId = $valAccess['user_id'];
  $memberId = $valAccess['member_id'];
  $topupFlag = $valAccess['topup_flag'];
  $incomeWallet = $valAccess['wallet'];
  $fundWallet = $valAccess['fundWallet'];
  $emailId = $valAccess['email_id'];
  $phone = $valAccess['phone'];
} ?>
<body>

<div class="sidebar-overlay"></div>

<!-- NAV HEADER -->
 <div class="nav-header">
            <div class="brand-logo">
                <a href="#">
<b class="logo-abbr d-block d-md-none">
    <img src="assets/images/favicon.png" alt="">
</b>
                    <span class="logo-compact"><img src="assets/images/favicon.png" alt=""></span>
                    <span class="brand-title">
                        <img src="assets/images/logo.png" alt="">
                    </span>
                </a>
            </div>
        </div>

<!-- HEADER -->
<div class="header">
    <div class="header-content clearfix">

        <div class="nav-control">
            <div id="custom-hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

    <div class="header-right">
                    <ul class="clearfix">
                          
                
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                <span class="activity active"></span>
                                <img src="assets/images/user/1.png" height="40" width="40" alt="">
                            </div>
                            <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <li>
                                            <a href="myprofile"><i class="icon-user"></i> <span>Profile</span></a>
                                        </li>
                                        
                                        <li><a href="signout"><i class="icon-key"></i> <span>Logout</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
    </div>
</div>
