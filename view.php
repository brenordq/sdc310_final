<html>
    <head>
        <title>Week5 Final - Breanna Nordquist</title>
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
