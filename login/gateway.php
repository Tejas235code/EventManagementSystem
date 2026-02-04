<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- custom css file link  -->
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <form action="" method="post">

        <div class="row">

            <div class="col">

                <h3 class="title">billing address</h3>

                <div class="inputBox">
                    <span>full name :</span>
                    <input type="text" placeholder="Full Name">
                </div>
                <div class="inputBox">
                    <span>email :</span>
                    <input type="email" placeholder="example@example.com">
                </div>
                <div class="inputBox">
                    <span>address :</span>
                    <input type="text" placeholder="room - street - locality">
                </div>
                <div class="inputBox">
                    <span>city :</span>
                    <input type="text" placeholder="mumbai">
                </div>

                <div class="flex">
                    <div class="inputBox">
                        <span>state :</span>
                        <input type="text" placeholder="Gujarat">
                    </div>
                    <div class="inputBox">
                        <span>zip code :</span>
                        <input type="text" placeholder="123 456">
                    </div>
                </div>

            </div>

            <div class="col">

                <h3 class="title">payment</h3>

                <div class="inputBox">
                    <span>cards accepted :</span>
                    <img src="images/card_img.png" alt="">
                </div>
                <div class="inputBox">
                    <span>name on card :</span>
                    <input type="text" placeholder="Your name">
                </div>
                <div class="inputBox">
                    <span>credit card number :</span>
                    <input type="number" placeholder="1111-2222-3333-4444">
                </div>
                <div class="inputBox">
                    <span>exp month :</span>
                    <input type="text" placeholder="january">
                </div>

                <div class="flex">
                    <div class="inputBox">
                        <span>exp year :</span>
                        <input type="number" placeholder="2022">
                    </div>
                    <div class="inputBox">
                        <span>CVV :</span>
                        <input type="text" placeholder="1234">
                    </div>
                </div>

            </div>
    
        </div>

        <input type="submit" name="btn_final" value="proceed to checkout" class="submit-btn">

    </form>

</div>    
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
        elseif(array_key_exists('btn_final', $_POST))
        {

            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "event_mgt";

            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) 
            {
                die("Connection failed: " . $conn->connect_error);
            }   
            
            $uid = $_SESSION["uId"];
            $btype = $_SESSION["b_type"];
            $bpack = $_SESSION["b_package"];
            $bprice = $_SESSION["b_price"];
            $bvenue = $_SESSION["b_venue"];
            $bdate = $_SESSION["b_date"];
            $bmsg = $_SESSION["b_msg"];
            $bstate = "Upcoming";
            $sql = "INSERT INTO tbl_booking (b_uid,b_type,b_package,b_date,b_venue,b_price,b_msg,b_state) values ('" . $uid . "','" . $btype . "','" . $bpack ."','" . $bdate . "','" . $bvenue . "'," . $bprice . ",'" . $bmsg . "','" . $bstate . "')";

            $result = $conn->query($sql);

            if ($result == TRUE)
            {
                // header("Location: user.php");
                // $userSql = "SELECT MobileNo, First_Name ,Last_Name FROM tbl_user WHERE ID = $uid";
                // $userResult = $conn->query($userSql);

                // if ($userResult->num_rows > 0) 
                // {
                //     $userRow = $userResult->fetch_assoc();
                //     $mobileNo = $userRow['MobileNo'];
                //     $userName = $userRow['First_Name'] . ' ' . $userRow['Last_Name'];
        
                //     // Twilio integration
                //     $twilioSid = 'your_twilio_account_sid';
                //     $twilioToken = 'your_twilio_auth_token';
                //     $twilioPhoneNumber = 'your_twilio_phone_number';
        
                //     // Include the Twilio PHP library
                //     require_once 'path/to/twilio-php/Services/Twilio.php';
        
                //     // Initialize the Twilio client
                //     $client = new Services_Twilio($twilioSid, $twilioToken);
        
                //     // Compose the SMS message
                //     $smsMessage = "Hello $userName, we will contact you within 24 hours.";
        
                //     // Send the SMS
                //     $client->account->messages->create(
                //         array(
                //             'To' => $mobileNo,
                //             'From' => $twilioPhoneNumber,
                //             'Body' => $smsMessage
                //         )
                //     );

                    echo '<script>alert("Payment Successful.")</script>';
                    
                    echo '<script>
                        setTimeout(function(){
                            window.location.href = "booking.php";
                            window.location.href = "phpmailer/approval.php";
                        })
                        </script>';
                    exit();
            }
            // else {
            //     echo '<script>alert("Error: User not found.")</script>';
            // }
            //     $userResult->free();
            else
            {
                echo '<script>alert("Please Enter Correct Data.")</script>';
    
            }
            $conn->close();
        }



        // echo '<script>alert("Payment Successful.")</script>';
    ?>
</body>
</html>