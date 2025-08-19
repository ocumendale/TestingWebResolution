<?php
include 'db.php';

// Get product details
$id = $_GET['id'] ?? null;
if (!$id) {
    die("No product ID provided");
}

$result = $conn->prepare("SELECT * FROM products WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$product = $result->get_result()->fetch_assoc();
$result->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'] ?? null;
    $description = $_POST['description'] ?? null;
    $price = $_POST['price'] ?? null;
    $stock = $_POST['stock'] ?? null;
    $category = $_POST['category'] ?? null;
    $material = $_POST['material'] ?? null;
    $hypoallergenic = $_POST['hypoallergenic'] ?? null;
    $gender = $_POST['gender'] ?? null;

    $ring_size = $necklace_length = $chain_type = $clasp_type = $closure_type = $bracelet_length = null;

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

    $image = $product['image']; // Keep old image if not replaced
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $stmt = $conn->prepare("
        UPDATE products SET 
        product_name=?, description=?, price=?, stock=?, image=?, category=?, material=?, hypoallergenic=?, gender=?, 
        ring_size=?, necklace_length=?, chain_type=?, clasp_type=?, closure_type=?, bracelet_length=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "ssdisssssssssssi",
        $product_name, $description, $price, $stock, $image, $category,
        $material, $hypoallergenic, $gender, $ring_size, $necklace_length,
        $chain_type, $clasp_type, $closure_type, $bracelet_length, $id
    );

    if ($stmt->execute()) {
        echo "✅ Product updated successfully!";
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
    <title>Edit Product</title>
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
    <h1>Edit Product</h1>
    <a href="inventory.php">Back to Inventory</a>
    <form id="editProductForm" action="" method="POST" enctype="multipart/form-data">

        <!-- Common Fields -->
        <label>Product Name:</label>
        <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required><br>

        <label>Description:</label>
        <input type="text" name="description" value="<?= htmlspecialchars($product['description']) ?>" required><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required><br>

        <label>Stock:</label>
        <input type="number" name="stock" min="0" step="1" value="<?= $product['stock'] ?>" required><br>

        <label>Image:</label>
        <input type="file" name="image"><br>
        <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="Current Image" width="100"><br>

        <label>Category:</label>
        <select id="category" name="category" required>
            <option value="" disabled>-- Select Category --</option>
            <option value="ring" <?= $product['category'] == 'ring' ? 'selected' : '' ?>>Ring</option>
            <option value="necklace" <?= $product['category'] == 'necklace' ? 'selected' : '' ?>>Necklace</option>
            <option value="earring" <?= $product['category'] == 'earring' ? 'selected' : '' ?>>Earring</option>
            <option value="bracelet" <?= $product['category'] == 'bracelet' ? 'selected' : '' ?>>Bracelet</option>
        </select>

        <!-- Ring Fields -->
        <div id="ringFields" class="form-section hidden">
            <h3>Ring Details</h3>
            <label>Size (US):</label>
            <select name="ring_size">
                <option value="" disabled>-- Select Ring Size --</option>
                <?php foreach (range(4, 13) as $size): ?>
                    <option <?= $product['ring_size'] == $size ? 'selected' : '' ?>><?= $size ?></option>
                <?php endforeach; ?>
            </select><br>
            <label>Material:</label>
            <select name="material">
                <option value="" disabled>-- Select Material --</option>
                <?php
                $materials = ["18K Saudi Gold","18K Yellow Gold","18K White Gold","18K Rose Gold"];
                foreach ($materials as $mat) {
                    echo "<option ".($product['material'] == $mat ? 'selected' : '').">$mat</option>";
                }
                ?>
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes" <?= $product['hypoallergenic']=='yes'?'checked':'' ?>>Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no" <?= $product['hypoallergenic']=='no'?'checked':'' ?>>No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male" <?= $product['gender']=='Male'?'checked':'' ?>>Male</label>
            <label><input type="radio" name="gender" value="Female" <?= $product['gender']=='Female'?'checked':'' ?>>Female</label>
        </div>

        <!-- Necklace Fields -->
        <div id="necklaceFields" class="form-section hidden">
            <h3>Necklace Details</h3>
            <label>Length (cm):</label>
            <select name="necklace_length">
                <option value="" disabled>Select length</option>
                <?php
                $lengths = ["40"=>"16\" (40 cm)", "45"=>"18\" (45 cm)", "50"=>"20\" (50 cm)", "60"=>"24\" (60 cm)"];
                foreach ($lengths as $len=>$label) {
                    echo "<option value=\"$len\" ".($product['necklace_length']==$len?'selected':'').">$label</option>";
                }
                ?>
            </select><br>
            <label>Chain Type:</label>
            <select name="chain_type">
                <?php foreach (["Cable","Box","Rope","Snake","Bead"] as $type): ?>
                    <option <?= $product['chain_type']==$type ? 'selected' : '' ?>><?= $type ?></option>
                <?php endforeach; ?>
            </select><br>
            <label>Clasp Type:</label>
            <select name="clasp_type">
                <?php foreach (["Lobster Claw","Spring Ring","Toggle","Magnetic","Fishhook"] as $clasp): ?>
                    <option <?= $product['clasp_type']==$clasp ? 'selected' : '' ?>><?= $clasp ?></option>
                <?php endforeach; ?>
            </select><br>
            <label>Material:</label>
            <select name="material">
                <?php
                foreach ($materials as $mat) {
                    echo "<option ".($product['material'] == $mat ? 'selected' : '').">$mat</option>";
                }
                ?>
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes" <?= $product['hypoallergenic']=='yes'?'checked':'' ?>>Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no" <?= $product['hypoallergenic']=='no'?'checked':'' ?>>No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male" <?= $product['gender']=='Male'?'checked':'' ?>>Male</label>
            <label><input type="radio" name="gender" value="Female" <?= $product['gender']=='Female'?'checked':'' ?>>Female</label>
        </div>

        <!-- Earring Fields -->
        <div id="earringFields" class="form-section hidden">
            <h3>Earring Details</h3>
            <label>Closure Type:</label>
            <select name="closure_type">
                <?php foreach (["Butterfly Backs","Screw Backs","Lever Backs","Friction Backs"] as $closure): ?>
                    <option <?= $product['closure_type']==$closure ? 'selected' : '' ?>><?= $closure ?></option>
                <?php endforeach; ?>
            </select><br>
            <label>Material:</label>
            <select name="material">
                <?php
                foreach ($materials as $mat) {
                    echo "<option ".($product['material'] == $mat ? 'selected' : '').">$mat</option>";
                }
                ?>
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes" <?= $product['hypoallergenic']=='yes'?'checked':'' ?>>Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no" <?= $product['hypoallergenic']=='no'?'checked':'' ?>>No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male" <?= $product['gender']=='Male'?'checked':'' ?>>Male</label>
            <label><input type="radio" name="gender" value="Female" <?= $product['gender']=='Female'?'checked':'' ?>>Female</label>
        </div>

        <!-- Bracelet Fields -->
        <div id="braceletFields" class="form-section hidden">
            <h3>Bracelet Details</h3>
            <label>Length (cm):</label>
            <input type="number" name="bracelet_length" value="<?= $product['bracelet_length'] ?>"><br>
            <label>Material:</label>
            <select name="material">
                <?php
                foreach ($materials as $mat) {
                    echo "<option ".($product['material'] == $mat ? 'selected' : '').">$mat</option>";
                }
                ?>
            </select><br>
            <label>Hypoallergenic:</label>
            <label><input type="radio" name="hypoallergenic" value="yes" <?= $product['hypoallergenic']=='yes'?'checked':'' ?>>Yes</label>
            <label><input type="radio" name="hypoallergenic" value="no" <?= $product['hypoallergenic']=='no'?'checked':'' ?>>No</label><br>
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male" <?= $product['gender']=='Male'?'checked':'' ?>>Male</label>
            <label><input type="radio" name="gender" value="Female" <?= $product['gender']=='Female'?'checked':'' ?>>Female</label>
        </div>

        <button type="submit">Update Product</button>
    </form>

    <script>
    const categorySelect = document.getElementById('category');
    const sections = {
        ring: document.getElementById('ringFields'),
        necklace: document.getElementById('necklaceFields'),
        earring: document.getElementById('earringFields'),
        bracelet: document.getElementById('braceletFields')
    };

    function showCategoryFields(cat) {
        Object.values(sections).forEach(sec => sec.classList.add('hidden'));
        if (sections[cat]) {
            sections[cat].classList.remove('hidden');
        }
    }

    categorySelect.addEventListener('change', function () {
        showCategoryFields(this.value);
    });

    // Show correct section on page load
    showCategoryFields("<?= $product['category'] ?>");
    </script>
</body>
</html>
