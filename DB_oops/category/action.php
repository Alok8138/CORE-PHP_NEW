<?php
//include "../Database.php";
include "../Row.php";

$db = new Database("localhost", "root", "", "product_db");
$db->connect();

// SAVE
if (isset($_POST['save'])) {
    $row = new Row($db, "category", "category_id");

    if (!empty($_POST['id'])) {
        $row->load($_POST['id']);
        $row->value("updated_date", date("Y-m-d H:i:s"));
    } else {
        $row->value("created_date", date("Y-m-d H:i:s"));
    }

    $row->value("name", $_POST['name'])
        ->value("description", $_POST['description'])
        ->value("status", $_POST['status'])
        ->save();

    header("Location:index.php");
}

// DELETE
if (isset($_POST['delete'])) {
    if (empty($_POST['ids'])) {
        echo "Select at least one row";
        exit;
    }

    foreach ($_POST['ids'] as $id) {
        (new Row($db, "category", "category_id"))->load($id)->delete();
    }

    header("Location:index.php");
}
