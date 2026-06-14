<?php
/**
 * Email Helper - Send emails via SMTP (Gmail) with fallback to mail().
 */

function loadDotEnv(): void {
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\"'");
        if ($key === '') {
            continue;
        }
        if (getenv($key) === false || getenv($key) === '') {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}
loadDotEnv();

function getEmailConfig(): array {
    $username = getenv('MAIL_USERNAME') ?: '';
    $from = getenv('MAIL_FROM_ADDRESS') ?: '';
    if ($from === '' && $username !== '') {
        $from = $username;
    }
    // Gmail SMTP requires From address to match the authenticated account
    if ($username !== '' && stripos($username, '@gmail.com') !== false && $from !== $username) {
        $from = $username;
    }
    return [
        'host' => getenv('MAIL_HOST') ?: 'smtp.gmail.com',
        'port' => (int)(getenv('MAIL_PORT') ?: 587),
        'encryption' => getenv('MAIL_ENCRYPTION') ?: 'tls',
        'username' => $username,
        'password' => getenv('MAIL_PASSWORD') ?: '',
        'from_address' => $from ?: 'no-reply@mayasurfclub.local',
        'from_name' => getenv('MAIL_FROM_NAME') ?: 'Maya Surf Club',
        'admin_email' => getenv('ADMIN_EMAIL') ?: '',
    ];
}

function sendEmailViaSMTP(string $to, string $subject, string $htmlBody): bool {
    $config = getEmailConfig();
    if (empty($config['username']) || empty($config['password'])) {
        error_log('Email config missing: username or password not set.');
        return false;
    }

    $smtp = @fsockopen($config['host'], $config['port'], $errno, $errstr, 10);
    if (!$smtp) {
        error_log("SMTP connection failed: $errstr ($errno)");
        return false;
    }

    $response = fgets($smtp, 512);
    if (strpos((string)$response, '220') === false) {
        fclose($smtp);
        error_log("SMTP greeting error: $response");
        return false;
    }

    fputs($smtp, "EHLO localhost\r\n");
    while ($response = fgets($smtp, 512)) {
        if (strpos($response, '250 ') === 0) {
            break;
        }
        if (strpos($response, '250-') !== 0) {
            break;
        }
    }

    fputs($smtp, "STARTTLS\r\n");
    $response = fgets($smtp, 512);
    if (strpos((string)$response, '220') === false) {
        fclose($smtp);
        error_log("STARTTLS error: $response");
        return false;
    }

    stream_context_set_option($smtp, 'ssl', 'allow_self_signed', true);
    stream_context_set_option($smtp, 'ssl', 'verify_peer', false);
    stream_context_set_option($smtp, 'ssl', 'verify_peer_name', false);

    if (!stream_socket_enable_crypto($smtp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($smtp);
        error_log('TLS encryption enable failed');
        return false;
    }

    fputs($smtp, "EHLO localhost\r\n");
    while ($response = fgets($smtp, 512)) {
        if (strpos($response, '250 ') === 0) {
            break;
        }
        if (strpos($response, '250-') !== 0) {
            break;
        }
    }

    fputs($smtp, "AUTH LOGIN\r\n");
    $response = fgets($smtp, 512);
    fputs($smtp, base64_encode($config['username']) . "\r\n");
    $response = fgets($smtp, 512);
    fputs($smtp, base64_encode($config['password']) . "\r\n");
    $response = fgets($smtp, 512);

    if (strpos((string)$response, '235') === false) {
        fclose($smtp);
        $hint = stripos($config['username'], '@gmail.com') !== false
            ? ' Use a Gmail App Password (not your normal Gmail password): https://myaccount.google.com/apppasswords'
            : '';
        error_log("SMTP authentication failed: $response.$hint");
        return false;
    }

    // Gmail: envelope sender must match authenticated account
    $fromEmail = $config['from_address'];
    if (stripos($config['username'], '@gmail.com') !== false) {
        $fromEmail = $config['username'];
    }
    fputs($smtp, "MAIL FROM: <{$fromEmail}>\r\n");
    $response = fgets($smtp, 512);
    fputs($smtp, "RCPT TO: <$to>\r\n");
    $response = fgets($smtp, 512);
    fputs($smtp, "DATA\r\n");
    $response = fgets($smtp, 512);

    $headers = "From: {$config['from_name']} <{$fromEmail}>\r\n";
    $headers .= "To: $to\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 7bit\r\n";
    $headers .= "X-Mailer: Maya Surf Club SMTP\r\n";

    $message = $headers . "\r\n" . $htmlBody;
    fputs($smtp, $message . "\r\n.\r\n");
    $response = fgets($smtp, 512);

    if (strpos((string)$response, '250') === false) {
        fclose($smtp);
        error_log("Email send failed: $response");
        return false;
    }

    fputs($smtp, "QUIT\r\n");
    fclose($smtp);
    return true;
}

function sendEmailViaMail(string $to, string $subject, string $htmlBody): bool {
    $config = getEmailConfig();
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . $config['from_name'] . " <" . $config['from_address'] . ">\r\n";
    $headers .= "Reply-To: " . $config['from_address'] . "\r\n";

    $result = @mail($to, $subject, $htmlBody, $headers);
    if (!$result) {
        error_log("Email failed via mail() function: To=$to, Subject=$subject");
        return false;
    }
    return true;
}

function sendEmail(string $to, string $subject, string $htmlBody): bool {
    if (sendEmailViaSMTP($to, $subject, $htmlBody)) {
        return true;
    }
    error_log('SMTP failed, falling back to mail().');
    $result = sendEmailViaMail($to, $subject, $htmlBody);
    if (!$result) {
        error_log('All email methods failed for: ' . $to);
    }
    return $result;
}

function sendBookingNotificationToAdmin(array $booking): bool {
    $config = getEmailConfig();
    if (empty($config['admin_email'])) {
        error_log('Admin email not configured; skipping booking notification.');
        return false;
    }

    $subject = 'New Booking: ' . htmlspecialchars($booking['name'], ENT_QUOTES, 'UTF-8') . ' - ' . htmlspecialchars($booking['date'], ENT_QUOTES, 'UTF-8');
    $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
        . "<h2>New booking received</h2>"
        . "<p><strong>Name:</strong> " . htmlspecialchars($booking['name'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Email:</strong> " . htmlspecialchars($booking['email'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Phone:</strong> " . htmlspecialchars($booking['phone'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Activity:</strong> " . htmlspecialchars($booking['activity'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Date:</strong> " . htmlspecialchars($booking['date'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Participants:</strong> " . htmlspecialchars($booking['participants'], ENT_QUOTES, 'UTF-8') . "</p>"
        . (!empty($booking['course_type']) ? "<p><strong>Course Type:</strong> " . htmlspecialchars($booking['course_type'], ENT_QUOTES, 'UTF-8') . "</p>" : "")
        . "<p><a href='" . htmlspecialchars((string)(isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : ''), ENT_QUOTES, 'UTF-8') . "/'>View dashboard</a></p>"
        . "</body></html>";
    return sendEmail($config['admin_email'], $subject, $htmlBody);
}

function getBookingStatusPageUrl(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? trim((string)$_SERVER['HTTP_HOST']) : 'localhost';
    $base = dirname(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/backend/booking.php')));
    if ($base === '/' || $base === '\\' || $base === '.') {
        $base = '';
    }
    return $scheme . '://' . $host . rtrim($base, '/\\') . '/check_status.html';
}

function sendBookingConfirmationEmail(string $customerEmail, string $customerName, array $bookingDetails): bool {
    $statusUrl = htmlspecialchars(getBookingStatusPageUrl(), ENT_QUOTES, 'UTF-8');
    $subject = 'Your Booking is Received - Awaiting Confirmation - Maya Surf Club';
    $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
        . "<div style='max-width:600px;margin:0 auto;padding:0;'>"
        . "<div style='background:#f39c12;color:#fff;padding:30px;text-align:center;'>"
        . "<h1 style='margin:0;font-size:32px;'>⏳ Booking Received</h1></div>"
        . "<div style='padding:30px;background:#f9f9f9;'>"
        . "<p>Hello <strong>" . htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') . "</strong>,</p>"
        . "<p>Thank you for booking with Maya Surf Club! We have received your booking request and our team is reviewing it.</p>"
        . "<div style='background:#fff;padding:20px;margin:20px 0;border-left:5px solid #f39c12;'>"
        . "<h3 style='margin-top:0;color:#333;'>Your Booking Details:</h3>"
        . "<p style='margin:10px 0;'><strong>Activity:</strong> " . htmlspecialchars($bookingDetails['activity'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p style='margin:10px 0;'><strong>Date:</strong> " . htmlspecialchars($bookingDetails['date'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p style='margin:10px 0;'><strong>Participants:</strong> " . htmlspecialchars((string)$bookingDetails['participants'], ENT_QUOTES, 'UTF-8') . "</p>"
        . (!empty($bookingDetails['course_type']) ? "<p style='margin:10px 0;'><strong>Course Type:</strong> " . htmlspecialchars($bookingDetails['course_type'], ENT_QUOTES, 'UTF-8') . "</p>" : "")
        . "</div>"
        . "<p><strong>What happens next?</strong></p>"
        . "<p>Our team will review your booking and send you a confirmation email within 24 hours. If everything looks good, your booking will be confirmed!</p>"
        . "<p>If you need to make any changes before confirmation, please reply to this email or contact us as soon as possible.</p>"
        . "<p style='margin-top:30px;'>Best regards,<br><strong>Maya Surf Club Team</strong></p>"
        . "<hr style='border:none;border-top:1px solid #ddd;margin:30px 0;'>"
        . "<p style='font-size:12px;color:#666;'>Questions? Reply to this email or visit: <a href='" . $statusUrl . "' style='color:#27ae60;'>Check Booking Status</a></p>"
        . "</div></div></body></html>";
    return sendEmail($customerEmail, $subject, $htmlBody);
}

function sendBookingConfirmedEmail(string $customerEmail, string $customerName, array $bookingDetails): bool {
    $subject = 'Your Booking is Confirmed! - Maya Surf Club';
    $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
        . "<div style='max-width:600px;margin:0 auto;padding:0;'>"
        . "<div style='background:#27ae60;color:#fff;padding:30px;text-align:center;'>"
        . "<h1 style='margin:0;font-size:32px;'>✓ Booking Confirmed!</h1></div>"
        . "<div style='padding:30px;background:#f9f9f9;'>"
        . "<p>Hello <strong>" . htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') . "</strong>,</p>"
        . "<p>Great news! Your booking with Maya Surf Club has been confirmed by our team.</p>"
        . "<div style='background:#fff;padding:20px;margin:20px 0;border-left:5px solid #27ae60;'>"
        . "<h3 style='margin-top:0;color:#333;'>Confirmed Booking Details:</h3>"
        . "<p style='margin:10px 0;'><strong>Activity:</strong> " . htmlspecialchars($bookingDetails['activity'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p style='margin:10px 0;'><strong>Date:</strong> " . htmlspecialchars($bookingDetails['date'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p style='margin:10px 0;'><strong>Participants:</strong> " . htmlspecialchars((string)$bookingDetails['participants'], ENT_QUOTES, 'UTF-8') . "</p>"
        . (!empty($bookingDetails['course_type']) ? "<p style='margin:10px 0;'><strong>Course Type:</strong> " . htmlspecialchars($bookingDetails['course_type'], ENT_QUOTES, 'UTF-8') . "</p>" : "")
        . "</div>"
        . "<p>We look forward to seeing you on the scheduled date. Please arrive 15 minutes early.</p>"
        . "<p>If you need to make any changes, please contact us as soon as possible.</p>"
        . "<p style='margin-top:30px;'>Best regards,<br><strong>Maya Surf Club Team</strong></p>"
        . "<hr style='border:none;border-top:1px solid #ddd;margin:30px 0;'>"
        . "<p style='font-size:12px;color:#666;'>Questions? Reply to this email or visit our website.</p>"
        . "</div></div></body></html>";
    return sendEmail($customerEmail, $subject, $htmlBody);
}

function sendCareerApplicationEmail(string $applicantEmail, string $applicantName, string $role): bool {
    $subject = 'Application Received - Maya Surf Club Careers';
    $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
        . "<h2>Application Received</h2>"
        . "<p>Hi " . htmlspecialchars($applicantName, ENT_QUOTES, 'UTF-8') . ",</p>"
        . "<p>Thank you for applying for the " . htmlspecialchars($role, ENT_QUOTES, 'UTF-8') . " role at Maya Surf Club.</p>"
        . "<p>We have received your application and will review it within 5-7 business days.</p>"
        . "</body></html>";
    return sendEmail($applicantEmail, $subject, $htmlBody);
}

function sendCareerNotificationToAdmin(array $applicant): bool {
    $config = getEmailConfig();
    if (empty($config['admin_email'])) {
        error_log('Admin email not configured; skipping career notification.');
        return false;
    }
    $subject = 'New Career Application - ' . htmlspecialchars($applicant['name'], ENT_QUOTES, 'UTF-8');
    $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
        . "<h2>New Career Application</h2>"
        . "<p><strong>Name:</strong> " . htmlspecialchars($applicant['name'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Email:</strong> " . htmlspecialchars($applicant['email'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Phone:</strong> " . htmlspecialchars($applicant['phone'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Role:</strong> " . htmlspecialchars($applicant['role'], ENT_QUOTES, 'UTF-8') . "</p>"
        . "<p><strong>Resume:</strong> " . htmlspecialchars($applicant['resume'], ENT_QUOTES, 'UTF-8') . "</p>"
        . (!empty($applicant['message']) ? "<p><strong>Message:</strong> " . nl2br(htmlspecialchars($applicant['message'], ENT_QUOTES, 'UTF-8')) . "</p>" : "")
        . "</body></html>";
    return sendEmail($config['admin_email'], $subject, $htmlBody);
}

function sendCareerStatusUpdateEmail(string $applicantEmail, string $applicantName, string $status): bool {
    if ($status === 'rejected') {
        $subject = 'Your Application Status - Maya Surf Club Careers';
        $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
            . "<h2>Application Update</h2>"
            . "<p>Hi " . htmlspecialchars($applicantName, ENT_QUOTES, 'UTF-8') . ",</p>"
            . "<p>Thank you for applying to Maya Surf Club. After careful consideration, we regret to inform you that we will not be moving forward with your application at this time.</p>"
            . "<p>We encourage you to apply again in the future. If you have any questions, please feel free to reach out to us.</p>"
            . "<p>Best regards,<br/>Maya Surf Club Team</p>"
            . "</body></html>";
    } elseif ($status === 'shortlisted') {
        $subject = 'Congratulations - You\'re Shortlisted! - Maya Surf Club Careers';
        $htmlBody = "<html><body style='font-family: Arial, sans-serif; color: #333;'>"
            . "<h2>Great News!</h2>"
            . "<p>Hi " . htmlspecialchars($applicantName, ENT_QUOTES, 'UTF-8') . ",</p>"
            . "<p>Congratulations! Your application has been shortlisted for the position at Maya Surf Club.</p>"
            . "<p>We were impressed by your qualifications and experience. Our recruitment team will be in touch soon to discuss the next steps.</p>"
            . "<p>Thank you for your interest in joining our team!</p>"
            . "<p>Best regards,<br/>Maya Surf Club Team</p>"
            . "</body></html>";
    } else {
        return false;
    }

    return sendEmail($applicantEmail, $subject, $htmlBody);
}
