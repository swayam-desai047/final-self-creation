<?php
$c = mysqli_connect("localhost", "root", "", "self_creation") or die();

// Handle form submission before any output so header redirect works
if (isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $query = "select * from tbl_artist where fname='$fname'";
    $r = mysqli_query($c, $query);
    if (mysqli_num_rows($r) > 0) {
        // mark that artist already exists; we'll show the message later in the page
        $artist_exists = true;
    } else {
        $q = "INSERT INTO tbl_artist (fname, lname, email, contact) VALUES ('$fname', '$lname', '$email', $contact)";
        $r = mysqli_query($c, $q);
        header("Location: artist.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>artist information</title>
        <style>
            body {
                background-color: #1a1a1a;
                color: #ffffff;
                font-family: Arial, sans-serif;
            }
            a{
                margin: 0 15px;
                text-decoration:none;
                color: #ffffff;

            }
            h1, h2, h3{
                text-align: center;
                margin-top: 50px;
                color: #ffffff;
            }
            nav{
                margin-bottom: 50px;
                text-align:center;
            }
            form{
                margin-bottom: 50px;
            }
            table {
                background-color: #2a2a2a;
                color: #ffffff;
                margin: auto;
            }
            th {
                background-color: #333333;
                color: #ffffff;
            }
            td {
                padding: 10px;
            }
            input, select {
                background-color: #333333;
                color: #ffffff;
                border: 1px solid #555555;
                padding: 5px;
            }
            fieldset {
                border: 1px solid #555555;
                background-color: #2a2a2a;
            }
            legend {
                color: #ffffff;
            }
        </style>
    </head>
    <body>
    <center>
        <h1>MUSIC MANAGEMENT SYSTEM</h1>
        <br></br>
        <nav>
            <a href="home.php">Home</a>
            <a href="artist.php">Artist  </a>
            <a href="album.php">Album</a>
        </nav>
        <form method="post">
            <fieldset style="width: 400px; margin: auto; text-align: left;">
                <legend>Artist Information</legend>
                <table>
                    <tr>
                        <td>
                            <label for="fname">First name :</label>
                        </td>
                        <td>
                            <input type="text" name="fname" >
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="lname">Last name :</label>
                        </td>
                        <td>
                            <input type="text" name="lname" >
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="email">Email :</label>
                        </td>
                        <td>
                            <input type="email" name="email" >
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="contact">Contact :</label>
                        </td>
                        <td>
                            <input type="tel" name="contact" >
                        </td>
                    </tr>
                    <tr>
                        <td><input type="submit" name="submit" ></td>
                    </tr>
                </table>

            </fieldset>
        </form>
    </center>
    <?php

    // Use the existing connection from the top of the file
    $query = "select * from tbl_artist";
    $res = mysqli_query($c, $query);

    echo "<table border=1 cellspacing='0' cellpadding='10'>";
    echo"<tr><th>First name</th><th>Last name</th><th>Email id</th><th>Contact</th><th>Action</th></tr>";

    while ($a = mysqli_fetch_row($res)) {
        echo"<tr>";
    echo "<td>$a[1]</td>";
    echo "<td>$a[2]</td>";
    echo "<td>$a[3]</td>";
    echo "<td>$a[4]</td>";
        echo "<td><a href='delete.php?aid=$a[0]'>Delete</a>  <a href='edit.php?aid=$a[0]'>Edit</a>  <a href='song.php?aid=$a[0]'></a></td>";

        echo"</tr>";
    }
    echo"</table>";
    // If the handler set a flag that the artist exists, show that message here
    if (isset($artist_exists) && $artist_exists) {
        echo "<h3>This artist is already added.</h3>";
    }

    // put your code here
    ?>
</body>
</html>