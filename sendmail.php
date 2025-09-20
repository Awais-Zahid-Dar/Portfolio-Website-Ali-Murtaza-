<?php
ini_set('display_errors', 1);
echo "Script Reached.";
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require 'PHPMailer/Exception.php';
// require 'PHPMailer/PHPMailer.php';
// require 'PHPMailer/SMTP.php';

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $name = htmlspecialchars($_POST['name']);
//     $email = htmlspecialchars($_POST['email']);
//     $subject = htmlspecialchars($_POST['subject']);
//     $message = htmlspecialchars($_POST['message']);

//     $mail = new PHPMailer(true);
//     $mail->SMTPDebug = 2;
// $mail->Debugoutput = 'html'; 

//     try {
//         // SMTP Configuration
//         $mail->isSMTP();
//         $mail->Host       = 'alimurtaza.art';                // Outgoing server
//         $mail->SMTPAuth   = true;
//         $mail->Username   = 'support@alimurtaza.art';       // Your full email
//         $mail->Password   = 'x+}#r$=uV*SP';                  // Your actual password
//         $mail->SMTPSecure = 'ssl';                           // Use SSL
//         $mail->Port       = 465;                             // SSL port
        

//         // Email Headers
//         $mail->setFrom('support@alimurtaza.art', 'Ali Murtaza');
//         $mail->addAddress($email, $name);  // Send to user
//         $mail->addAddress('alimurtaza877@gmail.com');  // Copy to admin

//         $mail->isHTML(true);
//         $mail->Subject = $subject;
//         $mail->Body    = "Thank-you for choosing Me<br><br>
//                           Your following credentials are safe with me:<br><br>
//                           <strong>Name:</strong> $name &lt;$email&gt;<br><br>
//                           <strong>Message:</strong> $message<br><br>
//                           If you have any further queries, please feel free to call +92 333 1462516 or chat.";

//         $mail->AltBody = "Thank-you for choosing Me\n\n
//                           Name: $name <$email>\n\n
//                           Message: $message\n\n
//                           If you have any further queries, please feel free to call +92 333 1462516 or chat.";

//         $mail->send();
//         echo "Script Reached.";

//         // Redirect on success
//        // header("Location: index.html");
//       //  exit();
//     } catch (Exception $e) {
//         echo "Error: Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
//     }
// }
// ?>

