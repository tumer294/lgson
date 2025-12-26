<!DOCTYPE html>
<html lang="tr">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LGS Takip Sistemi</title>
    <link rel="stylesheet" href="lgsogrencitakip.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Add this in the header section -->
    <style>



/* Search box improvements */
.search-box {
    transition: all 0.3s ease;
    flex: 1;
    max-width: 400px;
}

@media (max-width: 768px) {
    .search-box {
        max-width: 100%;
    }
}





/* Sidebar toggle improvements */
#sidebar {
    transition: all 0.3s ease;
    width: 250px;
}

#sidebar.collapsed {
    width: 70px;
}

#sidebar.collapsed .menu-items span {
    display: none;
}

#sidebar.collapsed .sidebar-header h3 {
    display: none;
}

.main-content {
    transition: all 0.3s ease;
    margin-left: 250px;
}

.main-content.expanded {
    margin-left: 70px;
}
/* Wrapper için stil */
.wrapper {
    display: flex;
    width: 100%;
    padding: 0;
    margin: 0;
}

/* Sidebar için stil */
#sidebar {
    transition: all 0.3s ease;
    width: 250px;
    position: fixed;
    height: 100vh;
    z-index: 999;
}

/* Ana içerik için stil */
.main-content {
    width: calc(100% - 250px);
    margin-left: 250px;
    transition: all 0.3s ease;
}

/* Sidebar collapsed durumunda */
#sidebar.collapsed {
    width: 70px;
}

.main-content.expanded {
    width: calc(100% - 70px);
    margin-left: 70px;
}
</style>

</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <img src="resim/logo.png" alt="Logo" class="logo">
                <h3>LGS Takip</h3>
            </div>
            <ul class="menu-items">
                <li class="active" data-page="dashboard">
                    <i class="fas fa-home"></i>
                    <span>Ana Sayfa</span>
                </li>

                <li data-page="students">
                   <i class="fas fa-users"></i>
                   <span>Öğrenciler</span>
               </li>

               <li data-page="exams"> <i class="fas fa-file-alt"></i> <span>Denemeler</span> </li>

               <li data-page="analytics">
                <i class="fas fa-chart-line"></i>
                <span>Analizler</span>
            </li>
            <li data-page="rankings">
                <i class="fas fa-trophy"></i>
                <span>Sıralamalar</span>
            </li>
            <li data-page="reports">
                <i class="fas fa-print"></i>
                <span>Raporlar</span>
            </li>
            <li data-page="backup">
                <i class="fas fa-download"></i>
                <span>Yükleme</span>
            </li>
        </ul>
    </nav>
    <!-- Main Content -->
    <div class="main-content">
        <header class="header">
            <div class="header-left">
                <button id="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>

            </div>
            <div class="header-right">
                <div class="exam-select">
                    <label for="exam-dropdown">Deneme Seç:</label>
                    <select id="exam-dropdown">
                        <option value="">Seçiniz...</option>
                        <!-- Denemeler JavaScript ile doldurulacak -->
                    </select>
                </div>
                <div class="user-profile">
                    <img id="profileImage" src="resim/profile.png" alt="Profile">
                    <input id="fileInput" type="file" accept="image/*" style="display: none;">
                </div>
<style type="text/css">
    .user-profile {
    position: relative;
    width: 120px;
    height: 120px;
    border-radius: 50%; /* Yuvarlak şekil */
    overflow: hidden; /* Kenarlık dışında taşmayı engeller */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Hafif gölge efekti */
    cursor: pointer; /* Tıklanabilir olduğunu göstermek için işaretçi */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Hover animasyonu */
}

.user-profile:hover {
    transform: scale(1.05); /* Hover sırasında büyüme efekti */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); /* Daha belirgin gölge */
}

.user-profile img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Resmi çerçeveye sığdır */
    display: block;
}

.user-profile input[type="file"] {
    display: none; /* Dosya seçme inputunu gizle */
}

</style>
            </div>
        </header>


        <!-- Content Pages -->
        <div style="height: 0px;" id="content-area">

            <!-- Dashboard Page -->
            <div class="page active" id="dashboard-page">
                <!-- Mevcut dashboard içeriği -->
            </div>



<!-- Denemeler Sayfası -->
<div class="page" id="exams-page">
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <h4>Toplam Deneme</h4>
                <h2 id="total-examss">0</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #e8f5e9; color: #388e3c;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <h4>Katılım Oranı</h4>
                <h2 id="participation-rate">%0</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fff3e0; color: #f57c00;">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <h4>Ortalama Başarı</h4>
                <h2 id="average-success">0</h2>
            </div>
        </div>
    </div>


    <div class="content-grid">
        <div class="chart-container">
            <h3>Deneme Sonuçları Analizi</h3>
            <canvas id="examResultsChart"></canvas>
        </div>

        <div class="exams-list">
            <div class="list-header">
                <h3>Son Denemeler</h3>

            </div>
            <table id="examsTable">
                <thead>
                    <tr>
                        <th>Deneme Adı</th>
                        <th>Tarih</th>
                        <th>Katılım</th>
                        <th>Ortalama</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody id="examsTableBody">
                    <tr>
                        <td>Deneme 1</td>
                        <td>2024-01-15</td>
                        <td>98%</td>
                        <td>385</td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteExam('Deneme 1')">
                                <i class="fas fa-trash"></i> Sil
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <style type="text/css">
            /* Genel stil */
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f5f5f5;
                color: #333;
                margin: 0;
                padding: 20px;
            }

            .exams-list {

                max-height: 400px;
                overflow-y: auto;
                background-color: #fff;
                border-radius: 12px;
                padding: 20px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .list-header h3 {
                font-size: 1.5rem;
                color: #333;
                margin-bottom: 15px;
                border-bottom: 2px solid #f0f0f0;
                padding-bottom: 10px;
            }

/* Tablo stili */
table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px 15px;
    text-align: left;
}

table th {
    background-color: #f7f7f7;
    font-weight: bold;
    border-bottom: 2px solid #ddd;
    color: #555;
}

table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tbody tr:hover {
    background-color: #e9ecef;
    transition: background-color 0.3s;
}

table td {
    border-bottom: 1px solid #eee;
}

/* Düğme stili */
.modern-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 8px 15px;
    font-size: 0.9rem;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.modern-btn:hover {
    background-color: #b02a37;
}

.modern-btn i {
    margin-right: 5px;
}
.table-container {
    max-height: 400px;
    overflow-y: auto;
    border: 1px solid #ddd;
}

.chart-container {             
    width: 100%;
    overflow-x: auto;
}

</style>
</div>

</div>

<!-- Analizler Sayfası -->
<div class="page" id="analytics-page">
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div>
                <h4 >Başarı Oranı</h4>
                <h2 id="success-rates">%0</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #e8f5e9; color: #388e3c;">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div>
                <h4>İlerleme</h4>
                <h2 id="success-improvement">0%</h2>
            </div>
        </div>
    </div>





    <div class="content-grid">
        <div class="chart-container">
            <h3>Ders Bazlı Başarı Analizi</h3>
            <canvas id="subjectAnalysisChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Başarı Dağılımı</h3>
            <canvas id="successDistributionChart"></canvas>
        </div>
    </div>
</div>

<!-- Sıralamalar Sayfası -->
<div class="page" id="rankings-page">
    <div class="filters-container">
        <select id="rankingClassFilter" class="btn btn-secondary">
            <option value="">Tüm Sınıflar</option>
        </select>
        
    </div>

    <!-- Sıralama Tablosu -->
    <div class="rankings-table">
        <table id="rankingsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sıra</th>
                    <th>Öğrenci No</th>
                    <th>Öğrenci Adı Soyadı</th>
                    <th>Değişim</th>
                    <th>Sınıf</th>
                    <th>Toplam Net</th>
                    <th>Toplam Puan</th>
                    <th>Toplam Doğru</th>
                    <th>Toplam Yanlış</th>
                    <th>Türkçe Doğru</th>
                    <th>Türkçe Yanlış</th>
                    <th>Türkçe Net</th>
                    <th>Tarih Doğru</th>
                    <th>Tarih Yanlış</th>
                    <th>Tarih Net</th>
                    <th>Din Doğru</th>
                    <th>Din Yanlış</th>
                    <th>Din Net</th>
                    <th>İngilizce Doğru</th>
                    <th>İngilizce Yanlış</th>
                    <th>İngilizce Net</th>
                    <th>Matematik Doğru</th>
                    <th>Matematik Yanlış</th>
                    <th>Matematik Net</th>
                    <th>Fen Doğru</th>
                    <th>Fen Yanlış</th>
                    <th>Fen Net</th>
                </tr>
            </thead>
            <tbody>
                <!-- Dinamik olarak doldurulacak -->
            </tbody>
        </table>
    </div>

    <style type="text/css">
        .icon {
    font-size: 1.2em;
}
.green {
    color: green;
}
.red {
    color: red;
}
.blue {
    color: blue;
}
.gold {
    color: gold;
}
.grey {
    color: grey;
}
     /* Ana Tablo Konteyner Stilleri */
     .rankings-table {
        max-height: 70vh;
        overflow-y: auto;
        overflow-x: auto;
        margin-top: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background: white;
        max-width: 100%;
    }

/* Ana Tablo Stilleri */
#rankingsTable {
    width: max-content;
    min-width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: white;
}

/* Tablo Başlık Stilleri */
#rankingsTable th {
    position: sticky;
    top: 0;
    padding: 15px;
    text-align: left;
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    white-space: nowrap;
    transition: background-color 0.2s;
}

/* Tablo Hücre Stilleri */
#rankingsTable td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    white-space: nowrap;
    color: #212529;
}

/* Filtre Konteyner Stilleri */
.filters-container {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    position: sticky;
    top: 0;
    background: white;
    padding: 15px;
    z-index: 1000;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

/* Filtre Select Stilleri */
#rankingClassFilter {
    padding: 8px 16px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background-color: white;
    color: #495057;
    cursor: pointer;
    transition: all 0.2s;
}

#rankingClassFilter:hover {
    border-color: #adb5bd;
    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.1);
}

/* Satır Hover Efekti */
#rankingsTable tr:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s;
}

/* Zebra Deseni */
#rankingsTable tbody tr:nth-child(even) {
    background-color: #fafafa;
}

/* Sayısal Sütun Hizalama */
#rankingsTable td:nth-child(n+6):nth-child(-n+28) {
    text-align: center;
}

/* Sabit Sütunlar için Temel Stiller */
#rankingsTable th:nth-child(-n+4),
#rankingsTable td:nth-child(-n+4) {
    position: sticky;
    background-color: #fff;
    z-index: 2;
}

/* Sabit Sütunların Pozisyon ve Genişlik Ayarları */
#rankingsTable th:nth-child(1),
#rankingsTable td:nth-child(1) {
    left: 0;
    width: 60px;
    z-index: 3;
}

#rankingsTable th:nth-child(2),
#rankingsTable td:nth-child(2) {
    left: 60px;
    width: 60px;
    z-index: 3;
}

#rankingsTable th:nth-child(3),
#rankingsTable td:nth-child(3) {
    left: 120px;
    width: 100px;
    z-index: 3;
}

#rankingsTable th:nth-child(4),
#rankingsTable td:nth-child(4) {
    left: 220px;
    width: 200px;
    z-index: 3;
    box-shadow: 4px 0 6px -2px rgba(0, 0, 0, 0.1);
}

/* Sabit Sütun Başlıkları için Arka Plan */
#rankingsTable th:nth-child(-n+4) {
    background-color: #f8f9fa;
}

/* Değişim Sütunu için Renk Sınıfları */
.change-positive {
    color: #22c55e;
}

.change-negative {
    color: #ef4444;
}

.change-neutral {
    color: #737373;
}

/* Scrollbar Stilleri */
.rankings-table::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.rankings-table::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.rankings-table::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 4px;
}

.rankings-table::-webkit-scrollbar-thumb:hover {
    background: #a0aec0;
}

/* Hover Durumunda Sabit Sütunlar */
#rankingsTable tbody tr:hover td:nth-child(-n+4) {
    background-color: #f8f9fa;
}

/* Zebra Deseni için Sabit Sütunlar */
#rankingsTable tbody tr:nth-child(even) td:nth-child(-n+4) {
    background-color: #fafafa;
}

/* Mobil Uyumluluk için Medya Sorguları */
@media screen and (max-width: 768px) {
    .filters-container {
        flex-direction: column;
        gap: 10px;
    }
    
    #rankingsTable th,
    #rankingsTable td {
        padding: 10px;
    }
    
    #rankingClassFilter {
        width: 100%;
    }
}

/* Responsive Tasarım için Ek Stiller */
@media screen and (max-width: 480px) {
    .rankings-table {
        margin-top: 10px;
        border-radius: 8px;
    }
    
    #rankingsTable th:nth-child(4),
    #rankingsTable td:nth-child(4) {
        width: 150px;
    }
}

/* Yazdırma Stilleri */
@media print {
    .rankings-table {
        max-height: none;
        overflow: visible;
        box-shadow: none;
    }
    
    .filters-container {
        display: none;
    }
    
    #rankingsTable th,
    #rankingsTable td {
        position: static;
        box-shadow: none;
    }
}
</style>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
    // Değişim sütununa renk sınıfları ekleme
        const rows = document.querySelectorAll('#rankingsTable tbody tr');
        rows.forEach(row => {
            const changeCell = row.querySelector('td:nth-child(5)');
            if (changeCell) {
                const value = parseInt(changeCell.textContent);
                if (value > 0) {
                    changeCell.classList.add('change-positive');
                    changeCell.textContent = '↑ ' + value;
                } else if (value < 0) {
                    changeCell.classList.add('change-negative');
                    changeCell.textContent = '↓ ' + Math.abs(value);
                } else {
                    changeCell.classList.add('change-neutral');
                    changeCell.textContent = '− ' + value;
                }
            }
        });
    });
</script>

</div>



</head>
<body>
<!-- Raporlar Sayfası -->
<div class="page" id="reports-page">
    <div class="reports-grid">
        <div class="report-card" onclick="fetchReport('student')">
            <i class="fas fa-user-graduate"></i>
            <h3>Öğrenci Karnesi</h3>
            <p>Bireysel performans raporu</p>
        </div>
        <div class="report-card" onclick="fetchReport('class')">
            <i class="fas fa-users"></i>
            <h3>Sınıf Raporu</h3>
            <p>Sınıf bazlı analiz</p>
        </div>
        <div class="report-card" onclick="fetchReport('general')">
            <i class="fas fa-home"></i>
            <h3>Genel Rapor</h3>
            <p>Genel bilgilendirme raporu</p>
        </div>
    </div>
    <div id="report-content"></div>
</div>

<!-- Modal (Rapor oluşturma için kullanıcı girdileri) -->
<div id="report-modal" class="modal">
    <div class="modal-content">
        <h3 id="report-modal-title">Rapor Oluştur</h3>
        <div id="modal-body"></div>
        <button id="cancel-btn">İptal</button>
        <button id="generate-report-btn">Rapor Oluştur</button>
    </div>
</div>

<script type="text/javascript">
// Modal işlemleri
function openModal(title, contentHTML) {
    document.getElementById("report-modal-title").innerText = title;
    document.getElementById("modal-body").innerHTML = contentHTML;
    document.getElementById("report-modal").classList.add("active");
}

function closeModal() {
    document.getElementById("report-modal").classList.remove("active");
}

// Rapor işlemleri
function fetchReport(type) {
    generateReport(type);
}

function generateReport(type) {
    if (type === 'student') {
        fetch('generate_report.php?type=getStudents')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let studentOptions = '';
                data.data.forEach(student => {
                    studentOptions += `<option value="${student.ogrenci_no}">${student.ogrenci_ad_soyad}</option>`;
                });

                openModal(
                    "Öğrenci Raporu Oluştur",
                    `<label for="studentNo">Öğrenci Seçin:</label>
                    <select id="studentNo">
                        ${studentOptions}
                    </select>`
                );

                document.getElementById("generate-report-btn").onclick = function() {
                    const studentNo = document.getElementById("studentNo").value;
                    if (studentNo) {
                        fetchReportData('student', { studentNo });
                    } else {
                        alert("Lütfen bir öğrenci seçin.");
                    }
                };
            }
        });
    } else if (type === 'class') {
        fetch('generate_report.php?type=getClasses')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let classOptions = '';
                data.data.forEach(className => {
                    classOptions += `<option value="${className}">${className}</option>`;
                });

                openModal(
                    "Sınıf Raporu Oluştur",
                    `<label for="className">Sınıf Seçin:</label>
                    <select id="className">
                        ${classOptions}
                    </select>`
                );

                document.getElementById("generate-report-btn").onclick = function() {
                    const className = document.getElementById("className").value;
                    if (className) {
                        fetchReportData('class', { className });
                    } else {
                        alert("Lütfen bir sınıf seçin.");
                    }
                };
            }
        });
    } else if (type === 'general') {
        fetch('generate_report.php?type=getExams')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let examOptions = '';
                data.data.forEach(examName => {
                    examOptions += `<option value="${examName}">${examName}</option>`;
                });

                openModal(
                    "Genel Rapor Oluştur",
                    `<label for="examName">Deneme Seçin:</label>
                    <select id="examName">
                        ${examOptions}
                    </select>`
                );

                document.getElementById("generate-report-btn").onclick = function() {
                    const examName = document.getElementById("examName").value;
                    if (examName) {
                        fetchReportData('general', { examName });
                    } else {
                        alert("Lütfen bir deneme seçin.");
                    }
                };
            }
        });
    }
}

// Rapor verisi alma
function fetchReportData(type, params) {
    fetch(`generate_report.php?type=${type}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify(params),
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.success) {
            window.open(data.fileUrl, "_blank");
            closeModal();
        } else {
            alert(data.message || "Bir hata oluştu.");
        }
    })
    .catch((error) => {
        console.error("Rapor oluşturma hatası:", error);
        alert("Rapor oluşturulurken bir hata oluştu.");
    });
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById("report-modal");
    const cancelBtn = document.getElementById("cancel-btn");

    cancelBtn.addEventListener('click', function() {
        modal.classList.remove("active");
    });

    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.classList.remove("active");
        }
    });
});
</script>
<style>
.reports-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
}

.report-card {
    background-color: #fff;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: transform 0.2s;
}

.report-card:hover {
    transform: translateY(-5px);
}

.report-card i {
    font-size: 2em;
    margin-bottom: 10px;
    color: #007bff;
}

.report-card h3 {
    margin: 10px 0;
    color: #333;
}

.report-card p {
    color: #666;
    margin: 0;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 5px;
    width: 80%;
    max-width: 500px;
    position: relative;
}

#modal-body {
    margin: 20px 0;
}

#modal-body label {
    display: block;
    margin-bottom: 5px;
}

#modal-body select {
    width: 100%;
    padding: 8px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.modal-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

#cancel-btn,
#generate-report-btn {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
}

#cancel-btn {
    background-color: #dc3545;
    color: white;
}

#cancel-btn:hover {
    background-color: #c82333;
}

#generate-report-btn {
    background-color: #28a745;
    color: white;
}

#generate-report-btn:hover {
    background-color: #218838;
}
</style>

<!-- Yedekleme Sayfası -->
<div class="page" id="backup-page">

    <div class="backup-card">
        <div class="backup-header">
            <i class="fas fa-download"></i>
            <h3>Excel Yükleme</h3>
        </div>
        <div class="backup-content">


            <div class="upload-section">
                <form id="uploadForm" action="upload.php" method="POST" enctype="multipart/form-data">
                    <input type="file" name="excel_file" accept=".xlsx, .xls">
                    <button type="submit">Yükle</button>
                </form><p><span id="lastBackupDate"></span></p>
                <!-- Bildirim için div -->
                <div id="notification" class="notification"></div>
            </div>
            <div class="example-section">
                <h4>Örnek excel şablonu indir</h4>
                <a href="orneksablon/deneme.xlsx" class="example-download-btn">Örnek Şablon</a>
            </div>
        </div>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('uploadForm');
                const notification = document.getElementById('notification');

                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                // Form verilerini al
                    const formData = new FormData(this);

                // Yükleme başladığında butonu devre dışı bırak
                    const submitButton = form.querySelector('button[type="submit"]');
                    submitButton.classList.add('loading');
                    submitButton.disabled = true;

                // AJAX isteği gönder
                    fetch('upload.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(data => {
                    // Bildirim göster
                        notification.textContent = data;
                        notification.className = 'notification success';
                        notification.style.display = 'block';

                    // Son yedekleme tarihini güncelle
                        const now = new Date();
                        const formattedDate = now.getFullYear() + '-' + 
                        String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                        String(now.getDate()).padStart(2, '0') + ' ' + 
                        String(now.getHours()).padStart(2, '0') + ':' + 
                        String(now.getMinutes()).padStart(2, '0');
                        document.getElementById('lastBackupDate').textContent = formattedDate;

                    // 3 saniye sonra sayfayı yenile
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    })
                    .catch(error => {
                    // Hata bildirimi göster
                        notification.textContent = 'Bir hata oluştu: ' + error.message;
                        notification.className = 'notification error';
                        notification.style.display = 'block';
                    })
                    .finally(() => {
                    // Yükleme durumunu kaldır
                        submitButton.classList.remove('loading');
                        submitButton.disabled = false;
                    });
                });
            });
        </script>
    </div>

    <style>
     .backup-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px; /* Bölümler arasındaki boşluk */
    }

    .upload-section, .example-section {
        width: 48%; /* Her iki bölümün eşit genişlikte olması */
        padding: 20px;
        background-color: #f8f9fa; /* Hafif gri arka plan */
        border: 1px solid #dee2e6; /* İnce kenarlık */
        border-radius: 5px; /* Kenarların yuvarlatılması */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Hafif gölge efekti */
    }

    .upload-section {
        display: flex;
        flex-direction: column; /* İçeriklerin dikey hizalanması */
        align-items: flex-start; /* Sol hizalama */
    }

    .example-section {
        display: flex;
        flex-direction: column; /* İçeriklerin dikey hizalanması */
        align-items: flex-start; /* Sol hizalama */
    }

    .example-download-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 15px;
        background-color: #97abb4; /* gri buton rengi */
        color: #fff;
        text-decoration: none;
        border-radius: 5px; /* Yuvarlak kenar */
    }

    .example-download-btn:hover {
        background-color: #0056b3; /* Daha koyu mavi hover efekti */
    }

    .notification {
        display: none;
        margin-top: 10px;
        padding: 10px;
        border-radius: 5px;
    }

    .notification.success {
        background-color: #d4edda;
        color: #155724;
    }

    .notification.error {
        background-color: #f8d7da;
        color: #721c24;
    }
    .backup-content {
        display: flex;
        justify-content: space-between;
        align-items: stretch; /* Yüksekliği aynı hizaya getirmek için stretch */
        gap: 20px; /* Bölümler arasındaki boşluk */
    }

    .upload-section, .example-section {
        width: 48%; /* Her iki bölümün eşit genişlikte olması */
        padding: 20px;
        background-color: #f8f9fa; /* Hafif gri arka plan */
        border: 1px solid #dee2e6; /* İnce kenarlık */
        border-radius: 5px; /* Kenarların yuvarlatılması */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Hafif gölge efekti */
        display: flex;
        flex-direction: column; /* İçeriğin dikey düzenlenmesi */
    }

    .example-download-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 15px;
        background-color: #007bff; /* Mavi buton rengi */
        color: #fff;
        text-decoration: none;
        border-radius: 5px; /* Yuvarlak kenar */
    }

    .example-download-btn:hover {
        background-color: #0056b3; /* Daha koyu mavi hover efekti */
    }

    .notification {
        display: none;
        margin-top: 10px;
        padding: 10px;
        border-radius: 5px;
    }

    .notification.success {
        background-color: #d4edda;
        color: #155724;
    }

    .notification.error {
        background-color: #f8d7da;
        color: #721c24;
    }
    .example-download-btn {
        display: inline-block; /* İçeriğe göre genişlik ayarlanır */
        margin-top: 10px;
        padding: 10px 20px; /* Daha dengeli bir buton boyutu için padding */
        background-color: #99a8b7; /* gri buton rengi */
        color: #fff;
        text-decoration: none;
        border-radius: 5px; /* Yuvarlak kenar */
        font-size: 14px; /* Buton yazı boyutunu dengeli tutmak */
        text-align: center; /* Yazıyı ortalamak */
        white-space: nowrap; /* Yazının tek satırda kalmasını sağlar */
    }

    .example-download-btn:hover {
        background-color: #0056b3; /* Daha koyu mavi hover efekti */
    }


</style>


<div class="students-table">
    <h3>Öğrenci Listesi</h3>
    <div class="table-container">
        <table id="studentsTable1">
            <thead>
                <tr>
                    <th>Sıra</th>
                    <th>No</th>
                    <th>Öğrenci</th>
                    <th>Sınıf</th>
                    <th>Net</th>
                    <th>Puan</th>
                </tr>
            </thead>
            <tbody>
                <!-- Student data will be loaded here -->
            </tbody>
        </table>
    </div>
</div>
<style type="text/css">
    /* Bildirim Stilleri */
    .notification {
        display: none;
        padding: 15px;
        margin: 10px 0;
        border-radius: 4px;
        font-weight: 500;
    }

    .notification.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .notification.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

/* Yükleme animasyonu için */
.loading {
    opacity: 0.5;
    pointer-events: none;
}

.loading::after {
    content: '';
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #00aaff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-left: 10px;
    vertical-align: middle;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
/* Mevcut Genel Stiller */
h3 {
    color: #444;
    border-bottom: 2px solid #ccc;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

/* Backup Card Stilleri */
.backup-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    padding: 20px;
}

.backup-header {
    display: flex;
    align-items: center;
    border-bottom: 1px solid #ddd;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.backup-header i {
    font-size: 24px;
    color: #00aaff;
    margin-right: 10px;
}

.backup-header h3 {
    font-size: 18px;
    color: #00aaff;
    margin: 0;
}

.backup-content p {
    margin-bottom: 15px;
}

.backup-content form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.backup-content form button {
    background-color: #00aaff;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 10px 15px;
    cursor: pointer;
}

.backup-content form button:hover {
    background-color: #008ecc;
}

/* Modern Tablo Stilleri */
.students-table {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    padding: 20px;
}

.table-container {
    max-height: 70vh;
    overflow-y: auto;
    overflow-x: auto;
    border-radius: 8px;
    margin-top: 20px;
}

#studentsTable1 {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: white;
}

/* Tablo Başlık Stilleri */
#studentsTable1 thead {
    background-color: #00aaff;
    color: #fff;
}

#studentsTable1 th {
    position: sticky;
    top: 0;
    padding: 12px 15px;
    text-align: left;
    white-space: nowrap;
    z-index: 2;
    background-color: #00aaff;
}



/* Tablo Hücre Stilleri */
#studentsTable1 td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    white-space: nowrap;
}

/* Sayısal Sütunlar için Hizalama */
#studentsTable1 td:nth-child(n+4),
#studentsTable1 th:nth-child(n+4) {
    text-align: center;
}

/* Zebra Deseni */
#studentsTable1 tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}

#studentsTable1 tbody tr:nth-child(even) td:nth-child(-n+3) {
    background-color: #f8f9fa;
}

/* Hover Efekti */
#studentsTable1 tbody tr:hover {
    background-color: #f5f5f5;
}

#studentsTable1 tbody tr:hover td:nth-child(-n+3) {
    background-color: #f5f5f5;
}

/* Scrollbar Stilleri */
.table-container::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background: #a0aec0;
}

/* Mobil Uyumluluk */
@media screen and (max-width: 768px) {
    .students-table {
        padding: 10px;
    }
    
    #studentsTable1 th,
    #studentsTable1 td {
        padding: 10px;
    }
    
    #studentsTable1 th:nth-child(3),
    #studentsTable1 td:nth-child(3) {
        width: 150px;
    }
}

/* Yazdırma Stilleri */
@media print {
    .table-container {
        max-height: none;
        overflow: visible;
        box-shadow: none;
    }
    
    #studentsTable1 th,
    #studentsTable1 td {
        position: static;
        box-shadow: none;
    }
}

</style>

</div>

</div>

<style>
/* Genel Stiller */
.page {
    display: none;
    padding: 20px;
}

.page.active {
    display: block;
}

/* Dashboard Stats */
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
}

/* İçerik Grid */
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
}

/* Grafik Konteyner */
.chart-container {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Tablo Stilleri */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

/* Rapor Kartları */
.reports-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
}

.report-card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.2s;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.report-card:hover {
    transform: translateY(-5px);
}

.report-card i {
    font-size: 2em;
    margin-bottom: 10px;
    color: #1976d2;
}

/* Yedekleme Sayfası */
.backup-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    padding: 20px;
}

.backup-card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.backup-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.backup-header i {
    font-size: 1.5em;
    color: #1976d2;
}

/* Butonlar */
.btn {
    padding: 8px 16px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: #1976d2;
    color: white;
}

.btn-secondary {
    background: #f5f5f5;
    color: #333;
}

/* Responsive */
@media (max-width: 768px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
    
    .reports-grid {
        grid-template-columns: 1fr;
    }
    
    .backup-container {
        grid-template-columns: 1fr;
    }
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// Sayfa değiştirme fonksiyonu
    function changePage(pageId) {
        document.querySelectorAll('.page').forEach(page => {
            page.classList.remove('active');
        });
        document.getElementById(pageId).classList.add('active');
    }








function deleteExam(examName) {
    if (confirm(`${examName} adlı denemeyi silmek istiyor musunuz?`)) {
        fetch('delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ examName })
        })
        .then(response => response.text())
        .then(message => {
            alert(message);
            window.location.reload();
            setActivePage('exams'); // Sidebar'daki Denemeler sekmesini aç
        })
        .catch(error => console.error('Deneme silinirken hata oluştu:', error));
    }
}

function setActivePage(page) {
    // Sidebar'daki aktif sınıfını kaldır
    document.querySelectorAll('.menu-items li').forEach(item => item.classList.remove('active'));

    // Yeni sayfayı aktif yap
    const activeItem = document.querySelector(`.menu-items li[data-page="${page}"]`);
    if (activeItem) {
        activeItem.classList.add('active');
    }

    // Sayfanın içeriğini güncelle
    document.querySelector('#content').innerHTML = ''; // Varsayılan olarak içeriği temizle
    fetch(`${page}.html`) // İlgili sayfanın içeriğini yükle
        .then(response => response.text())
        .then(html => {
            document.querySelector('#content').innerHTML = html;
        })
        .catch(error => console.error(`${page} sayfası yüklenirken hata oluştu:`, error));
}





// Grafikleri oluştur
    document.addEventListener('DOMContentLoaded', function () {
        const examCtx = document.getElementById('examResultsChart').getContext('2d');
        let examChart;

    // Verileri PHP'den al
        function fetchExamData() {
            fetch('fetchden.php')
            .then(response => response.json())
            .then(data => {
                updateChart(data.chart); // Grafiği güncelle
                populateTable(data.table); // Tabloyu güncelle
            })
            .catch(error => console.error('Veri çekme hatası:', error));
        }

    // Grafiği güncelle
        function updateChart(chartData) {
            const labels = chartData.map(item => item.name);
            const averages = chartData.map(item => item.average);

            if (examChart) {
                examChart.destroy();
            }

            examChart = new Chart(examCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ortalama Puan',
                        data: averages,
                        backgroundColor: '#1976d2'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

    // Tabloyu güncelle
        function populateTable(tableData) {
            const examsTableBody = document.querySelector('#examsTable tbody');
            examsTableBody.innerHTML = '';

            tableData.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${item.name}</td>
                <td>${item.date}</td>
                <td>${item.participation}</td>
                <td>${item.average}</td>
                <td>
                    <button class="btn btn-danger" onclick="deleteExam('${item.name}')">
                        <i class="fas fa-trash"></i> Sil
                    </button>
                </td>
                `;
                examsTableBody.appendChild(row);
            });
        }

    // Deneme silme fonksiyonu
        function deleteExam(examName) {
            if (confirm(`${examName} adlı denemeyi silmek istiyor musunuz?`)) {
                fetch('delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ examName })
                })
                .then(response => response.text())
                .then(message => {
                    alert(message);
                    fetchExamData(); // Tabloyu yeniden yükle
                })
                .catch(error => console.error('Deneme silinirken hata oluştu:', error));
            }
        }

    // İlk yükleme
        fetchExamData();
    });









// Görüntüleme fonksiyonu
    function viewExam(examName) {
    // Deneme detaylarını görüntüleme işlemleri
        console.log('Görüntüleniyor:', examName);
    }

// Düzenleme fonksiyonu
    function editExam(examName) {
    // Deneme düzenleme işlemleri
        console.log('Düzenleniyor:', examName);
    }



    // Ders Bazlı Analiz Grafiği
        // Initialize charts
    const analysisCtx = document.getElementById('subjectAnalysisChart').getContext('2d');
    const subjectAnalysisChart = new Chart(analysisCtx, {
        type: 'radar',
        data: {
            labels: ['Türkçe', 'Matematik', 'Fen', 'Sosyal', 'İngilizce', 'Din Kültürü'],
            datasets: [{
                label: 'Başarı Oranı%',
                data: [0, 0, 0, 0, 0, 0],
                backgroundColor: 'rgba(25, 118, 210, 0.2)',
                borderColor: '#1976d2'
            }]
        }
    });

    const distributionCtx = document.getElementById('successDistributionChart').getContext('2d');
    const classDistributionChart = new Chart(distributionCtx, {
        type: 'pie',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                '#4caf50',  // green
                '#2196f3',  // blue
                '#ff9800',  // orange
                '#f44336',  // red
                '#9c27b0',  // purple
                '#3f51b5',  // indigo
                '#009688',  // teal
                '#795548'   // brown
            ]
        }]
    },
    options: {
        rotation: 180, // Başlangıç noktası altta (saat 6 konumunda)
        circumference: 360, // Tam daire için 360 derece
        plugins: {
            title: {
                display: true,
                text: 'Sınıf Başarı Dağılımı'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `${context.label}: ${context.raw.toFixed(2)} puan`;
                    }
                }
            }
        }
    }
});

// Function to update charts
    function updateCharts(denemeAdi) {
        if (!denemeAdi) {
            console.log('Deneme seçilmedi');
            return;
        }

        console.log('Seçilen deneme:', denemeAdi);

        fetch('fetchgra.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'deneme_adi=' + encodeURIComponent(denemeAdi)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Gelen veri:', data);

        // Update Subject Analysis Chart
            subjectAnalysisChart.data.labels = data.subject_analysis.labels;
            subjectAnalysisChart.data.datasets[0].data = data.subject_analysis.data;
            subjectAnalysisChart.update();

        // Update Class Distribution Chart
            classDistributionChart.data.labels = data.class_distribution.labels.map(label => label + '. Sınıf');
            classDistributionChart.data.datasets[0].data = data.class_distribution.data;
            classDistributionChart.update();
        })
        .catch(error => {
            console.error('Hata:', error);
            alert('Veri yüklenirken bir hata oluştu: ' + error.message);
        });
    }

// Event listeners
    document.getElementById('exam-dropdown').addEventListener('change', function() {
        const selectedDeneme = this.value;
        if (selectedDeneme) {
            updateCharts(selectedDeneme);
        }
    });

// Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const examDropdown = document.getElementById('exam-dropdown');
        if (examDropdown.value) {
            updateCharts(examDropdown.value);
        }
    });













// Deneme İşlemleri
    function viewExam(examName) {
        alert(`${examName} detayları gösterilecek`);
    }

    function editExam(examName) {
        alert(`${examName} düzenleme sayfası açılacak`);
    }


// Yedekleme İşlemleri
    function backupData() {
        const now = new Date().toLocaleString();
        document.getElementById('lastBackupDate').textContent = now;
        alert('Yedekleme başarıyla tamamlandı!');
    }

    function restoreBackup() {
        if (confirm('Yedek geri yüklenecek. Emin misiniz?')) {
            alert('Yedek geri yükleme başarıyla tamamlandı!');
        }
    }

// Sidebar Geçişleri
    document.querySelectorAll('.menu-items li').forEach(item => {
        item.addEventListener('click', function() {
        // Aktif sınıfını kaldır
            document.querySelectorAll('.menu-items li').forEach(li => li.classList.remove('active'));
        // Tıklanan öğeye aktif sınıfı ekle
            this.classList.add('active');
        // Sayfayı değiştir
            const pageId = this.getAttribute('data-page') + '-page';
            changePage(pageId);
        });
    });



// Filtreler için event listener'lar
    document.getElementById('rankingClassFilters').addEventListener('change', function() {
    // Sınıf filtreleme mantığı
        alert('Sınıf filtresi: ' + this.value);
    });

    document.getElementById('rankingExamFilter').addEventListener('change', function() {
    // Deneme filtreleme mantığı
        alert('Deneme filtresi: ' + this.value);
    });

// Arama fonksiyonu
    document.querySelector('.search-box input').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
    // Arama mantığı burada uygulanacak
    });

// Bildirimler için popup
    document.querySelector('.notifications').addEventListener('click', function() {
        alert('Bildirimler gösterilecek');
    });

// Karanlık mod için ek stiller
    const darkModeStyles = `
.dark-mode {
    background-color: #1a1a1a;
    color: #ffffff;
}

.dark-mode .stat-card,
.dark-mode .chart-container,
.dark-mode .backup-card,
.dark-mode .report-card {
    background: #2d2d2d;
    color: #ffffff;
}

.dark-mode table th,
.dark-mode table td {
    border-color: #404040;
    color: #ffffff;
}

.dark-mode .btn-secondary {
    background: #404040;
    color: #ffffff;
}

.dark-mode .sidebar {
    background: #2d2d2d;
}
    `;

// Stilleri sayfaya ekle
    const styleSheet = document.createElement("style");
    styleSheet.innerText = darkModeStyles;
    document.head.appendChild(styleSheet);
</script>









<!-- Öğrenciler Sayfası -->
<div class="page" id="students-page">
    <!-- Öğrenciler sayfası içeriği buraya gelecek -->




    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h4 style="margin: 0; color: #666;">Toplam Öğrenci</h4>
                <h2 style="margin: 5px 0;">0</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #e8f5e9; color: #388e3c;">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <h4 style="margin: 0; color: #666;">Ortalama Başarı</h4>
                <h2 style="margin: 5px 0;">0</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fff3e0; color: #f57c00;">
                <i class="fas fa-trophy"></i>
            </div>
            <div>
                <h4 style="margin: 0; color: #666;">Başarı Artışı</h4>
                <h2 style="margin: 5px 0;">%0</h2>
            </div>
        </div>
    </div>


    <div class="filters-container">
        <div class="search-box">
            <input type="text" id="studentSearch" placeholder="Öğrenci Ara...">
            <i class="fas fa-search"></i>
        </div>
        <select id="classFilter" class="btn btn-secondary">
            <option value="">Tüm Sınıflar</option>
            <!-- Sınıflar JavaScript ile doldurulacak -->
        </select>
    </div>

    <div class="content-grid">
        <div class="chart-container">
            <h3>Performans Grafiği Sınıfı</h3>
            <canvas id="performanceChart" height="328"></canvas>
        </div>
        <div class="students-table">
            <h3>Öğrenci Listesi</h3>
            <div class="table-container">
                <table id="studentsTable">
                    <thead>
                        <tr>
                            <th>Sıra</th>
                            <th>No</th>
                            <th>Öğrenci</th>
                            <th>Sınıf</th>
                            <th>Net</th>
                            <th>Puan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Öğrenci verileri buraya yüklenecek -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>




    <div id="studentModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2 id="modalStudentName">Öğrenci Detayları</h2>
                <i class="fas fa-times" style="cursor:pointer;" onclick="closeModal()"></i>
            </div>
            <div class="student-detail-grid">
                <div class="detail-item">
                    <strong>Sınıf:</strong>
                    <span id="modalClass"></span>
                </div>
                <div class="detail-item">
                    <strong>Öğrenci No:</strong>
                    <span id="modalStudentNumber"></span>
                </div>
            </div>
            <div style="margin-top: 20px;">
                <h3>Deneme Performansı</h3>
                <canvas id="studentDetailChart"></canvas>
            </div>
        </div>
    </div>


    <style>

        .page {
            display: none;
            padding: 20px;
        }

        .page.active {
            display: block;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
        }

        .filters-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 200px;
        }

        .search-box input {
            width: 100%;
            padding: 8px 35px 8px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .search-box i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .students-table {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
            cursor: pointer;
        }

        .trend-up { color: #4caf50; }
        .trend-down { color: #f44336; }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background: #1a73e8;
            color: white;
        }

        .btn-secondary {
            background: #f1f3f4;
            color: #333;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
        }

        .student-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .detail-item {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>





    <script>
let students = []; // Global öğrenci dizisi
let performanceChart; // Global grafik değişkeni
let studentDetailChart; // Öğrenci detay grafiği için global değişken

document.getElementById("exam-dropdown").addEventListener("change", function() {
    const examName = this.value;
    if (!examName) return;

    fetch(`fetchogr.php?exam=${encodeURIComponent(examName)}`)
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            console.error(data.error);
            return;
        }



            // Sınıf filtresini doldur
        const classFilter = document.getElementById("classFilter");
        classFilter.innerHTML = '<option value="">Tüm Sınıflar</option>';
        data.classes.forEach(cls => {
            const option = document.createElement('option');
            option.value = cls;
            option.textContent = cls;
            classFilter.appendChild(option);
        });

            // Öğrenci tablosunu doldur
            students = data.students; // Global öğrenci dizisini güncelle
            populateTable(data.students);

            // Grafiği güncelle
            updatePerformanceChart(data.students, data.classes, data.previousExams, data.classAverages);
        })
    .catch(error => console.error("Data fetch error:", error));

    fetch(`fetch.php?exam=${encodeURIComponent(examName)}`)
    .then((response) => response.json())
    .then((data) => {
        if (data.error) {
            console.error(data.error);
            return;
        }

        document.querySelector(".stats-container .stat-card:nth-child(1) h2").textContent = data.toplam_ogrenci || "0";
        document.querySelector(".stats-container .stat-card:nth-child(2) h2").textContent = Math.round(data.ortalama_puan) || "0";

        const basariArtisi = data.basari_artisi;
        document.querySelector(".stats-container .stat-card:nth-child(3) h2").textContent =
        basariArtisi === "Hesaplanamadı" ? "Hesaplanamadı" : `%${basariArtisi}`;
    })
    .catch((error) => console.error("Veri çekme hatası:", error));
});

function updatePerformanceChart(students, classes, previousExams, classAverages) {
    const ctx = document.getElementById('performanceChart').getContext('2d');
    
    if (performanceChart) {
        performanceChart.destroy(); // Yeni bir grafik oluşturmadan önce mevcut grafiği yok et
    }

    const datasets = classes.map(cls => ({
        label: cls,
        data: previousExams.map(exam => classAverages[exam]?.[cls] || 0), // Her sınav ve sınıf için ortalamayı al
        borderColor: getRandomColor(),
        fill: false,
        tension: 0.1
    }));

    performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: previousExams, // Sınav isimleri
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Sınıf Bazlı Performans'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Ortalama Puan'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Deneme İsimleri'
                    }
                }
            }
        }
    });
}

function getRandomColor() {
    const letters = '0123456789ABCDEF';
    let color = '#';
    for (let i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

function populateTable(filteredStudents = students) {
    const tbody = document.querySelector('#studentsTable tbody');
    tbody.innerHTML = '';
    filteredStudents.forEach((student, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${student.ogrenci_no}</td>
            <td>${student.ogrenci_ad_soyad}</td>
            <td>${student.sinif}</td>
            <td>${student.toplam_net}</td>
            <td>${student.toplam_puan}</td>
        `;
        row.onclick = () => showStudentDetail(student);
        tbody.appendChild(row);
    });
}

function createStudentDetailChart(student) {
    const ctx = document.getElementById('studentDetailChart').getContext('2d');
    
    if (studentDetailChart) {
        studentDetailChart.destroy(); // Yeni bir grafik oluşturmadan önce mevcut grafiği yok et
    }

    studentDetailChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Türkçe', 'Matematik', 'Fen', 'Sosyal', 'İngilizce', 'Din Kültürü'],
            datasets: [{
                label: 'Son Deneme Sonuçları Net',
                data: [student.turkce_net, student.matematik_net, student.fen_net, student.tarih_net, student.ingilizce_net, student.din_net],
                backgroundColor: ['#1976d2', '#388e3c', '#f57c00', '#e91e63', '#ffeb3b', '#9c27b0']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Öğrenci Performans Detayları'
                }
            }
        }
    });
}

function showStudentDetail(student) {
    const modal = document.getElementById('studentModal');
    document.getElementById('modalStudentName').textContent = student.ogrenci_ad_soyad;
    document.getElementById('modalClass').textContent = student.sinif;
    document.getElementById('modalStudentNumber').textContent = student.ogrenci_no;
    modal.classList.add('active');
    createStudentDetailChart(student);
}

function closeModal() {
    document.getElementById('studentModal').classList.remove('active');
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('studentSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const filteredStudents = students.filter(student => student.ogrenci_ad_soyad.toLowerCase().includes(searchTerm));
        populateTable(filteredStudents);
    });
    document.getElementById('classFilter').addEventListener('change', function(e) {
        const selectedClass = e.target.value;
        const filteredStudents = selectedClass ? students.filter(student => student.sinif === selectedClass) : students;
        populateTable(filteredStudents);
    });
});

</script>
</div>





<!-- Dashboard Page -->
<div class="page active" id="dashboard-page">
 <div class="dashboard-stats"> 
    <div class="stat-card"> 
        <div class="stat-icon">
            <i class="fas fa-users"></i></div> 
            <div class="stat-info"> 
                <h4>Toplam Öğrenci</h4> 
                <h2 id="total-students">0</h2> </div> </div>
                <div class="stat-card"> 
                    <div class="stat-icon"><i class="fas fa-stream"></i></div> 
                    <div class="stat-info"> <h4>Ortalama Net</h4> 
                        <h2 id="total-exams">0</h2> </div> </div> 
                        <div class="stat-card"> <div class="stat-icon"><i class="fas fa-chart-line"></i>
                        </div> <div class="stat-info"> <h4>Ortalama Puan</h4>
                         <h2 id="avg-score">0</h2> </div> </div> 
                         <div class="stat-card"> <div class="stat-icon"><i class="fas fa-trophy"></i></div> 
                         <div class="stat-info"> <h4>Başarı Oranı</h4> <h2 id="success-rate">0</h2> </div> </div>
                     </div>
                     <div class="dashboard-charts">
                        <div class="chart-container">
                            <h3>Ders Başarı Analizi</h3>
                            <canvas id="subjectChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <h3>Puan Dağılımı</h3>
                            <canvas id="scoreDistChart"></canvas>
                        </div>
                    </div>
                    <div class="recent-activities">
                        <h3>Son Aktiviteler</h3>
                        <div class="activity-list">
                            <!-- Activity items will be dynamically added -->
                        </div>
                    </div>
                </div>
<!-- Other pages will be added dynamically -->
</div>
</div>
</div>
<!-- Modals -->
<div id="add-student-modal" class="modal">
    <div class="modal-content">
        <!-- Modal content will be dynamically added -->
    </div>
</div>
<script src="assets/script.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
<script src="lgsogrencitakip.js"></script>

<!-- Add this script at the end of the body -->
<script>
// Sidebar toggle functionality
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.querySelector('.main-content');

        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
    }



// Add Font Awesome import in head if not already present
    if (!document.querySelector('link[href*="font-awesome"]')) {
        const fontAwesome = document.createElement('link');
        fontAwesome.href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css";
        fontAwesome.rel = "stylesheet";
        document.head.appendChild(fontAwesome);
    }







    document.addEventListener('DOMContentLoaded', function() {
        const dropdown = document.getElementById('exam-dropdown');
        loadExamNames();

        dropdown.addEventListener('change', function() {
            if (this.value) {
                loadStudentData(this.value);
            }
        });
    });

    function loadExamNames() {
        const dropdown = document.getElementById('exam-dropdown');

        fetch('./php/get_exams.php')
        .then(response => response.json())
        .then(data => {
            dropdown.innerHTML = '<option value="">Seçiniz...</option>';
            
            data.forEach(examName => {
                const option = document.createElement('option');
                option.value = examName;
                option.textContent = examName;
                dropdown.appendChild(option);
            });
        })
        .catch(err => {
            console.error('Deneme isimleri yüklenirken hata oluştu:', err);
        });
    }

    function loadStudentData(examName) {
        const tbody = document.querySelector('#studentsTable1 tbody');
        tbody.innerHTML = '<tr><td colspan="6">Yükleniyor...</td></tr>';

        fetch('./php/get_students.php?exam=' + encodeURIComponent(examName))
        .then(response => response.json())
        .then(data => {
            tbody.innerHTML = '';
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6">Bu deneme için veri bulunamadı</td></tr>';
                return;
            }
            
            data.forEach((student, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${student.sira || (index + 1)}</td>
                    <td>${student.ogrenci_no || ''}</td>
                    <td>${student.ogrenci_ad_soyad || ''}</td>
                    <td>${student.sinif || ''}</td>
                    <td>${student.toplam_net || '0'}</td>
                    <td>${student.toplam_puan || '0'}</td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(err => {
            tbody.innerHTML = '<tr><td colspan="6">Veri yüklenirken bir hata oluştu</td></tr>';
            console.error('Veri yüklenirken hata:', err);
        });
    }
</script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

</body>
</html>
