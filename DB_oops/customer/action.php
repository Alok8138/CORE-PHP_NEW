<?php
//include "../Database.php";
include "../row.php";

$db = new Database("localhost", "root", "", "product_db");
$db->connect();

// SAVE
if (isset($_POST['save'])) {
    $row = new Row($db, "customer", "customer_id");

    if (!empty($_POST['customer_id'])) {
        $row->load($_POST['customer_id']);
        $row->value("updated_date", date("Y-m-d H:i:s"));
    } else {
        $row->value("created_date", date("Y-m-d H:i:s"));
    }

    $row->value("customer_group_id", $_POST['customer_group_id'] ?: NULL)
        ->value("first_name", $_POST['first_name'])
        ->value("last_name", $_POST['last_name'])
        ->value("email", $_POST['email'])
        ->value("phone", $_POST['phone'])
        ->value("status", $_POST['status'])
        ->save();

    header("Location:index.php");
}

// DELETE
if (isset($_POST['delete'])) {
    foreach ($_POST['ids'] as $id) {
        (new Row($db, "customer", "customer_id"))->load($id)->delete();
    }
    header("Location:index.php");
}
