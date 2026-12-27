
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<?php
$folder_bukti = 'assets/uploads/pembayaran/';
?>

<!-- FORM TAMBAH / EDIT PEMBAYARAN -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">

            <div class="card-header pb-0">
                <h6>
                    <?= isset($edit_pembayaran) ? 'Edit Pembayaran' : 'Tambah Pembayaran'; ?>
                </h6>
            </div>

            <div class="card-body">

                <form action="<?= isset($edit_pembayaran)
                    ? site_url('pembayaran/update/'.$edit_pembayaran['id'])
                    : site_url('pembayaran/store'); ?>"
                    method="post">

                    <!-- RESERVASI -->
                    <div class="form-group">
                        <label>Reservasi</label>

                        <select name="reservasi_id" class="form-control" required>
                            <option value="">-- Pilih Reservasi --</option>

                            <?php foreach ($reservasi as $r): ?>
                                <option value="<?= $r['id']; ?>"
                                    <?= isset($edit_pembayaran) && $edit_pembayaran['reservasi_id'] == $r['id'] ? 'selected' : ''; ?>>

                                    Reservasi #<?= $r['id']; ?> -
                                    <?= date('d-m-Y', strtotime($r['tanggal_checkin'])); ?>
                                    s/d
                                    <?= date('d-m-Y', strtotime($r['tanggal_checkout'])); ?>

                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- TANGGAL -->
                    <div class="form-group">
                        <label>Tanggal Pembayaran</label>

                        <input type="date"
                            name="tanggal_pembayaran"
                            class="form-control"
                            value="<?= isset($edit_pembayaran)
                                ? $edit_pembayaran['tanggal_pembayaran']
                                : date('Y-m-d'); ?>"
                            required>
                    </div>

                    <!-- JUMLAH -->
                    <div class="form-group">
                        <label>Jumlah Pembayaran (Rp)</label>

                        <input type="number"
                            name="jumlah_pembayaran"
                            class="form-control"
                            min="1"
                            step="0.01"
                            value="<?= isset($edit_pembayaran)
                                ? $edit_pembayaran['jumlah_pembayaran']
                                : ''; ?>"
                            required>
                    </div>

                    <!-- METODE -->
                    <div class="form-group">
                        <label>Metode Pembayaran</label>

                        <select name="metode_pembayaran"
                            class="form-control"
                            required>

                            <option value="">-- Pilih Metode --</option>

                            <?php
                            $metode = array(
                                'Transfer Bank',
                                'Tunai',
                                'QRIS'
                            );

                            foreach ($metode as $m):
                            ?>
                                <option value="<?= $m; ?>"
                                    <?= isset($edit_pembayaran) && $edit_pembayaran['metode_pembayaran'] == $m ? 'selected' : ''; ?>>

                                    <?= $m; ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- BUKTI TRANSFER -->
                    <?php if (isset($edit_pembayaran)): ?>

                        <div class="form-group mt-3">

                            <label>Bukti Pembayaran dari Tamu</label>

                            <?php if (!empty($edit_pembayaran['bukti_pembayaran'])): ?>

                                <div class="mt-2">

                                    <a href="<?= base_url($folder_bukti . rawurlencode($edit_pembayaran['bukti_pembayaran'])); ?>"
                                        target="_blank">

                                        <img
                                            src="<?= base_url($folder_bukti . rawurlencode($edit_pembayaran['bukti_pembayaran'])); ?>"
                                            alt="Bukti Pembayaran"
                                            style="
                                                max-width: 300px;
                                                max-height: 300px;
                                                object-fit: contain;
                                                border-radius: 10px;
                                                border: 1px solid #ddd;
                                                padding: 5px;
                                            ">

                                    </a>

                                    <p class="text-sm text-secondary mt-2">
                                        Klik gambar untuk melihat bukti pembayaran ukuran penuh.
                                    </p>

                                </div>

                            <?php else: ?>

                                <p class="text-secondary mt-2">
                                    Belum ada bukti transfer yang diunggah.
                                </p>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                    <!-- STATUS -->
                    <div class="form-group">
                        <label>Status Pembayaran</label>

                        <select name="status_pembayaran"
                            class="form-control"
                            required>

                            <option value="">-- Pilih Status --</option>

                            <?php
                            $status = array(
                                'Menunggu',
                                'Menunggu verifikasi',
                                'Berhasil',
                                'Gagal',
                                'Ditolak'
                            );

                            foreach ($status as $s):
                            ?>
                                <option value="<?= $s; ?>"
                                    <?= isset($edit_pembayaran) && $edit_pembayaran['status_pembayaran'] == $s ? 'selected' : ''; ?>>

                                    <?= $s; ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- TOMBOL -->
                    <button type="submit" class="btn bg-gradient-primary">
                        <?= isset($edit_pembayaran)
                            ? 'Simpan Perubahan'
                            : 'Tambah Pembayaran'; ?>
                    </button>

                    <?php if (isset($edit_pembayaran)): ?>

                        <a href="<?= site_url('pembayaran'); ?>"
                            class="btn btn-secondary">
                            Batal
                        </a>

                    <?php endif; ?>

                </form>

            </div>
        </div>
    </div>
</div>


<!-- TABEL DATA PEMBAYARAN -->
<div class="row">
    <div class="col-12">

        <div class="card">

            <div class="card-header pb-0">
                <h6>Data Pembayaran</h6>
            </div>

            <div class="card-body px-0 pt-0 pb-2">

                <div class="table-responsive p-3">

                    <table class="table align-items-center mb-0">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Reservasi</th>
                                <th>Nama Tamu</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Jumlah Pembayaran</th>
                                <th>Metode</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($pembayaran)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($pembayaran as $p): ?>

                                    <tr>

                                        <td><?= $no++; ?></td>

                                        <td>
                                            #<?= $p['kode_reservasi']; ?>
                                        </td>

                                        <td>
                                            <?= html_escape($p['nama_tamu']); ?>
                                        </td>

                                        <td>
                                            <?= date('d-m-Y', strtotime($p['tanggal_pembayaran'])); ?>
                                        </td>

                                        <td>
                                            Rp<?= number_format($p['jumlah_pembayaran'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= html_escape($p['metode_pembayaran']); ?>
                                        </td>

                                        <!-- BUKTI -->
                                        <td>

                                            <?php if (!empty($p['bukti_pembayaran'])): ?>

                                                <a href="<?= base_url($folder_bukti . rawurlencode($p['bukti_pembayaran'])); ?>"
                                                    target="_blank"
                                                    class="btn btn-info btn-sm">

                                                    Lihat Bukti

                                                </a>

                                            <?php else: ?>

                                                <span class="text-secondary">
                                                    -
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <?= html_escape($p['status_pembayaran']); ?>
                                        </td>

                                        <!-- AKSI -->
                                        <td>

                                            <a href="<?= site_url('pembayaran/index/'.$p['id']); ?>"
                                                class="btn btn-warning btn-sm">

                                                Edit

                                            </a>

                                            <a href="<?= site_url('pembayaran/delete/'.$p['id']); ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus pembayaran ini?')">

                                                Hapus

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="text-center">
                                        Belum ada data pembayaran.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
