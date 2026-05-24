<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Activity Selection</title>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Memanggil file CSS dari folder public/css/style.css -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2 class="header-title">Greedy Algorithm (Activity Selection)</h2>
        
        <div class="input-group">
            <input type="text" id="actName" placeholder="Nama Aktivitas" required>
            <input type="number" id="startTime" placeholder="Waktu Mulai" min="0" required>
            <input type="number" id="endTime" placeholder="Waktu Selesai" min="1" required>
            <button class="btn-primary" onclick="addActivity()">+ Tambah</button>
        </div>

        <button class="btn-success" onclick="runActivitySelection()">Jalankan Algoritma di Server</button>
    </div>

    <div class="tables-wrapper">
        <!-- Tabel Input -->
        <div class="card">
            <h3 class="table-title">Data Input (Mentah)</h3>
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
                    <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Belum ada data</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Tabel Hasil -->
        <div class="card" id="resultSection" style="opacity: 0.5; pointer-events: none;">
            <h3 class="table-title">Hasil Algoritma Greedy</h3>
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
                    <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Menunggu proses...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Logika JavaScript -->
<script>
    let activities = [];

    // Merender tabel input
    function renderRawTable() {
        const tbody = document.getElementById('rawTableBody');
        tbody.innerHTML = '';
        
        if (activities.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Belum ada data</td></tr>`;
            return;
        }

        activities.forEach((act, index) => {
            tbody.innerHTML += `
                <tr>
                    <td style="font-weight: 500;">${act.name}</td>
                    <td>${act.start}</td>
                    <td>${act.end}</td>
                    <td style="text-align: center;"><button class="btn-delete" onclick="deleteActivity(${index})">Hapus</button></td>
                </tr>
            `;
        });
    }

    // Menambah aktivitas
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

    // Menghapus aktivitas
    function deleteActivity(index) {
        activities.splice(index, 1);
        renderRawTable();
        resetResultSection();
    }

    // Mereset tampilan hasil saat data mentah diubah
    function resetResultSection() {
        const resultSection = document.getElementById('resultSection');
        resultSection.style.opacity = '0.5';
        document.getElementById('resultTableBody').innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Menunggu proses...</td></tr>`;
    }

    // Mengirim data ke Laravel
    async function runActivitySelection() {
        if (activities.length === 0) {
            alert("Data aktivitas kosong. Silakan tambah data terlebih dahulu.");
            return;
        }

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
                renderResultTable(result.data);
            } else {
                alert("Error dari server: " + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert("Terjadi kesalahan saat menghubungi server Laravel.");
        }
    }

    // Merender tabel hasil dari Laravel
    function renderResultTable(processedData) {
        const resultSection = document.getElementById('resultSection');
        resultSection.style.opacity = '1';
        
        const tbody = document.getElementById('resultTableBody');
        tbody.innerHTML = '';

        processedData.forEach(act => {
            const isSelected = act.status === 'selected';
            const badge = isSelected 
                ? '<span class="badge badge-selected">✔ Diambil</span>' 
                : '<span class="badge badge-rejected">✖ Bentrok</span>';
            
            const rowClass = isSelected ? '' : 'row-rejected';

            tbody.innerHTML += `
                <tr class="${rowClass}">
                    <td style="font-weight: 500;">${act.name}</td>
                    <td>${act.start}</td>
                    <td>${act.end}</td>
                    <td>${badge}</td>
                </tr>
            `;
        });
    }
</script>
</body>
</html>