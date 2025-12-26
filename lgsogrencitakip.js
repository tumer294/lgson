class Navigation {
    constructor() {
        this.pages = document.querySelectorAll('.page');
        this.navLinks = document.querySelectorAll('.nav-links li');
        this.initNavigation();
    }

    initNavigation() {
        this.navLinks.forEach(link => {
            link.addEventListener('click', () => {
                const pageId = link.getAttribute('data-page');
                this.showPage(pageId);
                this.updateActiveLink(link);
            });
        });
    }

    showPage(pageId) {
        this.pages.forEach(page => page.classList.remove('active'));
        this.navLinks.forEach(link => link.classList.remove('active'));

        const targetPage = document.getElementById(pageId);
        const targetLink = document.querySelector(`[data-page="${pageId}"]`);

        if (targetPage && targetLink) {
            targetPage.classList.add('active');
            targetLink.classList.add('active');
        }
    }

    updateActiveLink(activeLink) {
        this.navLinks.forEach(link => link.classList.remove('active'));
        activeLink.classList.add('active');
    }
}
async function fetchData(tableId) {
    try {
        const response = await fetch('fetch_data.php');
        const data = await response.json();

        // Öğrenciler tablosunu doldur
        const tableBody = document.querySelector(`#${tableId} tbody`);
        tableBody.innerHTML = ''; // Mevcut satırları temizle

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${row.sira}</td>
                <td>${row.ogrenci_no}</td>
                <td>${row.ogrenci_ad_soyad}</td>
                <td>${row.sinif}</td>
                <td>${row.toplam_net}</td>
                <td>${row.toplam_puan}</td>
            `;
            tableBody.appendChild(tr);
        });
    } catch (error) {
        console.error('Veri çekme hatası:', error);
    }
}

// İlk tablo için verileri çek
fetchData('studentsTable1');

// İkinci tablo için verileri çek
fetchData('studentsTable2');



document.addEventListener("DOMContentLoaded", function () {
    const examDropdown = document.getElementById("exam-dropdown");

    examDropdown.addEventListener("change", function () {
        const selectedExam = examDropdown.value;

        if (!selectedExam) {
            alert("Lütfen bir deneme seçin!");
            return;
        }

        fetch(`fetch-exam-data.php?exam=${encodeURIComponent(selectedExam)}`)
            .then((response) => {
                if (!response.ok) {
                    throw new Error("Veri çekilemedi: " + response.status);
                }
                return response.json();
            })
            .then((data) => {
                if (data.error) {
                    console.error("Hata:", data.error);
                    alert("Veriler alınamadı: " + data.error);
                    return;
                }

                // Stat kartlarını güncelle
                document.getElementById("total-examss").textContent = data.toplam_deneme || "0";
                document.getElementById("total-students").textContent = data.toplam_ogrenci || "0";
                document.getElementById("participation-rate").textContent = data.katilim_orani || "0";
                document.getElementById("average-success").textContent = data.ortalama_basari || "0";
            })
            .catch((error) => {
                console.error("Veri çekme hatası:", error);
                alert("Veriler alınırken bir hata oluştu.");
            });
    });
});




// Function to fetch exam names from database and populate dropdown
function loadExamNames() {
    fetch('fetch_exam_names.php')
        .then(response => response.json())
        .then(data => {
            const dropdown = document.getElementById('exam-dropdown');
            dropdown.innerHTML = ''; // Clear existing options
            
            data.forEach(examName => {
                const option = document.createElement('option');
                option.value = examName;
                option.textContent = examName;
                dropdown.appendChild(option);
            });
            
            // Load initial data
            updatePage();
        })
        .catch(error => console.error('Error:', error));
}




// Deneme listesini yükleme
function loadExams() {
    fetch('fetch.php')
        .then(response => response.json())
        .then(data => {
            const dropdown = document.getElementById('exam-dropdown');
            data.forEach(examName => {
                const option = document.createElement('option');
                option.value = examName;
                option.textContent = examName;
                dropdown.appendChild(option);
            });
        })
        .catch(error => console.error('Hata:', error));
}



document.addEventListener('DOMContentLoaded', function () {
    const examDropdown = document.getElementById('exam-dropdown');

    // Deneme seçimi değiştiğinde tetiklenir
    examDropdown.addEventListener('change', function () {
        const selectedExam = examDropdown.value;

        if (!selectedExam) {
            alert("Lütfen bir deneme seçin.");
            return;
        }

        // Fetch işlemi
        fetch(`fetch_stats.php?exam=${encodeURIComponent(selectedExam)}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Hata:', data.error);
                    alert('Hata: ' + data.error);
                    return;
                }

                // Verileri DOM'a yaz
                document.getElementById('success-rates').textContent = (data.success_rate ?? '0') + '%';
                document.getElementById('success-improvement').textContent = 
                    (data.success_improvement >= 0 ? '+' : '') + (data.success_improvement ?? '0') + '%';
            })
            .catch(error => {
                console.error('Hata:', error);
            });
    });

  
});

function getChangeIcon(degisim_yonu, puan_farki) {
    switch (degisim_yonu) {
        case 'yükseliş':
            return `<span style="color: green;"><span style="color: green;">⬆️</span> (+${puan_farki.toFixed(2)})</span>`;
        case 'düşüş':
            return `<span style="color: red;"><span style="color: red;">⬇️</span> (${puan_farki.toFixed(2)})</span>`;
        case 'sabit':
            return `<span style="color: blue;"><span style="color: blue;">➡️</span></span>`;
        case 'ilk':
            return '<span style="color: gold;"><span style="color: gold;">⭐</span></span>';
        default:
            return '<span style="color: grey;">-</span>';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const examDropdown = document.getElementById('exam-dropdown');
    const classFilter = document.getElementById('rankingClassFilter');
    const rankingsTable = document.getElementById('rankingsTable');
    
function getChangeIcon(degisim_yonu, puan_farki) {
    switch (degisim_yonu) {
        case 'yükseliş':
            return `<span class="green"><span class="icon">⬆️</span> (+${puan_farki.toFixed(2)})</span>`;
        case 'düşüş':
            return `<span class="red"><span class="icon">⬇️</span> (${puan_farki.toFixed(2)})</span>`;
        case 'sabit':
            return `<span class="blue"><span class="icon">➡️</span></span>`;
        case 'ilk':
            return `<span class="gold"><span class="icon">⭐</span></span>`;
        default:
            return '<span class="grey">-</span>';
    }
}
    
    function loadClassNames(selectedExam) {
        if (!selectedExam) {
            classFilter.innerHTML = '<option value="">Tüm Sınıflar</option>';
            return;
        }
        
        fetch(`get_class_names.php?exam=${encodeURIComponent(selectedExam)}`)
            .then(response => response.json())
            .then(classes => {
                classFilter.innerHTML = '<option value="">Tüm Sınıflar</option>';
                classes.forEach(className => {
                    const option = document.createElement('option');
                    option.value = className;
                    option.textContent = className;
                    classFilter.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading class names:', error);
                classFilter.innerHTML = '<option value="">Tüm Sınıflar</option>';
            });
    }
    
    function loadRankings() {
        const selectedExam = examDropdown.value;
        const selectedClass = classFilter.value;
        
        if (!selectedExam) {
            const tbody = rankingsTable.querySelector('tbody');
            tbody.innerHTML = '';
            return;
        }
        
        fetch(`fetch_rankings.php?exam=${encodeURIComponent(selectedExam)}&class=${encodeURIComponent(selectedClass)}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Server error:', data.error);
                    return;
                }
                
                const tbody = rankingsTable.querySelector('tbody');
                tbody.innerHTML = '';
                
                data.forEach(student => {
                    const row = document.createElement('tr');
                    const changeDisplay = getChangeIcon(student.degisim_yonu, student.puan_farki);
                    
                    row.innerHTML = `
                        <td>${student.id || ''}</td>
                        <td>${student.sira || ''}</td>
                        <td>${student.ogrenci_no || ''}</td>
                        <td>${student.ogrenci_ad_soyad || ''}</td>
                        <td>${changeDisplay}</td>
                        <td>${student.sinif || ''}</td>
                        <td>${student.toplam_net ?? ''}</td>
                        <td>${student.toplam_puan ?? ''}</td></td>
                        <td>${student.toplam_dogru ?? ''}</td>
                        <td>${student.toplam_yanlis ?? ''}</td>
                        <td>${student.turkce_dogru ?? ''}</td>
                        <td>${student.turkce_yanlis ?? ''}</td>
                        <td>${student.turkce_net ?? ''}</td>
                        <td>${student.tarih_dogru ?? ''}</td>
                        <td>${student.tarih_yanlis ?? ''}</td>
                        <td>${student.tarih_net ?? ''}</td>
                        <td>${student.din_dogru ?? ''}</td>
                        <td>${student.din_yanlis ?? ''}</td>
                        <td>${student.din_net ?? ''}</td>
                        <td>${student.ingilizce_dogru ?? ''}</td>
                        <td>${student.ingilizce_yanlis ?? ''}</td>
                        <td>${student.ingilizce_net ?? ''}</td>
                        <td>${student.matematik_dogru ?? ''}</td>
                        <td>${student.matematik_yanlis ?? ''}</td>
                        <td>${student.matematik_net ?? ''}</td>
                        <td>${student.fen_dogru ?? ''}</td>
                        <td>${student.fen_yanlis ?? ''}</td>
                        <td>${student.fen_net ?? ''}</td>`;
                    
                    tbody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error loading rankings:', error);
                const tbody = rankingsTable.querySelector('tbody');
                tbody.innerHTML = '<tr><td colspan="29" class="text-center">Veriler yüklenirken bir hata oluştu.</td></tr>';
            });
    }
    
    // Load exam names when page loads
    fetch('get_exam_names.php')
        .then(response => response.json())
        .then(examNames => {
            examDropdown.innerHTML = '<option value="">Seçiniz...</option>';
            examNames.forEach(exam => {
                const option = document.createElement('option');
                option.value = exam;
                option.textContent = exam;
                examDropdown.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error loading exam names:', error);
            examDropdown.innerHTML = '<option value="">Seçiniz...</option>';
        });
    
    // Event Listeners
    examDropdown.addEventListener('change', function() {
        loadClassNames(this.value);
        loadRankings();
    });
    
    classFilter.addEventListener('change', loadRankings);
    
    // Sorting functionality
    document.querySelectorAll('#rankingsTable th').forEach(headerCell => {
        headerCell.addEventListener('click', () => {
            const tableBody = rankingsTable.querySelector('tbody');
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            const columnIndex = headerCell.cellIndex;
            
            const sortedRows = rows.sort((rowA, rowB) => {
                const cellA = rowA.cells[columnIndex].textContent;
                const cellB = rowB.cells[columnIndex].textContent;
                
                if (!isNaN(cellA) && !isNaN(cellB)) {
                    return parseFloat(cellA) - parseFloat(cellB);
                }
                return cellA.localeCompare(cellB);
            });
            
            tableBody.innerHTML = '';
            sortedRows.forEach(row => tableBody.appendChild(row));
        });
    });
    
    if (!examDropdown || !classFilter || !rankingsTable) {
        console.error('Required elements not found in the document');
    }
});



// İstatistikleri güncelleme*
function updateStats(examName) {
    fetch(`fetch-stats.php?exam=${encodeURIComponent(examName)}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Hata:', data.error);
                return;
            }
            
            // ID'lere göre istatistikleri güncelle
            document.getElementById('total-students').textContent = data.toplam_ogrenci;
            document.getElementById('total-exams').textContent = data.ortalama_net;  // Değişti: artık ortalama neti gösteriyor
            document.getElementById('avg-score').textContent = data.ortalama_puan;
            document.getElementById('success-rate').textContent = `%${data.basari_orani}`;
        })
        .catch(error => console.error('Hata:', error));
}

// Event listener'ları ayarlama
document.addEventListener('DOMContentLoaded', () => {
    loadExams();
    
    document.getElementById('exam-dropdown').addEventListener('change', (e) => {
        if (e.target.value) {
            updateStats(e.target.value);
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const examDropdown = document.getElementById("exam-dropdown");

    fetch("exam-names.php")
        .then((response) => response.json())
        .then((data) => {
            if (data.error) {
                console.error(data.error);
                return;
            }
            data.forEach((exam) => {
                const option = document.createElement("option");
                option.value = exam;
                option.textContent = exam;
                examDropdown.appendChild(option);
            });
        })
        .catch((error) => console.error("Dropdown yükleme hatası:", error));
});


// Function to update the page with selected exam data
function updatePage() {
    const selectedExam = document.getElementById('exam-dropdown').value;
    
    fetch(`fetch.php?exam=${encodeURIComponent(selectedExam)}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#studentsTable1 tbody');
            tbody.innerHTML = ''; // Clear existing rows
            
            data.forEach(student => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${student.sira}</td>
                    <td>${student.ogrenci_no}</td>
                    <td>${student.ogrenci_ad_soyad}</td>
                    <td>${student.sinif}</td>
                    <td>${student.toplam_net}</td>
                    <td>${student.toplam_puan}</td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => console.error('Error:', error));
}

// Add event listener for dropdown change
document.getElementById('exam-dropdown').addEventListener('change', updatePage);

// Load exam names when page loads
document.addEventListener('DOMContentLoaded', loadExamNames);




function updatePage() {
    const selectedExam = document.getElementById('exam-dropdown').value;
    // Sayfayı seçilen denemeye göre güncelle
    fetchData(selectedExam);
}

async function fetchData(exam) {
    try {
        const response = await fetch(`fetch_data.php?exam=${exam}`);
        const data = await response.json();

        // Öğrenciler tablosunu doldur
        const tableBody = document.querySelector('#studentsTable1 tbody');
        tableBody.innerHTML = ''; // Mevcut satırları temizle

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${row.sira}</td>
                <td>${row.ogrenci_no}</td>
                <td>${row.ogrenci_ad_soyad}</td>
                <td>${row.sinif}</td>
                <td>${row.toplam_net}</td>
                <td>${row.toplam_puan}</td>
            `;
            tableBody.appendChild(tr);
        });

        // Diğer tablo için de aynı işlemi tekrarla
        const tableBody2 = document.querySelector('#studentsTable2 tbody');
        tableBody2.innerHTML = ''; // Mevcut satırları temizle

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${row.sira}</td>
                <td>${row.ogrenci_no}</td>
                <td>${row.ogrenci_ad_soyad}</td>
                <td>${row.sinif}</td>
                <td>${row.toplam_net}</td>
                <td>${row.toplam_puan}</td>
            `;
            tableBody2.appendChild(tr);
        });
    } catch (error) {
        console.error('Veri çekme hatası:', error);
    }
}

// Sayfa yüklendiğinde varsayılan denemeyi yükle
document.addEventListener('DOMContentLoaded', () => {
    fetchData('deneme1');
});


// Sayfa yüklendiğinde verileri çek
document.addEventListener('DOMContentLoaded', fetchData);


// Initialize navigation when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const navigation = new Navigation();
});
// Tema Yönetimi


// Yan Menü Gezinme
const menuItems = document.querySelectorAll('.menu-items li');
const pages = document.querySelectorAll('.page');

menuItems.forEach(item => {
    item.addEventListener('click', () => {
        // Tüm öğelerden 'active' sınıfını kaldır
        menuItems.forEach(i => i.classList.remove('active'));
        // Tıklanan öğeye 'active' sınıfını ekle
        item.classList.add('active');        
        // İlgili sayfayı göster
        const pageName = item.getAttribute('data-page');
        showPage(pageName);
    });
});

function showPage(pageName) {
    pages.forEach(page => {
        page.classList.remove('active');
        if (page.id === `${pageName}-page`) {
            page.classList.add('active');
        }
    });
}







// Grafikler
// Deneme seçimi değiştiğinde grafik verilerini güncelle
document.getElementById('exam-dropdown').addEventListener('change', function() {
    const deneme = this.value; // Seçilen deneme
    if (deneme) {
        fetchAllChartData(deneme);
    }
});

function fetchAllChartData(denemeAdi) {
    fetch('fetchAllChartData.php?deneme=' + encodeURIComponent(denemeAdi))
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Hata:', data.error);
                return;
            }

            // Grafik verilerini güncelle
            updateSubjectChart(data.subjectData);
            updateScoreDistChart(data.scoreDistData);
        })
        .catch(error => {
            console.error('Hata:', error);
        });
}

function updateSubjectChart(subjectData) {
    const chartData = [
        subjectData.turkce_net || 0,
        subjectData.matematik_net || 0,
        subjectData.fen_net || 0,
        subjectData.sosyal_net || 0,
        subjectData.ingilizce_net || 0,
        subjectData.din_net || 0
    ];

    // Mevcut grafiği güncelle
    if (window.subjectChart) {
        window.subjectChart.data.datasets[0].data = chartData;
        window.subjectChart.update();
    }
}

function updateScoreDistChart(scoreDistData) {
    const chartData = [
        scoreDistData['450+'] || 0,
        scoreDistData['400-450'] || 0,
        scoreDistData['350-400'] || 0,
        scoreDistData['300-350'] || 0,
        scoreDistData['<300'] || 0
    ];

    // Mevcut grafiği güncelle
    if (window.scoreDistChart) {
        window.scoreDistChart.data.datasets[0].data = chartData;
        window.scoreDistChart.update();
    }
}

function initializeCharts() {
    // Ders Başarı Grafiği
    const subjectCtx = document.getElementById('subjectChart').getContext('2d');
    window.subjectChart = new Chart(subjectCtx, {
        type: 'bar',
        data: {
            labels: ['Türkçe', 'Matematik', 'Fen', 'Sosyal', 'İngilizce', 'Din'],
            datasets: [{
                label: 'Ortalama Net',
                data: [],
                backgroundColor: '#4f46e5'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });

    // Puan Dağılımı Grafiği
    const scoreCtx = document.getElementById('scoreDistChart').getContext('2d');
    window.scoreDistChart = new Chart(scoreCtx, {
        type: 'doughnut',
        data: {
            labels: ['450+', '400-450', '350-400', '300-350', '<300'],
            datasets: [{
                data: [],
                backgroundColor: [
                    '#22c55e',
                    '#4f46e5',
                    '#eab308',
                    '#f97316',
                    '#ef4444'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });
}









// Veritabanı İşlemleri
class Database {
    constructor() {
        this.db = null;
        this.initDatabase();
    }

    async initDatabase() {
        try {
            this.db = await openDatabase('LGSTracker', '1.0', 'LGS Tracking System', 2 * 1024 * 1024);
            this.createTables();
        } catch (error) {
            console.error('Database initialization failed:', error);
        }
    }

    createTables() {
        this.db.transaction(tx => {
            // Öğrenciler tablosu
            tx.executeSql(`
                CREATE TABLE IF NOT EXISTS students (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT,
                    number TEXT UNIQUE,
                    class TEXT
                )
            `);
            // Sınav sonuçları tablosu
            tx.executeSql(`
                CREATE TABLE IF NOT EXISTS exam_results (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    student_id INTEGER,
                    exam_date DATE,
                    turkce REAL,
                    matematik REAL,
                    fen REAL,
                    sosyal REAL,
                    ingilizce REAL,
                    din REAL,
                    FOREIGN KEY (student_id) REFERENCES students(id)
                )
            `);
        });
    }

    async addStudent(student) {
        return new Promise((resolve, reject) => {
            this.db.transaction(tx => {
                tx.executeSql(
                    'INSERT INTO students (name, number, class) VALUES (?, ?, ?)',
                    [student.name, student.number, student.class],
                    (_, result) => resolve(result.insertId),
                    (_, error) => reject(error)
                );
            });
        });
    }

    async addExamResult(result) {
        return new Promise((resolve, reject) => {
            this.db.transaction(tx => {
                tx.executeSql(
                    `INSERT INTO exam_results 
                    (student_id, exam_date, turkce, matematik, fen, sosyal, ingilizce, din) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)`,
                    [result.studentId, result.date, result.turkce, result.matematik, 
                     result.fen, result.sosyal, result.ingilizce, result.din],
                    (_, result) => resolve(result.insertId),
                    (_, error) => reject(error)
                );
            });
        });
    }

    async getStudentResults(studentId) {
        return new Promise((resolve, reject) => {
            this.db.transaction(tx => {
                tx.executeSql(
                    `SELECT * FROM exam_results WHERE student_id = ? ORDER BY exam_date DESC`,
                    [studentId],
                    (_, { rows }) => resolve(Array.from(rows)),
                    (_, error) => reject(error)
                );
            });
        });
    }
}

// Yedekleme Sistemi
class BackupSystem {
    constructor(database) {
        this.database = database;
    }

    async createBackup() {
        try {
            const data = await this.getAllData();
            const backupData = JSON.stringify(data);
            const blob = new Blob([backupData], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `lgs_backup_${new Date().toISOString()}.json`;
            a.click();
            URL.revokeObjectURL(url);
        } catch (error) {
            console.error('Backup failed:', error);
            throw error;
        }
    }

    async getAllData() {
        return new Promise((resolve, reject) => {
            this.database.db.transaction(tx => {
                Promise.all([
                    this.getTableData(tx, 'students'),
                    this.getTableData(tx, 'exam_results')
                ]).then(([students, examResults]) => {
                    resolve({
                        students,
                        examResults,
                        timestamp: new Date().toISOString()
                    });
                }).catch(reject);
            });
        });
    }

    async getTableData(tx, tableName) {
        return new Promise((resolve, reject) => {
            tx.executeSql(
                `SELECT * FROM ${tableName}`,
                [],
                (_, { rows }) => resolve(Array.from(rows)),
                (_, error) => reject(error)
            );
        });
    }
}

// UI Bileşenleri
class UIManager {
    constructor(database) {
        this.database = database;
        this.initializeEventListeners();
    }

    initializeEventListeners() {
        // Öğrenci Ekleme Formu
        const addStudentForm = document.getElementById('add-student-form');
        if (addStudentForm) {
            addStudentForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(addStudentForm);
                const student = {
                    name: formData.get('name'),
                    number: formData.get('number'),
                    class: formData.get('class')
                };
                await this.database.addStudent(student);
                this.refreshStudentList();
            });
        }

        // Sınav Sonucu Ekleme Formu
        const addExamForm = document.getElementById('add-exam-form');
        if (addExamForm) {
            addExamForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(addExamForm);
                const examResult = {
                    studentId: formData.get('student_id'),
                    date: formData.get('exam_date'),
                    turkce: parseFloat(formData.get('turkce')),
                    matematik: parseFloat(formData.get('matematik')),
                    fen: parseFloat(formData.get('fen')),
                    sosyal: parseFloat(formData.get('sosyal')),
                    ingilizce: parseFloat(formData.get('ingilizce')),
                    din: parseFloat(formData.get('din'))
                };
                await this.database.addExamResult(examResult);
                this.refreshExamResults();
            });
        }
    }

    calculateScore(nets) {
        const weights = {
            turkce: 4,
            matematik: 4,
            fen: 4,
            sosyal: 1,
            ingilizce: 1,
            din: 1
        };
        return Object.entries(nets).reduce((total, [subject, net]) => {
            return total + (net * weights[subject] * 5);
        }, 0);
    }

    async refreshStudentList() {
        const studentList = document.getElementById('student-list');
        if (!studentList) return;
        const students = await this.database.getAllStudents();
        studentList.innerHTML = students.map(student => `
                       <div class="student-card">
                <h3>${student.name}</h3>
                <p>Öğrenci No: ${student.number}</p>
                <p>Sınıf: ${student.class}</p>
                <button onclick="showStudentDetails(${student.id})">Detaylar</button>
            </div>
        `).join('');
    }

    async refreshExamResults() {
        const examResultsContainer = document.getElementById('exam-results');
        if (!examResultsContainer) return;
        const studentId = document.getElementById('student-details').getAttribute('data-student-id');
        const examResults = await this.database.getStudentResults(studentId);
        examResultsContainer.innerHTML = examResults.map(result => `
            <div class="exam-result">
                <p>Sınav Tarihi: ${result.exam_date}</p>
                <p>Türkçe: ${result.turkce}</p>
                <p>Matematik: ${result.matematik}</p>
                <p>Fen: ${result.fen}</p>
                <p>Sosyal: ${result.sosyal}</p>
                <p>İngilizce: ${result.ingilizce}</p>
                <p>Din: ${result.din}</p>
                <p>Puan: ${this.calculateScore(result)}</p>
            </div>
        `).join('');
    }
}

// Uygulama Başlatma
document.addEventListener('DOMContentLoaded', async () => {
    const db = new Database();
    const backupSystem = new BackupSystem(db);
    const uiManager = new UIManager(db);
    initializeCharts();
    
    // Yedekleme butonunu başlatma
    const backupBtn = document.getElementById('backup-btn');
    if (backupBtn) {
        backupBtn.addEventListener('click', () => backupSystem.createBackup());
    }
});
// lgsogrencitakip.js dosyasına ekleyin
document.querySelectorAll('.menu-items li').forEach(item => {
    item.addEventListener('click', function() {
        // Aktif sayfayı kaldır
        document.querySelector('.page.active').classList.remove('active');
        
        // Yeni sayfayı göster
        const pageId = this.getAttribute('data-page') + '-page';
        document.getElementById(pageId).classList.add('active');
        
        // Menü aktif durumunu güncelle
        document.querySelector('.menu-items li.active').classList.remove('active');
        this.classList.add('active');
    });
});
// Sayfa geçişlerini yönetecek fonksiyon
document.addEventListener('DOMContentLoaded', function() {
    // Tüm menü öğelerini seç
    const menuItems = document.querySelectorAll('.menu-items li');
    
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            // Aktif sayfayı kaldır
            document.querySelector('.page.active')?.classList.remove('active');
            
            // Menüdeki aktif class'ı kaldır
            document.querySelector('.menu-items li.active')?.classList.remove('active');
            
            // Tıklanan menü öğesini aktif yap
            this.classList.add('active');
            
            // İlgili sayfayı göster
            const pageId = this.getAttribute('data-page') + '-page';
            const targetPage = document.getElementById(pageId);
            if(targetPage) {
                targetPage.classList.add('active');
            }
        });
    });
});

// Öğrenciler sayfası yüklendiğinde gerekli işlemleri yap
function initStudentsPage() {
    if(document.getElementById('students-page').classList.contains('active')) {
        // Öğrenciler sayfası fonksiyonlarını çağır
        populateTable();
        createPerformanceChart();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.menu-items li');
    const contentArea = document.getElementById('content-area');

    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            const targetPage = this.getAttribute('data-page');

            // Sayfa içeriğini yükle
            loadPage(targetPage);

            // Aktif sınıfları güncelle
            menuItems.forEach(menuItem => {
                menuItem.classList.remove('active');
            });
            this.classList.add('active');
        });
    });

    function loadPage(page) {
        let xhr = new XMLHttpRequest();
        xhr.open('GET', page + '.html', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                contentArea.innerHTML = xhr.responseText;

                // Sayfa yüklendikten sonra JavaScript fonksiyonlarını yeniden bağla
                if (page === 'exams') {
                    setupExamPage();
                }
            }
        };
        xhr.send();
    }

    function setupExamPage() {
        const addExamButton = document.getElementById('add-exam-button');
        const examList = document.getElementById('exam-list');

        addExamButton.addEventListener('click', function() {
            const examName = prompt('Deneme adını girin:');
            if (examName) {
                const examItem = document.createElement('div');
                examItem.classList.add('exam-item');
                examItem.innerText = examName;
                examItem.addEventListener('click', function() {
                    alert(examName + ' sonuçlarını göster');
                });
                examList.appendChild(examItem);
            }
        });
    }
});

