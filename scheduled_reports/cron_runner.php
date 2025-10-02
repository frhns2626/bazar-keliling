<?php
/**
 * Cron Job Script untuk Scheduled Reports
 * Jalankan script ini setiap menit untuk mengecek scheduled reports
 * 
 * Cara setup cron job:
 * 1. Buka terminal/command prompt
 * 2. Jalankan: crontab -e
 * 3. Tambahkan baris: * * * * * /usr/bin/php /path/to/your/project/scheduled_reports/cron_runner.php
 * 
 * Atau untuk Windows (Task Scheduler):
 * 1. Buka Task Scheduler
 * 2. Create Basic Task
 * 3. Set trigger ke "Daily" atau "At startup"
 * 4. Action: Start a program
 * 5. Program: php.exe
 * 6. Arguments: /path/to/your/project/scheduled_reports/cron_runner.php
 */

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Include required files
require_once '../includes/scheduled_reports.php';
require_once '../includes/database.php';
require_once '../includes/security.php';

// Log function
function logMessage($message) {
    $logFile = '../logs/cron_' . date('Y-m-d') . '.log';
    $logDir = dirname($logFile);
    
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    echo $logMessage;
}

// Start logging
logMessage("=== CRON JOB STARTED ===");

try {
    // Initialize database connection
    $db = new DatabaseHelper();
    $scheduledReports = new ScheduledReports($db->getConnection());
    
    // Get reports that need to be run
    $reportsToRun = $scheduledReports->getReportsToRun();
    
    logMessage("Found " . count($reportsToRun) . " reports to run");
    
    foreach ($reportsToRun as $report) {
        logMessage("Processing report: " . $report['name'] . " (ID: " . $report['id'] . ")");
        
        try {
            // Generate report in multiple formats
            $formats = ['pdf', 'excel', 'csv', 'json'];
            $generatedFiles = [];
            
            foreach ($formats as $format) {
                try {
                    $filepath = $scheduledReports->generateReport($report['report_type'], $format);
                    $generatedFiles[$format] = $filepath;
                    logMessage("Generated $format report: " . basename($filepath));
                } catch (Exception $e) {
                    logMessage("Error generating $format report: " . $e->getMessage());
                }
            }
            
            // Send email with attachments
            if (!empty($generatedFiles)) {
                $scheduledReports->sendEmailReport($report['id'], $generatedFiles, $report['email_recipients']);
                logMessage("Email sent to: " . $report['email_recipients']);
            }
            
            // Update last run time
            $scheduledReports->updateLastRun($report['id']);
            logMessage("Report completed successfully: " . $report['name']);
            
        } catch (Exception $e) {
            logMessage("Error processing report " . $report['name'] . ": " . $e->getMessage());
        }
    }
    
    logMessage("=== CRON JOB COMPLETED ===");
    
} catch (Exception $e) {
    logMessage("CRITICAL ERROR: " . $e->getMessage());
    logMessage("Stack trace: " . $e->getTraceAsString());
}

// Clean up old log files (older than 30 days)
$logDir = '../logs/';
if (is_dir($logDir)) {
    $files = glob($logDir . 'cron_*.log');
    foreach ($files as $file) {
        if (filemtime($file) < strtotime('-30 days')) {
            unlink($file);
            logMessage("Cleaned up old log file: " . basename($file));
        }
    }
}

logMessage("=== CRON JOB ENDED ===");
?>
