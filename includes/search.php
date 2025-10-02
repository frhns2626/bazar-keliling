<?php
/**
 * Search & Filter Helper
 * Untuk menangani pencarian dan filter di semua modul
 */

class SearchHelper {
    private $db;
    private $searchTerm;
    private $filters;
    private $sortField;
    private $sortOrder;
    
    public function __construct($db) {
        $this->db = $db;
        $this->searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
        $this->filters = isset($_GET['filters']) ? $_GET['filters'] : [];
        $this->sortField = isset($_GET['sort']) ? $_GET['sort'] : '';
        $this->sortOrder = isset($_GET['order']) ? strtoupper($_GET['order']) : 'ASC';
        
        // Validate sort order
        if (!in_array($this->sortOrder, ['ASC', 'DESC'])) {
            $this->sortOrder = 'ASC';
        }
    }
    
    /**
     * Get search term
     */
    public function getSearchTerm() {
        return $this->searchTerm;
    }
    
    /**
     * Get filters
     */
    public function getFilters() {
        return $this->filters;
    }
    
    /**
     * Get sort field
     */
    public function getSortField() {
        return $this->sortField;
    }
    
    /**
     * Get sort order
     */
    public function getSortOrder() {
        return $this->sortOrder;
    }
    
    /**
     * Build WHERE clause untuk search
     */
    public function buildSearchWhere($searchFields = []) {
        $where = [];
        $params = [];
        $types = '';
        
        if (!empty($this->searchTerm) && !empty($searchFields)) {
            $searchConditions = [];
            foreach ($searchFields as $field) {
                $searchConditions[] = "{$field} LIKE ?";
                $params[] = "%{$this->searchTerm}%";
                $types .= 's';
            }
            
            if (!empty($searchConditions)) {
                $where[] = '(' . implode(' OR ', $searchConditions) . ')';
            }
        }
        
        return [
            'where' => $where,
            'params' => $params,
            'types' => $types
        ];
    }
    
    /**
     * Build WHERE clause untuk filters
     */
    public function buildFilterWhere($filterFields = []) {
        $where = [];
        $params = [];
        $types = '';
        
        foreach ($this->filters as $field => $value) {
            if (!empty($value) && isset($filterFields[$field])) {
                $where[] = "{$field} = ?";
                $params[] = $value;
                $types .= $filterFields[$field];
            }
        }
        
        return [
            'where' => $where,
            'params' => $params,
            'types' => $types
        ];
    }
    
    /**
     * Build ORDER BY clause
     */
    public function buildOrderBy($allowedSortFields = []) {
        if (!empty($this->sortField) && in_array($this->sortField, $allowedSortFields)) {
            return "ORDER BY {$this->sortField} {$this->sortOrder}";
        }
        return '';
    }
    
    /**
     * Build complete WHERE clause
     */
    public function buildWhere($searchFields = [], $filterFields = []) {
        $searchWhere = $this->buildSearchWhere($searchFields);
        $filterWhere = $this->buildFilterWhere($filterFields);
        
        $where = array_merge($searchWhere['where'], $filterWhere['where']);
        $params = array_merge($searchWhere['params'], $filterWhere['params']);
        $types = $searchWhere['types'] . $filterWhere['types'];
        
        $whereClause = '';
        if (!empty($where)) {
            $whereClause = 'WHERE ' . implode(' AND ', $where);
        }
        
        return [
            'where' => $whereClause,
            'params' => $params,
            'types' => $types
        ];
    }
    
    /**
     * Generate search form HTML
     */
    public function renderSearchForm($searchFields = [], $filterFields = []) {
        $html = '<div class="search-filter-container mb-4">';
        $html .= '<div class="row">';
        
        // Search input
        if (!empty($searchFields)) {
            $html .= '<div class="col-md-6 mb-3">';
            $html .= '<div class="input-group">';
            $html .= '<input type="text" class="form-control form-control-modern" name="search" placeholder="Search..." value="' . htmlspecialchars($this->searchTerm) . '">';
            $html .= '<button class="btn btn-primary-enhanced" type="submit">';
            $html .= '<i class="fas fa-search"></i>';
            $html .= '</button>';
            $html .= '</div>';
            $html .= '</div>';
        }
        
        // Filter dropdowns
        if (!empty($filterFields)) {
            foreach ($filterFields as $field => $options) {
                $html .= '<div class="col-md-3 mb-3">';
                $html .= '<select class="form-control form-control-modern" name="filters[' . $field . ']">';
                $html .= '<option value="">All ' . ucfirst($field) . '</option>';
                
                foreach ($options as $value => $label) {
                    $selected = isset($this->filters[$field]) && $this->filters[$field] == $value ? 'selected' : '';
                    $html .= '<option value="' . htmlspecialchars($value) . '" ' . $selected . '>' . htmlspecialchars($label) . '</option>';
                }
                
                $html .= '</select>';
                $html .= '</div>';
            }
        }
        
        // Sort dropdown
        $html .= '<div class="col-md-3 mb-3">';
        $html .= '<select class="form-control form-control-modern" name="sort">';
        $html .= '<option value="">Default Sort</option>';
        
        $sortOptions = [
            'nama_lokasi' => 'Nama Lokasi',
            'tanggal' => 'Tanggal',
            'jam_mulai' => 'Jam Mulai',
            'harga' => 'Harga'
        ];
        
        foreach ($sortOptions as $value => $label) {
            $selected = $this->sortField == $value ? 'selected' : '';
            $html .= '<option value="' . $value . '" ' . $selected . '>' . $label . '</option>';
        }
        
        $html .= '</select>';
        $html .= '</div>';
        
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Get current URL with parameters
     */
    public function getCurrentUrl($excludeParams = []) {
        $params = $_GET;
        
        foreach ($excludeParams as $param) {
            unset($params[$param]);
        }
        
        $queryString = http_build_query($params);
        return $queryString ? '?' . $queryString : '';
    }
    
    /**
     * Clear search and filters
     */
    public function clearUrl() {
        $params = $_GET;
        unset($params['search'], $params['filters'], $params['sort'], $params['order'], $params['page']);
        
        $queryString = http_build_query($params);
        return $queryString ? '?' . $queryString : '';
    }
}
?>
