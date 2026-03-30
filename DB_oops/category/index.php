<?php
include "../Database.php";

$db = new Database("localhost", "root", "", "product_db");
$db->connect();

$data = $db->fetchAll("SELECT * FROM category");
?>

<form method="post" action="action.php">

    <button name="delete">Delete</button>
    <a href="form.php">New</a>

    <table border="1">
        <tr>
            <th><input type="checkbox" onclick="toggle(this)"></th>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($data as $row): ?>
            <tr>
                <td><input type="checkbox" name="ids[]" value="<?= $row['category_id'] ?>"></td>
                <td><?= $row['category_id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['description'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><a href="form.php?id=<?= $row['category_id'] ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</form>

<script>
    function toggle(source) {
        let c = document.getElementsByName('ids[]');
        for (let i = 0; i < c.length; i++) c[i].checked = source.checked;
    }
</script>