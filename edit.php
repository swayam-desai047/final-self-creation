<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <style>
            body {
                background-color: #1a1a1a;
                color: #ffffff;
                font-family: Arial, sans-serif;
            }
            table {
                background-color: #2a2a2a;
                color: #ffffff;
                margin: auto;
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
        <?php
        $c = mysqli_connect("localhost", "root", "", "self_creation") or die();
        if (isset($_GET['alid'])) {
            $alid = $_GET['alid'];
            $q = "select * from tbl_album where album_id=$alid";
            $r = mysqli_query($c, $q);
            $a = mysqli_fetch_row($r);
            ?>
            <form method="post">
                <fieldset style="width: 400px; margin: auto; text-align: left;">
                    <legend>album</legend>
                    <table>
                        <tr>
                            <td>
                                Album name
                            </td>
                            <td>
                                <input type="text" name="albumname" value="<?php echo $a[1]; ?>" required>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Genre
                            </td>
                            <td>
                                <input type="text" name="genre" value="<?php echo $a[2]; ?>" required>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Release Year
                            </td>
                            <td>
                                <input type="number" name="year" value="<?php echo $a[3]; ?>" required>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <input type="submit" name="update" value="Update Album">
                            </td>
                        </tr>
                    </table>
                </fieldset>
            </form>
        </center>
    <?php } ?>

    <?php
    if (isset($_POST['update'])) {
        $aname = $_POST['albumname'];
        $genre = $_POST['genre'];
        $year = $_POST['year'];

        $q = "UPDATE tbl_album SET album_name='$aname',genre='$genre',release_year=$year where album_id=$alid";
        $r = mysqli_query($c, $q);
        header("Location: album.php");
    }
    ?>
    <!-- artist-->

    <?php
    if (isset($_GET['aid'])) {
        $aid = $_GET['aid'];
        $q1 = "select * from tbl_artist where artist_id=$aid";
        $r1 = mysqli_query($c, $q1);
        $a1 = mysqli_fetch_row($r1);
        ?>
    <body>
    <center>

        <form method="post">
            <fieldset style="width: 400px; margin: auto; text-align: left;">
                <legend>Artist Information</legend>
                <table>
                    <tr>
                        <td>
                            <label for="fname">First name :</label>
                        </td>
                        <td>
                            <input type="text" name="fname" value="<?php echo $a1[1]; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="lname">Last name :</label>
                        </td>
                        <td>
                            <input type="text" name="lname" value="<?php echo $a1[2]; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="email">Email :</label>
                        </td>
                        <td>
                            <input type="email" name="email" value="<?php echo $a1[3]; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="contact">Contact :</label>
                        </td>
                        <td>
                            <input type="tel" name="contact" value="<?php echo $a1[4]; ?>">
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
    if (isset($_POST['submit'])) {
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];

        $q = "UPDATE tbl_artist SET fname='$fname',lname='$lname',email='$email',contact='$contact' where artist_id=$aid";
        $r = mysqli_query($c, $q);
        header("Location: artist.php");
    }
    ?>
<?php } ?>
<!-- Song -->


<?php
if (isset($_GET['sid'])) {
    $id = $_GET['sid'];

    $query = "SELECT * from tbl_song where song_id=$id";
    $result = mysqli_query($c, $query);
    $r = mysqli_fetch_row($result);

    $q = "SELECT album_name from tbl_album where album_id=$r[1]";
    $a = mysqli_query($c, $q);
    $res = mysqli_fetch_row($a);
    ?>
    <form method="post">
        <fieldset style="width: 400px; margin: auto; text-align: left;">
            <legend>Song Information</legend>
            <table>
                <tr>
                    <td>
                        Artist:
                    </td>
                    <td>
                        <select name="aid" required>
                            <option value="">-- Select Artist --</option>
                            <?php
                            $artist_query = "SELECT artist_id, fname, lname FROM tbl_artist";
                            $artist_res = mysqli_query($c, $artist_query);
                            while ($artist = mysqli_fetch_assoc($artist_res)) {
                                $fullName = $artist['fname'] . " " . $artist['lname'];
                                $selected = ($artist['artist_id'] == $r[2]) ? 'selected' : '';
                                echo "<option value='{$artist['artist_id']}' $selected>$fullName</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        Album:
                    </td>
                    <td>
                        <input type="text" name="album" value="<?php echo $res[0]; ?>" readonly>
                    </td>
                </tr>
                <tr>
                    <td>
                        Song:
                    </td>
                    <td>
                        <input type="text" name="song" value="<?php echo $r[3]; ?>" >
                    </td>
                </tr>
                <tr>
                    <td><input type="submit" name="submit" ></td>
                </tr>
            </table>
    </form>

    <?php
    if (isset($_POST['submit'])) {
    $aid = $_POST['aid'];
    $song = $_POST['song'];

    $q = "UPDATE tbl_song set artist_id=$aid , song = '$song' where song_id = $id";
        $r = mysqli_query($c, $q);
        header("Location: home.php");
    }
    ?>
<?php } ?>
</body>
</html>