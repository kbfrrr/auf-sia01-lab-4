<?php
include "includes/header.php";
include "includes/navigation.php";
?>

<div id="page-wrapper">
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    Welcome to Admin
                    <small>Orders</small>
                </h1>
            </div>
            <div class="col-xs-12">
                <div class="col-xs-12">
            <?php
            // Look for a 'source' in the URL (e.g., orders.php?source=view_order)
            if (isset($_GET['source'])) {
                $source = $_GET['source'];
            } else {
                $source = '';
            }
            switch ($source) {
                case 'view_order':
            include "./includes/view_individual_order.php";
            break;
                default:
                include "./includes/view_all_orders.php";
                break;
            }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php" ?>
