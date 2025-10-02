<?php
/**
 * Pagination Helper
 * Untuk menangani pagination di semua modul
 */

class PaginationHelper {
    private $db;
    private $perPage;
    private $currentPage;
    private $totalRecords;
    private $totalPages;
    
    public function __construct($db, $perPage = 10) {
        $this->db = $db;
        $this->perPage = $perPage;
        $this->currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    }
    
    /**
     * Set total records
     */
    public function setTotalRecords($total) {
        $this->totalRecords = $total;
        $this->totalPages = ceil($total / $this->perPage);
    }
    
    /**
     * Get offset untuk query
     */
    public function getOffset() {
        return ($this->currentPage - 1) * $this->perPage;
    }
    
    /**
     * Get limit untuk query
     */
    public function getLimit() {
        return $this->perPage;
    }
    
    /**
     * Get current page
     */
    public function getCurrentPage() {
        return $this->currentPage;
    }
    
    /**
     * Get total pages
     */
    public function getTotalPages() {
        return $this->totalPages;
    }
    
    /**
     * Check if has next page
     */
    public function hasNextPage() {
        return $this->currentPage < $this->totalPages;
    }
    
    /**
     * Check if has previous page
     */
    public function hasPreviousPage() {
        return $this->currentPage > 1;
    }
    
    /**
     * Get next page number
     */
    public function getNextPage() {
        return $this->hasNextPage() ? $this->currentPage + 1 : null;
    }
    
    /**
     * Get previous page number
     */
    public function getPreviousPage() {
        return $this->hasPreviousPage() ? $this->currentPage - 1 : null;
    }
    
    /**
     * Generate pagination HTML
     */
    public function render($baseUrl = '') {
        if ($this->totalPages <= 1) {
            return '';
        }
        
        $html = '<nav aria-label="Page navigation">';
        $html .= '<ul class="pagination justify-content-center">';
        
        // Previous button
        if ($this->hasPreviousPage()) {
            $html .= '<li class="page-item">';
            $html .= '<a class="page-link" href="' . $baseUrl . '?page=' . $this->getPreviousPage() . '">';
            $html .= '<i class="fas fa-chevron-left"></i> Previous';
            $html .= '</a></li>';
        } else {
            $html .= '<li class="page-item disabled">';
            $html .= '<span class="page-link"><i class="fas fa-chevron-left"></i> Previous</span>';
            $html .= '</li>';
        }
        
        // Page numbers
        $start = max(1, $this->currentPage - 2);
        $end = min($this->totalPages, $this->currentPage + 2);
        
        if ($start > 1) {
            $html .= '<li class="page-item">';
            $html .= '<a class="page-link" href="' . $baseUrl . '?page=1">1</a>';
            $html .= '</li>';
            if ($start > 2) {
                $html .= '<li class="page-item disabled">';
                $html .= '<span class="page-link">...</span>';
                $html .= '</li>';
            }
        }
        
        for ($i = $start; $i <= $end; $i++) {
            if ($i == $this->currentPage) {
                $html .= '<li class="page-item active">';
                $html .= '<span class="page-link">' . $i . '</span>';
                $html .= '</li>';
            } else {
                $html .= '<li class="page-item">';
                $html .= '<a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a>';
                $html .= '</li>';
            }
        }
        
        if ($end < $this->totalPages) {
            if ($end < $this->totalPages - 1) {
                $html .= '<li class="page-item disabled">';
                $html .= '<span class="page-link">...</span>';
                $html .= '</li>';
            }
            $html .= '<li class="page-item">';
            $html .= '<a class="page-link" href="' . $baseUrl . '?page=' . $this->totalPages . '">' . $this->totalPages . '</a>';
            $html .= '</li>';
        }
        
        // Next button
        if ($this->hasNextPage()) {
            $html .= '<li class="page-item">';
            $html .= '<a class="page-link" href="' . $baseUrl . '?page=' . $this->getNextPage() . '">';
            $html .= 'Next <i class="fas fa-chevron-right"></i>';
            $html .= '</a></li>';
        } else {
            $html .= '<li class="page-item disabled">';
            $html .= '<span class="page-link">Next <i class="fas fa-chevron-right"></i></span>';
            $html .= '</li>';
        }
        
        $html .= '</ul>';
        $html .= '</nav>';
        
        return $html;
    }
    
    /**
     * Get pagination info text
     */
    public function getInfo() {
        $start = $this->getOffset() + 1;
        $end = min($this->getOffset() + $this->perPage, $this->totalRecords);
        
        return "Showing {$start} to {$end} of {$this->totalRecords} entries";
    }
}
?>
