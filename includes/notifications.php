<?php
/**
 * Notification System untuk UX yang lebih baik
 * Menyediakan toast notifications, alerts, dan feedback
 */

class NotificationSystem {
    private static $notifications = [];
    
    /**
     * Tambahkan notifikasi success
     */
    public static function success($message, $title = 'Berhasil!', $duration = 5000) {
        self::$notifications[] = [
            'type' => 'success',
            'title' => $title,
            'message' => $message,
            'duration' => $duration,
            'icon' => 'fas fa-check-circle'
        ];
    }
    
    /**
     * Tambahkan notifikasi error
     */
    public static function error($message, $title = 'Error!', $duration = 7000) {
        self::$notifications[] = [
            'type' => 'error',
            'title' => $title,
            'message' => $message,
            'duration' => $duration,
            'icon' => 'fas fa-exclamation-circle'
        ];
    }
    
    /**
     * Tambahkan notifikasi warning
     */
    public static function warning($message, $title = 'Peringatan!', $duration = 6000) {
        self::$notifications[] = [
            'type' => 'warning',
            'title' => $title,
            'message' => $message,
            'duration' => $duration,
            'icon' => 'fas fa-exclamation-triangle'
        ];
    }
    
    /**
     * Tambahkan notifikasi info
     */
    public static function info($message, $title = 'Informasi', $duration = 5000) {
        self::$notifications[] = [
            'type' => 'info',
            'title' => $title,
            'message' => $message,
            'duration' => $duration,
            'icon' => 'fas fa-info-circle'
        ];
    }
    
    /**
     * Render semua notifikasi
     */
    public static function render() {
        if (empty(self::$notifications)) return '';
        
        $html = '<div id="notification-container" class="notification-container"></div>';
        $html .= '<script>document.addEventListener("DOMContentLoaded", function() {';
        
        foreach (self::$notifications as $notification) {
            $html .= 'showNotification(' . json_encode($notification) . ');';
        }
        
        $html .= '});</script>';
        
        // Clear notifications setelah render
        self::$notifications = [];
        
        return $html;
    }
    
    /**
     * Render JavaScript untuk notifikasi
     */
    public static function renderJS() {
        return '
        <script>
        function showNotification(notification) {
            const container = document.getElementById("notification-container");
            if (!container) return;
            
            const notificationEl = document.createElement("div");
            notificationEl.className = `notification notification-${notification.type} notification-slide-in`;
            notificationEl.innerHTML = `
                <div class="notification-content">
                    <div class="notification-icon">
                        <i class="${notification.icon}"></i>
                    </div>
                    <div class="notification-body">
                        <div class="notification-title">${notification.title}</div>
                        <div class="notification-message">${notification.message}</div>
                    </div>
                    <button class="notification-close" onclick="closeNotification(this)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="notification-progress"></div>
            `;
            
            container.appendChild(notificationEl);
            
            // Auto remove setelah duration
            setTimeout(() => {
                if (notificationEl.parentNode) {
                    notificationEl.classList.add("notification-slide-out");
                    setTimeout(() => {
                        if (notificationEl.parentNode) {
                            notificationEl.remove();
                        }
                    }, 300);
                }
            }, notification.duration);
            
            // Progress bar animation
            const progressBar = notificationEl.querySelector(".notification-progress");
            if (progressBar) {
                progressBar.style.animationDuration = notification.duration + "ms";
            }
        }
        
        function closeNotification(button) {
            const notification = button.closest(".notification");
            notification.classList.add("notification-slide-out");
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }
        </script>';
    }
}

/**
 * Helper functions untuk notifikasi
 */
function showSuccess($message, $title = 'Berhasil!') {
    NotificationSystem::success($message, $title);
}

function showError($message, $title = 'Error!') {
    NotificationSystem::error($message, $title);
}

function showWarning($message, $title = 'Peringatan!') {
    NotificationSystem::warning($message, $title);
}

function showInfo($message, $title = 'Informasi') {
    NotificationSystem::info($message, $title);
}
?>
