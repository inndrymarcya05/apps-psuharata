<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="p-4 border-bottom bg-success bg-opacity-10 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-success">Proses Pengembalian Aset</h6>
            <small class="text-muted">Verifikasi kondisi barang sebelum menyelesaikan peminjaman.</small>
        </div>
        <span class="badge bg-white text-success border border-success border-opacity-25 px-3 py-2">ID: PJ-2310-001</span>
    </div>

    <div class="card-body p-4">
        <div class="alert alert-light border d-flex gap-5 mb-4">
            <div>
                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Peminjam</small>
                <span class="fw-bold text-dark">Doni Nugraha</span>
            </div>
            <div>
                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Tgl Pinjam</small>
                <span class="fw-bold text-dark">10 Okt 2023</span>
            </div>
            <div>
                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Tgl Kembali (Aktual)</small>
                <span class="fw-bold text-success"><?php echo date('d M Y'); ?> (Hari ini)</span>
            </div>
        </div>

        <h6 class="fw-bold small text-secondary mb-3 text-uppercase">Ceklis Barang Kembali</h6>
        
        <div class="table-responsive border rounded-3 mb-4">
            <table class="table table-premium mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-2 text-secondary small">Barang</th>
                        <th class="py-2 text-secondary small">Kondisi Awal</th>
                        <th class="py-2 text-secondary small" style="width: 200px;">Kondisi Akhir</th>
                        <th class="py-2 text-secondary small text-center">Konfirmasi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4">
                            <span class="d-block fw-bold text-dark">Laptop Lenovo Thinkpad</span>
                            <small class="text-muted font-monospace">LP-IT-001</small>
                        </td>
                        <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill">Baik</span></td>
                        <td>
                            <select class="form-select form-select-sm border shadow-none">
                                <option value="Baik" selected>Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                                <option value="Hilang">Hilang</option>
                            </select>
                        </td>
                        <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input shadow-none" type="checkbox" checked>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-4">
                            <span class="d-block fw-bold text-dark">Mouse Logitech</span>
                            <small class="text-muted font-monospace">MS-IT-022</small>
                        </td>
                        <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill">Baik</span></td>
                        <td>
                            <select class="form-select form-select-sm border shadow-none">
                                <option value="Baik" selected>Baik</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </td>
                        <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                                <input class="form-check-input shadow-none" type="checkbox" checked>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Catatan Pengembalian (Opsional)</label>
            <textarea class="form-control border shadow-none" rows="2" placeholder="Misal: Mouse agak macet, Kabel charger tergores..."></textarea>
        </div>
    </div>

    <div class="p-3 border-top d-flex justify-content-end gap-2 bg-light">
        <a href="?pg=kpinjam&fl=list" class="btn btn-light border bg-white text-secondary btn-sm px-4 fw-bold">Batal</a>
        <a href="?pg=kpinjam&fl=cetak" class="btn btn-success btn-sm px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i> Selesaikan & Cetak Bukti
        </a >
    </div>
</div>