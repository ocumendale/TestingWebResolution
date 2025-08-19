<?php
// view_inventory.php
include 'db.php';

// Fetch all products
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        img {
            width: 80px;
            height: auto;
        }
        .action-links a {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <h1>Product Inventory</h1>
    <a href="addproduct.html">+ Add Product</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Details</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Product Image">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td>$<?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['stock'] ?></td>
                    <td>
                        <?php
                        // Show only details relevant to the category
                        switch ($row['category']) {
                            case 'ring':
                                echo "Size: {$row['ring_size']}<br>Material: {$row['material']}<br>Hypoallergenic: {$row['hypoallergenic']}<br>Gender: {$row['gender']}";
                                break;
                            case 'necklace':
                                echo "Length: {$row['necklace_length']}<br>Chain Type: {$row['chain_type']}<br>Clasp: {$row['clasp_type']}<br>Material: {$row['material']}";
                                break;
                            case 'earring':
                                echo "Closure: {$row['closure_type']}<br>Material: {$row['material']}";
                                break;
                            case 'bracelet':
                                echo "Length: {$row['bracelet_length']}<br>Material: {$row['material']}";
                                break;
                        }
                        ?>
                    </td>
                    <td class="action-links">
                        <a href="editproduct.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                        <a href="deleteproduct.php?id=<?php echo $row['id']; ?>" 
                        onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>

                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9">No products found</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
