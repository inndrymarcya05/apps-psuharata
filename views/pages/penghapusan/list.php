<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    
    <div class="p-4 border-bottom d-flex flex-wrap gap-3 justify-content-between align-items-center bg-white">
        <div>
            <h6 class="fw-bold mb-0">Daftar BAST Penghapusan</h6>
            <small class="text-muted">Kelola berita acara serah terima penghapusan aset</small>
        </div>
        <div class="d-flex gap-2">
            <div class="input-group input-group-sm border rounded-2 overflow-hidden" style="width: 250px;">
                <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Cari No. BAST...">
            </div>
            <a href="?pg=penghapusan&fl=tambah" class="btn btn-primary btn-sm d-flex align-items-center gap-1"> 
                <i class="bi bi-plus-lg"></i> Buat BAST
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle table-hover">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">No. BAST</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Tanggal</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Keterangan Penghapusan</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Jml Aset</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Status</th>
                    <th class="text-center pe-4 py-3 text-uppercase small fw-bold text-secondary">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="ps-4"> 
                        <span class="fw-bold small text-dark">BAST/HPS/2024/001</span>
                    </td>
                    <td>
                        <span class="small text-secondary">20 Feb 2024</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px;">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark fs-6">Penghapusan Laptop Rusak</span>
                                <span class="small text-muted" style="font-size: 0.75rem;">Gudang Utama</span>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary small">5 Unit</td>
                    <td>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-3">Selesai</span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?pg=penghapusan&fl=edit" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Edit BAST">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="?pg=penghapusan&fl=cetak" target="_blank" class="btn btn-sm text-info bg-info bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Cetak BAST">
                                <i class="bi bi-printer"></i>
                            </a>
                            <a href="?pg=penghapusan&fl=hapus" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Hapus BAST">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="ps-4"> 
                        <span class="fw-bold small text-dark">BAST/HPS/2024/002</span>
                    </td>
                    <td>
                        <span class="small text-secondary">22 Feb 2024</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width:32px; height:32px;">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark fs-6">Pemusnahan Kursi Lama</span>
                                <span class="small text-muted" style="font-size: 0.75rem;">Lobby Depan</span>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary small">12 Unit</td>
                    <td>
                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-10 rounded-pill px-3">Draft</span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?pg=penghapusan&fl=edit" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
                             <a href="?pg=penghapusan&fl=cetak" target="_blank" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-printer"></i></a>
                            <a href="?pg=penghapusan&fl=hapus" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-trash"></i></a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
        <span class="text-muted small ms-2">Menampilkan 2 Data BAST</span>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link border-0 bg-transparent" href="#">Prev</a></li>
                <li class="page-item active"><a class="page-link border rounded-2" href="#">1</a></li>
                <li class="page-item"><a class="page-link border-0 bg-transparent" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>