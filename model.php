<?php
    //Connect to Database
    $hostname = "localhost";
    $username = "ecpi_user";
    $password = "Password1";
    $dbname = "sdc310_midterm";
    $conn = mysqli_connect($hostname, $username, $password, $dbname);

    //Establish variables to support add/edit/delete
    $AddressNo = -1;
    $firstName = "";
    $lastName = "";
    $Streets = "";
    $City = "";
    $States ="";
    $Zip = 0;

    //Variables to determine the type of operation
    $add = false;
    $edit = false;
    $update = false;
    $delete = false;

    if (isset($_POST['Address_No'])) {
        $AddressNo = $_POST['Address_No'];
        $add = isset($_POST['add']);
        $update = isset($_POST['update']);
        $edit = isset($_POST['edit']);
        $delete = isset($_POST['delete']);
    }

    if ($add) {
        //Need to add a new user
        $firstName = $_POST['fname'];
        $lastName = $_POST['lname'];
        $Streets = $_POST['streets'];
        $City = $_POST['city'];
        $States = $_POST['states'];
        $Zip = $_POST['zip'];

        $addQuery = "INSERT INTO 
            userInfo (fname, lname, streets, city, states, zip)
            VALUES ('$firstName', '$lastName', '$Streets', '$City', '$States', '$Zip')";
        mysqli_query($conn, $addQuery);

        //Clear the fields
        $AddressNo = -1;
        $firstName = "";
        $lastName = "";
        $Streets = "";
        $City = "";
        $States ="";
        $Zip = 0;
    }
    else if ($edit) {
        //Get the user information
        $selQuery = "SELECT * FROM userInfo WHERE Address_No = $AddressNo";
        $result = mysqli_query($conn, $selQuery);
        $userInfo = mysqli_fetch_assoc($result);

        //Fill in the values to allow for edit
        $firstName = $userInfo['fname'];
        $lastName = $userInfo['lname'];
        $Streets = $userInfo['streets'];
        $City = $userInfo['city'];
        $States = $userInfo['states'];
        $Zip = $userInfo['zip'];
    }
    else if ($update) {
        //Updated values submitted
        $firstName = $_POST['fname'];
        $lastName = $_POST['lname'];
        $Streets = $_POST['streets'];
        $City = $_POST['city'];
        $States = $_POST['states'];
        $Zip = $_POST['zip'];

        $updQuery = "UPDATE userInfo SET
            fname = '$firstName', lname = '$lastName',
            streets = '$Streets', city = '$City', states = '$States', zip = '$Zip'
            WHERE Address_No = $AddressNo";
        mysqli_query($conn, $updQuery);
        
        //Clear the fields
        $AddressNo = -1;
        $firstName = "";
        $lastName = "";
        $Streets = "";
        $City = "";
        $States ="";
        $Zip = 0;
    }
    else if ($delete) {
        //Need to delete the selected user
        $delQuery = "DELETE FROM userInfo WHERE Address_No = $AddressNo";
        mysqli_query($conn, $delQuery);
        $AddressNo = -1;
    }

    //Query for all users
    $query = "SELECT * FROM userInfo";
    $result = mysqli_query($conn, $query);
?>
