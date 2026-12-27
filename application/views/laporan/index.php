<div class="row">

    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0 font-weight-bold">
                    Total Reservasi
                </p>
                <h5 class="font-weight-bolder mb-0">
                    <?= $total_reservasi; ?>
                </h5>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0 font-weight-bold">
                    Total Pendapatan
                </p>
                <h5 class="font-weight-bolder mb-0">
                    Rp<?= number_format($total_pendapatan, 0, ',', '.'); ?>
                </h5>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0 font-weight-bold">
                    Total Tamu
                </p>
                <h5 class="font-weight-bolder mb-0">
                    <?= $total_tamu; ?>
                </h5>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body p-3">
                <p class="text-sm mb-0 font-weight-bold">
                    Total Kamar
                </p>
                <h5 class="font-weight-bolder mb-0">
                    <?= $total_kamar; ?>
                </h5>
            </div>
        </div>
    </div>

</div>


<!-- RIWAYAT RESERVASI TERBARU -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">

            <div class="card-header pb-0">
                <h6>Riwayat Reservasi Terbaru</h6>
                <p class="text-sm mb-0">
                    Menampilkan maksimal 5 data reservasi terbaru.
                </p>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">

                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Tamu</th>
                                <th>Nama Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($reservasi_terbaru)): ?>
                                <?php $no = 1; foreach ($reservasi_terbaru as $r): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= html_escape($r['nama_tamu']); ?></td>
                                        <td><?= html_escape($r['nama_kamar']); ?></td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($r['tanggal_checkin'])); ?>
                                        </td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($r['tanggal_checkout'])); ?>
                                        </td>
                                        <td>
                                            Rp<?= number_format($r['total_harga'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <?= html_escape($r['status_reservasi']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada data reservasi.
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


<!-- DAFTAR TAMU SEDANG CHECK-IN -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">

            <div class="card-header pb-0">
                <h6>Daftar Tamu Sedang Check-in</h6>
                <p class="text-sm mb-0">
                    Menampilkan tamu yang sedang menginap di Guest House.
                </p>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">

                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Reservasi</th>
                                <th>Nama Tamu</th>
                                <th>Nama Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($tamu_checkin)): ?>
                                <?php $no = 1; foreach ($tamu_checkin as $t): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= html_escape($t['kode_reservasi']); ?></td>
                                        <td><?= html_escape($t['nama_tamu']); ?></td>
                                        <td><?= html_escape($t['nama_kamar']); ?></td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($t['tanggal_checkin'])); ?>
                                        </td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($t['tanggal_checkout'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Tidak ada tamu yang sedang Check-in.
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
