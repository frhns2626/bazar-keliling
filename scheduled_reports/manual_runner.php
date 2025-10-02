<?php
/**
 * Manual Report Runner
 * Script untuk menjalankan scheduled reports secara manual
 * Berguna untuk testing dan debugging
 */

require_once '../includes/scheduled_reports.php';
require_once '../includes/database.php';
require_once '../includes/security.php';

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Initialize database connection
$db = new DatabaseHelper();
$scheduledReports = new ScheduledReports($db->getConnection());

echo "<h1>🚀 Manual Report Runner</h1>";
echo "<p>Menjalankan scheduled reports secara manual...</p>";

// Get all active reports
$reports = $scheduledReports->getAllScheduledReports();
$activeReports = array_filter($reports, function($report) {
    return $report['is_active'] == 1;
});

echo "<h2>📊 Active Reports (" . count($activeReports) . ")</h2>";

if (empty($activeReports)) {
    echo "<p>❌ Tidak ada active reports.</p>";
    echo "<p><a href='scheduled_reports.php'>Buat scheduled report pertama</a></p>";
    exit;
}

foreach ($activeReports as $report) {
    echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 8px;'>";
    echo "<h3>📋 " . htmlspecialchars($report['name']) . "</h3>";
    echo "<p><strong>Jenis:</strong> " . htmlspecialchars($report['report_type']) . "</p>";
    echo "<p><strong>Jadwal:</strong> " . htmlspecialchars($report['schedule_type']) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($report['email_recipients']) . "</p>";
    
    if ($report['last_run']) {
        echo "<p><strong>Terakhir dijalankan:</strong> " . date('d M Y H:i', strtotime($report['last_run'])) . "</p>";
    } else {
        echo "<p><strong>Terakhir dijalankan:</strong> Belum pernah</p>";
    }
    
    echo "<div style='margin-top: 10px;'>";
    
    // Generate report in all formats
    $formats = ['pdf', 'excel', 'csv', 'json'];
    $generatedFiles = [];
    
    foreach ($formats as $format) {
        try {
            echo "<p>🔄 Generating $format report...</p>";
            $filepath = $scheduledReports->generateReport($report['report_type'], $format);
            $generatedFiles[$format] = $filepath;
            echo "<p>✅ $format report generated: <a href='../" . $filepath . "' target='_blank'>" . basename($filepath) . "</a></p>";
        } catch (Exception $e) {
            echo "<p>❌ Error generating $format report: " . $e->getMessage() . "</p>";
        }
    }
    
    // Update last run time
    if (!empty($generatedFiles)) {
        $scheduledReports->updateLastRun($report['id']);
        echo "<p>✅ Last run time updated</p>";
    }
    
    echo "</div>";
    echo "</div>";
}

echo "<h2>🎉 Manual Report Generation Completed!</h2>";
echo "<p><a href='scheduled_reports.php'>← Kembali ke Dashboard</a></p>";
?>
