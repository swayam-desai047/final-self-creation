<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
    <head>
        <meta charset="UTF-8">
        <title>Music Management</title>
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
            h1{
                text-align: center;
                margin-top: 40px;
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
        </style>

        <script>
            function LoadData(str) {
                if (!str || str.trim() === "") {
                    document.getElementById('data').innerHTML = document.getElementById('fullData').innerHTML;
                } else {
                    var x = new XMLHttpRequest();
                    x.open("GET", "search.php?sid=" + encodeURIComponent(str), true);
                    x.send();
                    x.onreadystatechange = function () {
                        if (x.readyState === 4 && x.status === 200) {
                            document.getElementById("data").innerHTML = x.responseText;
                        }
                    };
                }
            }
        </script>

    </head>
    <body>
    <center>
        <h1>MUSIC MANAGEMENT SYSTEM</h1>
        <br>
        <a href="home.php">Home</a>
        <a href="artist.php">Artist</a>
        <a href="album.php">Album</a>
    </center>

    <form method="post" style="margin-top:30px ; margin-left: 1000px; margin-bottom: 70px;">
        <input type="text" name="search" onkeyup="LoadData(this.value)" value="<?php
        if (isset($_POST['search'])) {
            echo htmlspecialchars($_POST['search']);
        }
        ?>" style="width: 60%;">
        <input type="submit" name="btnsearch" value="Search" >
    </form>

    <div id="data"></div>

    <?php
    $c = mysqli_connect("localhost", "root", "", "self_creation") or die();

    $query = "Select tbl_song.song_id,tbl_artist.fname,tbl_artist.lname,tbl_album.album_name,tbl_song.song from tbl_song join tbl_artist on tbl_song.artist_id = tbl_artist.artist_id join tbl_album on tbl_song.album_id = tbl_album.album_id";
    $result = mysqli_query($c, $query);

    ob_start();
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='10' cellspacing='0' style='background-color: #2a2a2a; color: #ffffff; margin: auto;'>";
        echo "<tr style='background-color: #333333;'><th>Artist First name</th><th>Artist Last name</th><th>Album</th><th>Song</th><th>Action</th></tr>";
        while ($r = $result->fetch_row()) {
            echo "<tr>
                        <td>$r[1]</td>
                        <td>$r[2]</td>
                        <td>$r[3]</td>
                        <td>$r[4]</td>
                        <td><a href='view.php?id=$r[0]' style='color: #ffffff;'>Detail</a> <a href='edit.php?sid=$r[0]' style='color: #ffffff;'>Edit</a> <a href='delete.php?sid=$r[0]' style='color: #ffffff;'>Delete</a></td>
                        </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>No songs found.</p>";
    }
    $fullHtml = ob_get_clean();

    echo "<div id='fullData' style='display:none;'>" . $fullHtml . "</div>";
    echo "<script>document.getElementById('data').innerHTML = document.getElementById('fullData').innerHTML;</script>";

    if (isset($_POST['search'])) {
        $search = $_POST['search'];
        $q2 = "Select tbl_song.song_id,tbl_artist.fname,tbl_artist.lname,tbl_album.album_name,tbl_song.song from tbl_song join tbl_artist on tbl_song.artist_id = tbl_artist.artist_id join tbl_album on tbl_song.album_id = tbl_album.album_id WHERE CONCAT(tbl_artist.fname,tbl_artist.lname,tbl_album.album_name,tbl_song.song) LIKE '%$search%';";
        $res2 = mysqli_query($c, $q2);
        if (mysqli_num_rows($res2) > 0) {
            echo "<div style='text-align:center; margin-top:20px;'>";
            echo "<table border='1' cellpadding='10' cellspacing='0' style='background-color: #2a2a2a; color: #ffffff; margin: auto;'>";
            echo "<tr style='background-color: #333333;'><th>Artist First name</th><th>Artist Last name</th><th>Album</th><th>Song</th><th>Action</th></tr>";
            while ($r = $res2->fetch_row()) {
                echo "<tr>
                        <td>$r[1]</td>
                        <td>$r[2]</td>
                        <td>$r[3]</td>
                        <td>$r[4]</td>
                        <td><a href='view.php?id=$r[0]' style='color: #ffffff;'>Detail</a> <a href='edit.php?sid=$r[0]' style='color: #ffffff;'>Edit</a> <a href='delete.php?sid=$r[0]' style='color: #ffffff;'>Delete</a></td>
                        </tr>";
            }
            echo "</table></div>";
        } else {
            echo "<p style='text-align:center; margin-top:20px;'>No matching songs found.</p>";
        }
    }
    ?>
</body>

</html>
<?php
// put your code here

mysqli_close($c);
?>