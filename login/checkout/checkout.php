<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="checkout.css">
    <title>Hotel Reservation</title>
</head>
<body>
    <section class="contact" id="contact">
        <div class="content">
            <h3 class="heading">Some <span>people</span> look for a beautiful venue, <span>You</span> make a place beautiful.</h3>
        </div>
        <form name="form" action=""  method="post">
            <div class="inputbox" style="display: flex;flex-direction: column;">
                <!-- Dropdown for hotel names with images and addresses -->
                <div style="flex: 1;">
                    <h3 class="heading" style="font-size: 2rem;color: white;font-weight: bold;">Select Venue</h3>
                    <div class="dropdown">
                        <select id="hotel" name="hotel" onchange="updateBackground()">
                            <option value="nilambag palace">Nilambag Palace - Nilambag Circle , Bhavnagar,364001,Gujarat</option>
                            <option value="sarovar portico">Sarovar Portico - Near Himalaya Mall, Bhavnagar,364001,Gujarat </option>
                            <option value="the basil park">The Basil Park - Near MKBU University Hostel,Bhavnagar,364001,Gujarat</option>
                        </select>
                    </div>
                </div>
                <div style="flex: 1;">
                    <!-- Date input -->
                    <h3 class="heading" style="font-size: 2rem;color: white;font-weight: bold;">Select Date</h3>
                    <input type="date" id="date" name="date" style="color: white;" >
                </div>
            </div>
            <textarea name="message" placeholder="Your Message" id="" cols="30" rows="10" required></textarea>
            <input type="submit" value="Book Now" class="btn" style="font-weight: bold;">  
        </form>
    </section>

    <script>
        function updateBackground() {
            // Get selected hotel value
            var selectedHotel = document.getElementById("hotel").value;

            // Update background image of the body based on the selected hotel
            document.body.style.background = "url('" + getBackgroundImage(selectedHotel) + "') fixed center/cover";
        }

        function getBackgroundImage(hotel) {
            switch (hotel) {
                case 'nilambag palace':
                    return 'birthday2.jpg'; // Update with the correct URL for Hotel 1
                case 'sarovar portico':
                    return 'birthday3.jpg'; // Update with the correct URL for Hotel 2
                case 'the basil park':
                    return 'download.jpg'; // Update with the correct URL for Hotel 3
                default:
                    return 'bg.png'; // Default image URL
            }
        }
    </script>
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
        
        elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $_SESSION["b_venue"] = $_POST['hotel'];
            $_SESSION["b_date"] = $_POST['date'];
            $_SESSION["b_msg"] = $_POST['message'];
            $_SESSION["b_state"] = "upcoming";
            $currdate = date('Y-m-d');
            if(strtotime($_POST['date']) <= strtotime($currdate))
            {
                echo '<script>
                alert("Choose the valid date:");
                </script>';
                exit();
            }
            echo '<script>
            setTimeout(function(){
                window.location.href = "../gateway.php";
            })
            </script>';
            exit();
        }
    ?>
</body>
</html>
