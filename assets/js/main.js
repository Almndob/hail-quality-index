/**
 * ملف السكربتات الرئيسية
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

// ============ تهيئة عند تحميل الصفحة ============
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة tooltips
    initTooltips();

    // تهيئة التحقق من النماذج
    initFormValidation();

    // تهيئة الفلاتر
    initFilters();

    // تهيئة الجداول القابلة للفرز
    initSortableTables();
});

// ============ Tooltips ============
function initTooltips() {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
}

// ============ التحقق من النماذج ============
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

// ============ الفلاتر ============
function initFilters() {
    const filterInputs = document.querySelectorAll('.filter-input');

    filterInputs.forEach(input => {
        input.addEventListener('change', applyFilters);
        input.addEventListener('keyup', debounce(applyFilters, 300));
    });
}

function applyFilters() {
    const activeFilters = {};

    document.querySelectorAll('.filter-input').forEach(input => {
        if (input.value) {
            activeFilters[input.name] = input.value;
        }
    });

    // تطبيق الفلاتر على الجداول
    const rows = document.querySelectorAll('.filterable-row');
    rows.forEach(row => {
        let show = true;

        Object.keys(activeFilters).forEach(key => {
            const cellValue = row.dataset[key] || '';
            if (cellValue !== activeFilters[key]) {
                show = false;
            }
        });

        row.style.display = show ? '' : 'none';
    });
}

// ============ الجداول القابلة للفرز ============
function initSortableTables() {
    const headers = document.querySelectorAll('.sortable-header');

    headers.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', () => {
            const table = header.closest('table');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            const columnIndex = Array.from(header.parentNode.children).indexOf(header);
            const sortDirection = header.classList.contains('asc') ? 'desc' : 'asc';

            // إزالة الكلاسات من جميع الأعمدة
            headers.forEach(h => {
                h.classList.remove('asc', 'desc');
            });

            // إضافة الكلاس للعمود الحالي
            header.classList.add(sortDirection);

            // فرز الصفوف
            rows.sort((a, b) => {
                const aValue = a.children[columnIndex].textContent.trim();
                const bValue = b.children[columnIndex].textContent.trim();

                const aNum = parseFloat(aValue);
                const bNum = parseFloat(bValue);

                if (!isNaN(aNum) && !isNaN(bNum)) {
                    return sortDirection === 'asc' ? aNum - bNum : bNum - aNum;
                }

                return sortDirection === 'asc'
                    ? aValue.localeCompare(bValue, 'ar')
                    : bValue.localeCompare(aValue, 'ar');
            });

            // إعادة ترتيب الصفوف
            rows.forEach(row => tbody.appendChild(row));
        });
    });
}

// ============ دوال مساعدة ============
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function formatNumber(num) {
    return new Intl.NumberFormat('ar-SA').format(num);
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('ar-SA', options);
}

// ============ نسخ إلى الحافظة ============
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('تم النسخ إلى الحافظة');
    }).catch(() => {
        showToast('فشل نسخ النص', 'error');
    });
}

// ============ عرض الإشعارات ============
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
    `;

    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add('show'), 10);

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ============ تصدير البيانات ============
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const rows = [];
    const headers = [];

    // الحصول على العناوين
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });

    rows.push(headers.join(','));

    // الحصول على البيانات
    table.querySelectorAll('tbody tr').forEach(tr => {
        const cells = [];
        tr.querySelectorAll('td').forEach(td => {
            let text = td.textContent.trim();
            text = text.replace(/"/g, '""');
            cells.push(`"${text}"`);
        });
        rows.push(cells.join(','));
    });

    // إنشاء الملف
    const csvContent = rows.join('\n');
    const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `${filename}.csv`;
    link.click();
}

// ============ تأكيد الحذف ============
function confirmDelete(message = 'هل أنت متأكد من حذف هذا العنصر؟') {
    return confirm(message);
}

// ============ تحميل البيانات ============
async function fetchData(url) {
    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return await response.json();
    } catch (error) {
        console.error('Fetch error:', error);
        showToast('حدث خطأ في تحميل البيانات', 'error');
        throw error;
    }
}

// ============ إرسال البيانات ============
async function postData(url, data) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data),
        });
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return await response.json();
    } catch (error) {
        console.error('Post error:', error);
        showToast('حدث خطأ في إرسال البيانات', 'error');
        throw error;
    }
}

// ============ تهيئة الخريطة ============
function initMap(elementId, center, zoom) {
    const map = L.map(elementId).setView(center, zoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    return map;
}

// ============ إضافة علامة على الخريطة ============
function addMarker(map, lat, lng, options = {}) {
    const defaultOptions = {
        draggable: false,
        title: '',
    };

    const markerOptions = { ...defaultOptions, ...options };

    const marker = L.marker([lat, lng], markerOptions);

    if (options.popup) {
        marker.bindPopup(options.popup);
    }

    marker.addTo(map);

    return marker;
}

// ============ تلوين الدائرة على الخريطة ============
function addColoredCircle(map, lat, lng, radius, color, options = {}) {
    const circle = L.circle([lat, lng], {
        color: color,
        fillColor: color,
        fillOpacity: 0.4,
        radius: radius,
        ...options
    });

    circle.addTo(map);

    return circle;
}

// ============ الحصول على لون المؤشر ============
function getIndicatorColor(score) {
    if (score >= 80) return '#22c55e';
    if (score >= 60) return '#eab308';
    if (score >= 40) return '#f97316';
    return '#ef4444';
}

// ============ الحصول على فئة المؤشر ============
function getIndicatorClass(score) {
    if (score >= 80) return 'excellent';
    if (score >= 60) return 'good';
    if (score >= 40) return 'medium';
    return 'needs-improvement';
}

// ============ الحصول على نص فئة المؤشر ============
function getIndicatorLabel(score) {
    if (score >= 80) return 'ممتاز';
    if (score >= 60) return 'جيد';
    if (score >= 40) return 'متوسط';
    return 'يحتاج تحسين';
}

// ============ إظهار/إخفاء العناصر ============
function toggleVisibility(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.style.display = element.style.display === 'none' ? '' : 'none';
    }
}

// ============ التبديل بين العلامات ============
function toggleClass(elementId, className) {
    const element = document.getElementById(elementId);
    if (element) {
        element.classList.toggle(className);
    }
}

// ============ تنسيق التاريخ ============
function formatDateArabic(date) {
    const months = [
        'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
        'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
    ];

    const d = new Date(date);
    const day = d.getDate();
    const month = months[d.getMonth()];
    const year = d.getFullYear();

    return `${day} ${month} ${year}`;
}

// ============ تنسيق التاريخ والوقت ============
function formatDateTimeArabic(date) {
    return formatDateArabic(date) + ' الساعة ' +
           new Date(date).toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' });
}

// ============ تصحيح اتجاه الصفحة ============
if (document.documentElement.dir !== 'rtl') {
    document.documentElement.dir = 'rtl';
}
