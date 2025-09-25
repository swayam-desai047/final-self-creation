<?php $c = mysqli_connect("localhost", "root", "", "self_creation") or die(); ?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>View Song</title>
        <style>
            body {
                background-color: #1a1a1a;
                color: #ffffff;
                font-family: Arial, sans-serif;
            }
            h1{
                text-align:center;
                margin-bottom: 50px;
                color: #ffffff;

            }

            td{
                padding: 5px;
            }
            section{
                display: flex;
                width: 100%;
                height: 300px;
                padding: 20px;
                justify-content: space-between;
                align-items: center;

            }

            .artist, .album{
                width: calc(33% - 20px);
                height: 100%;


            }
            .song{
                width: calc(33%);
                height: 100%;
            }
            table {
                background-color: #2a2a2a;
                color: #ffffff;
            }
            input {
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
        <h1>Song Details</h1>
        <?php
        $id = $_GET['id'];

    $query = "SELECT tbl_song.song_id , tbl_artist.fname , tbl_artist.lname , tbl_album.album_name , tbl_song.song , tbl_song.album_id , tbl_song.artist_id from tbl_song join tbl_artist on tbl_song.artist_id = tbl_artist.artist_id join tbl_album on tbl_song.album_id = tbl_album.album_id where song_id = $id";
        //echo $query;
        $result = mysqli_query($c,$query);
        $r = mysqli_fetch_row($result);
    $albumid = $r[5];
    $artistid = $r[6];

        $q = "Select * from tbl_artist where artist_id = $artistid";
        $a = "Select * from tbl_album where album_id = $albumid";

        $y = mysqli_query($c,$q);
        $z = mysqli_query($c,$a);

        $c = mysqli_fetch_row($y);
        $m = mysqli_fetch_row($z);
        
        if(isset($_POST['btnreturn']))
        {
            header("Location: home.php");
            exit;
        }
        ?>
        <section>
            <div class="artist">

                <fieldset style="margin-right: 100px;">
                    <legend>Artist Details</legend>
                    <table>
                        <tr>
                            <td>Artist id :</td>
                            <td><?php echo $c[0]; ?></td>
                        </tr>
                        <tr>
                            <td>Name :</td>
                            <td><?php echo $c[1] . " " . $c[2]; ?></td>
                        </tr>
                        <tr>
                            <td>Email :</td>
                            <td><?php echo $c[3]; ?></td>
                        </tr>
                        <tr>
                            <td>Contact :</td>
                            <td><?php echo $c[4]; ?></td>
                        </tr>
                    </table>

                </fieldset>
            </div>
            <div class="song" >


                <fieldset style="margin-right: 100px;"> 
                    <legend>Song Details</legend>
                    <table>
                        <tr>
                            <td>Song id :</td>
                            <td><?php echo $r[0]; ?></td>
                        </tr>
                        <tr>
                            <td>Artist :</td>
                            <td><?php echo $r[1] . " " . $r[2]; ?></td>
                        </tr>

                        <tr>
                            <td>Album :</td>
                            <td><?php echo $r[3]; ?></td>
                        </tr>

                        <tr>
                            <td>Song :</td>
                            <td><?php echo $r[4]; ?></td>
                        </tr>

                    </table>

                </fieldset>
            </div>
            <div class="album" >

                <fieldset style="margin-right: 200px;">
                    <legend>Album Details</legend>
                    <table>
                        <tr>
                            <td>Album id :</td>
                            <td><?php echo $m[0]; ?></td>
                        </tr>
                        <tr>
                            <td>Album Name :</td>
                            <td><?php echo $m[1]; ?></td>
                        </tr>
                        <tr>
                            <td>Genre :</td>
                            <td><?php echo $m[2]; ?></td>
                        </tr>
                        <tr>
                            <td>Release Year :</td>
                            <td><?php echo $m[3]; ?></td>
                        </tr>


                    </table>
                </fieldset> 

            </div>
        </section>
        <form method="post" >
            <center><input type="submit" name="btnreturn" value="Back"></center>
            
        </form>
    </body>
</html>