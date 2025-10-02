<?php
/**
 * Scheduled Reports System
 * Sistem laporan otomatis yang dapat dijadwalkan
 */

class ScheduledReports {
    private $connection;
    
    public function __construct($connection) {
        $this->connection = $connection;
    }
    
    /**
     * Buat scheduled report baru
     */
    public function createScheduledReport($data) {
        $query = "INSERT INTO scheduled_reports (name, report_type, schedule_type, schedule_value, email_recipients, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("sssssi", 
            $data['name'],
            $data['report_type'],
            $data['schedule_type'],
            $data['schedule_value'],
            $data['email_recipients'],
            $data['is_active']
        );
        
        return $stmt->execute();
    }
    
    /**
     * Update scheduled report
     */
    public function updateScheduledReport($id, $data) {
        $query = "UPDATE scheduled_reports SET name=?, report_type=?, schedule_type=?, schedule_value=?, email_recipients=?, is_active=?, updated_at=NOW() WHERE id=?";
        
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("sssssii", 
            $data['name'],
            $data['report_type'],
            $data['schedule_type'],
            $data['schedule_value'],
            $data['email_recipients'],
            $data['is_active'],
            $id
        );
        
        return $stmt->execute();
    }
    
    /**
     * Hapus scheduled report
     */
    public function deleteScheduledReport($id) {
        $query = "DELETE FROM scheduled_reports WHERE id=?";
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Ambil semua scheduled reports
     */
    public function getAllScheduledReports() {
        $query = "SELECT * FROM scheduled_reports ORDER BY created_at DESC";
        $result = $this->connection->query($query);
        
        $reports = [];
        while ($row = $result->fetch_assoc()) {
            $reports[] = $row;
        }
        
        return $reports;
    }
    
    /**
     * Ambil scheduled report by ID
     */
    public function getScheduledReport($id) {
        $query = "SELECT * FROM scheduled_reports WHERE id=?";
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Ambil reports yang perlu dijalankan
     */
    public function getReportsToRun() {
        $query = "SELECT * FROM scheduled_reports WHERE is_active = 1 AND (
            (schedule_type = 'daily' AND DATE(last_run) < CURDATE()) OR
            (schedule_type = 'weekly' AND DATE(last_run) < DATE_SUB(CURDATE(), INTERVAL 7 DAY)) OR
            (schedule_type = 'monthly' AND DATE(last_run) < DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) OR
            (schedule_type = 'custom' AND DATE(last_run) < DATE_SUB(CURDATE(), INTERVAL schedule_value DAY))
        )";
        
        $result = $this->connection->query($query);
        
        $reports = [];
        while ($row = $result->fetch_assoc()) {
            $reports[] = $row;
        }
        
        return $reports;
    }
    
    /**
     * Update last run time
     */
    public function updateLastRun($id) {
        $query = "UPDATE scheduled_reports SET last_run = NOW() WHERE id = ?";
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Generate report berdasarkan type
     */
    public function generateReport($reportType, $format = 'pdf') {
        switch ($reportType) {
            case 'daily_summary':
                return $this->generateDailySummary($format);
            case 'weekly_summary':
                return $this->generateWeeklySummary($format);
            case 'monthly_summary':
                return $this->generateMonthlySummary($format);
            case 'location_performance':
                return $this->generateLocationPerformance($format);
            case 'commodity_analysis':
                return $this->generateCommodityAnalysis($format);
            case 'schedule_overview':
                return $this->generateScheduleOverview($format);
            default:
                throw new Exception("Unknown report type: " . $reportType);
        }
    }
    
    /**
     * Generate Daily Summary Report
     */
    private function generateDailySummary($format) {
        $query = "SELECT 
                    l.nama_lokasi,
                    l.alamat,
                    j.tanggal,
                    j.jam_mulai,
                    j.jam_selesai,
                    COUNT(k.id) as total_komoditas
                  FROM jadwal j
                  JOIN lokasi l ON j.lokasi_id = l.id
                  LEFT JOIN komoditas k ON 1=1
                  WHERE DATE(j.tanggal) = CURDATE()
                  GROUP BY j.id, l.nama_lokasi, l.alamat, j.tanggal, j.jam_mulai, j.jam_selesai
                  ORDER BY j.jam_mulai";
        
        $result = $this->connection->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $reportData = [
            'title' => 'Laporan Harian Bazar Keliling',
            'date' => date('d M Y'),
            'data' => $data,
            'summary' => [
                'total_lokasi' => count($data),
                'total_komoditas' => array_sum(array_column($data, 'total_komoditas'))
            ]
        ];
        
        return $this->exportReport($reportData, $format);
    }
    
    /**
     * Generate Weekly Summary Report
     */
    private function generateWeeklySummary($format) {
        $query = "SELECT 
                    DATE(j.tanggal) as tanggal,
                    COUNT(DISTINCT j.lokasi_id) as total_lokasi,
                    COUNT(j.id) as total_jadwal
                  FROM jadwal j
                  WHERE YEARWEEK(j.tanggal) = YEARWEEK(CURDATE())
                  GROUP BY DATE(j.tanggal)
                  ORDER BY tanggal";
        
        $result = $this->connection->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $reportData = [
            'title' => 'Laporan Mingguan Bazar Keliling',
            'week' => 'Minggu ' . date('W') . ' Tahun ' . date('Y'),
            'data' => $data,
            'summary' => [
                'total_hari' => count($data),
                'total_lokasi' => array_sum(array_column($data, 'total_lokasi')),
                'total_jadwal' => array_sum(array_column($data, 'total_jadwal'))
            ]
        ];
        
        return $this->exportReport($reportData, $format);
    }
    
    /**
     * Generate Monthly Summary Report
     */
    private function generateMonthlySummary($format) {
        $query = "SELECT 
                    l.nama_lokasi,
                    COUNT(j.id) as total_jadwal,
                    MIN(j.tanggal) as tanggal_pertama,
                    MAX(j.tanggal) as tanggal_terakhir
                  FROM jadwal j
                  JOIN lokasi l ON j.lokasi_id = l.id
                  WHERE MONTH(j.tanggal) = MONTH(CURDATE()) 
                    AND YEAR(j.tanggal) = YEAR(CURDATE())
                  GROUP BY l.id, l.nama_lokasi
                  ORDER BY total_jadwal DESC";
        
        $result = $this->connection->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $reportData = [
            'title' => 'Laporan Bulanan Bazar Keliling',
            'month' => date('F Y'),
            'data' => $data,
            'summary' => [
                'total_lokasi' => count($data),
                'total_jadwal' => array_sum(array_column($data, 'total_jadwal'))
            ]
        ];
        
        return $this->exportReport($reportData, $format);
    }
    
    /**
     * Generate Location Performance Report
     */
    private function generateLocationPerformance($format) {
        $query = "SELECT 
                    l.nama_lokasi,
                    l.alamat,
                    COUNT(j.id) as total_jadwal,
                    COUNT(DISTINCT DATE(j.tanggal)) as hari_aktif,
                    MIN(j.tanggal) as mulai_operasi,
                    MAX(j.tanggal) as terakhir_operasi
                  FROM lokasi l
                  LEFT JOIN jadwal j ON l.id = j.lokasi_id
                  GROUP BY l.id, l.nama_lokasi, l.alamat
                  ORDER BY total_jadwal DESC";
        
        $result = $this->connection->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $reportData = [
            'title' => 'Laporan Performa Lokasi',
            'generated_at' => date('d M Y H:i'),
            'data' => $data,
            'summary' => [
                'total_lokasi' => count($data),
                'lokasi_aktif' => count(array_filter($data, function($item) {
                    return $item['total_jadwal'] > 0;
                }))
            ]
        ];
        
        return $this->exportReport($reportData, $format);
    }
    
    /**
     * Generate Commodity Analysis Report
     */
    private function generateCommodityAnalysis($format) {
        $query = "SELECT 
                    nama_komoditas,
                    harga,
                    created_at,
                    CASE 
                        WHEN harga < 10000 THEN 'Murah'
                        WHEN harga < 50000 THEN 'Sedang'
                        ELSE 'Mahal'
                    END as kategori_harga
                  FROM komoditas
                  ORDER BY harga DESC";
        
        $result = $this->connection->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $reportData = [
            'title' => 'Analisis Komoditas',
            'generated_at' => date('d M Y H:i'),
            'data' => $data,
            'summary' => [
                'total_komoditas' => count($data),
                'harga_terendah' => min(array_column($data, 'harga')),
                'harga_tertinggi' => max(array_column($data, 'harga')),
                'harga_rata_rata' => array_sum(array_column($data, 'harga')) / count($data)
            ]
        ];
        
        return $this->exportReport($reportData, $format);
    }
    
    /**
     * Generate Schedule Overview Report
     */
    private function generateScheduleOverview($format) {
        $query = "SELECT 
                    j.tanggal,
                    l.nama_lokasi,
                    l.alamat,
                    j.jam_mulai,
                    j.jam_selesai,
                    TIMESTAMPDIFF(HOUR, j.jam_mulai, j.jam_selesai) as durasi_jam
                  FROM jadwal j
                  JOIN lokasi l ON j.lokasi_id = l.id
                  WHERE j.tanggal >= CURDATE()
                  ORDER BY j.tanggal, j.jam_mulai";
        
        $result = $this->connection->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $reportData = [
            'title' => 'Overview Jadwal Bazar',
            'generated_at' => date('d M Y H:i'),
            'data' => $data,
            'summary' => [
                'total_jadwal' => count($data),
                'total_durasi' => array_sum(array_column($data, 'durasi_jam')),
                'lokasi_unik' => count(array_unique(array_column($data, 'nama_lokasi')))
            ]
        ];
        
        return $this->exportReport($reportData, $format);
    }
    
    /**
     * Export report dalam berbagai format
     */
    private function exportReport($reportData, $format) {
        switch ($format) {
            case 'pdf':
                return $this->exportToPDF($reportData);
            case 'excel':
                return $this->exportToExcel($reportData);
            case 'csv':
                return $this->exportToCSV($reportData);
            case 'json':
                return $this->exportToJSON($reportData);
            default:
                throw new Exception("Unsupported format: " . $format);
        }
    }
    
    /**
     * Export to PDF
     */
    private function exportToPDF($reportData) {
        require_once '../vendor/autoload.php';
        
        $mpdf = new \Mpdf\Mpdf();
        $html = $this->generateHTMLReport($reportData);
        
        $mpdf->WriteHTML($html);
        
        $filename = 'report_' . date('Y-m-d_H-i-s') . '.pdf';
        $filepath = '../reports/' . $filename;
        
        // Ensure reports directory exists
        if (!file_exists('../reports')) {
            mkdir('../reports', 0755, true);
        }
        
        $mpdf->Output($filepath, 'F');
        return $filepath;
    }
    
    /**
     * Export to Excel
     */
    private function exportToExcel($reportData) {
        require_once '../vendor/autoload.php';
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $sheet->setCellValue('A1', $reportData['title']);
        $sheet->setCellValue('A2', 'Generated: ' . ($reportData['generated_at'] ?? date('d M Y H:i')));
        
        $row = 4;
        if (!empty($reportData['data'])) {
            // Set column headers
            $headers = array_keys($reportData['data'][0]);
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . $row, ucwords(str_replace('_', ' ', $header)));
                $col++;
            }
            $row++;
            
            // Set data
            foreach ($reportData['data'] as $item) {
                $col = 'A';
                foreach ($item as $value) {
                    $sheet->setCellValue($col . $row, $value);
                    $col++;
                }
                $row++;
            }
        }
        
        $filename = 'report_' . date('Y-m-d_H-i-s') . '.xlsx';
        $filepath = '../reports/' . $filename;
        
        // Ensure reports directory exists
        if (!file_exists('../reports')) {
            mkdir('../reports', 0755, true);
        }
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($filepath);
        
        return $filepath;
    }
    
    /**
     * Export to CSV
     */
    private function exportToCSV($reportData) {
        $filename = 'report_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = '../reports/' . $filename;
        
        // Ensure reports directory exists
        if (!file_exists('../reports')) {
            mkdir('../reports', 0755, true);
        }
        
        $file = fopen($filepath, 'w');
        
        // Write BOM for UTF-8
        fwrite($file, "\xEF\xBB\xBF");
        
        // Write title
        fputcsv($file, [$reportData['title']]);
        fputcsv($file, ['Generated: ' . ($reportData['generated_at'] ?? date('d M Y H:i'))]);
        fputcsv($file, []); // Empty line
        
        if (!empty($reportData['data'])) {
            // Write headers
            fputcsv($file, array_keys($reportData['data'][0]));
            
            // Write data
            foreach ($reportData['data'] as $row) {
                fputcsv($file, $row);
            }
        }
        
        fclose($file);
        return $filepath;
    }
    
    /**
     * Export to JSON
     */
    private function exportToJSON($reportData) {
        $filename = 'report_' . date('Y-m-d_H-i-s') . '.json';
        $filepath = '../reports/' . $filename;
        
        // Ensure reports directory exists
        if (!file_exists('../reports')) {
            mkdir('../reports', 0755, true);
        }
        
        $jsonData = [
            'metadata' => [
                'title' => $reportData['title'],
                'generated_at' => $reportData['generated_at'] ?? date('d M Y H:i'),
                'format' => 'json',
                'version' => '1.0'
            ],
            'data' => $reportData['data'] ?? [],
            'summary' => $reportData['summary'] ?? []
        ];
        
        file_put_contents($filepath, json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $filepath;
    }
    
    /**
     * Generate HTML for PDF
     */
    private function generateHTMLReport($reportData) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . $reportData['title'] . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1 { color: #333; text-align: center; }
                h2 { color: #666; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .summary { background-color: #f9f9f9; padding: 15px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; }
            </style>
        </head>
        <body>
            <h1>' . $reportData['title'] . '</h1>
            <p style="text-align: center;">Generated: ' . ($reportData['generated_at'] ?? date('d M Y H:i')) . '</p>
        ';
        
        if (!empty($reportData['summary'])) {
            $html .= '<div class="summary"><h2>Summary</h2><ul>';
            foreach ($reportData['summary'] as $key => $value) {
                $html .= '<li><strong>' . ucwords(str_replace('_', ' ', $key)) . ':</strong> ' . $value . '</li>';
            }
            $html .= '</ul></div>';
        }
        
        if (!empty($reportData['data'])) {
            $html .= '<h2>Data</h2><table>';
            
            // Headers
            $html .= '<tr>';
            foreach (array_keys($reportData['data'][0]) as $header) {
                $html .= '<th>' . ucwords(str_replace('_', ' ', $header)) . '</th>';
            }
            $html .= '</tr>';
            
            // Data rows
            foreach ($reportData['data'] as $row) {
                $html .= '<tr>';
                foreach ($row as $value) {
                    $html .= '<td>' . htmlspecialchars($value) . '</td>';
                }
                $html .= '</tr>';
            }
            
            $html .= '</table>';
        }
        
        $html .= '
            <div class="footer">
                <p>Generated by Bazar Keliling Management System</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }
    
    /**
     * Kirim email dengan attachment
     */
    public function sendEmailReport($reportId, $filepath, $recipients) {
        // Implementation untuk kirim email
        // Bisa menggunakan PHPMailer atau mail() function
        $subject = "Scheduled Report - " . date('d M Y');
        $message = "Berikut adalah laporan otomatis yang telah dijadwalkan.";
        
        // Log email sending
        $this->logEmailSent($reportId, $recipients, $filepath);
        
        return true;
    }
    
    /**
     * Log email yang dikirim
     */
    private function logEmailSent($reportId, $recipients, $filepath) {
        $query = "INSERT INTO report_email_logs (report_id, recipients, file_path, sent_at) VALUES (?, ?, ?, NOW())";
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("iss", $reportId, $recipients, $filepath);
        $stmt->execute();
    }
}

/**
 * Helper functions
 */
function getReportTypes() {
    return [
        'daily_summary' => 'Laporan Harian',
        'weekly_summary' => 'Laporan Mingguan',
        'monthly_summary' => 'Laporan Bulanan',
        'location_performance' => 'Performa Lokasi',
        'commodity_analysis' => 'Analisis Komoditas',
        'schedule_overview' => 'Overview Jadwal'
    ];
}

function getScheduleTypes() {
    return [
        'daily' => 'Harian',
        'weekly' => 'Mingguan',
        'monthly' => 'Bulanan',
        'custom' => 'Custom (hari)'
    ];
}

function getExportFormats() {
    return [
        'pdf' => 'PDF',
        'excel' => 'Excel',
        'csv' => 'CSV',
        'json' => 'JSON'
    ];
}
?>
