<?php
session_start();
include("../Connection/Connection.php");
?>
<?php

    if ($_GET["action"]=="Delete") {
        $id = $_GET["id"];
        $delQry = "delete from tbl_orderdetails where orderdetails_id='" .$id. "'";
        $Con->query($delQry);
    }
    if ($_GET["action"]=="Update") {
        $id = $_GET["id"];
        $qty = $_GET["qty"];
        $upQry = "update tbl_orderdetails set orderdetails_qty = '" .$qty. "' where orderdetails_id='" .$id. "'";
        $Con->query($upQry);
    }
?>