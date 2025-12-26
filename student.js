// DOM yüklendiğinde çalışacak kod
document.addEventListener('DOMContentLoaded', function() {
    // Elementleri seç
    const dropdown = document.getElementById('exam-dropdown');
    const loading = document.getElementById('loading');
    const error = document.getElementById('error');
    
    // Deneme isimlerini yükle
    loadExamNames();
    
    // Dropdown değişim eventi
    dropdown.addEventListener('change', function() {
        if (this.value) {
            loadStudentData(this.value);
        }
    });
});

// Deneme isimlerini yükle
function loadExamNames() {
    const dropdown = document.getElementById('exam-dropdown');
    const error = document.getElementById('error');
    
    fetch('get_exams.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                error.textContent = data.error;
                error.style.display = 'block';
                return;
            }
            
            // Mevcut seçenekleri temizle
            dropdown.innerHTML = '<option value="">Seçiniz...</option>';
            
            // Yeni seçenekleri ekle
            data.forEach(examName => {
                const option = document.createElement('option');
                option.value = examName;
                option.textContent = examName;
                dropdown.appendChild(option);
            });
        })
        .catch(err => {
            error.textContent = 'Deneme isimleri yüklenirken hata oluştu: ' + err.message;
            error.style.display = 'block';
        });
}

// Öğrenci verilerini yükle
function loadStudentData(examName) {
    const tbody = document.querySelector('#studentsTable1 tbody');
    const loading = document.getElementById('loading');
    const error = document.getElementById('error');
    
    // Yükleme göstergesini göster
    loading.style.display = 'block';
    error.style.display = 'none';
    tbody.innerHTML = '';
    
    fetch('get_students.php?exam=' + encodeURIComponent(examName))
        .then(response => response.json())
        .then(data => {
            loading.style.display = 'none';
            
            if (data.error) {
                error.textContent = data.error;
                error.style.display = 'block';
                return;
            }
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6">Bu deneme için veri bulunamadı</td></tr>';
                return;
            }
            
            // Verileri tabloya ekle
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
            loading.style.display = 'none';
            error.textContent = 'Veri yüklenirken hata oluştu: ' + err.message;
            error.style.display = 'block';
        });
}
