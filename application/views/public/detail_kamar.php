<?php
$foto_galeri = !empty($fotos) ? $fotos : array();

if (empty($foto_galeri) && !empty($kamar['foto'])) {
    $foto_galeri[] = array('foto' => $kamar['foto']);
}
?>

<style>
    .detail-container {
        padding: 45px 8% 80px;
        background: #fffdf9;
        min-height: 80vh;
    }

    .detail-back {
        color: #a77d5d;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
    }

    .detail-layout {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 35px;
        align-items: start;
        margin-top: 30px;
    }

    .gallery-wrapper {
        min-width: 0;
    }

    .gallery-list {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding-bottom: 12px;
        scroll-snap-type: x mandatory;
    }

    .gallery-list img {
        width: 100%;
        min-width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 15px;
        scroll-snap-align: start;
    }

    .room-info {
        background: #f8f5f2;
        padding: 30px;
        border-radius: 16px;
    }

    .room-info h1 {
        color: #8b6b52;
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .room-info p {
        color: #75685e;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        line-height: 1.9;
    }

    .room-price {
        color: #a77d5d;
        font-family: 'Poppins', sans-serif;
        font-size: 25px;
        font-weight: 600;
        margin-top: 20px;
    }

    .room-button {
        display: block;
        text-align: center;
        background: #a77d5d;
        color: white;
        padding: 13px 20px;
        border-radius: 30px;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        margin-top: 22px;
        transition: 0.3s;
    }

    .room-button:hover {
        background: #8b6b52;
        color: white;
    }

    .room-about {
        margin-top: 30px;
    }

    .room-about h2 {
        color: #8b6b52;
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .detail-container {
            padding: 30px 5% 60px;
        }

        .detail-layout {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .gallery-list img {
            height: 280px;
        }

        .room-info {
            padding: 23px;
        }

        .room-info h1 {
            font-size: 27px;
        }
    }
</style>

<section class="detail-container">

    <a href="<?= base_url('index.php/home#kamar'); ?>" class="detail-back">
        ← Kembali ke Pilihan Kamar
    </a>

    <div class="detail-layout">

        <!-- KOLOM KIRI: GALERI FOTO -->
        <div class="gallery-wrapper">

            <div class="gallery-list">

                <?php if (!empty($foto_galeri)): ?>

                    <?php foreach ($foto_galeri as $foto): ?>

                        <img
                            src="<?= base_url('assets/uploads/kamar/' . html_escape($foto['foto'])); ?>"
                            alt="<?= html_escape($kamar['nama_kamar']); ?>"
                        >

                    <?php endforeach; ?>

                <?php else: ?>

                    <div style="
                        width: 100%;
                        height: 350px;
                        background: #eee5dc;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #8b6b52;
                        border-radius: 15px;
                        font-family: 'Poppins', sans-serif;
                    ">
                        Foto kamar belum tersedia.
                    </div>

                <?php endif; ?>

            </div>

            <p style="
                color: #a77d5d;
                font-family: 'Poppins', sans-serif;
                font-size: 11px;
                margin-top: 5px;
            ">
                Geser foto ke samping untuk melihat foto lainnya.
            </p>

        </div>

        <div class="room-info">

            <p style="
                color: #a77d5d;
                font-size: 11px;
                letter-spacing: 3px;
                font-weight: 600;
                margin-bottom: 12px;
            ">
                ROOM DETAILS
            </p>

            <h1>
                <?= html_escape($kamar['nama_kamar']); ?>
            </h1>

            <p>
                <?= html_escape($kamar['tipe_kamar']); ?>
            </p>

            <div style="
                height: 1px;
                background: #e5d9ce;
                margin: 20px 0;
            "></div>

            <p style="
                font-weight: 600;
                color: #8b6b52;
                margin-bottom: 8px;
            ">
                Fasilitas Kamar
            </p>

            <p>
                <?= nl2br(html_escape($kamar['fasilitas'])); ?>
            </p>

            <div style="
                height: 1px;
                background: #e5d9ce;
                margin: 20px 0;
            "></div>

            <p style="margin-bottom: 5px;">
                Harga menginap
            </p>

            <div class="room-price">
                Rp <?= number_format($kamar['harga'], 0, ',', '.'); ?>
                <span style="
                    font-size: 13px;
                    font-weight: 400;
                    color: #75685e;
                ">
                    / malam
                </span>
            </div>

            <p style="margin-top: 15px;">
                Status:
                <strong><?= html_escape($kamar['status']); ?></strong>
            </p>

            <?php if (strtolower(trim($kamar['status'])) == 'tersedia'): ?>

                <a href="<?= base_url('index.php/home#booking'); ?>" class="room-button">
                    Pesan Kamar
                </a>

            <?php else: ?>

                <div style="
                    background: #eee5dc;
                    color: #8b6b52;
                    padding: 12px;
                    text-align: center;
                    border-radius: 25px;
                    font-family: 'Poppins', sans-serif;
                    font-size: 12px;
                    margin-top: 20px;
                ">
                    Kamar sedang tidak tersedia
                </div>

            <?php endif; ?>

        </div>

    </div>


    <div class="room-about">

        <h2>Tentang Kamar</h2>

        <p style="
            color: #75685e;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            line-height: 2;
            max-width: 850px;
        ">
            Nikmati kenyamanan menginap di
            <?= html_escape($kamar['nama_kamar']); ?>.
            Kamar ini merupakan salah satu pilihan kamar
            di Puri Kelapa Guest House yang dapat disesuaikan
            dengan kebutuhan menginap Anda.
        </p>

    </div>

</section>
```