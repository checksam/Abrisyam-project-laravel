<<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jurnal - Aplikasi Mengajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin: 30px auto;
            padding: 30px;
            max-width: 800px;
        }
        
        .app-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .app-title {
            color: #2c3e50;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .btn-custom {
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-warning-custom {
            background: linear-gradient(45deg, #ffa726, #ff9800);
            color: white;
        }
        
        .btn-secondary-custom {
            background: #6c757d;
            color: white;
        }
        
        .form-control-custom {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-container">
            <div class="app-header">
                <h1 class="app-title"><i class="fas fa-edit"></i> Edit Jurnal Mengajar</h1>
                <p class="text-muted">Perbarui detail aktivitas mengajar</p>
            </div>

            <form action="{{ route('jurnal.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_guru" class="form-label"><i class="fas fa-user"></i> Nama Guru</label>
                        <input type="text" class="form-control form-control-custom" id="nama_guru" name="nama_guru" value="{{ $data->nama_guru }}" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="mata_pelajaran" class="form-label"><i class="fas fa-book"></i> Mata Pelajaran</label>
                        <input type="text" class="form-control form-control-custom" id="mata_pelajaran" name="mata_pelajaran" value="{{ $data->mata_pelajaran }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label"><i class="fas fa-calendar"></i> Tanggal</label>
                    <input type="date" class="form-control form-control-custom" id="tanggal" name="tanggal" value="{{ $data->tanggal }}" required>
                </div>

                <div class="mb-4">
                    <label for="kegiatan" class="form-label"><i class="fas fa-tasks"></i> Kegiatan Pembelajaran</label>
                    <textarea class="form-control form-control-custom" id="kegiatan" name="kegiatan" rows="5" required>{{ $data->kegiatan }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning-custom btn-custom">
                        <i class="fas fa-sync-alt"></i> Update Jurnal
                    </button>
                    <a href="{{ route('jurnal.index') }}" class="btn btn-secondary-custom btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>