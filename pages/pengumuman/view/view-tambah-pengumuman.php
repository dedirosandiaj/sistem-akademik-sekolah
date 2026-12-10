<?php
include_once "env/page-session-admin.php";
?>
<div class="page-title mb-3">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <a href="?pages=dokumen" class="btn btn-success"> Kembali</a>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pengumuman</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Pengumuman</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<?php
if (isset($_GET["pesan"])) { ?>
    <?php if ($_GET["pesan"] == "gagal") { ?>
        <div class="alert alert-danger" role="alert">
            Proses gagal...
        </div>
    <?php } ?>

<?php
} ?>

<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <h5>Tambah Pengumuman</h5>
        </div>
        <div class="card-body">
            <form action="?pages=pengumuman&act=proses-tambah-pengumuman" enctype="multipart/form-data" method="post">
                <div class="col-lg-12">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label col-form-label-sm">Nama Pengumuman</label>
                        <div class="col-sm-9">
                            <input type="text" name="nama_pengumuman" class="form-control form-control-sm" required>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label col-form-label-sm">Upload Gambar</label>
                        <div class="col-sm-9">
                            <input type="file" name="gambar" id="gambar" class="form-control form-control-sm" accept="image/*" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label col-form-label-sm">Status Pengumuman</label>
                        <div class="col-sm-9">
                            <select name="status" class="form-select" aria-label="Default select example">
                                <option selected value="">Pilih...</option>
                                <option value="aktif">aktif</option>
                                <option value="tidak">tidak</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <div class="col-sm-9">
                            <button type="submit" name="submit" class="btn btn-success">Tambahkan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</section>