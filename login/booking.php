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
		<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" /> -->
		
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">-->
		<link rel="stylesheet" href="../style.css" >
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
    <body>
    <header class="header">
        <a href="user.php" class="main"><span>EVENT</span>management</a>

        <nav class="navbar" style="display: flex; align-items: center;">
            <div class="dropdown" style="float: right;">
            <a class="nav-link dropdown-toggle" style="margin-right: 15px;border:2px solid white;padding:5px;padding-left:10px;padding-right:10px;border-radius: 50%;"><?php echo strtoupper(substr($_SESSION["firstname"], 0, 1));?></a>
                <div class="dropdown-content">
                    <a href="profile.php"><i class="fa fa-id-badge" style="padding-right: 1rem;"></i>My Profile</a>
                    <a href="#"><i class="fa fa-id-badge" style="padding-right: 1rem;"></i>My Bookings</a>
                    <a href="login.php"><i class="fa fa-sign-out" style="padding-right: 1rem;"></i>Log out</a>
                </div>
            </div>
        </nav>
        
    </header>
    <section style="background: rgba(0,0,0,0.4);backdrop-filter:blur(10px);margin-bottom:-7rem">
        <section class="contact" >
            <div class="content" style="">
                <h3>Your <span> Bookings</span></h3>
            </div><br><br>
            <div class="contactsection" style="color: white;font-size: 2rem;margin-top: -15rem;">
            
            <?php
            if($_SESSION["state"] == 0)
            {
                echo '<script>
                setTimeout(function(){
                    window.location.href = "login.php";
                })
                </script>';           
                exit();
            }  
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "event_mgt";

            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            $checkdate = "SELECT * FROM tbl_booking WHERE b_uid = ?";
            $stmt = $conn->prepare($checkdate);
            $stmt->bind_param("i", $_SESSION["uId"]);
            $stmt->execute();
            $result1 = $stmt->get_result();

            if (!$result1) {
                die("Query failed: " . $conn->error);
            }

            $currdate = date('Y-m-d');
            $count = 1;

            while ($row = $result1->fetch_assoc()) {
                if (strtotime($currdate) > strtotime($row["b_date"])) {
                    $updateSql = "UPDATE tbl_booking SET b_state = 'Finished' WHERE b_id = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param("i", $row["b_id"]);
                    $updateStmt->execute();
                    $updateStmt->close();
                }
                $count++;
            }

            $result1->free();
            $stmt->close();
            $conn->close();

            $conn = new mysqli($servername, $username, $password, $dbname);
            $sql = "SELECT * FROM tbl_user, tbl_booking WHERE tbl_user.ID =" . $_SESSION["uId"] . " AND tbl_booking.b_uid  = " . $_SESSION["uId"];
            $result = $conn->query($sql);

            echo '<table style="border: solid; width:100%;">';
            echo '<tr>
                    <th style="border: 1px solid white; border-collapse: collapse;color:#03e9f4">Date</th>
                    <th style="border: 1px solid white; border-collapse: collapse;color:#03e9f4">Venue</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Type</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Package</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Price</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Status</th>
                    <th style="padding: 10px; border: 1px solid white; border-collapse: collapse;color:#03e9f4">Cancellation</th>
                </tr>';
            $currdate = date('Y-m-d');
            if ($result) {
                $count = 1;
                while ($row = $result->fetch_assoc()) {
                    $rowStyle = ($count % 2 == 1) ? 'background: gray;' : 'background: white; color: black;';

                    echo "<tr style='$rowStyle'>";
                    
                    // if(strtotime($currdate) > strtotime($row["b_date"]))
                    // {
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_date"] . "</td>";
                    // }
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_venue"] . "</td>";
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_type"] . "</td>";
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_package"] . "</td>";
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_price"] . "</td>";
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>" . $row["b_state"] . "</td>";
                    echo "<td style='padding: 5px; text-align: center; border: 1px solid white; border-collapse: collapse; font-weight: bold;'>";
                    if($row["b_state"] != "Cancelled" and $row["b_state"] != "Finished")
                    {
                        echo "<i class='fa fa-trash-o' style='color:black; cursor:pointer;' onclick='deleteBooking(" . $row["b_id"] . ")'></i>";
                    }
                    echo "</td>";
                    echo "</tr>";

                    $count++;
                }

                echo "</table>";

                $result->free();
            } else {
                echo "No Booking Data found..!";
            }

            if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
                $deleteId = $_GET['delete_id'];
            
                // Perform the delete query
                $deleteSql = "UPDATE tbl_booking set b_state = 'Cancelled' where b_id = " . $deleteId ;
                if ($conn->query($deleteSql) === TRUE) {
                    echo "Record deleted successfully";
                } else {
                    echo "Error deleting record: " . $conn->error;
                }
            }

            $conn->close();
            ?>

            </div>
        </section>
    </section>
    <script>
    function deleteBooking(bookingId) {
        var confirmDelete = confirm("Are you sure you want to delete this booking?");
        
        if (confirmDelete) {
            // Perform AJAX request to delete the record
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    // Reload the page or update the table if needed
                    // For example, you can use JavaScript to remove the deleted row from the table
                    alert("Booking deleted successfully");
                    // Reload the page to reflect changes
                    location.reload();
                }
            };

            xhttp.open("GET", "booking.php?delete_id=" + bookingId, true);
            xhttp.send();
        }
    }
    </script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
        <script src="../script.js"></script>

        
    </body>
</html>
            