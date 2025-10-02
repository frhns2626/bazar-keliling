<?php
/**
 * Keyboard Shortcuts System
 * Shortcut keyboard untuk power users
 */

class KeyboardShortcuts {
    private static $shortcuts = [];
    private static $enabled = true;
    
    /**
     * Register keyboard shortcut
     */
    public static function register($key, $callback, $description = '') {
        self::$shortcuts[$key] = [
            'callback' => $callback,
            'description' => $description
        ];
    }
    
    /**
     * Enable/disable shortcuts
     */
    public static function setEnabled($enabled) {
        self::$enabled = $enabled;
    }
    
    /**
     * Render JavaScript untuk keyboard shortcuts
     */
    public static function renderJS() {
        $shortcuts = json_encode(self::$shortcuts);
        
        return '
        <script>
        class KeyboardShortcuts {
            constructor() {
                this.shortcuts = ' . $shortcuts . ';
                this.enabled = true;
                this.helpVisible = false;
                this.setupEventListeners();
                this.registerDefaultShortcuts();
            }
            
            setupEventListeners() {
                document.addEventListener("keydown", (e) => {
                    if (!this.enabled) return;
                    
                    // Ignore shortcuts when typing in inputs
                    if (this.isTypingInInput(e.target)) return;
                    
                    const key = this.getKeyString(e);
                    const shortcut = this.shortcuts[key];
                    
                    if (shortcut) {
                        e.preventDefault();
                        shortcut.callback(e);
                        this.showShortcutFeedback(key, shortcut.description);
                    }
                    
                    // Help shortcut (Ctrl+?)
                    if (e.ctrlKey && e.key === "?") {
                        e.preventDefault();
                        this.toggleHelp();
                    }
                });
            }
            
            registerDefaultShortcuts() {
                // Navigation shortcuts
                this.register("ctrl+1", () => {
                    window.location.href = this.getBaseUrl() + "dashboard.php";
                }, "Dashboard");
                
                this.register("ctrl+2", () => {
                    window.location.href = this.getBaseUrl() + "lokasi/lokasi.php";
                }, "Lokasi");
                
                this.register("ctrl+3", () => {
                    window.location.href = this.getBaseUrl() + "komoditas/komoditas.php";
                }, "Komoditas");
                
                this.register("ctrl+4", () => {
                    window.location.href = this.getBaseUrl() + "jadwal/jadwal.php";
                }, "Jadwal");
                
                this.register("ctrl+5", () => {
                    window.location.href = this.getBaseUrl() + "laporan/laporan.php";
                }, "Laporan");
                
                // Action shortcuts
                this.register("ctrl+n", () => {
                    const addButton = document.querySelector("a[href*=\"tambah\"], a[href*=\"add\"]");
                    if (addButton) {
                        addButton.click();
                    }
                }, "Tambah Item Baru");
                
                this.register("ctrl+s", () => {
                    const saveButton = document.querySelector("button[name=\"simpan\"], button[type=\"submit\"]");
                    if (saveButton) {
                        saveButton.click();
                    }
                }, "Simpan");
                
                this.register("ctrl+f", () => {
                    const searchInput = document.querySelector("input[name=\"search\"]");
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }, "Focus Search");
                
                this.register("ctrl+a", () => {
                    const checkboxes = document.querySelectorAll("tbody input[type=\"checkbox\"]");
                    if (checkboxes.length > 0) {
                        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                        checkboxes.forEach(cb => cb.checked = !allChecked);
                        this.updateBulkOperations();
                    }
                }, "Select All/None");
                
                this.register("ctrl+d", () => {
                    const checkedBoxes = document.querySelectorAll("tbody input[type=\"checkbox\"]:checked");
                    if (checkedBoxes.length > 0) {
                        this.bulkDelete();
                    }
                }, "Bulk Delete");
                
                this.register("escape", () => {
                    // Close modals, clear search, etc.
                    const modal = document.querySelector(".confirmation-modal[style*=\"flex\"]");
                    if (modal) {
                        modal.style.display = "none";
                        return;
                    }
                    
                    const searchInput = document.querySelector("input[name=\"search\"]");
                    if (searchInput && searchInput.value) {
                        searchInput.value = "";
                        searchInput.form.submit();
                    }
                }, "Close/Clear");
                
                this.register("ctrl+h", () => {
                    this.toggleHelp();
                }, "Show Help");
            }
            
            register(key, callback, description) {
                this.shortcuts[key] = { callback, description };
            }
            
            getKeyString(e) {
                const parts = [];
                if (e.ctrlKey) parts.push("ctrl");
                if (e.altKey) parts.push("alt");
                if (e.shiftKey) parts.push("shift");
                if (e.metaKey) parts.push("meta");
                
                // Handle special keys
                const specialKeys = {
                    " ": "space",
                    "ArrowUp": "up",
                    "ArrowDown": "down",
                    "ArrowLeft": "left",
                    "ArrowRight": "right",
                    "Enter": "enter",
                    "Escape": "escape",
                    "Tab": "tab",
                    "Backspace": "backspace",
                    "Delete": "delete"
                };
                
                const key = specialKeys[e.key] || e.key.toLowerCase();
                parts.push(key);
                
                return parts.join("+");
            }
            
            isTypingInInput(element) {
                const tagName = element.tagName.toLowerCase();
                const inputTypes = ["input", "textarea", "select"];
                return inputTypes.includes(tagName) || element.contentEditable === "true";
            }
            
            getBaseUrl() {
                const path = window.location.pathname;
                const segments = path.split("/");
                if (segments.length > 2) {
                    return "../";
                }
                return "";
            }
            
            showShortcutFeedback(key, description) {
                // Remove existing feedback
                const existing = document.querySelector(".shortcut-feedback");
                if (existing) {
                    existing.remove();
                }
                
                // Create feedback element
                const feedback = document.createElement("div");
                feedback.className = "shortcut-feedback";
                feedback.innerHTML = `
                    <div class="shortcut-feedback-content">
                        <div class="shortcut-key">${key}</div>
                        <div class="shortcut-description">${description}</div>
                    </div>
                `;
                
                document.body.appendChild(feedback);
                
                // Animate in
                setTimeout(() => {
                    feedback.classList.add("shortcut-feedback-show");
                }, 10);
                
                // Remove after delay
                setTimeout(() => {
                    feedback.classList.remove("shortcut-feedback-show");
                    setTimeout(() => {
                        if (feedback.parentNode) {
                            feedback.remove();
                        }
                    }, 300);
                }, 2000);
            }
            
            toggleHelp() {
                if (this.helpVisible) {
                    this.hideHelp();
                } else {
                    this.showHelp();
                }
            }
            
            showHelp() {
                const helpModal = document.createElement("div");
                helpModal.className = "shortcuts-help-modal";
                helpModal.innerHTML = `
                    <div class="shortcuts-help-overlay"></div>
                    <div class="shortcuts-help-dialog">
                        <div class="shortcuts-help-header">
                            <h3>Keyboard Shortcuts</h3>
                            <button class="shortcuts-help-close">&times;</button>
                        </div>
                        <div class="shortcuts-help-body">
                            ${this.renderShortcutsList()}
                        </div>
                    </div>
                `;
                
                document.body.appendChild(helpModal);
                this.helpVisible = true;
                
                // Close handlers
                helpModal.querySelector(".shortcuts-help-close").onclick = () => this.hideHelp();
                helpModal.querySelector(".shortcuts-help-overlay").onclick = () => this.hideHelp();
                
                // ESC to close
                const escHandler = (e) => {
                    if (e.key === "Escape") {
                        this.hideHelp();
                        document.removeEventListener("keydown", escHandler);
                    }
                };
                document.addEventListener("keydown", escHandler);
            }
            
            hideHelp() {
                const helpModal = document.querySelector(".shortcuts-help-modal");
                if (helpModal) {
                    helpModal.remove();
                }
                this.helpVisible = false;
            }
            
            renderShortcutsList() {
                const categories = {
                    "Navigation": [
                        { key: "Ctrl+1", desc: "Dashboard" },
                        { key: "Ctrl+2", desc: "Lokasi" },
                        { key: "Ctrl+3", desc: "Komoditas" },
                        { key: "Ctrl+4", desc: "Jadwal" },
                        { key: "Ctrl+5", desc: "Laporan" }
                    ],
                    "Actions": [
                        { key: "Ctrl+N", desc: "Tambah Item Baru" },
                        { key: "Ctrl+S", desc: "Simpan" },
                        { key: "Ctrl+F", desc: "Focus Search" },
                        { key: "Ctrl+A", desc: "Select All/None" },
                        { key: "Ctrl+D", desc: "Bulk Delete" },
                        { key: "Esc", desc: "Close/Clear" }
                    ],
                    "Help": [
                        { key: "Ctrl+H", desc: "Show Help" },
                        { key: "Ctrl+?", desc: "Show Help" }
                    ]
                };
                
                let html = "";
                for (const [category, shortcuts] of Object.entries(categories)) {
                    html += `
                        <div class="shortcuts-category">
                            <h4>${category}</h4>
                            <div class="shortcuts-list">
                                ${shortcuts.map(s => `
                                    <div class="shortcut-item">
                                        <kbd>${s.key}</kbd>
                                        <span>${s.desc}</span>
                                    </div>
                                `).join("")}
                            </div>
                        </div>
                    `;
                }
                
                return html;
            }
            
            updateBulkOperations() {
                const tables = document.querySelectorAll("table[id]");
                tables.forEach(table => {
                    const tableId = table.id;
                    const checkboxes = table.querySelectorAll("tbody input[type=\"checkbox\"]");
                    const checkedBoxes = table.querySelectorAll("tbody input[type=\"checkbox\"]:checked");
                    const bulkContainer = document.getElementById(`bulk-operations-${tableId}`);
                    
                    if (bulkContainer) {
                        const selectedCount = bulkContainer.querySelector(".selected-count");
                        if (checkedBoxes.length > 0) {
                            bulkContainer.style.display = "block";
                            selectedCount.textContent = checkedBoxes.length;
                        } else {
                            bulkContainer.style.display = "none";
                        }
                    }
                });
            }
            
            bulkDelete() {
                const checkedBoxes = document.querySelectorAll("tbody input[type=\"checkbox\"]:checked");
                if (checkedBoxes.length > 0) {
                    const ids = Array.from(checkedBoxes).map(cb => cb.value);
                    const count = ids.length;
                    
                    if (confirm(`Yakin ingin menghapus ${count} item?`)) {
                        // Trigger bulk delete
                        const bulkContainer = document.querySelector(".bulk-operations-container");
                        if (bulkContainer) {
                            const deleteBtn = bulkContainer.querySelector("button[onclick*=\"bulkOperation\"]");
                            if (deleteBtn) {
                                deleteBtn.click();
                            }
                        }
                    }
                }
            }
        }
        
        // Initialize keyboard shortcuts
        const keyboardShortcuts = new KeyboardShortcuts();
        </script>';
    }
}

/**
 * Helper functions
 */
function enableKeyboardShortcuts() {
    KeyboardShortcuts::setEnabled(true);
}

function disableKeyboardShortcuts() {
    KeyboardShortcuts::setEnabled(false);
}

function registerShortcut($key, $callback, $description = '') {
    KeyboardShortcuts::register($key, $callback, $description);
}
?>
