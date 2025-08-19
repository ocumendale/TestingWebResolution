<?php
include 'db.php'; // database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Common fields
    $product_name = $_POST['product_name'] ?? null;
    $description = $_POST['description'] ?? null;
    $price = $_POST['price'] ?? null;
    $stock = $_POST['stock'] ?? null;
    $category = $_POST['category'] ?? null;
    $material = $_POST['material'] ?? null;
    $hypoallergenic = $_POST['hypoallergenic'] ?? null;
    $gender = $_POST['gender'] ?? null;

    // Default NULL values
    $ring_size = $necklace_length = $chain_type = $clasp_type = $closure_type = $bracelet_length = null;

    // Assign only based on category
    switch ($category) {
        case 'ring':
            $ring_size = $_POST['ring_size'] ?? null;
            break;
        case 'necklace':
            $necklace_length = $_POST['necklace_length'] ?? null;
            $chain_type = $_POST['chain_type'] ?? null;
            $clasp_type = $_POST['clasp_type'] ?? null;
            break;
        case 'earring':
            $closure_type = $_POST['closure_type'] ?? null;
            break;
        case 'bracelet':
            $bracelet_length = $_POST['bracelet_length'] ?? null;
            break;
    }

    // Image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    // Insert into DB
    $stmt = $conn->prepare("
        INSERT INTO products 
        (product_name, description, price, stock, image, category, material, hypoallergenic, gender, 
         ring_size, necklace_length, chain_type, clasp_type, closure_type, bracelet_length)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssdisssssssssss",
        $product_name, $description, $price, $stock, $image, $category,
        $material, $hypoallergenic, $gender, $ring_size, $necklace_length,
        $chain_type, $clasp_type, $closure_type, $bracelet_length
    );

    if ($stmt->execute()) {
        echo "✅ Product added successfully!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        .hidden { display: none; }
        .form-section {
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
    <h1>Add Product</h1>
    <a href="inventory.php">View Products</a>
    <form id="addProductForm" action="" method="POST" enctype="multipart/form-data">

        <!-- Common Fields -->
        <label>Product Name:</label>
        <input type="text" name="product_name" required><br>

        <label>Description:</label>
        <input type="text" name="description" required><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" required><br>

        <label>Stock:</label>
        <input type="number" name="stock" min="0" step="1" required><br>

        <label>Image:</label>
        <input type="file" name="image" required><br>

        <label>Category:</label>
        <select id="category" name="category" required>
            <option value="" disabled selected>-- Select Category --</option>
            <option value="ring">Ring</option>
            <option value="necklace">Necklace</option>
            <option value="earring">Earring</option>
            <option value="bracelet">Bracelet</option>
        </select>

        <!-- Ring Fields -->
        <div id="ringFields" class="form-section hidden">
            <h3>Ring Details</h3>
            <label>Size (US):</label>
            <select name="ring_size">
                <option value="" disabled selected>-- Select Ring Size --</option>
                <option>4</option><option>5</option><option>6</option>
                <option>7</option><option>8</option><option>9</option>
                <option>10</option><option>11</option><option>12</option><option>13</option>
            </select><br>
            <label>Material:</label>
            <select name="material">
                <option value="" disabled selected>-- Select Material --</option>
                <option>18K Saudi Gold</option>
                <option>18K Yellow Gold</option>
                <option>18K White Gold</option>
                <option>18K Rose Gold</option>          
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes">Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no">No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male">Male</label>
            <label><input type="radio" name="gender" value="Female">Female</label>
        </div>

        <!-- Necklace Fields -->
        <div id="necklaceFields" class="form-section hidden">
            <h3>Necklace Details</h3>
            <label>Length (cm):</label>
            <select name="necklace_length">
                <option value="" disabled selected>Select length</option>
                <option value="40">16" (40 cm)</option>
                <option value="45">18" (45 cm)</option>
                <option value="50">20" (50 cm)</option>
                <option value="60">24" (60 cm)</option>
            </select><br>
            <label>Chain Type:</label>
            <select name="chain_type">
                <option value="" disabled selected>Select chain type</option>
                <option>Cable</option><option>Box</option><option>Rope</option>
                <option>Snake</option><option>Bead</option>
            </select><br>
            <label>Clasp Type:</label>
            <select name="clasp_type">
                <option>Lobster Claw</option>
                <option>Spring Ring</option>
                <option>Toggle</option>
                <option>Magnetic</option>
                <option>Fishhook</option>
            </select><br>
            <label>Material:</label>
            <select name="material">
                <option value="" disabled selected>-- Select Material --</option>
                <option>18K Saudi Gold</option>
                <option>18K Yellow Gold</option>
                <option>18K White Gold</option>
                <option>18K Rose Gold</option>          
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes">Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no">No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male">Male</label>
            <label><input type="radio" name="gender" value="Female">Female</label>
        </div>

        <!-- Earring Fields -->
        <div id="earringFields" class="form-section hidden">
            <h3>Earring Details</h3>
            <label>Closure Type:</label>
            <select name="closure_type">
                <option value="" disabled selected>Select closure</option>
                <option>Butterfly Backs</option>
                <option>Screw Backs</option>
                <option>Lever Backs</option>
                <option>Friction Backs</option>
            </select><br>
            <label>Material:</label>
            <select name="material">
                <option value="" disabled selected>-- Select Material --</option>
                <option>18K Saudi Gold</option>
                <option>18K Yellow Gold</option>
                <option>18K White Gold</option>
                <option>18K Rose Gold</option>          
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes">Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no">No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male">Male</label>
            <label><input type="radio" name="gender" value="Female">Female</label>
        </div>

        <!-- Bracelet Fields -->
        <div id="braceletFields" class="form-section hidden">
            <h3>Bracelet Details</h3>
            <label>Length (cm):</label>
            <input type="number" name="bracelet_length"><br>
            <label>Material:</label>
            <select name="material">
                <option value="" disabled selected>-- Select Material --</option>
                <option>18K Saudi Gold</option>
                <option>18K Yellow Gold</option>
                <option>18K White Gold</option>
                <option>18K Rose Gold</option>          
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes">Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no">No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male">Male</label>
            <label><input type="radio" name="gender" value="Female">Female</label>
        </div>

        <button type="submit">Add Product</button>
    </form>

    <script>
    const categorySelect = document.getElementById('category');
    const sections = {
        ring: document.getElementById('ringFields'),
        necklace: document.getElementById('necklaceFields'),
        earring: document.getElementById('earringFields'),
        bracelet: document.getElementById('braceletFields')
    };

    categorySelect.addEventListener('change', function () {
        Object.values(sections).forEach(sec => sec.classList.add('hidden'));
        if (sections[this.value]) {
            sections[this.value].classList.remove('hidden');
        }
    });
    </script>
</body>
</html>
