<?php
include 'db.php';

$product_id = $_GET['product_id'];

if (isset($_POST['save'])) {
    $product_id = $_POST['product_id'];

    $conn->query("DELETE FROM bridge_table WHERE product_id = $product_id");

    if (isset($_POST['cat'])) {
        foreach ($_POST['cat'] as $cat_id) {
            $conn->query("INSERT INTO bridge_table (product_id, category_id) VALUES ($product_id, $cat_id)");
        }
    }

    echo "Saved! <a href='index.php'>Go Back</a>";
    $conn->close();
    exit;
}


$product = $conn->query("SELECT * FROM products WHERE product_id = $product_id")->fetch_assoc();

$categories = $conn->query("SELECT * FROM category");


$selected = $conn->query("SELECT category_id FROM bridge_table WHERE product_id = $product_id");
$selected_ids = [];
while ($row = $selected->fetch_assoc()) {
    $selected_ids[] = $row['category_id'];
}
?>

<h2>Edit: <?php echo $product['product_name']; ?></h2>

<form method="post">
    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

    <?php while ($cat = $categories->fetch_assoc()): ?>
        <input type="checkbox" name="cat[]" value="<?php echo $cat['category_id']; ?>"
            <?php echo in_array($cat['category_id'], $selected_ids) ? 'checked' : ''; ?>>
        <?php echo $cat['category_name']; ?><br>
    <?php endwhile; ?>

    <br>
    <button type="submit" name="save">Save</button>
    <a href="index.php">Cancel</a>
</form>

<?php $conn->close(); ?>