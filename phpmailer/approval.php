<?php
session_start()
?>
<?php
  // $con = mysqli_connect('localhost', 'root');
  // mysqli_select_db($con, 'crickproject');

  // $data = " SELECT * FROM `regplayer`WHERE id='$id'; ";
  // $qry = mysqli_query($con, $data);
  // $row = mysqli_fetch_row($qry);

  //     $id= $row[0];
  //     $fname1= $row[1];
  //     $lname = $row[2];
  //     $mobile = $row[5];
  //     $gn = $row[6];
  //     $dob = $row[7];
  //     $age = $row[8];
  //     $email = $row[9];
  //     $country = $row[13];
  //     $level = $row[16];
  //     $bat = $row[17];
  //     $wk = $row[18];
  //     $bow_arm = $row[19];
  //     $pace = $row[20];
  //     $pf = $row[21];
  //     $cap = $row[22];
  //     $photo= $row[25];

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;
  require 'Exception.php';
  require 'PHPMailer.php';
  require 'SMTP.php';
  
  $mail = new PHPMailer(true);
  
  try {
      // Server settings
      // ...
  
      // Recipients
      $mail->setFrom('abhijoshi612@gmail.com', 'Event management system');
  
      // Check if the email is set in the session
      $recipientEmail = $_SESSION['email'];
      $mail->addAddress($recipientEmail);
  
      // Rest of your code...
      // Add a recipient
      // ...
  
      // Attachments
      // ...
  
      // Content
      $mail->isHTML(true); // Set email format to HTML
      $mail->Subject = 'Booking Application Success';
      $mail->Body    = 'Hello, Your <b>Booking</b> will be confirmed, and administrative will contact soon';
      $mail->AltBody = 'thank you !';
  
      $mail->send();
  
      // Display success alert outside the try block
      echo "<script>alert('Notification Send Success')</script>";
  
  } catch (Exception $e) {
      // Display error alert
      echo "<script>alert('Message could not be sent. Error: " . $mail->ErrorInfo . "');</script>";
  }
  

      // $check="SELECT * FROM `ptrial` WHERE email='$email';";
      // $rec=mysqli_query($con,$check);

      // if($r=mysqli_num_rows($rec)>0)
      // {
      //   echo "<script>alert('Player Already Approval');</script>";
      //   echo "<script>window.location.href='registerplayer.php';</script>";
      // }
      // else
      // {
      //         $sq = "INSERT INTO `ptrial` ( `id` ,`first_name`, `last_name`, `mobile`, `gender`, `dob`, `age`, `email`, `country`, `level`, `batting`, `wk`, `bowling_arm`, `bowling_pace`, `first_pref`, `captain_exp`, `photo`) VALUES ('$id','$fname1', '$lname', '$mobile', '$gn', '$dob', '$age', '$email', '$country', '$level', '$bat', '$wk', '$bow_arm', '$pace', '$pf', '$cap', '$photo');";
      //         $qr = mysqli_query($con, $sq);
      //         if ($qr) {
      //             echo "<script>alert('Approval Sucessfully');</script>";
      //             echo "<script>window.location.href='registerplayer.php';</script>";
      //         }
      // }
      
