/**
 * Quick Check-in JavaScript
 * نظام تسجيل الحضور السريع
 */

// الانتظار حتى يتم تحميل Livewire
document.addEventListener("DOMContentLoaded", function () {
    console.log("✅ Quick Check-in System Loaded");

    // إذا كان Livewire موجود بالفعل
    if (typeof Livewire !== "undefined") {
        initializeQuickCheckin();
    }
});

// للتوافق مع Livewire 2.x و 3.x
if (typeof Livewire !== "undefined") {
    document.addEventListener("livewire:load", function () {
        initializeQuickCheckin();
    });
}

function initializeQuickCheckin() {
    const input = document.getElementById("member_code_input");

    if (!input) {
        console.warn("Input field not found");
        return;
    }

    console.log("🔧 Initializing Quick Check-in features...");

    // 1. Auto-focus على الـ input
    input.focus();

    // إعادة التركيز كل ثانيتين
    setInterval(() => {
        // لا تركز إذا كان هناك toast ظاهر أو modal مفتوح
        const hasToast = document.querySelector(".toast");
        const hasModal = document.querySelector(".modal.show");

        if (!hasToast && !hasModal && document.activeElement !== input) {
            input.focus();
        }
    }, 2000);

    // 2. اختصارات لوحة المفاتيح
    document.addEventListener("keydown", function (e) {
        // ESC: مسح الإدخال
        if (e.key === "Escape") {
            e.preventDefault();
            input.value = "";
            if (typeof Livewire !== "undefined" && window.Livewire) {
                window.Livewire.emit("clearMember");
            }
            console.log("🧹 Input cleared");
        }

        // F1: التركيز على الإدخال
        if (e.key === "F1") {
            e.preventDefault();
            input.focus();
            input.select();
            console.log("🎯 Input focused");
        }
    });

    console.log("✅ Quick Check-in initialized successfully");
    console.log("⌨️ Keyboard Shortcuts:");
    console.log("   ESC - Clear input");
    console.log("   F1 - Focus input");
}

/**
 * عرض Toast Notification
 */
window.addEventListener("show-toast", function (event) {
    const { message, type } = event.detail;

    console.log(`📢 Toast: ${type} - ${message}`);

    showToast(message, type);
    playSound(type);
});

/**
 * إنشاء وعرض Toast
 */
function showToast(message, type) {
    let container = document.getElementById("toast-container");

    // إنشاء الـ container إذا لم يكن موجود
    if (!container) {
        container = document.createElement("div");
        container.id = "toast-container";
        container.style.cssText = `
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 400px;
        `;
        document.body.appendChild(container);
    }

    const toast = document.createElement("div");

    // الأيقونات حسب النوع
    const icons = {
        success: "ri-checkbox-circle-line",
        error: "ri-error-warning-line",
        warning: "ri-alert-line",
        info: "ri-information-line",
    };

    // الألوان حسب النوع
    const colors = {
        success: "#10b981",
        error: "#ef4444",
        warning: "#f59e0b",
        info: "#06b6d4",
    };

    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        padding: 16px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        background: ${colors[type]};
        color: white;
        animation: slideIn 0.3s ease;
    `;

    toast.innerHTML = `
        <i class="${icons[type]}" style="font-size: 24px;"></i>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    // إزالة بعد 3 ثواني
    setTimeout(() => {
        toast.style.animation = "slideOut 0.3s ease";
        setTimeout(() => {
            toast.remove();

            // إزالة الـ container إذا كان فارغ
            if (container.children.length === 0) {
                container.remove();
            }
        }, 300);
    }, 3000);
}

/**
 * تشغيل الصوت
 */
function playSound(type) {
    try {
        // التحقق من دعم المتصفح
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!AudioContext) {
            console.log("🔇 Audio not supported");
            return;
        }

        const audioContext = new AudioContext();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        if (type === "success") {
            // صوت النجاح: نغمات صاعدة
            oscillator.type = "sine";
            oscillator.frequency.setValueAtTime(
                523.25,
                audioContext.currentTime
            ); // C5
            oscillator.frequency.setValueAtTime(
                659.25,
                audioContext.currentTime + 0.1
            ); // E5
            oscillator.frequency.setValueAtTime(
                783.99,
                audioContext.currentTime + 0.2
            ); // G5

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(
                0.01,
                audioContext.currentTime + 0.3
            );

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.3);
        } else if (type === "error" || type === "warning") {
            // صوت الخطأ: نغمات هابطة
            oscillator.type = "square";
            oscillator.frequency.setValueAtTime(300, audioContext.currentTime);
            oscillator.frequency.setValueAtTime(
                200,
                audioContext.currentTime + 0.1
            );

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(
                0.01,
                audioContext.currentTime + 0.2
            );

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.2);
        } else if (type === "info") {
            // صوت المعلومات: نغمة واحدة
            oscillator.type = "sine";
            oscillator.frequency.setValueAtTime(440, audioContext.currentTime); // A4

            gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(
                0.01,
                audioContext.currentTime + 0.15
            );

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.15);
        }

        console.log(`🔊 Sound played: ${type}`);
    } catch (error) {
        console.log("🔇 Sound error:", error.message);
    }
}

// إضافة الـ CSS للـ Animations
const style = document.createElement("style");
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(-100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// الاستماع لحدث تسجيل الحضور
if (typeof Livewire !== "undefined") {
    document.addEventListener("livewire:load", function () {
        Livewire.on("attendanceRecorded", function () {
            console.log("✅ Attendance recorded - Event received");
        });
    });
}
