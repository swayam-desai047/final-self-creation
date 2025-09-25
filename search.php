<?php
 $c = mysqli_connect("localhost", "root", "", "self_creation") or die();
            $id=$_GET['sid'];
            $query = "Select tbl_song.song_id,tbl_artist.fname,tbl_artist.lname,tbl_album.album_name,tbl_song.song from tbl_song join tbl_artist on tbl_song.artist_id = tbl_artist.artist_id join tbl_album on tbl_song.album_id = tbl_album.album_id WHERE CONCAT(tbl_artist.fname,tbl_artist.lname,tbl_album.album_name,tbl_song.song) LIKE '%$id%';";
            $result = mysqli_query($c,$query);
            if (mysqli_num_rows($result) > 0) {
                
                echo "<table border='1' cellpadding='10' cellspacing='0' style='background-color: #2a2a2a; color: #ffffff; margin: auto;'>";
                echo "<tr style='background-color: #333333;'><th>Artist First name</th><th>Artist Last name</th><th>Album</th><th>Song</th><th>Action</th></tr>";
                while ($r = $result->fetch_row()) {
                    echo "<tr>
                        <td>$r[1]</td>
                        <td>$r[2]</td>
                        <td>$r[3]</td>
                        <td>$r[4]</td> 
                        <td><a href='view.php?id=$r[0]' style='color: #ffffff;'>Detail</a><a href='edit.php?sid=$r[0]' style='color: #ffffff;'>Edit</a><a href='delete.php?sid=$r[0]' style='color: #ffffff;'>Delete</a></td>
                        </tr>";
                }
                echo "</table>";
            }
        
        
/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */