<?php
//include "../Database.php";
include "../Row.php";

$db = new Database("localhost", "root", "", "product_db");
$db->connect();

$row = new Row($db, "customer_group", "customer_group_id");

if (isset($_GET['id'])) {
    $row->load($_GET['id']);
}
?>

<form method="post" action="action.php">

    <input type="hidden" name="id" value="<?= $row->value('customer_group_id') ?>">

    Group Name: <input name="group_name" value="<?= $row->value('group_name') ?>"><br>

    Description:<br>
    <textarea name="description"><?= $row->value('description') ?></textarea><br>

    Status:
    <select name="status">
        <option value="1" <?= $row->value('status') == 1 ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= $row->value('status') == 0 ? 'selected' : '' ?>>Inactive</option>
    </select><br>

    <button name="save">Save</button>
    <a href="index.php">Cancel</a>

</form>