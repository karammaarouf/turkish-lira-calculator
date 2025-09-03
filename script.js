function updateSliderValue(value) {
    document.getElementById('sliderValue').innerText = value + "%";
}

// دالة لإخفاء الإشعار بعد فترة زمنية
function hideNotification() {
    const notification = document.getElementById('notification');
    if (notification) {
        setTimeout(function() {
            notification.classList.add('hide');
            setTimeout(function() {
                notification.style.display = 'none';
            }, 500);
        }, 3000);
    }
}

// تشغيل الدالة عند تحميل الصفحة
window.onload = function() {
    hideNotification();
};