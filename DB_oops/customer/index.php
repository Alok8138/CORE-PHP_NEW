<?php
include "../Database.php";

$db = new Database("localhost", "root", "", "product_db");
$db->connect();

$data = $db->fetchAll("
SELECT c.*, cg.group_name 
FROM customer c
LEFT JOIN customer_group cg 
ON c.customer_group_id = cg.customer_group_id
");
?>

<form method="post" action="action.php">

    <button name="delete">Delete</button>
    <a href="form.php">New</a>

    <table border="1">
        <tr>
            <th><input type="checkbox" onclick="toggle(this)"></th>
            <th>ID</th>
            <th>Group</th>
            <th>First</th>
            <th>Last</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($data as $row): ?>
            <tr>
                <td><input type="checkbox" name="ids[]" value="<?= $row['customer_id'] ?>"></td>
                <td><?= $row['customer_id'] ?></td>
                <td><?= $row['group_name'] ?? 'N/A' ?></td>
                <td><?= $row['first_name'] ?></td>
                <td><?= $row['last_name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><a href="form.php?id=<?= $row['customer_id'] ?>">Edit</a></td>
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