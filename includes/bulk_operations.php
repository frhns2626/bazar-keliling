<?php
/**
 * Bulk Operations System
 * Untuk operasi multiple items (select all, bulk delete, bulk edit)
 */

class BulkOperations {
    private static $operations = [];
    
    /**
     * Register bulk operation
     */
    public static function register($operation, $callback) {
        self::$operations[$operation] = $callback;
    }
    
    /**
     * Execute bulk operation
     */
    public static function execute($operation, $ids, $data = []) {
        if (!isset(self::$operations[$operation])) {
            throw new Exception("Operation '$operation' not registered");
        }
        
        return call_user_func(self::$operations[$operation], $ids, $data);
    }
    
    /**
     * Render bulk operations UI
     */
    public static function render($tableId, $operations = []) {
        $html = '
        <div class="bulk-operations-container" id="bulk-operations-' . $tableId . '" style="display: none;">
            <div class="bulk-operations-bar">
                <div class="bulk-operations-info">
                    <span class="selected-count">0</span> item dipilih
                </div>
                <div class="bulk-operations-actions">
                    <button class="btn btn-sm btn-outline-secondary" onclick="bulkSelectAll(\'' . $tableId . '\')">
                        <i class="fas fa-check-square"></i> Pilih Semua
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="bulkSelectNone(\'' . $tableId . '\')">
                        <i class="fas fa-square"></i> Batal Pilih
                    </button>';
        
        foreach ($operations as $operation) {
            $html .= '<button class="btn btn-sm btn-' . $operation['class'] . '" onclick="bulkOperation(\'' . $tableId . '\', \'' . $operation['action'] . '\')">
                        <i class="fas fa-' . $operation['icon'] . '"></i> ' . $operation['label'] . '
                      </button>';
        }
        
        $html .= '
                </div>
            </div>
        </div>';
        
        return $html;
    }
    
    /**
     * Render JavaScript untuk bulk operations
     */
    public static function renderJS() {
        return '
        <script>
        function bulkSelectAll(tableId) {
            const checkboxes = document.querySelectorAll(`#${tableId} tbody input[type="checkbox"]`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
            updateBulkOperations(tableId);
        }
        
        function bulkSelectNone(tableId) {
            const checkboxes = document.querySelectorAll(`#${tableId} tbody input[type="checkbox"]`);
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            updateBulkOperations(tableId);
        }
        
        function updateBulkOperations(tableId) {
            const checkboxes = document.querySelectorAll(`#${tableId} tbody input[type="checkbox"]`);
            const checkedBoxes = document.querySelectorAll(`#${tableId} tbody input[type="checkbox"]:checked`);
            const bulkContainer = document.getElementById(`bulk-operations-${tableId}`);
            const selectedCount = bulkContainer.querySelector(".selected-count");
            
            if (checkedBoxes.length > 0) {
                bulkContainer.style.display = "block";
                selectedCount.textContent = checkedBoxes.length;
            } else {
                bulkContainer.style.display = "none";
            }
        }
        
        function bulkOperation(tableId, action) {
            const checkedBoxes = document.querySelectorAll(`#${tableId} tbody input[type="checkbox"]:checked`);
            const ids = Array.from(checkedBoxes).map(cb => cb.value);
            
            if (ids.length === 0) {
                showNotification({
                    type: "warning",
                    title: "Peringatan",
                    message: "Pilih minimal satu item untuk operasi ini",
                    icon: "fas fa-exclamation-triangle",
                    duration: 3000
                });
                return;
            }
            
            switch(action) {
                case "delete":
                    bulkDelete(tableId, ids);
                    break;
                case "edit":
                    bulkEdit(tableId, ids);
                    break;
                default:
                    console.log("Bulk operation:", action, ids);
            }
        }
        
        function bulkDelete(tableId, ids) {
            const count = ids.length;
            const message = `Yakin ingin menghapus ${count} item?\\n\\nTindakan ini tidak dapat dibatalkan.`;
            
            if (confirm(message)) {
                // Show loading
                const bulkContainer = document.getElementById(`bulk-operations-${tableId}`);
                bulkContainer.classList.add("loading");
                
                // Simulate API call
                fetch("bulk_delete.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        table: tableId,
                        ids: ids,
                        action: "delete"
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification({
                            type: "success",
                            title: "Berhasil",
                            message: `${count} item berhasil dihapus`,
                            icon: "fas fa-check-circle",
                            duration: 5000
                        });
                        
                        // Reload page or remove rows
                        location.reload();
                    } else {
                        showNotification({
                            type: "error",
                            title: "Error",
                            message: data.message || "Gagal menghapus item",
                            icon: "fas fa-exclamation-circle",
                            duration: 5000
                        });
                    }
                })
                .catch(error => {
                    showNotification({
                        type: "error",
                        title: "Error",
                        message: "Terjadi kesalahan saat menghapus",
                        icon: "fas fa-exclamation-circle",
                        duration: 5000
                    });
                })
                .finally(() => {
                    bulkContainer.classList.remove("loading");
                });
            }
        }
        
        function bulkEdit(tableId, ids) {
            const count = ids.length;
            const message = `Edit ${count} item sekaligus?`;
            
            if (confirm(message)) {
                // Open bulk edit modal or redirect
                window.open(`bulk_edit.php?table=${tableId}&ids=${ids.join(",")}`, "_blank");
            }
        }
        
        // Initialize bulk operations
        document.addEventListener("DOMContentLoaded", function() {
            const tables = document.querySelectorAll("table[id]");
            tables.forEach(table => {
                const tableId = table.id;
                const checkboxes = table.querySelectorAll("tbody input[type=\"checkbox\"]");
                
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener("change", () => {
                        updateBulkOperations(tableId);
                    });
                });
            });
        });
        </script>';
    }
}
?>
