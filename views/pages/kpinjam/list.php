<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    
    <div class="p-4 border-bottom d-flex flex-wrap gap-3 justify-content-between align-items-center bg-white">
        <div>
            <h6 class="fw-bold mb-0">Data Peminjaman Aset</h6>
            <small class="text-muted">Monitoring barang yang sedang keluar/dipinjam.</small>
        </div>
        <div class="d-flex gap-2">
            <div class="input-group input-group-sm border rounded-2 overflow-hidden" style="width: 250px;">
                <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Cari Peminjam / ID...">
            </div>
            <a href="?pg=peminjaman&fl=tambah" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Pinjam Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle table-hover">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">ID Pinjam</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Peminjam</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Periode Pinjam</th> <th class="py-3 text-uppercase small fw-bold text-secondary">Jml Aset</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Status</th>
                    <th class="text-center pe-4 py-3 text-uppercase small fw-bold text-secondary">Aksi</th>
                </tr>
            </thead>
            <tbody>
                
                <tr>
                    <td class="ps-4"><span class="fw-bold small text-dark">PJ-2310-001</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px; font-size: 0.7rem;">DN</div>
                            <div>
                                <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;">Doni Nugraha</span>
                                <span class="text-muted small" style="font-size: 0.75rem;">Marketing</span>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small" style="width: 50px;">Mulai:</span>
                                <span class="badge bg-light text-dark border border-secondary border-opacity-25 fw-normal">
                                    10 Okt 2023
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small" style="width: 50px;">Sampai:</span>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 fw-normal">
                                    <?php echo date('d M Y'); ?>
                                </span>
                            </div>
                        </div>
                    </td>

                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 rounded-pill px-3">2 Unit</span></td>
                    <td><span class="badge bg-warning text-dark border border-warning border-opacity-25 rounded-pill px-3"><i class="bi bi-clock-history me-1"></i> Dipinjam</span></td>
                    
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?pg=kpinjam&fl=Pengembalian<?php echo date('Y-m-d'); ?>" 
                               class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2" 
                               style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
                               title="Proses Pengembalian">
                                <i class="bi bi-box-arrow-in-down-left me-2"></i>
                            </a>
                            <a href="?pg=kpinjam&fl=cetak" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-printer"></i></a>
                            <a href="?pg=kpinjam&fl=edit" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
                        </div>
                    </td>
                </tr>

                <tr class="bg-light bg-opacity-50">
                    <td class="ps-4"><span class="fw-bold small text-muted">PJ-2310-002</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px; font-size: 0.7rem;">SR</div>
                            <div>
                                <span class="fw-bold text-muted d-block" style="font-size: 0.9rem;">Siti Rahma</span>
                                <span class="text-muted small" style="font-size: 0.75rem;">Keuangan</span>
                            </div>
                        </div>
                    </td>
                    
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small" style="width: 50px;">Status:</span>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 fw-normal">
                                Selesai: 09 Okt 2023
                            </span>
                        </div>
                    </td>

                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 rounded-pill px-3">1 Unit</span></td>
                    <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-3"><i class="bi bi-check-circle-fill me-1"></i> Selesai</span></td>
                    
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?pg=kpinjam&fl=Pengembalian<?php echo date('Y-m-d'); ?>" 
                               class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2" 
                               style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
                               title="Proses Pengembalian">
                                <i class="bi bi-box-arrow-in-down-left me-2"></i>
                            </a>
                            <a href="?pg=kpinjam&fl=cetak" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-printer"></i></a>
                            <a href="?pg=kpinjam&fl=edit" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>