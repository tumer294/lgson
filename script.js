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

async function fetchData() {
    try {
        const response = await fetch('fetch_data.php');
        const data = await response.json();

        // Öğrenciler tablosunu doldur
        const tableBody = document.querySelector('#studentsTable tbody');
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


// Sayfa yüklendiğinde verileri çek
document.addEventListener('DOMContentLoaded', fetchData);


// Initialize navigation when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const navigation = new Navigation();
});
// Tema Yönetimi
const themeToggle = document.getElementById('theme-toggle');
let isDarkMode = false;

themeToggle.addEventListener('click', () => {
    isDarkMode = !isDarkMode;
    document.body.setAttribute('data-theme', isDarkMode ? 'dark' : 'light');
    themeToggle.innerHTML = isDarkMode ? 
        '<i class="fas fa-sun"></i>' : 
        '<i class="fas fa-moon"></i>';
});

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
function initializeCharts() {
    // Ders Başarı Grafiği
    const subjectCtx = document.getElementById('subjectChart').getContext('2d');
    new Chart(subjectCtx, {
        type: 'bar',
        data: {
            labels: ['Türkçe', 'Matematik', 'Fen', 'Sosyal', 'İngilizce', 'Din'],
            datasets: [{
                label: 'Ortalama Net',
                data: [16.5, 15.8, 16.2, 7.8, 8.2, 7.5],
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
    new Chart(scoreCtx, {
        type: 'doughnut',
        data: {
            labels: ['450+', '400-450', '350-400', '300-350', '<300'],
            datasets: [{
                data: [15, 30, 25, 20, 10],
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






// Add this to your existing script section
document.addEventListener('DOMContentLoaded', async function() {
  // Fetch dashboard stats
  async function updateDashboardStats() {
    const response = await fetch('http://localhost:3000/api/dashboard/stats');
    const stats = await response.json();
    
    document.querySelector('#total-students').textContent = stats.total_students;
    document.querySelector('#total-exams').textContent = stats.total_exams;
    document.querySelector('#average-score').textContent = stats.average_score.toFixed(1);
  }

  // Fetch and display students
  async function loadStudents(classFilter = '') {
    const response = await fetch(`http://localhost:3000/api/students?class=${classFilter}`);
    const students = await response.json();
    populateTable(students);
  }
// HTML form elementinin üstüne API_URL tanımı ekleyelim
const API_URL = window.location.hostname === 'localhost' 
    ? 'http://localhost:3000/api' 
    : '/api';

document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const uploadStatus = document.getElementById('uploadResult');
    
    // Upload başladığında kullanıcıya bilgi ver
    uploadStatus.innerText = 'Dosya yükleniyor...';
    
    try {
        const response = await fetch(`${API_URL}/backup/upload`, {
            method: 'POST',
            body: formData,
            // CORS ayarlarını ekle
            credentials: 'same-origin',
            mode: 'cors'
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        uploadStatus.innerText = result.message || 'Dosya başarıyla yüklendi';
        uploadStatus.style.color = 'green';
        
    } catch (error) {
        console.error('Upload error:', error);
        uploadStatus.innerText = `Yükleme başarısız: ${error.message}`;
        uploadStatus.style.color = 'red';
    }
});


  // Handle backup download
  document.querySelector('#exportExcel').addEventListener('click', async function() {
    window.location.href = 'http://localhost:3000/api/backup/download';
  });

  // Initialize data
  updateDashboardStats();
  loadStudents();
  
  // Update filters
  document.querySelector('#classFilter').addEventListener('change', function(e) {
    loadStudents(e.target.value);
  });

  // Add student form handler
  document.querySelector('#addStudent').addEventListener('click', async function() {
    const name = prompt('Öğrenci Adı:');
    const className = prompt('Sınıf:');
    const number = prompt('Numara:');
    
    if (name && className && number) {
      try {
        await fetch('http://localhost:3000/api/students', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name, class: className, number })
        });
        loadStudents(); // Refresh list
      } catch (error) {
        alert('Öğrenci eklenemedi: ' + error.message);
      }
    }
  });
});