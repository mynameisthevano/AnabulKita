<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anabul - AnabulKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff5f8;
            color: #555;
        }
        
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 116, 149, 0.15);
        }

        .card-header {
            /* Header Pink Gradasi */
            background: linear-gradient(to right, #ff8fab, #ff7495);
            color: white;
            border-bottom: none;
            padding: 20px;
            font-size: 1.2rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 2px solid #ffeef2;
            padding: 10px 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #ff8fab;
            box-shadow: 0 0 0 4px rgba(255, 143, 171, 0.2);
        }

        .btn-pink {
            background: linear-gradient(to right, #ff8fab, #ff7495);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-pink:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 116, 149, 0.4);
            color: white;
        }

        .form-check-input:checked {
            background-color: #ff7495;
            border-color: #ff7495;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5" style="max-width: 700px;">
    <div class="card">
        <div class="card-header fw-bold text-center">
            ✏️ Edit Data: {{ $hewan->nama }}
        </div>
        <div class="card-body p-4">
            <form action="{{ route('hewan.update', $hewan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold mb-1">Nama Anabul</label>
                        <input type="text" name="nama" class="form-control" value="{{ $hewan->nama }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold mb-1">Jenis</label>
                        <select name="jenis" class="form-select">
                            <option value="Kucing" {{ $hewan->jenis == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                            <option value="Anjing" {{ $hewan->jenis == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                            <option value="Lainnya" {{ $hewan->jenis == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold mb-1">Jenis Kelamin</label>
                        <select name="kelamin" class="form-select" required>
                            <option value="Jantan" {{ $hewan->kelamin == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                            <option value="Betina" {{ $hewan->kelamin == 'Betina' ? 'selected' : '' }}>Betina</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold mb-1">Umur (Bulan)</label>
                        <input type="number" name="umur" class="form-control" value="{{ $hewan->umur }}" required>
                    </div>
                </div>

                <div class="p-3 mb-3 bg-light rounded-4 border border-pink-subtle">
                    <div class="row">
                        <div class="col-md-6 border-end">
                            <label class="fw-bold mb-2" style="color:#ff7495;">Status Vaksin</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="vaksin" value="Sudah" {{ $hewan->vaksin == 'Sudah' ? 'checked' : '' }}>
                                <label class="form-check-label text-success fw-bold">Sudah</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="vaksin" value="Belum" {{ $hewan->vaksin == 'Belum' ? 'checked' : '' }}>
                                <label class="form-check-label text-muted fw-bold">Belum</label>
                            </div>
                        </div>
                        <div class="col-md-6 ps-4">
                            <label class="fw-bold mb-2" style="color:#ff7495;">Status Steril</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="steril" value="Sudah" {{ $hewan->steril == 'Sudah' ? 'checked' : '' }}>
                                <label class="form-check-label text-success fw-bold">Sudah</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="steril" value="Belum" {{ $hewan->steril == 'Belum' ? 'checked' : '' }}>
                                <label class="form-check-label text-muted fw-bold">Belum</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold mb-1">Cerita / Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ $hewan->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-success mb-1">Nomor WhatsApp</label>
                    <input type="number" name="no_hp" class="form-control border-success" value="{{ $hewan->no_hp }}" required>
                </div>

                <div class="mb-4 p-2 border rounded-4 bg-white">
                    <label class="fw-bold mb-2 d-block">Foto Saat Ini:</label>
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('storage/foto-hewan/' . $hewan->foto) }}" width="80" height="80" class="rounded-3 object-fit-cover me-3 border">
                        <div class="w-100">
                            <label class="small text-muted mb-1">Ganti Foto (Opsional)</label>
                            <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-pink shadow-sm">Simpan Perubahan</button>
                    <a href="{{ route('hewan.index') }}" class="btn btn-outline-secondary border-0 rounded-pill">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>