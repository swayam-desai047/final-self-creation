<?php
if (!isset($_GET['alid'])) {
    header("Location: album.php");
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
        <title>SONG </title>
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
        <?php
        $c = mysqli_connect("localhost", "root", "", "self_creation") or die();
        if (isset($_GET['alid'])) {
            $alid = $_GET['alid'];
            $q1 = "select album_name from tbl_album where album_id=$alid";
            $r = mysqli_query($c, $q1);
            $a = mysqli_fetch_row($r);
        }
        ?>
         <fieldset style="width: 400px; margin: auto; text-align: left;">
            <legend>Song</legend>
            <form method="post">
                <table>


                    <tr>
                        <td>
                            Artist:
                            <select name="artist_id" required>
                                <option value="">-- Select Artist --</option>
                                <?php
                                $artist_query = "SELECT artist_id, fname, lname FROM tbl_artist";
                                $artist_res = mysqli_query($c, $artist_query);
                                while ($artist = mysqli_fetch_assoc($artist_res)) {
                                    $fullName = $artist['fname'] . " " . $artist['lname'];
                                    echo "<option value='{$artist['artist_id']}'>$fullName</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Album: <input type='text' name='album' value='<?php echo $a[0] ?>' >

                        </td>
                    </tr>



                    <tr>
                        <td>
                            Song <input type="text" name="song" required>

                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="submit" name="add" value="Add">

                        </td>
                    </tr>
                </table>
            </form>

        </fieldset>
        <?php
        if (isset($_POST['add'])) {
            $artist_id = $_POST['artist_id'];

            $album = $_POST['album'];
            $song = $_POST['song'];

            $q3 = "insert into tbl_song (album_id,artist_id,song) values($alid,$artist_id,'$song')";
        //echo $q3;
        $r2 = mysqli_query($c, $q3);
        header("Location: home.php");
        }

        
// put your code here
        ?>
    </body>
</html>