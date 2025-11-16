<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekomendasi Jurusan - {{ $siswa->nama_lengkap }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1F2937;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #6B7280;
            margin: 5px 0;
        }
        .student-info {
            background: #F3F4F6;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background: #3B82F6;
            color: white;
            padding: 8px 12px;
            border-radius: 3px;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .recommendation-item {
            margin-bottom: 15px;
            padding: 12px;
            border-left: 4px solid #3B82F6;
            background: #F8FAFC;
        }
        .ranking {
            font-weight: bold;
            color: #3B82F6;
            font-size: 16px;
        }
        .jurusan-name {
            font-weight: bold;
            color: #1F2937;
            font-size: 14px;
        }
        .score {
            background: #10B981;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
            float: right;
        }
        .description {
            color: #6B7280;
            font-size: 12px;
            margin: 5px 0;
        }
        .reason {
            color: #3B82F6;
            font-size: 12px;
            font-style: italic;
        }
        .mata-pelajaran {
            margin-top: 8px;
        }
        .mata-pelajaran span {
            background: #E5E7EB;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            margin-right: 5px;
            display: inline-block;
            margin-bottom: 3px;
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .comparison-table th,
        .comparison-table td {
            border: 1px solid #D1D5DB;
            padding: 6px;
            text-align: left;
        }
        .comparison-table th {
            background: #F3F4F6;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #E5E7EB;
            color: #6B7280;
            font-size: 10px;
        }
        .method-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .cf-badge { background: #DBEAFE; color: #1E40AF; }
        .cbf-badge { background: #D1FAE5; color: #065F46; }
        .hybrid-badge { background: #EDE9FE; color: #5B21B6; }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>HASIL REKOMENDASI JURUSAN</h1>
        <p>Sistem Rekomendasi Jurusan - SMKN 1 Toraja Utara</p>
        <p>Dicetak pada: {{ $tanggal }} pukul {{ $waktu }}</p>
    </div>

    <!-- Student Information -->
    <div class="student-info">
        <table width="100%">
            <tr>
                <td width="50%"><strong>Nama Siswa:</strong> {{ $siswa->nama_lengkap }}</td>
                <td width="50%"><strong>NISN:</strong> {{ $siswa->nisn }}</td>
            </tr>
            <tr>
                <td><strong>Asal Sekolah:</strong> {{ $siswa->asal_sekolah }}</td>
                <td><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td><strong>No. HP:</strong> {{ $siswa->no_hp }}</td>
                <td><strong>Email:</strong> {{ auth()->user()->email }}</td>
            </tr>
        </table>
    </div>

    <!-- Hybrid Recommendations -->
    <div class="section">
        <div class="section-title">
            REKOMENDASI HYBRID (TERBAIK) - Kombinasi CF + CBF
        </div>
        
        @foreach($hybridRekomendasi as $rekomendasi)
        <div class="recommendation-item">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 8px;">
                <div>
                    <span class="ranking">#{{ $rekomendasi->ranking }}</span>
                    <span class="jurusan-name">{{ $rekomendasi->jurusan->nama_jurusan }} ({{ $rekomendasi->jurusan->kode_jurusan }})</span>
                </div>
                <span class="score">{{ number_format($rekomendasi->skor * 100, 1) }}% Match</span>
            </div>
            
            <div class="description">
                {{ $rekomendasi->jurusan->deskripsi }}
            </div>
            
            <div class="reason">
                <strong>Alasan:</strong> {{ $rekomendasi->alasan }}
            </div>
            
            <div class="mata-pelajaran">
                <strong>Mata Pelajaran Utama:</strong><br>
                @foreach($rekomendasi->jurusan->mata_pelajaran_utama as $mapel)
                <span>{{ $mapel }}</span>
                @endforeach
            </div>
            
            @if($rekomendasi->jurusan->prospek_kerja)
            <div class="mata-pelajaran" style="margin-top: 5px;">
                <strong>Prospek Kerja:</strong><br>
                @foreach(array_slice($rekomendasi->jurusan->prospek_kerja, 0, 3) as $prospek)
                <span>{{ $prospek }}</span>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Comparison Section -->
    <div class="section">
        <div class="section-title">
            PERBANDINGAN METODE REKOMENDASI
        </div>
        
        <table class="comparison-table">
            <thead>
                <tr>
                    <th width="5%">Rank</th>
                    <th width="35%">Jurusan</th>
                    <th width="15%">Hybrid</th>
                    <th width="15%">CF</th>
                    <th width="15%">CBF</th>
                    <th width="15%">Metode Terbaik</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $allJurusan = collect();
                    
                    // Collect all unique jurusan from all methods
                    foreach ($hybridRekomendasi as $rec) {
                        $allJurusan->put($rec->jurusan_id, [
                            'jurusan' => $rec->jurusan,
                            'hybrid' => $rec->skor,
                            'cf' => 0,
                            'cbf' => 0
                        ]);
                    }
                    
                    // Add CF scores
                    foreach ($cfRekomendasi as $rec) {
                        if ($allJurusan->has($rec->jurusan_id)) {
                            $allJurusan[$rec->jurusan_id]['cf'] = $rec->skor;
                        }
                    }
                    
                    // Add CBF scores
                    foreach ($cbfRekomendasi as $rec) {
                        if ($allJurusan->has($rec->jurusan_id)) {
                            $allJurusan[$rec->jurusan_id]['cbf'] = $rec->skor;
                        }
                    }
                @endphp
                
                @foreach($allJurusan as $jurusanData)
                @php
                    $scores = [
                        'hybrid' => $jurusanData['hybrid'],
                        'cf' => $jurusanData['cf'],
                        'cbf' => $jurusanData['cbf']
                    ];
                    $bestMethod = array_search(max($scores), $scores);
                    $methodColors = [
                        'hybrid' => 'hybrid-badge',
                        'cf' => 'cf-badge',
                        'cbf' => 'cbf-badge'
                    ];
                    $methodLabels = [
                        'hybrid' => 'HYBRID',
                        'cf' => 'CF',
                        'cbf' => 'CBF'
                    ];
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $jurusanData['jurusan']->nama_jurusan }}</td>
                    <td style="text-align: center;">{{ number_format($jurusanData['hybrid'] * 100, 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($jurusanData['cf'] * 100, 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($jurusanData['cbf'] * 100, 1) }}%</td>
                    <td style="text-align: center;">
                        <span class="method-badge {{ $methodColors[$bestMethod] }}">
                            {{ $methodLabels[$bestMethod] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Method Details -->
    <div class="page-break"></div>
    
    <!-- CF Recommendations -->
    <div class="section">
        <div class="section-title">
            COLLABORATIVE FILTERING (CF) RECOMMENDATIONS
        </div>
        <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">
            Berbasis similaritas dengan pengguna lain yang memiliki profil serupa
        </p>
        
        @foreach($cfRekomendasi as $rekomendasi)
        <div class="recommendation-item" style="border-left-color: #3B82F6;">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 5px;">
                <div>
                    <span class="ranking">#{{ $rekomendasi->ranking }}</span>
                    <span class="jurusan-name">{{ $rekomendasi->jurusan->nama_jurusan }}</span>
                </div>
                <span class="score" style="background: #3B82F6;">{{ number_format($rekomendasi->skor * 100, 1) }}%</span>
            </div>
            <div class="reason" style="font-size: 11px;">
                {{ $rekomendasi->alasan }}
            </div>
        </div>
        @endforeach
    </div>

    <!-- CBF Recommendations -->
    <div class="section">
        <div class="section-title">
            CONTENT-BASED FILTERING (CBF) RECOMMENDATIONS
        </div>
        <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">
            Berbasis kecocokan profil individu dengan karakteristik jurusan
        </p>
        
        @foreach($cbfRekomendasi as $rekomendasi)
        <div class="recommendation-item" style="border-left-color: #10B981;">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 5px;">
                <div>
                    <span class="ranking">#{{ $rekomendasi->ranking }}</span>
                    <span class="jurusan-name">{{ $rekomendasi->jurusan->nama_jurusan }}</span>
                </div>
                <span class="score" style="background: #10B981;">{{ number_format($rekomendasi->skor * 100, 1) }}%</span>
            </div>
            <div class="reason" style="font-size: 11px;">
                {{ $rekomendasi->alasan }}
            </div>
        </div>
        @endforeach
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Rekomendasi Jurusan SMKN 1 Toraja Utara</p>
        <p>Hasil rekomendasi bersifat sebagai panduan dan pertimbangan dalam memilih jurusan</p>
        <p>© {{ date('Y') }} SMKN 1 Toraja Utara - All Rights Reserved</p>
    </div>
</body>
</html>