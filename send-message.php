<?php
//load phpmailer classes tells the server that php code is beginning
//load phpmailer classes tells the server that php code is beginning
// use allows us to refer to these classes without writing their fulll namespace every time
use PHPMailer\PHPMailer\PHPMailer; //php uses class to organize reusable code, PHPMailer is a class that provides email-sending functionality
use PHPMailer\PHPMailer\Exception;//Exception helps to handle errors that may occur when sending emails
//think of a php mailer as a ready made email sending machine that we are going to configure
//load composer autoloader
require_once __DIR__. '/Vendor/autoload.php';// require_once loads another php file and prevents loading it more than once,_DIR_ gives the directory where the current PHP file is located, /Vendor/ points to the folder Composer created, autoload.php automatically loads the phpmailee classes when needed

//load private Gmail configuration

$config = require dirname(__DIR__, 2) . '/private/mail-config.php';//$config is a php variable that stores the gmail setting, require loads the configuration file, dirname() moves up the directory structure,__DIR__ identifies the current php files directory
//checks how the form was submittted
//ONLY ACCEPT post REQUESTS
IF($_SERVER["REQUEST_METHOD"] !== "POST"){ // post tells the browser to send form information to the PHP file using an HTTP POST request
 EXIT("Invalid request method.");// $_SERVER  is a php superglobal contianing server and request information, REQUEST_METHOD tells us which http method was used, !==means not identical to, if checks condition, 
    }//exit()stops the php script and displays a message
    //collect and validate form information
    $name = trim($_POST['name'] ?? '');//$name creates a variable to store the visitors name, = assigns a value to a variable, $_post retrieves information submitted through post, 'name' identifies the field named name in your html form, ??'' uses an empty string if the field wwas not submitted. trim() removes unnecessary spaces at the beginning and end
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    //check required fields
    if(
        $name === '' || //if checks wheather the condition is true, === checks wheather a value is exactly equal to another value, || means or, exist() stops the execution, we have not included the phone caz the html does not make the phone compasuly
        $email === '' ||
        $subject === '' ||
        $message === '' 
    ){
        exit("Please complete all required fields.");
    }
    //validate vistors email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){ // filter_var()checks the supplied value, FILTER_VALIDATE_EMAIL tells php its email  validation rule, ! means not, 
        exit("please enter a valid email address");
    }
    // connecting your website to gmail
    //create phpmailer instance
    $mail = new PHPMailer(true);//$mail is a variable, new creates a new object, PHPMailer is the class we imported earier, true enables exeption based error handling
    try{
        //gmail smtp configuration
        $mail->isSMTP();// isSMTP()tells phpmailer to use smtp for sending emails
        $mail->Host = $config['smtp_host']; // Host specifies gmail smtp server
        $mail->SMTPAuth = true; // enables authentication
        $mail->Username = $config['smtp_username']; // specifies the gmail account
        $mail->Password = $config['smtp_password']; // supplies the gmail app password
        //secure connection
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // smtpsecure specifies the encryption method, encryption_starttls enables secure tls connection
        $mail->Port = $config['smtp_port']; //port specifies the communication port
        //email sender
        $mail->setfrom( //setfrom identifies the account sending the email
            $config['smtp_username'],
            'FISMART Website'
        );
        //send email to fismart
        $mail->addAddress($config['recipient_email']);
        //allow fismart to reply directly to the visitor
        $mail->addReplyTo($email, $name);
        //Email format
        $mail->isHTML(TRUE); // allow us to format the email using html
        $mail->CharSet = 'UTF-8'; //supports special characters and different language
        //EMAIL SUBJECT
        $mail->Subject = 'Website Enquiry: ' . $subject; // the dot joins two string in php
        //prevent html injection in visitor information where a visito can type anything into the form including html code, htmlspecialchars() converts html characters into harmeless text
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');// ENT_QUOTES convers quatation marks
        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
        $safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
//EMAIL CONTENT
$mail->Body = "
<h2> New Website enquiry</h2>
<p><strong>Full Name:</strong> $safeName</p>
<p><strong>Email:</strong> $safeEmail</p>
<p><strong> Phone:</strong> $safePhone</p>
<p><strong>Subject: </strong> $safeSubject</p>
<p><strong>Message:</strong></p>
<p>$safeMessage</p>";
//plain text alternative
$mail->AltBody = //altbody provides a plain text version of the email for the emailapplications that do no display html
"New Website Enquiry\n\n" .//\n creates a new line
"Name: $name\n" .
"Phone: $phone\n" .
"Message:\n$message";
//send the email
$mail->send();
echo "
<h2>Thank you for contacting FISMART Limited!</h2>
<p>your message has been sent successfully.</p>
<a href='index.html'>Return to website</a>";

    } catch (Exception $e) {
        //log technical error privately
        error_log('FISMART email error: ' . $mail->ErrorInfo);
        echo"
        <h2>Message not sent </h2>
        <p>Sorry, we could not send your message.
        Please try again later.</p>
        <a href='index.html#contact'>Return to website</a>";
    } 

    