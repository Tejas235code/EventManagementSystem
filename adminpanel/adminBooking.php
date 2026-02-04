<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>EMS</title>
        <!-- custom css file link -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
		
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">-->
		<link rel="stylesheet" href="admin.css">
        

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>

    <body>
        <!--header section starts-->
	<header class="header">
        <a href="#" class="main"><span>EVENT</span>management</a>

        <nav class="navbar" style="display: flex; align-items: center;">
            <div style="margin-bottom: 10px; display: flex;">
                <a href="admin.php" id="homeLink" class="nav-link">Home</a>
                <a href="#" id="serviceLink" class="nav-link">Booking</a>
                <a href="../login/login.php" id="aboutusLink" class="nav-link">Log Out</a>
                
        </nav>
        <div id="menu-bars" class=""></div>
    </header>
    <section style="background: rgba(0,0,0,0.4);backdrop-filter:blur(10px);margin-bottom:-7rem">
        <section class="contact" >
            <div class="content" style="margin-bottom:10rem;">
                <h3>Your <span> Bookings</span></h3>
            </div>
            <div class="contactsection" style="color: white;font-size: 2rem;margin-top: -15rem;">
            
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "event_mgt";

            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM tbl_user, tbl_booking where tbl_user.id = tbl_booking.b_Uid order by b_date";
            $result = $conn->query($sql);

            echo '<table style="border: solid; width:100%;">';
            echo '<tr>
                    <th style="border: 1px solid white; border-collapse: collapse;color:#03e9f4">sr.no</th>
                    <th style="border: 1px solid white; border-collapse: collapse;color:#03e9f4">Name</th>
                    <th style="border: 1px solid white; border-collapse: collapse;color:#03e9f4">date</th>
                    <th style="border: 1px solid white; border-collapse: collapse;color:#03e9f4">Venue</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Type</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Package</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Price</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Status</th>
                </tr>';

            if ($result) {
                $count = 1;
                while ($row = $result->fetch_assoc()) 
                {
                    $rowStyle = ($count % 2 == 1) ? 'background: gray;' : 'background: white; color: black;';

                    echo "<tr style='$rowStyle'>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $count . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["First_Name"] . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_date"] . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_venue"] . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_type"] . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_package"] . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_price"] . "</td>";
                    echo "<td style='padding: 5px; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_state"] . "</td>";
                    echo "</tr>";

                    $count++;
                }

                echo "</table>";

                $result->free();
            } else {
                echo "No Booking Data found..!";
            }

            $conn->close();
            ?>

            </div>
        </section>
    </section>
</body>
</html>
