<?php
/**
 * Email Helper Functions - Manual PHPMailer Installation
 * No Composer Required!
 */

// Load PHPMailer manually
require_once __DIR__ . '/../libs/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Function to send email
function sendEmail($to, $subject, $message, $fromName = 'A-kay DJ Links') {
    global $pdo;
    
    $siteName = setting($pdo, 'site_name', 'A-kay DJ Links');
    $siteEmail = setting($pdo, 'email', 'info@akaydjlinks.com');
    $phone = setting($pdo, 'phone', '+91 98765 43210');
    
    // Your SMTP Configuration
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587;
    $smtpUser = 'damanchoudhary2002@gmail.com';
    $smtpPass = 'jszi vszx xmwi afeb';
    $smtpEncryption = 'tls';
    
    try {
        $mail = new PHPMailer(true);
        
        // Enable debug output (set to 0 in production)
        $mail->SMTPDebug = 0; // 2 for detailed output
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
        $mail->SMTPSecure = $smtpEncryption;
        $mail->Port = $smtpPort;
        $mail->Timeout = 30;
        
        // Sender
        $mail->setFrom($siteEmail, $fromName);
        $mail->addReplyTo($siteEmail, $fromName);
        
        // Recipient
        $mail->addAddress($to);
        
        // Add BCC to admin (optional)
        // $mail->addBCC($siteEmail);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = getEmailTemplate($message, $siteName, $siteEmail, $phone);
        $mail->AltBody = strip_tags($message);
        
        return $mail->send();
        
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
        return false;
    }
}

// Simple email function (wrapper)
function sendSimpleEmail($to, $subject, $message, $fromName = 'A-kay DJ Links') {
    return sendEmail($to, $subject, $message, $fromName);
}

// Get email template
function getEmailTemplate($message, $siteName, $siteEmail, $phone) {
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . $siteName . '</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f4f4; }
            .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
            .header { background: linear-gradient(135deg, #f7971e, #ffd200); padding: 30px 20px; text-align: center; }
            .header h1 { color: #1a1a2e; margin: 0; font-size: 28px; }
            .header p { color: #1a1a2e; margin: 5px 0 0; opacity: 0.8; }
            .content { padding: 30px; background: #fff; }
            .content p { margin: 15px 0; color: #444; }
            .divider { border-top: 2px solid #f7971e; margin: 25px 0; }
            .footer { background: #1a1a2e; color: rgba(255,255,255,0.7); padding: 20px; text-align: center; font-size: 12px; }
            .footer a { color: #f7971e; text-decoration: none; }
            .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #f7971e, #ffd200); color: #1a1a2e; text-decoration: none; border-radius: 30px; font-weight: bold; }
            .contact-info { background: #f9f9f9; padding: 15px; border-radius: 8px; margin: 15px 0; }
            .contact-info p { margin: 5px 0; }
            @media (max-width: 600px) {
                .container { margin: 10px; }
                .content { padding: 20px; }
                .header h1 { font-size: 22px; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🎧 ' . $siteName . '</h1>
                <p>Premium Entertainment Solutions</p>
            </div>
            <div class="content">
                ' . nl2br($message) . '
                
                <div class="divider"></div>
                
                <div style="text-align: center; margin: 20px 0;">
                    <a href="tel:' . $phone . '" class="btn">📞 Call Us Now</a>
                </div>
                
                <div class="contact-info">
                    <p><strong>📞 Phone:</strong> <a href="tel:' . $phone . '">' . $phone . '</a></p>
                    <p><strong>📧 Email:</strong> <a href="mailto:' . $siteEmail . '">' . $siteEmail . '</a></p>
                </div>
                
                <div style="text-align: center; color: #666; font-size: 14px; margin-top: 20px;">
                    <p><strong>Warm Regards,</strong></p>
                    <p>Team ' . $siteName . '</p>
                </div>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' ' . $siteName . '. All rights reserved.</p>
                <p>This email was sent in response to your enquiry.</p>
            </div>
        </div>
    </body>
    </html>
    ';
}
?>