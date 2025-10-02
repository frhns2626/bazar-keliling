<?php
/**
 * Advanced Form Validation System
 * Validasi form dengan feedback yang lebih baik
 */

class FormValidator {
    private $rules = [];
    private $errors = [];
    private $data = [];
    
    /**
     * Set validation rules
     */
    public function setRules($field, $rules) {
        $this->rules[$field] = $rules;
        return $this;
    }
    
    /**
     * Set data to validate
     */
    public function setData($data) {
        $this->data = $data;
        return $this;
    }
    
    /**
     * Validate all fields
     */
    public function validate() {
        $this->errors = [];
        
        foreach ($this->rules as $field => $rules) {
            $value = $this->data[$field] ?? '';
            
            foreach ($rules as $rule) {
                $this->validateField($field, $value, $rule);
            }
        }
        
        return empty($this->errors);
    }
    
    /**
     * Validate single field
     */
    private function validateField($field, $value, $rule) {
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleValue = $ruleParts[1] ?? null;
        
        switch ($ruleName) {
            case 'required':
                if (empty(trim($value))) {
                    $this->errors[$field][] = $this->getFieldLabel($field) . ' harus diisi';
                }
                break;
                
            case 'min_length':
                if (strlen($value) < $ruleValue) {
                    $this->errors[$field][] = $this->getFieldLabel($field) . ' minimal ' . $ruleValue . ' karakter';
                }
                break;
                
            case 'max_length':
                if (strlen($value) > $ruleValue) {
                    $this->errors[$field][] = $this->getFieldLabel($field) . ' maksimal ' . $ruleValue . ' karakter';
                }
                break;
                
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = 'Format email tidak valid';
                }
                break;
                
            case 'numeric':
                if (!is_numeric($value)) {
                    $this->errors[$field][] = $this->getFieldLabel($field) . ' harus berupa angka';
                }
                break;
                
            case 'min_value':
                if (is_numeric($value) && $value < $ruleValue) {
                    $this->errors[$field][] = $this->getFieldLabel($field) . ' minimal ' . $ruleValue;
                }
                break;
                
            case 'max_value':
                if (is_numeric($value) && $value > $ruleValue) {
                    $this->errors[$field][] = $this->getFieldLabel($field) . ' maksimal ' . $ruleValue;
                }
                break;
                
            case 'date':
                if (!strtotime($value)) {
                    $this->errors[$field][] = 'Format tanggal tidak valid';
                }
                break;
                
            case 'time':
                if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $value)) {
                    $this->errors[$field][] = 'Format waktu tidak valid (HH:MM)';
                }
                break;
                
            case 'unique':
                $this->validateUnique($field, $value, $ruleValue);
                break;
        }
    }
    
    /**
     * Validate unique field
     */
    private function validateUnique($field, $value, $table) {
        global $koneksi;
        
        $query = "SELECT COUNT(*) as count FROM $table WHERE $field = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("s", $value);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            $this->errors[$field][] = $this->getFieldLabel($field) . ' sudah digunakan';
        }
    }
    
    /**
     * Get field label
     */
    private function getFieldLabel($field) {
        $labels = [
            'nama_lokasi' => 'Nama Lokasi',
            'alamat' => 'Alamat',
            'nama_komoditas' => 'Nama Komoditas',
            'harga' => 'Harga',
            'tanggal' => 'Tanggal',
            'jam_mulai' => 'Jam Mulai',
            'jam_selesai' => 'Jam Selesai',
            'lokasi_id' => 'Lokasi',
            'username' => 'Username',
            'password' => 'Password',
            'email' => 'Email'
        ];
        
        return $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }
    
    /**
     * Get errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get first error for field
     */
    public function getFirstError($field) {
        return $this->errors[$field][0] ?? null;
    }
    
    /**
     * Check if field has error
     */
    public function hasError($field) {
        return isset($this->errors[$field]);
    }
    
    /**
     * Render error for field
     */
    public function renderError($field) {
        if ($this->hasError($field)) {
            $error = $this->getFirstError($field);
            return '<div class="form-error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        ' . htmlspecialchars($error) . '
                    </div>';
        }
        return '';
    }
    
    /**
     * Render success for field
     */
    public function renderSuccess($field) {
        if (!$this->hasError($field) && !empty($this->data[$field])) {
            return '<div class="form-success-message">
                        <i class="fas fa-check-circle"></i>
                        Valid
                    </div>';
        }
        return '';
    }
    
    /**
     * Get field CSS class
     */
    public function getFieldClass($field) {
        $class = 'form-control-modern';
        
        if ($this->hasError($field)) {
            $class .= ' form-control-error';
        } elseif (!empty($this->data[$field])) {
            $class .= ' form-control-success';
        }
        
        return $class;
    }
}

/**
 * Helper functions
 */
function validateForm($data, $rules) {
    $validator = new FormValidator();
    $validator->setData($data);
    
    foreach ($rules as $field => $fieldRules) {
        $validator->setRules($field, $fieldRules);
    }
    
    return $validator;
}

function renderFormField($name, $type = 'text', $value = '', $placeholder = '', $rules = [], $options = []) {
    $validator = new FormValidator();
    $validator->setData([$name => $value]);
    $validator->setRules($name, $rules);
    $validator->validate();
    
    $class = $validator->getFieldClass($name);
    $error = $validator->renderError($name);
    $success = $validator->renderSuccess($name);
    
    $html = '<div class="form-group-modern">';
    
    // Label
    $label = $options['label'] ?? ucfirst(str_replace('_', ' ', $name));
    $html .= '<label class="form-label-modern">
                <i class="fas fa-' . ($options['icon'] ?? 'edit') . '"></i>
                ' . htmlspecialchars($label) . '
                ' . ($rules && in_array('required', $rules) ? '<span class="required">*</span>' : '') . '
              </label>';
    
    // Input field
    switch ($type) {
        case 'textarea':
            $html .= '<textarea class="' . $class . '" name="' . $name . '" placeholder="' . htmlspecialchars($placeholder) . '" ' . ($options['required'] ? 'required' : '') . '>' . htmlspecialchars($value) . '</textarea>';
            break;
            
        case 'select':
            $html .= '<select class="' . $class . '" name="' . $name . '" ' . ($options['required'] ? 'required' : '') . '>';
            $html .= '<option value="">' . htmlspecialchars($placeholder) . '</option>';
            foreach ($options['options'] as $optionValue => $optionLabel) {
                $selected = ($value == $optionValue) ? 'selected' : '';
                $html .= '<option value="' . htmlspecialchars($optionValue) . '" ' . $selected . '>' . htmlspecialchars($optionLabel) . '</option>';
            }
            $html .= '</select>';
            break;
            
        default:
            $html .= '<input type="' . $type . '" class="' . $class . '" name="' . $name . '" value="' . htmlspecialchars($value) . '" placeholder="' . htmlspecialchars($placeholder) . '" ' . ($options['required'] ? 'required' : '') . '>';
    }
    
    // Error/Success messages
    $html .= $error . $success;
    
    $html .= '</div>';
    
    return $html;
}
?>
