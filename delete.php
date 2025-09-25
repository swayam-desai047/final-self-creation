<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        $c = mysqli_connect("localhost", "root", "", "self_creation") or die();

        if (isset($_GET['aid'])) {
            $id = $_GET['aid'];
            $query = "DELETE FROM tbl_artist where artist_id= $id";
            $result = mysqli_query($c, $query);
            header("Location: artist.php");
        }
        if (isset($_GET['alid'])) {
            $id = $_GET['alid'];
            $query = "DELETE FROM tbl_album WHERE album_id = $id";
            $result = mysqli_query($c, $query);
            header("Location:album.php");
        }
        if (isset($_GET['sid'])) {
            $id = $_GET['sid'];
            $query = "DELETE FROM tbl_song WHERE song_id = $id";
             $result = mysqli_query($c, $query);
            header("Location: home.php");
        }
        // put your code here
        ?>
    </body>
</html>