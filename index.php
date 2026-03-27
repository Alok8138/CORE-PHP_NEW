<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB_Project</title>
</head>

<body>
    <?php
    include 'db.php';
    $sql = "SELECT * FROM products";
    $cat_sql = "select * from category";
    $result = $conn->query($sql);
    

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "id: " . $row["product_id"] . " - Name: " . $row["product_name"] . " - Price: " . $row["price"] .
                " <a href='bridge.php?product_id=" . $row["product_id"] . "'><button>Edit</button></a><br>";
        }
    } else {
        echo "0 results";
    }

    echo "<br><h3>Categories:</h3>";
    $cat_result = $conn->query($cat_sql);
    if ($cat_result->num_rows > 0) {
        while ($row = $cat_result->fetch_assoc()) {
            echo "id: " . $row["category_id"] . " - Name: " . $row["category_name"] . "<br>";
        }
    }
    $conn->close();
    ?>
</body>

</html>