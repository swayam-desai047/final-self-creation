<?php
$c = mysqli_connect("localhost", "root", "", "self_creation") or die();

if(isset($_POST['add']))
{
   $aname=$_POST['albumname'];
   $genre=$_POST['genre'];
   $year=$_POST['year'];
   $query = "select * from tbl_album where album_name='$aname'";
   $r = mysqli_query($c, $query);
   if(mysqli_num_rows($r) > 0)
   {
       $error_message = "This album is already added.";
   }
   else{
   $q="insert into tbl_album (album_name,genre,release_year)values('$aname','$genre',$year)";
   $r=mysqli_query($c,$q);
   header("Location: album.php");
   exit(); 
   }
}

$query = "select * from tbl_album";
$res = mysqli_query($c, $query);
?>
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
             a{
                margin: 0 15px;
                text-decoration:none;
                color: #ffffff;
                
            }
            h1, h2{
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
        <a href="album.php">Album </a>
       </nav>

            <form method="post">
                <fieldset style="width: 400px; margin: auto; text-align: left;">
            <legend>album</legend>
                <table>
                    <tr>
                        <td>
                            Album name
                        </td>
                        <td>
                            <input type="text" name="albumname" required>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Genre
                        </td>
                        <td>
                            <input type="text" name="genre" required>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Release Year
                        </td>
                        <td>
                            <input type="number" name="year" required>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="submit" name="add" value="Add Album">
                        </td>
                    </tr>

                </table>
            </fieldset>
            </form>
        </center>
        <?php
       
        if(isset($error_message)) {
            echo "<h3 style='color: red; text-align: center;'>$error_message</h3>";
        }

        echo "<table border=1 cellspacing='0' cellpadding='10'>";
    echo" <tr><th>Album Name</th><th>Genre</th><th>Release Year</th><th>Action</th><th>Song</th></tr>";

        while ($a = mysqli_fetch_row($res)) {
            echo"<tr>";
            echo "<td>$a[1]</td>";
            echo "<td>$a[2]</td>";
            echo "<td>$a[3]</td>";
           echo "<td><a href='delete.php?alid=$a[0]'>Delete</a>   <a href='edit.php?alid=$a[0]' >Edit</a></td>";
           echo "<td> <a href='song.php?alid=$a[0]'> Add Song</a></td>";
            
            echo "</tr>";
        }
        echo"</table>";
        ?>
</body>
</html>