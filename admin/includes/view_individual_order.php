<?php
if (isset($_GET['o_id'])) {
    $order_id = mysqli_real_escape_string($connection, $_GET['o_id']);

    $query = "SELECT * FROM orders WHERE order_id = {$order_id}";
    $select_order = mysqli_query($connection, $query);
    $order_data = mysqli_fetch_assoc($select_order);

    if ($order_data) {
?>
    <h3>Order Details for Order #<?php echo $order_id; ?></h3>
    <table class="table table-bordered table-hover table-striped">
        <thead>
            <tr class="warning">
                <th>Product ID</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $item_query = "SELECT * FROM order_items WHERE order_id = {$order_id}";
            $select_items = mysqli_query($connection, $item_query);

            while ($row = mysqli_fetch_assoc($select_items)) {
                $p_id = $row['product_id'];
                $price = $row['price'];
                $qty = $row['quantity'];
                $subtotal = $price * $qty;

                echo "<tr>";
                echo "<td>{$p_id}</td>";
                echo "<td>\${$price}</td>";
                echo "<td>{$qty}</td>";
                echo "<td>\${$subtotal}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    
    <div class="pull-right">
        <h4><strong>Total: ₱ <?php echo $order_data['total_amount']; ?></strong></h4>
    </div>
    <a href="orders.php">Back to All Orders</a>

<?php 
    } else {
        echo "Order not found.";
    }
} 
?>