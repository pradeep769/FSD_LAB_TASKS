<?php
include "db.php";

/* Customer Order History using JOIN */
$order_query = "
SELECT 
    o.order_id,
    c.customer_name,
    p.product_name,
    p.price,
    o.quantity,
    (p.price * o.quantity) AS total_amount,
    o.order_date
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
JOIN products p ON o.product_id = p.product_id
ORDER BY o.order_date DESC
";
$order_result = mysqli_query($conn, $order_query);

/* Highest Value Order using Subquery */
$highest_query = "
SELECT 
    o.order_id,
    c.customer_name,
    p.product_name,
    (p.price * o.quantity) AS total_amount
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
JOIN products p ON o.product_id = p.product_id
WHERE (p.price * o.quantity) = (
    SELECT MAX(p2.price * o2.quantity)
    FROM orders o2
    JOIN products p2 ON o2.product_id = p2.product_id
)
";
$highest_result = mysqli_query($conn, $highest_query);

/* Most Active Customer using Subquery */
$active_query = "
SELECT customer_name
FROM customers
WHERE customer_id = (
    SELECT customer_id
    FROM orders
    GROUP BY customer_id
    ORDER BY COUNT(*) DESC
    LIMIT 1
)
";
$active_result = mysqli_query($conn, $active_query);
$active_customer = mysqli_fetch_assoc($active_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Order Management Dashboard</h1>

    <div class="info-boxes">
        <div class="card">
            <h3>Most Active Customer</h3>
            <p>
                <?php echo $active_customer ? $active_customer['customer_name'] : 'No data'; ?>
            </p>
        </div>

        <div class="card">
            <h3>Highest Value Order</h3>
            <?php
            if (mysqli_num_rows($highest_result) > 0) {
                while ($row = mysqli_fetch_assoc($highest_result)) {
                    echo "<p>Order ID: " . $row['order_id'] . "<br>";
                    echo "Customer: " . $row['customer_name'] . "<br>";
                    echo "Product: " . $row['product_name'] . "<br>";
                    echo "Amount: ₹" . $row['total_amount'] . "</p>";
                }
            } else {
                echo "<p>No data</p>";
            }
            ?>
        </div>
    </div>

    <h2>Customer Order History</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total Amount</th>
            <th>Order Date</th>
        </tr>

        <?php
        if (mysqli_num_rows($order_result) > 0) {
            while ($row = mysqli_fetch_assoc($order_result)) {
                echo "<tr>
                        <td>{$row['order_id']}</td>
                        <td>{$row['customer_name']}</td>
                        <td>{$row['product_name']}</td>
                        <td>₹{$row['price']}</td>
                        <td>{$row['quantity']}</td>
                        <td>₹{$row['total_amount']}</td>
                        <td>{$row['order_date']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No orders found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>