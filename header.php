<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<header style="background:#222; padding:15px; color:white;">
    <b>FSSM USER PANEL</b>

    <nav style="margin-top:10px;">
        <a href="dashboard.php" style="color:white;">Home</a> |

         <a href="repurchase.php" style="color:lightgreen;">Repurchase</a> |

        <a href="kyc.php" style="color:white;">KYC</a> |

        <?php if (($user['id_status'] ?? '') === 'INACTIVE') { ?>
            <a href="activate_id.php" style="color:yellow;">Activate ID</a> |
        <?php } ?>

        <?php if (($user['id_status'] ?? '') === 'ACTIVE') { ?>
            
        <?php } ?>

        <a href="logout.php" style="color:red;">Logout</a>

        <a href="direct_downline.php">My Downline</a>

        
    </nav>
</header>

<hr>
