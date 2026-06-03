<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Optimasi Penjadwalan Ruang Kelas</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <div class="card header-card">
        <h2 class="header-title"><i class="fa-solid fa-calendar-check text-icon"></i> Optimasi Penjadwalan Ruang Kelas</h2>
        
        <div class="input-group">
            <div class="input-wrapper">
                <i class="fa-solid fa-book input-icon"></i>
                <input type="text" id="actName" placeholder="Mata Kuliah" required>
            </div>
            <div class="input-wrapper">
                <i class="fa-regular fa-clock input-icon"></i>
                <input type="number" id="startTime" placeholder="Mulai" min="0" required>
            </div>
            <div class="input-wrapper">
                <i class="fa-solid fa-stopwatch input-icon"></i>
                <input type="number" id="endTime" placeholder="Selesai" min="1" required>
            </div>
            <button class="btn-primary" onclick="addActivity()"><i class="fa-solid fa-plus"></i> Tambah</button>
        </div>

        <button class="btn-success" onclick="runActivitySelection()"><i class="fa-solid fa-microchip"></i> Jalankan Algoritma di Server</button>
    </div>

    <div class="tables-wrapper">
        <div class="card table-card input-card">
            <h3 class="table-title"><i class="fa-solid fa-inbox"></i> Data Input (Mentah)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Aktivitas</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="rawTableBody">
                    </tbody>
            </table>
        </div>

        <div class="card table-card result-card" id="resultSection" style="opacity: 0.6; filter: grayscale(80%); transition: all 0.4s;">
            <h3 class="table-title result-title"><i class="fa-solid fa-wand-magic-sparkles"></i> Hasil Algoritma Greedy</h3>
            <table>
                <thead>
                    <tr>
                        <th>Aktivitas</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="resultTableBody">
                    <tr><td colspan="4" style="text-align: center; color: var(--text-muted); padding: 20px;"><i class="fa-solid fa-hourglass-half fa-spin"></i> Menunggu proses...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    let activities = [
        { name: 'Struktur Data', start: 1, end: 4 },
        { name: 'Kalkulus', start: 3, end: 5 },
        { name: 'Aljabar Linear', start: 1, end: 6 },
        { name: 'Fisika Dasar', start: 5, end: 7 },
        { name: 'Bahasa Inggris', start: 3, end: 9 },
        { name: 'Sistem Operasi', start: 5, end: 9 },
        { name: 'Jaringan Komputer', start: 6, end: 10 },
        { name: 'Basis Data', start: 8, end: 11 },
        { name: 'Kecerdasan Buatan', start: 8, end: 12 },
        { name: 'Etika Profesi', start: 2, end: 14 }
    ];

    window.onload = () => renderRawTable();

    function renderRawTable() {
        const tbody = document.getElementById('rawTableBody');
        tbody.innerHTML = '';
        
        if (activities.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted);"><i class="fa-regular fa-folder-open"></i> Belum ada data</td></tr>`;
            return;
        }

        activities.forEach((act, index) => {
            tbody.innerHTML += `
                <tr class="table-row">
                    <td style="font-weight: 600; color: var(--text-main);">${act.name}</td>
                    <td><span class="time-box">${act.start}</span></td>
                    <td><span class="time-box">${act.end}</span></td>
                    <td style="text-align: center;"><button class="btn-delete" onclick="deleteActivity(${index})"><i class="fa-solid fa-trash"></i></button></td>
                </tr>
            `;
        });
    }

    function addActivity() {
        const name = document.getElementById('actName').value;
        const start = parseInt(document.getElementById('startTime').value);
        const end = parseInt(document.getElementById('endTime').value);

        if (!name || isNaN(start) || isNaN(end) || start >= end) {
            alert("Input tidak valid! Pastikan waktu selesai lebih besar dari waktu mulai."); 
            return;
        }

        activities.push({ name, start, end });
        renderRawTable();
        resetResultSection();
        
        document.getElementById('actName').value = '';
        document.getElementById('startTime').value = '';
        document.getElementById('endTime').value = '';
        document.getElementById('actName').focus();
    }

    function deleteActivity(index) {
        activities.splice(index, 1);
        renderRawTable();
        resetResultSection();
    }

    function resetResultSection() {
        const resultSection = document.getElementById('resultSection');
        resultSection.style.opacity = '0.6';
        resultSection.style.filter = 'grayscale(80%)';
        document.getElementById('resultTableBody').innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted); padding: 20px;"><i class="fa-solid fa-hourglass-half fa-spin"></i> Menunggu proses...</td></tr>`;
    }

    async function runActivitySelection() {
        if (activities.length === 0) {
            alert("Data aktivitas kosong. Silakan tambah data terlebih dahulu.");
            return;
        }

        // Efek loading pada tombol
        const btn = document.querySelector('.btn-success');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
        btn.style.opacity = '0.8';

        try {
            const response = await fetch('/process', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ activities: activities })
            });

            const result = await response.json();
            
            if (result.status === 'success') {
                setTimeout(() => {
                    renderResultTable(result.data);
                    btn.innerHTML = originalText;
                    btn.style.opacity = '1';
                }, 400); // Sedikit delay agar animasi loading terlihat natural
            }
        } catch (error) {
            console.error('Error:', error);
            alert("Terjadi kesalahan saat menghubungi server Laravel.");
            btn.innerHTML = originalText;
            btn.style.opacity = '1';
        }
    }

    function renderResultTable(processedData) {
        const resultSection = document.getElementById('resultSection');
        resultSection.style.opacity = '1';
        resultSection.style.filter = 'grayscale(0%)';
        
        const tbody = document.getElementById('resultTableBody');
        tbody.innerHTML = '';

        processedData.forEach(act => {
            const isSelected = act.status === 'selected';
            const badge = isSelected 
                ? '<span class="badge badge-selected"><i class="fa-solid fa-check"></i> Diambil</span>' 
                : '<span class="badge badge-rejected"><i class="fa-solid fa-xmark"></i> Bentrok</span>';
            
            const rowClass = isSelected ? 'table-row selected-row' : 'table-row rejected-row';

            tbody.innerHTML += `
                <tr class="${rowClass}">
                    <td style="font-weight: 600;">${act.name}</td>
                    <td><span class="time-box">${act.start}</span></td>
                    <td><span class="time-box">${act.end}</span></td>
                    <td>${badge}</td>
                </tr>
            `;
        });
    }
</script>
</body>
</html>