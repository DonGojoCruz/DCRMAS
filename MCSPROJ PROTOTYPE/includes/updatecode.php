<?php
$connection = mysqli_connect('localhost', 'u415958242_Charming', 'Gostincit222', 'u415958242_db_system');
$db = mysqli_select_db($connection, 'u415958242_db_system');

    if(isset($_POST['updatedata']))
    {
        $id = $_POST['update_id'];

        $name = $_POST['name'];
        $date = $_POST['date'];
        $treatment = $_POST['treatment'];
        $price = $_POST['price'];
        $status = $_POST['status'];

        $query = "UPDATE payment SET name='$name', date='$date', treatment='$treatment', price='$price', status='$status' WHERE id='$id' ";
        $query_run = mysqli_query($connection, $query);

        if($query_run)
        {
            echo '<script> alert("Data Updated"); </script>';
            header("Location:../receptionist_admin/recepPayment.php");
        }
        else
        {
            echo '<script> alert("Data not Updated"); </script>';
        }
    }

?>