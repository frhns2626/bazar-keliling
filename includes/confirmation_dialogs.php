<?php
/**
 * Advanced Confirmation Dialog System
 * Dialog konfirmasi yang lebih interaktif dan informatif
 */

class ConfirmationDialog {
    private static $dialogs = [];
    
    /**
     * Register confirmation dialog
     */
    public static function register($id, $config) {
        self::$dialogs[$id] = $config;
    }
    
    /**
     * Render confirmation dialog HTML
     */
    public static function render() {
        $html = '<div id="confirmation-modal" class="confirmation-modal" style="display: none;">
                    <div class="confirmation-overlay"></div>
                    <div class="confirmation-dialog">
                        <div class="confirmation-header">
                            <div class="confirmation-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <h3 class="confirmation-title">Konfirmasi</h3>
                        </div>
                        <div class="confirmation-body">
                            <p class="confirmation-message">Apakah Anda yakin?</p>
                            <div class="confirmation-details" style="display: none;">
                                <div class="confirmation-item">
                                    <strong>Item:</strong> <span class="item-name"></span>
                                </div>
                                <div class="confirmation-item">
                                    <strong>Tindakan:</strong> <span class="action-name"></span>
                                </div>
                                <div class="confirmation-item">
                                    <strong>Dampak:</strong> <span class="impact-text"></span>
                                </div>
                            </div>
                        </div>
                        <div class="confirmation-footer">
                            <button class="btn btn-outline-secondary confirmation-cancel">
                                <i class="fas fa-times"></i> Batal
                            </button>
                            <button class="btn btn-danger confirmation-confirm">
                                <i class="fas fa-check"></i> Ya, Lanjutkan
                            </button>
                        </div>
                    </div>
                </div>';
        
        return $html;
    }
    
    /**
     * Render JavaScript untuk confirmation dialogs
     */
    public static function renderJS() {
        return '
        <script>
        class ConfirmationDialog {
            constructor() {
                this.modal = document.getElementById("confirmation-modal");
                this.overlay = this.modal.querySelector(".confirmation-overlay");
                this.dialog = this.modal.querySelector(".confirmation-dialog");
                this.title = this.modal.querySelector(".confirmation-title");
                this.message = this.modal.querySelector(".confirmation-message");
                this.details = this.modal.querySelector(".confirmation-details");
                this.itemName = this.modal.querySelector(".item-name");
                this.actionName = this.modal.querySelector(".action-name");
                this.impactText = this.modal.querySelector(".impact-text");
                this.icon = this.modal.querySelector(".confirmation-icon i");
                this.cancelBtn = this.modal.querySelector(".confirmation-cancel");
                this.confirmBtn = this.modal.querySelector(".confirmation-confirm");
                
                this.setupEventListeners();
            }
            
            setupEventListeners() {
                this.cancelBtn.addEventListener("click", () => this.hide());
                this.overlay.addEventListener("click", () => this.hide());
                
                // ESC key to close
                document.addEventListener("keydown", (e) => {
                    if (e.key === "Escape" && this.modal.style.display !== "none") {
                        this.hide();
                    }
                });
            }
            
            show(config) {
                this.title.textContent = config.title || "Konfirmasi";
                this.message.textContent = config.message || "Apakah Anda yakin?";
                
                // Set icon and color based on type
                this.setIcon(config.type || "warning");
                
                // Show details if provided
                if (config.details) {
                    this.details.style.display = "block";
                    this.itemName.textContent = config.details.item || "";
                    this.actionName.textContent = config.details.action || "";
                    this.impactText.textContent = config.details.impact || "";
                } else {
                    this.details.style.display = "none";
                }
                
                // Set button text and style
                this.confirmBtn.innerHTML = `<i class="fas fa-check"></i> ${config.confirmText || "Ya, Lanjutkan"}`;
                this.confirmBtn.className = `btn ${config.confirmClass || "btn-danger"} confirmation-confirm`;
                
                // Set confirm callback
                this.confirmBtn.onclick = () => {
                    if (config.onConfirm) {
                        config.onConfirm();
                    }
                    this.hide();
                };
                
                // Show modal
                this.modal.style.display = "flex";
                setTimeout(() => {
                    this.dialog.classList.add("confirmation-dialog-show");
                }, 10);
            }
            
            hide() {
                this.dialog.classList.remove("confirmation-dialog-show");
                setTimeout(() => {
                    this.modal.style.display = "none";
                }, 300);
            }
            
            setIcon(type) {
                const iconMap = {
                    warning: { icon: "fa-exclamation-triangle", color: "#f59e0b" },
                    danger: { icon: "fa-exclamation-circle", color: "#ef4444" },
                    info: { icon: "fa-info-circle", color: "#3b82f6" },
                    success: { icon: "fa-check-circle", color: "#10b981" },
                    question: { icon: "fa-question-circle", color: "#6b7280" }
                };
                
                const iconConfig = iconMap[type] || iconMap.question;
                this.icon.className = `fas ${iconConfig.icon}`;
                this.icon.style.color = iconConfig.color;
            }
        }
        
        // Global confirmation dialog instance
        const confirmationDialog = new ConfirmationDialog();
        
        // Helper functions
        function confirmDelete(itemName, onConfirm) {
            confirmationDialog.show({
                type: "danger",
                title: "Hapus Item",
                message: `Yakin ingin menghapus "${itemName}"?`,
                details: {
                    item: itemName,
                    action: "Hapus",
                    impact: "Item akan dihapus permanen dan tidak dapat dikembalikan"
                },
                confirmText: "Ya, Hapus",
                confirmClass: "btn-danger",
                onConfirm: onConfirm
            });
        }
        
        function confirmBulkDelete(count, onConfirm) {
            confirmationDialog.show({
                type: "danger",
                title: "Hapus Multiple Items",
                message: `Yakin ingin menghapus ${count} item sekaligus?`,
                details: {
                    item: `${count} item`,
                    action: "Hapus Bulk",
                    impact: "Semua item akan dihapus permanen dan tidak dapat dikembalikan"
                },
                confirmText: "Ya, Hapus Semua",
                confirmClass: "btn-danger",
                onConfirm: onConfirm
            });
        }
        
        function confirmEdit(itemName, onConfirm) {
            confirmationDialog.show({
                type: "info",
                title: "Edit Item",
                message: `Yakin ingin mengedit "${itemName}"?`,
                details: {
                    item: itemName,
                    action: "Edit",
                    impact: "Perubahan akan disimpan dan menggantikan data lama"
                },
                confirmText: "Ya, Edit",
                confirmClass: "btn-primary",
                onConfirm: onConfirm
            });
        }
        
        function confirmAction(title, message, onConfirm, type = "warning") {
            confirmationDialog.show({
                type: type,
                title: title,
                message: message,
                confirmText: "Ya, Lanjutkan",
                confirmClass: "btn-primary",
                onConfirm: onConfirm
            });
        }
        
        // Enhanced delete links
        function enhanceDeleteLinks() {
            const deleteLinks = document.querySelectorAll("a[href*=\"hapus\"], a[href*=\"delete\"]");
            deleteLinks.forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();
                    
                    const itemName = this.getAttribute("data-item-name") || 
                                   this.closest("tr").querySelector("td:nth-child(2)")?.textContent?.trim() || 
                                   "item ini";
                    
                    confirmDelete(itemName, () => {
                        window.location.href = this.href;
                    });
                });
            });
        }
        
        // Initialize on DOM ready
        document.addEventListener("DOMContentLoaded", function() {
            enhanceDeleteLinks();
        });
        </script>';
    }
}

/**
 * Helper functions
 */
function showDeleteConfirmation($itemName, $url) {
    echo '<script>
    confirmDelete("' . addslashes($itemName) . '", function() {
        window.location.href = "' . $url . '";
    });
    </script>';
}

function showBulkDeleteConfirmation($count, $callback) {
    echo '<script>
    confirmBulkDelete(' . $count . ', function() {
        ' . $callback . ';
    });
    </script>';
}
?>
