<?php
// Email Service with Templates and Auto-sending

class EmailService {
    private $pdo;
    private $mailer_config;
    
    public function __construct($pdo, $config) {
        $this->pdo = $pdo;
        $this->mailer_config = $config['smtp'] ?? null;
    }
    
    // Send registration confirmation email
    public function sendRegistrationEmail($email, $name, $role) {
        $subject = "Welcome to KabaleClass - Registration Confirmed";
        $body = $this->getTemplate('registration', [
            'name' => $name,
            'role' => $role,
            'login_url' => 'https://kabaleclass.replit.dev/login.php'
        ]);
        return $this->send($email, $subject, $body);
    }
    
    // Send announcement notification
    public function sendAnnouncementEmail($recipient_email, $announcement_title, $announcement_message, $lecturer_name) {
        $subject = "New Announcement: $announcement_title";
        $body = $this->getTemplate('announcement', [
            'title' => $announcement_title,
            'message' => $announcement_message,
            'lecturer' => $lecturer_name
        ]);
        return $this->send($recipient_email, $subject, $body);
    }
    
    // Send lecture reminder
    public function sendLectureReminder($email, $course_code, $course_name, $date_time, $room) {
        $subject = "Lecture Reminder: $course_code";
        $body = $this->getTemplate('lecture_reminder', [
            'course_code' => $course_code,
            'course_name' => $course_name,
            'date_time' => $date_time,
            'room' => $room
        ]);
        return $this->send($email, $subject, $body);
    }
    
    // Send invitation email
    public function sendInvitationEmail($email, $role, $invite_token) {
        $subject = "Invitation to Join KabaleClass";
        $acceptance_url = "https://kabaleclass.replit.dev/register.php?invite_token=$invite_token";
        $body = $this->getTemplate('invitation', [
            'role' => $role,
            'acceptance_url' => $acceptance_url
        ]);
        return $this->send($email, $subject, $body);
    }
    
    // Send attendance reminder
    public function sendAttendanceReminder($email, $student_name, $course_code) {
        $subject = "Mark Your Attendance - $course_code";
        $body = $this->getTemplate('attendance_reminder', [
            'name' => $student_name,
            'course_code' => $course_code,
            'dashboard_url' => 'https://kabaleclass.replit.dev/dashboard.php'
        ]);
        return $this->send($email, $subject, $body);
    }
    
    // Send password reset email
    public function sendPasswordResetEmail($email, $name, $reset_token) {
        $subject = "Reset Your KabaleClass Password";
        $reset_url = "https://kabaleclass.replit.dev/reset_password.php?token=$reset_token";
        $body = $this->getTemplate('password_reset', [
            'name' => $name,
            'reset_url' => $reset_url
        ]);
        return $this->send($email, $subject, $body);
    }
    
    // Get email template
    private function getTemplate($template_name, $variables) {
        $templates = [
            'registration' => $this->registrationTemplate($variables),
            'announcement' => $this->announcementTemplate($variables),
            'lecture_reminder' => $this->lectureReminderTemplate($variables),
            'invitation' => $this->invitationTemplate($variables),
            'attendance_reminder' => $this->attendanceReminderTemplate($variables),
            'password_reset' => $this->passwordResetTemplate($variables),
        ];
        return $templates[$template_name] ?? '';
    }
    
    // Template: Registration
    private function registrationTemplate($vars) {
        return "
        <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <h2 style='color: #1e40af;'>Welcome to KabaleClass!</h2>
            <p>Hi {$vars['name']},</p>
            <p>Your registration as a <strong>{$vars['role']}</strong> has been confirmed. You can now login to access your dashboard.</p>
            <p><a href='{$vars['login_url']}' style='background-color: #1e40af; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Login to KabaleClass</a></p>
            <p>Welcome to the KabaleClass community!</p>
            <footer style='margin-top: 30px; color: #666; font-size: 12px;'>
                <p>&copy; 2025 KabaleClass - Kabale University</p>
            </footer>
        </body>
        </html>";
    }
    
    // Template: Announcement
    private function announcementTemplate($vars) {
        $title = $vars['title'] ?? 'New Announcement';
        $lecturer = $vars['lecturer'] ?? 'KabaleClass';
        $message = $vars['message'] ?? 'You have a new announcement.';
        return "
        <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <h2 style='color: #1e40af;'>{$title}</h2>
            <p><strong>From:</strong> {$lecturer}</p>
            <div style='background-color: #f5f5f5; padding: 15px; border-left: 4px solid #1e40af; margin: 20px 0;'>
                {$message}
            </div>
            <p><a href='https://kabaleclass.replit.dev/dashboard.php' style='color: #1e40af;'>View on Dashboard</a></p>
            <footer style='margin-top: 30px; color: #666; font-size: 12px;'>
                <p>&copy; 2025 KabaleClass - Kabale University</p>
            </footer>
        </body>
        </html>";
    }
    
    // Template: Lecture Reminder
    private function lectureReminderTemplate($vars) {
        $course_code = $vars['course_code'] ?? 'Course';
        $course_name = $vars['course_name'] ?? 'Lecture';
        $date_time = $vars['date_time'] ?? 'TBD';
        $room = $vars['room'] ?? 'TBD';
        return "
        <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <h2 style='color: #1e40af;'>Lecture Reminder</h2>
            <p>You have an upcoming lecture:</p>
            <div style='background-color: #f0fdf4; padding: 15px; border-left: 4px solid #16a34a; margin: 20px 0;'>
                <p><strong>Course:</strong> {$course_code} - {$course_name}</p>
                <p><strong>Time:</strong> {$date_time}</p>
                <p><strong>Room:</strong> {$room}</p>
            </div>
            <footer style='margin-top: 30px; color: #666; font-size: 12px;'>
                <p>&copy; 2025 KabaleClass - Kabale University</p>
            </footer>
        </body>
        </html>";
    }
    
    // Template: Invitation
    private function invitationTemplate($vars) {
        $role = $vars['role'] ?? 'User';
        $acceptance_url = $vars['acceptance_url'] ?? 'https://kabaleclass.replit.dev/register.php';
        return "
        <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <h2 style='color: #1e40af;'>You're Invited to KabaleClass!</h2>
            <p>You've been invited to join KabaleClass as a <strong>{$role}</strong>.</p>
            <p><a href='{$acceptance_url}' style='background-color: #1e40af; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Accept Invitation & Register</a></p>
            <footer style='margin-top: 30px; color: #666; font-size: 12px;'>
                <p>&copy; 2025 KabaleClass - Kabale University</p>
            </footer>
        </body>
        </html>";
    }
    
    // Template: Attendance Reminder
    private function attendanceReminderTemplate($vars) {
        $name = $vars['name'] ?? 'Student';
        $course_code = $vars['course_code'] ?? 'Course';
        $dashboard_url = $vars['dashboard_url'] ?? 'https://kabaleclass.replit.dev/dashboard.php';
        return "
        <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <h2 style='color: #1e40af;'>Mark Your Attendance</h2>
            <p>Hi {$name},</p>
            <p>Please remember to mark your attendance for <strong>{$course_code}</strong> today.</p>
            <p><a href='{$dashboard_url}' style='background-color: #1e40af; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Mark Attendance</a></p>
            <footer style='margin-top: 30px; color: #666; font-size: 12px;'>
                <p>&copy; 2025 KabaleClass - Kabale University</p>
            </footer>
        </body>
        </html>";
    }
    
    // Template: Password Reset
    private function passwordResetTemplate($vars) {
        $name = $vars['name'] ?? 'User';
        $reset_url = $vars['reset_url'] ?? 'https://kabaleclass.replit.dev/reset_password.php';
        return "
        <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <h2 style='color: #1e40af;'>Password Reset Request</h2>
            <p>Hi {$name},</p>
            <p>You requested a password reset. Click the link below to reset your password:</p>
            <p><a href='{$reset_url}' style='background-color: #1e40af; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p>
            <p style='color: #666; font-size: 12px;'>This link expires in 24 hours.</p>
            <footer style='margin-top: 30px; color: #666; font-size: 12px;'>
                <p>&copy; 2025 KabaleClass - Kabale University</p>
            </footer>
        </body>
        </html>";
    }
    
    // Send email using PHPMailer or fallback
    private function send($to, $subject, $body) {
        if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
            require_once __DIR__ . '/../vendor/autoload.php';
            try {
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                if ($this->mailer_config) {
                    $mail->isSMTP();
                    $mail->Host = $this->mailer_config['host'];
                    $mail->SMTPAuth = true;
                    $mail->Username = $this->mailer_config['username'];
                    $mail->Password = $this->mailer_config['password'];
                    $mail->SMTPSecure = $this->mailer_config['secure'] ?? 'tls';
                    $mail->Port = $this->mailer_config['port'] ?? 587;
                }
                $mail->setFrom($this->mailer_config['username'] ?? 'no-reply@kab.ac.ug', 'KabaleClass');
                $mail->addAddress($to);
                $mail->Subject = $subject;
                $mail->Body = $body;
                $mail->isHTML(true);
                $mail->send();
                $this->logEmail($to, $subject, true);
                return true;
            } catch (Exception $e) {
                error_log('PHPMailer error: ' . $e->getMessage());
                $this->logEmail($to, $subject, false, $e->getMessage());
            }
        }
        
        // Fallback to PHP mail
        $headers = "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: no-reply@kab.ac.ug\r\n";
        $sent = mail($to, $subject, $body, $headers);
        $this->logEmail($to, $subject, $sent);
        return $sent;
    }
    
    // Log email for tracking
    private function logEmail($to, $subject, $status, $error = null) {
        try {
            $stmt = $this->pdo->prepare('INSERT INTO notifications (recipient_email, subject, body, sent_at) VALUES (?, ?, ?, ?)');
            $stmt->execute([
                $to,
                $subject,
                $status ? 'sent' : 'failed: ' . $error,
                $status ? date('Y-m-d H:i:s') : null
            ]);
        } catch (Exception $e) {
            error_log('Email log error: ' . $e->getMessage());
        }
    }
}
