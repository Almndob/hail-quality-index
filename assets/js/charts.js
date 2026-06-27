/**
 * ملف سكربتات الرسوم البيانية
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

// الألوان المستخدمة
const CHART_COLORS = {
    primary: '#2563eb',
    success: '#22c55e',
    warning: '#eab308',
    danger: '#ef4444',
    orange: '#f97316',
    purple: '#8b5cf6',
    pink: '#ec4899',
    cyan: '#06b6d4',
    gray: '#64748b'
};

// ============ إنشاء رسم بياني خطي ============
function createLineChart(canvasId, labels, datasets, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        family: 'Tajawal'
                    },
                    padding: 15,
                    usePointStyle: true
                }
            },
            tooltip: {
                titleFont: {
                    family: 'Tajawal'
                },
                bodyFont: {
                    family: 'Tajawal'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        family: 'Tajawal'
                    }
                },
                grid: {
                    color: '#e2e8f0'
                }
            },
            x: {
                ticks: {
                    font: {
                        family: 'Tajawal'
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    };

    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: { ...defaultOptions, ...options }
    });
}

// ============ إنشاء رسم بياني شريطي أفقي ============
function createHorizontalBarChart(canvasId, labels, data, label, color) {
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
                borderRadius: 4,
                borderSkipped: false
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        font: {
                            family: 'Tajawal'
                        }
                    },
                    grid: {
                        color: '#e2e8f0'
                    }
                },
                y: {
                    ticks: {
                        font: {
                            family: 'Tajawal'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// ============ إنشاء رسم بياني متعدد الأشرطة ============
function createMultiBarChart(canvasId, labels, datasets, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        family: 'Tajawal'
                    },
                    padding: 15,
                    usePointStyle: true
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        family: 'Tajawal'
                    }
                },
                grid: {
                    color: '#e2e8f0'
                }
            },
            x: {
                ticks: {
                    font: {
                        family: 'Tajawal'
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    };

    return new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: { ...defaultOptions, ...options }
    });
}

// ============ إنشاء رسم بياني دائري ============
function createPieChart(canvasId, labels, data, colors) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    return new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: '#ffffff'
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
                        padding: 15,
                        usePointStyle: true
                    }
                }
            }
        }
    });
}

// ============ إنشاء رسم بياني|POLAR ============
function createPolarChart(canvasId, labels, data, colors) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    return new Chart(ctx, {
        type: 'polarArea',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: '#ffffff'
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
                        padding: 15,
                        usePointStyle: true
                    }
                }
            },
            scales: {
                r: {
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

// ============ إنشاء رسم بياني الفقاعي ============
function createBubbleChart(canvasId, data, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        family: 'Tajawal'
                    },
                    padding: 15,
                    usePointStyle: true
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        family: 'Tajawal'
                    }
                },
                grid: {
                    color: '#e2e8f0'
                }
            },
            x: {
                ticks: {
                    font: {
                        family: 'Tajawal'
                    }
                },
                grid: {
                    color: '#e2e8f0'
                }
            }
        }
    };

    return new Chart(ctx, {
        type: 'bubble',
        data: {
            datasets: data
        },
        options: { ...defaultOptions, ...options }
    });
}

// ============ إنشاء رسم بياني للتقدم ============
function createProgressChart(canvasId, value, maxValue, color) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [value, maxValue - value],
                backgroundColor: [color, '#e2e8f0'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '75%',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: false
                }
            }
        }
    });
}

// ============ تحديث الرسم البياني ============
function updateChart(chart, newData) {
    chart.data.datasets[0].data = newData;
    chart.update();
}

// ============ تدمير الرسم البياني ============
function destroyChart(chart) {
    if (chart) {
        chart.destroy();
    }
}

// ============ تصدير الرسم البياني كصورة ============
function exportChartAsImage(chartId, filename) {
    const canvas = document.getElementById(chartId);
    if (!canvas) return;

    const link = document.createElement('a');
    link.download = `${filename}.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();
}
