<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    
    <div class="p-4 border-bottom d-flex flex-wrap gap-3 justify-content-between align-items-center bg-white">
        <div>
            <h6 class="fw-bold mb-0">Buat BAST Penghapusan Baru</h6>
            <small class="text-muted">Isi data dokumen dan pilih aset yang akan dihapus</small>
        </div>
        <div class="d-flex gap-2">
            <a href="?pg=penghapusan" class="btn btn-light btn-sm border text-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-save"></i> Simpan BAST
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        
        <div class="p-4 bg-white">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">No. Dokumen</label>
                    <input type="text" class="form-control form-control-sm border bg-light text-muted shadow-none" value="BAST/HPS/2024/003" readonly>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-secondary mb-1">Tanggal Penghapusan</label>
                    <input type="date" class="form-control form-control-sm border shadow-none">
                </div>
                <div class="col-md-6">
                    <label class="small fw-bold text-secondary mb-1">Penanggung Jawab</label>
                    <input type="text" class="form-control form-control-sm border shadow-none" placeholder="Nama Pegawai / Jabatan">
                </div>
                <div class="col-12">
                    <label class="small fw-bold text-secondary mb-1">Keterangan / Alasan Penghapusan</label>
                    <textarea class="form-control form-control-sm border shadow-none" rows="2" placeholder="Contoh: Aset rusak berat akibat banjir..."></textarea>
                </div>
            </div>
        </div>

        <div class="bg-light border-top border-bottom py-2 px-4 d-flex justify-content-between align-items-center">
            <span class="fw-bold small text-secondary text-uppercase">Daftar Aset Yang Dihapus</span>
            
            <button class="btn btn-success btn-sm bg-success bg-opacity-10 text-success border-0 fw-bold" data-bs-toggle="modal" data-bs-target="#modalPilihAset">
                <i class="bi bi-plus-circle me-1"></i> Pilih Aset
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-premium mb-0 align-middle table-hover">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">Kode Aset</th>
                        <th class="py-3 text-uppercase small fw-bold text-secondary">Nama Aset</th>
                        <th class="py-3 text-uppercase small fw-bold text-secondary">Kondisi</th>
                        <th class="py-3 text-uppercase small fw-bold text-secondary">Nilai Buku</th>
                        <th class="text-center pe-4 py-3 text-uppercase small fw-bold text-secondary">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4"> 
                            <span class="fw-bold small text-dark">AST-2021-098</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px;">
                                    <i class="bi bi-laptop"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark fs-6">Laptop Lenovo Thinkpad</span>
                                    <span class="small text-muted" style="font-size: 0.75rem;">Elektronik</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 rounded-pill px-3">Rusak Berat</span>
                        </td>
                        <td class="text-secondary small">Rp 0,-</td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end">
                                <a href="#" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Hapus dari daftar">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-4"> 
                            <span class="fw-bold small text-dark">AST-2019-112</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px;">
                                    <i class="bi bi-printer"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark fs-6">Printer Epson L3110</span>
                                    <span class="small text-muted" style="font-size: 0.75rem;">Elektronik</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 rounded-pill px-3">Rusak Berat</span>
                        </td>
                        <td class="text-secondary small">Rp 150.000,-</td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end">
                                <a href="#" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Hapus dari daftar">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="p-3 border-top d-flex justify-content-end align-items-center bg-white gap-4">
        <div class="text-end">
            <span class="d-block small text-muted">Total Aset Dihapus</span>
            <span class="fw-bold text-dark">2 Item</span>
        </div>
        <div class="text-end me-3">
            <span class="d-block small text-muted">Total Nilai Buku</span>
            <span class="fw-bold text-dark">Rp 150.000,-</span>
        </div>
    </div>
</div>