<?php
/**
 * Email System untuk Scheduled Reports
 * Menggunakan PHPMailer untuk mengirim email dengan attachment
 */

require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailReportSender {
    private $smtpHost;
    private $smtpPort;
    private $smtpUsername;
    private $smtpPassword;
    private $fromEmail;
    private $fromName;
    
    public function __construct($config = []) {
        $this->smtpHost = $config['smtp_host'] ?? 'smtp.gmail.com';
        $this->smtpPort = $config['smtp_port'] ?? 587;
        $this->smtpUsername = $config['smtp_username'] ?? '';
        $this->smtpPassword = $config['smtp_password'] ?? '';
        $this->fromEmail = $config['from_email'] ?? 'noreply@bazarkeliling.com';
        $this->fromName = $config['from_name'] ?? 'Bazar Keliling System';
    }
    
    /**
     * Kirim email dengan multiple attachments
     */
    public function sendReportEmail($recipients, $reportName, $files, $reportType) {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = $this->smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtpUsername;
            $mail->Password = $this->smtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->smtpPort;
            $mail->CharSet = 'UTF-8';
            
            // Recipients
            $mail->setFrom($this->fromEmail, $this->fromName);
            
            // Parse recipients (bisa multiple email dipisah koma)
            $emailList = array_map('trim', explode(',', $recipients));
            foreach ($emailList as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $mail->addAddress($email);
                }
            }
            
            // Attachments
            foreach ($files as $format => $filepath) {
                if (file_exists($filepath)) {
                    $mail->addAttachment($filepath, $reportName . '.' . $format);
                }
            }
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Scheduled Report: ' . $reportName . ' - ' . date('d M Y');
            $mail->Body = $this->generateEmailBody($reportName, $reportType, $files);
            $mail->AltBody = $this->generateTextBody($reportName, $reportType);
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Generate HTML email body
     */
    private function generateEmailBody($reportName, $reportType, $files) {
        $reportTypes = [
            'daily_summary' => 'Laporan Harian',
            'weekly_summary' => 'Laporan Mingguan',
            'monthly_summary' => 'Laporan Bulanan',
            'location_performance' => 'Performa Lokasi',
            'commodity_analysis' => 'Analisis Komoditas',
            'schedule_overview' => 'Overview Jadwal'
        ];
        
        $reportTypeLabel = $reportTypes[$reportType] ?? $reportType;
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Scheduled Report</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px 8px 0 0; }
                .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
                .report-info { background: white; padding: 15px; border-radius: 8px; margin: 15px 0; }
                .attachment-list { background: white; padding: 15px; border-radius: 8px; margin: 15px 0; }
                .attachment-item { display: flex; align-items: center; padding: 8px 0; border-bottom: 1px solid #eee; }
                .attachment-item:last-child { border-bottom: none; }
                .file-icon { margin-right: 10px; font-size: 18px; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
                .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>📊 Scheduled Report</h1>
                    <p>Laporan otomatis dari Bazar Keliling Management System</p>
                </div>
                
                <div class="content">
                    <div class="report-info">
                        <h2>📋 Informasi Report</h2>
                        <p><strong>Nama Report:</strong> ' . htmlspecialchars($reportName) . '</p>
                        <p><strong>Jenis Report:</strong> ' . htmlspecialchars($reportTypeLabel) . '</p>
                        <p><strong>Tanggal Generate:</strong> ' . date('d M Y H:i') . '</p>
                        <p><strong>Status:</strong> <span style="color: #28a745;">✅ Berhasil</span></p>
                    </div>
                    
                    <div class="attachment-list">
                        <h3>📎 File Attachments</h3>
                        <p>Report tersedia dalam berbagai format:</p>
        ';
        
        foreach ($files as $format => $filepath) {
            $icon = $this->getFileIcon($format);
            $formatLabel = strtoupper($format);
            $html .= '
                <div class="attachment-item">
                    <span class="file-icon">' . $icon . '</span>
                    <span><strong>' . $formatLabel . '</strong> - ' . basename($filepath) . '</span>
                </div>
            ';
        }
        
        $html .= '
                    </div>
                    
                    <div style="text-align: center;">
                        <a href="#" class="btn">📊 Lihat Dashboard</a>
                    </div>
                </div>
                
                <div class="footer">
                    <p>Email ini dikirim secara otomatis oleh Bazar Keliling Management System</p>
                    <p>Jika Anda tidak ingin menerima email ini, silakan hubungi administrator</p>
                </div>
            </div>
        </body>
        </html>
        ';
        
        return $html;
    }
    
    /**
     * Generate plain text email body
     */
    private function generateTextBody($reportName, $reportType) {
        $reportTypes = [
            'daily_summary' => 'Laporan Harian',
            'weekly_summary' => 'Laporan Mingguan',
            'monthly_summary' => 'Laporan Bulanan',
            'location_performance' => 'Performa Lokasi',
            'commodity_analysis' => 'Analisis Komoditas',
            'schedule_overview' => 'Overview Jadwal'
        ];
        
        $reportTypeLabel = $reportTypes[$reportType] ?? $reportType;
        
        return "
Scheduled Report - Bazar Keliling Management System

Informasi Report:
- Nama Report: $reportName
- Jenis Report: $reportTypeLabel
- Tanggal Generate: " . date('d M Y H:i') . "
- Status: Berhasil

File attachments telah dilampirkan dalam berbagai format (PDF, Excel, CSV, JSON).

Email ini dikirim secara otomatis oleh Bazar Keliling Management System.
Jika Anda tidak ingin menerima email ini, silakan hubungi administrator.
        ";
    }
    
    /**
     * Get file icon based on format
     */
    private function getFileIcon($format) {
        $icons = [
            'pdf' => '📄',
            'excel' => '📊',
            'csv' => '📋',
            'json' => '🔧'
        ];
        
        return $icons[$format] ?? '📎';
    }
    
    /**
     * Test email configuration
     */
    public function testEmailConfiguration() {
        $mail = new PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $this->smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtpUsername;
            $mail->Password = $this->smtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->smtpPort;
            
            $mail->setFrom($this->fromEmail, $this->fromName);
            $mail->addAddress($this->fromEmail); // Send to self for testing
            
            $mail->isHTML(true);
            $mail->Subject = 'Test Email Configuration';
            $mail->Body = '<h1>Test Email</h1><p>Email configuration is working correctly!</p>';
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            return false;
        }
    }
}

/**
 * Email configuration
 * Ganti dengan konfigurasi SMTP Anda
 */
function getEmailConfig() {
    return [
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_username' => 'your-email@gmail.com',
        'smtp_password' => 'your-app-password',
        'from_email' => 'noreply@bazarkeliling.com',
        'from_name' => 'Bazar Keliling System'
    ];
}

/**
 * Send test email
 */
function sendTestEmail() {
    $config = getEmailConfig();
    $emailSender = new EmailReportSender($config);
    
    return $emailSender->testEmailConfiguration();
}
?>
