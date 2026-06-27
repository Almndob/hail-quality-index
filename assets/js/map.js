/**
 * ملف سكربتات الخريطة التفاعلية
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

// متغيرات عامة
let map = null;
let neighborhoodsLayer = null;
let neighborhoodsData = [];

// ============ تهيئة الخريطة ============
function initNeighborhoodsMap() {
    // مركز حائل
    const hailCenter = [27.5118, 41.7253];

    // تهيئة الخريطة
    map = L.map('map', {
        center: hailCenter,
        zoom: 12,
        scrollWheelZoom: true
    });

    // إضافة طبقة الخريطة
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    // إضافة طبقة الأحياء
    neighborhoodsLayer = L.layerGroup().addTo(map);

    // تحميل البيانات وعرضها
    loadNeighborhoodsData();
}

// ============ تحميل بيانات الأحياء ============
async function loadNeighborhoodsData() {
    try {
        const response = await fetch('api/get-neighborhoods.php');
        const data = await response.json();

        if (data.success) {
            neighborhoodsData = data.data;
            displayNeighborhoods();
        } else {
            console.error('Error loading neighborhoods:', data.message);
        }
    } catch (error) {
        console.error('Error fetching neighborhoods:', error);
    }
}

// ============ عرض الأحياء على الخريطة ============
function displayNeighborhoods() {
    // إزالة البيانات القديمة
    neighborhoodsLayer.clearLayers();

    neighborhoodsData.forEach(neighborhood => {
        const color = getIndicatorColor(neighborhood.total_score);
        const category = getIndicatorClass(neighborhood.total_score);
        const categoryLabel = getIndicatorLabel(neighborhood.total_score);

        // إنشاء علامة دائرية للحي
        const marker = L.circleMarker([neighborhood.latitude, neighborhood.longitude], {
            radius: Math.max(15, neighborhood.total_score / 5),
            fillColor: color,
            fillOpacity: 0.7,
            color: color,
            weight: 3,
            opacity: 1
        });

        // محتوى النافذة المنبثقة
        const popupContent = `
            <div class="neighborhood-popup">
                <h5 class="mb-2">${neighborhood.name}</h5>
                <div class="mb-2">
                    <span class="quality-indicator ${category}">
                        <i class="fas fa-chart-line me-1"></i>
                        ${categoryLabel}
                    </span>
                </div>
                <div class="score-display mb-2">
                    <span class="score-value" style="color: ${color}; font-size: 1.5rem; font-weight: 700;">
                        ${neighborhood.total_score}
                    </span>
                    <span class="score-max">/ 100</span>
                </div>
                <a href="neighborhood-detail.php?id=${neighborhood.id}" class="btn btn-sm btn-primary">
                    عرض التفاصيل
                    <i class="fas fa-arrow-left me-1"></i>
                </a>
            </div>
        `;

        marker.bindPopup(popupContent, {
            className: 'custom-popup'
        });

        // إضافة تأثير hover
        marker.on('mouseover', function() {
            this.setStyle({
                fillOpacity: 0.9,
                weight: 4
            });
        });

        marker.on('mouseout', function() {
            this.setStyle({
                fillOpacity: 0.7,
                weight: 3
            });
        });

        marker.addTo(neighborhoodsLayer);
    });

    // تكيف الخريطة مع البيانات
    if (neighborhoodsData.length > 0) {
        const bounds = neighborhoodsLayer.getLayers().map(layer => layer.getLatLng());
        map.fitBounds(bounds, { padding: [50, 50] });
    }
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

// ============ تهيئة خريطة الحي الواحد ============
function initNeighborhoodDetailMap(lat, lng, name) {
    const map = L.map('neighborhood-map').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // إضافة علامة للحي
    const marker = L.circleMarker([lat, lng], {
        radius: 12,
        fillColor: '#2563eb',
        fillOpacity: 0.8,
        color: '#1e40af',
        weight: 3
    }).addTo(map);

    marker.bindPopup(`<strong>${name}</strong>`).openPopup();

    return map;
}

// ============ إنشاء رسم بياني ============
function createRadarChart(canvasId, labels, data, color) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    return new Chart(ctx, {
        type: 'radar',
        data: {
            labels: labels,
            datasets: [{
                label: 'المؤشرات',
                data: data,
                fill: true,
                backgroundColor: color + '40',
                borderColor: color,
                pointBackgroundColor: color,
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: color
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                r: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        stepSize: 20,
                        font: {
                            family: 'Tajawal'
                        }
                    },
                    pointLabels: {
                        font: {
                            family: 'Tajawal',
                            size: 12
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

// ============ إنشاء رسم بياني شريطي ============
function createBarChart(canvasId, labels, data, label, color) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    return new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: label,
                data: data,
                backgroundColor: color,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        font: {
                            family: 'Tajawal'
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Tajawal'
                        }
                    }
                }
            }
        }
    });
}

// ============ إنشاء رسم بياني دائري ============
function createDoughnutChart(canvasId, labels, data, colors) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            family: 'Tajawal'
                        },
                        padding: 15
                    }
                }
            }
        }
    });
}

// ============ تهيئة عند تحميل الصفحة ============
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('map')) {
        initNeighborhoodsMap();
    }
});

// ============ ترقية دالة getIndicatorColor ============
window.getIndicatorColor = getIndicatorColor;
window.getIndicatorClass = getIndicatorClass;
window.getIndicatorLabel = getIndicatorLabel;
