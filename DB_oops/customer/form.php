<?php
//include "../Database.php";
include "../row.php";

$db = new Database("localhost", "root", "", "product_db");
$db->connect();

$row = new Row($db, "customer", "customer_id");
$groups = $db->fetchAll("SELECT * FROM customer_group WHERE status=1");

if (isset($_GET['id'])) {
    $row->load($_GET['id']);
}
?>

<form method="post" action="action.php">

    <input type="hidden" name="customer_id" value="<?= $row->value('customer_id') ?>">

    <select name="customer_group_id">
        <option value="">Select Group</option>
        <?php foreach ($groups as $g): ?>
            <option value="<?= $g['customer_group_id'] ?>"
                <?= $row->value('customer_group_id') == $g['customer_group_id'] ? 'selected' : '' ?>>
                <?= $g['group_name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    First Name: <input name="first_name" value="<?= $row->value('first_name') ?>"><br>
    Last Name: <input name="last_name" value="<?= $row->value('last_name') ?>"><br>
    Email: <input name="email" value="<?= $row->value('email') ?>"><br>
    Phone: <input name="phone" value="<?= $row->value('phone') ?>"><br>

    <select name="status">
        <option value="1" <?= $row->value('status') == 1 ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= $row->value('status') == 0 ? 'selected' : '' ?>>Inactive</option>
    </select>

    <button name="save">Save</button>
    <a href="index.php">Cancel</a>

</form>