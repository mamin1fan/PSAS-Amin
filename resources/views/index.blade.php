<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #e9f2ff;
            font-family: "Segoe UI", sans-serif;
        }

        .card {
            border-radius: 14px;
        }

        .btn-primary {
            background-color: #0d6efd;
        }

        .table thead th {
            background: #eef3ff;
            border-bottom: solid 1px #d8e2ff;
        }

        footer {
            padding: 20px;
            text-align: center;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-primary">📦 Daftar Barang</h4>

            <!-- Tombol Tambah -->
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-circle"></i> Tambah Barang
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Barang</th>
                            <th>Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($barangs as $barang)
                        <tr>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit"
                                    data-id="{{ $barang->id }}"
                                    data-kode="{{ $barang->kode_barang }}"
                                    data-nama="{{ $barang->nama_barang }}"
                                    data-harga="{{ $barang->harga }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapus"
                                    data-id="{{ $barang->id }}"
                                    data-nama="{{ $barang->nama_barang }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>


<!-- ===================================================================== -->
<!-- 🟦  MODAL TAMBAH BARANG -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ===================================================================== -->
<!-- 🟧  MODAL EDIT BARANG -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="id" id="edit_id">

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" id="edit_kode" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="edit_nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" id="edit_harga" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-warning">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ===================================================================== -->
<!-- 🔴  MODAL HAPUS BARANG -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formDelete" method="POST">
                @csrf
                @method('DELETE')

                <input type="hidden" name="id" id="hapus_id">

                <div class="modal-body">
                    <p>Yakin ingin menghapus barang <b id="hapus_nama"></b>?</p>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger">Hapus</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ===================================================================== -->
<!-- 🔵 JAVASCRIPT: AUTO ISI MODAL EDIT & HAPUS -->
<!-- ===================================================================== -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    // Modal Edit
    const modalEdit = document.getElementById('modalEdit');
    modalEdit.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');

        document.getElementById('edit_id').value = id;
        document.getElementById('edit_kode').value = button.getAttribute('data-kode');
        document.getElementById('edit_nama').value = button.getAttribute('data-nama');
        document.getElementById('edit_harga').value = button.getAttribute('data-harga');

        // Set form action ke route yang benar
        document.getElementById('formEdit').action = `/barang/update/${id}`;
    });

    // Modal Hapus
    const modalHapus = document.getElementById('modalHapus');
    modalHapus.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');

        document.getElementById('hapus_id').value = id;
        document.getElementById('hapus_nama').textContent = button.getAttribute('data-nama');

        // Set form action ke route yang benar
        document.getElementById('formDelete').action = `/barang/destroy/${id}`;
    });

});
</script>


<!-- ===================================================================== -->
<!-- 🟦 FOOTER COPYRIGHT -->
<!-- ===================================================================== -->
<footer>
    © {{ date('Y') }} PSAS Membuat Web Barang — Dibuat oleh <b>Muhammad Amin</b>.
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
