<div style="
    background:#fffdf9;
    padding:50px 8% 70px;
    min-height:600px;
">

    <a href="<?= base_url('index.php/home#kamar'); ?>"
       style="
            color:#a77d5d;
            text-decoration:none;
            font-size:14px;
            display:inline-block;
            margin-bottom:25px;
       ">
        ← Kembali ke Pilihan Kamar
    </a>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
        gap:45px;
        align-items:center;
        max-width:1150px;
        margin:auto;
    ">

        <!-- FOTO KAMAR -->
        <div>
            <?php if (!empty($kamar['foto'])): ?>
                <img
                    src="<?= base_url('assets/uploads/kamar/' . html_escape($kamar['foto'])); ?>"
                    alt="<?= html_escape($kamar['nama_tipe']); ?>"
                    style="
                        width:100%;
                        height:420px;
                        object-fit:cover;
                        border-radius:18px;
                        box-shadow:0 8px 25px rgba(80,60,40,0.10);
                    "
                >
            <?php else: ?>
                <div style="
                    height:420px;
                    background:#eee5da;
                    border-radius:18px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    color:#8b6b52;
                ">
                    Foto kamar belum tersedia
                </div>
            <?php endif; ?>
        </div>

        <!-- INFORMASI KAMAR -->
        <div style="padding:10px 0;">

            <p style="
                color:#a77d5d;
                letter-spacing:3px;
                font-size:12px;
                font-weight:600;
                margin-bottom:12px;
            ">
                PURI KELAPA GUEST HOUSE
            </p>

            <h1 style="
                color:#8b6b52;
                font-family:'Playfair Display',serif;
                font-size:38px;
                margin-bottom:20px;
            ">
                <?= html_escape($kamar['nama_tipe']); ?>
            </h1>

            <p style="
                color:#75685e;
                line-height:1.9;
                font-size:14px;
                margin-bottom:25px;
            ">
                <?= html_escape($kamar['deskripsi']); ?>
            </p>

            <div style="
                border-top:1px solid #eadfd3;
                border-bottom:1px solid #eadfd3;
                padding:20px 0;
            ">

                <h4 style="color:#8b6b52; margin-bottom:12px;">
                    Fasilitas Kamar
                </h4>

                <p style="
                    color:#75685e;
                    line-height:1.9;
                    font-size:14px;
                    margin:0;
                ">
                    <?= nl2br(html_escape($kamar['fasilitas'])); ?>
                </p>

            </div>

            <div style="margin-top:25px;">

                <p style="
                    color:#a77d5d;
                    font-size:13px;
                    margin-bottom:5px;
                ">
                    Harga per malam
                </p>

                <h2 style="
                    color:#8b6b52;
                    font-size:27px;
                    margin:0;
                ">
                    Rp <?= number_format($kamar['harga'], 0, ',', '.'); ?>
                </h2>

                <p style="
                    color:#75685e;
                    font-size:14px;
                    margin-top:15px;
                ">
                    <strong><?= (int)$jumlah_tersedia; ?> unit tersedia</strong>
                </p>

            </div>

            <a href="<?= base_url('index.php/home#booking'); ?>"
               style="
                    display:inline-block;
                    background:#a77d5d;
                    color:white;
                    padding:14px 32px;
                    border-radius:30px;
                    text-decoration:none;
                    margin-top:15px;
                    font-size:14px;
                    transition:0.3s;
               ">
                Pesan Kamar
            </a>

        </div>

    </div>

</div>
