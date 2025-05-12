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

<style>
    table {
        border-spacing: 5px;
    }
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    th, td {
        padding: 15px;
        text-align: center;
    }
    th {
        background-color:lightbluesky;
    }
    tr:nth-child(even) {
        background-color: whitesmoke;
    }
    tr:nth-child(odd) {
        background-color:lightgray;
    }
</style>
<html>
    <head>
        <title>Week3 MidTerm - Breanna Nordquist</title>
    </head>

    <body>
        <h2>Current Users:</h2>
        <table>
            <tr style="font-size:large;">
                <th>Address Number</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Street</th>
                <th>City</th>
                <th>State</th>
                <th>Zip</th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <?php while($row = mysqli_fetch_array($result)):;?>
                <tr>
                <td><?php echo $row["Address_No"];?></td>
                    <td><?php echo $row["fname"];?></td>
                    <td><?php echo $row["lname"];?></td>
                    <td><?php echo $row["streets"];?></td>
                    <td><?php echo $row["city"];?></td>
                    <td><?php echo $row["states"];?></td>
                    <td><?php echo $row["zip"];?></td>
                    <td>
                        <form method='POST'>
                            <input type="submit" value="Edit" name="edit">
                            <input type="hidden"
                                value="<?php echo $row["Address_No"]; ?>"
                                name="Address_No">
                        </form>
                    </td>
                </tr>
            <?php endwhile;?>
        </table>
        <form method='POST'>
            <input type="hidden" value="<?php echo $AddressNo; ?>" name="Address_No">
            <h3>Enter your first name: <input type="text" name="fname"
                value="<?php echo $firstName; ?>"></h3>
            <h3>Enter your last name: <input type="text" name="lname"
                value="<?php echo $lastName; ?>"></h3>
            <h3>Enter your street name: <input type="text" name="streets"
                value="<?php echo $Streets; ?>"></h3>
            <h3>Enter your city name: <input type="text" name="city"
                value="<?php echo $City; ?>"></h3>
            <h3>Enter your states name: <input type="text" name="states"
                value="<?php echo $States; ?>"></h3>
            <h3>Enter your zip code: <input type="number" name="zip"
                value="<?php echo $Zip; ?>"></h3>
            <?php if(!$edit): ?>
                <input type="submit" value="Add User" name="add">
            <?php else: ?>
                <input type="submit" value="Update User" name="update">
            <?php endif;?>
        </form>
    </body>
</html>