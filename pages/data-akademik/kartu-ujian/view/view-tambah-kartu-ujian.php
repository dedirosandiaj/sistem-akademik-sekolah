<?php
$id_tahun_akademik = $_GET["id_tahun_akademik"];
$GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];

$id_kelas = $_GET["id_kelas"];
$GetKelas = query("SELECT * FROM tb_kelas WHERE id='$id_kelas'")[0];

$jurusan = $GetKelas["jurusan"];
$GetJurusan = query("SELECT * FROM tb_jurusan WHERE id='$jurusan'")[0];

include_once "env/page-session-admin.php";
?>
<div class="page-title mb-3">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <a href="?pages=jadwal-pelajaran-2&act=tampil-jadwal-pelajaran-2&id_tahun_akademik=<?= $id_tahun_akademik ?>&id_kelas=<?= $id_kelas ?>" class="btn btn-success"> Kembali</a>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Data Akademik</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Jadwal Pelajaran</li>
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
    <?php } else if ($_GET["pesan"] == "berhasil") { ?>
        <div class="alert alert-success" role="alert">
            Proses berhasil...
        </div>
    <?php } ?>

<?php
} ?>

<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <h5>Tambah Kartu Ujian</h5>
        </div>
        <div class="card-body">
            <form action="?pages=kartu-ujian&act=proses-tambah-kartu-ujian" method="post">
                <div class="col-lg-12">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label col-form-label-sm">Tahun Akademik</label>
                        <div class="col-sm-9">
                            <input type="text" value="<?= $GetTahunAkademik["nama_tahun"]; ?>" class="form-control form-control-sm" disabled>
                            <input type="hidden" name="id_tahun_akademik" value="<?= $id_tahun_akademik ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label col-form-label-sm">Kelas</label>
                        <div class="col-sm-9">
                            <input type="text" value="<?= $GetKelas["nama_kelas"]; ?> - <?= $GetJurusan["nama_jurusan"]; ?>" class="form-control form-control-sm" disabled>
                            <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label col-form-label-sm">Kartu Ujian</label>
                        <div class="col-sm-9">
                            <select name="kartu" class="form-select" aria-label="Default select example">
                                <option selected value="">Pilih...</option>
                                <option value="UTS">UTS</option>
                                <option value="UAS">UAS</option>
                            </select>
                        </div>
                    </div>

                    <div class="add-after-more">
                        <div class="grouping-add">
                            <div class="mb-3 row">
                                <div class="col-4">
                                    <select name="id_mata_pelajaran[]" class="form-select">
                                        <option selected value="">Pilih...</option>
                                        <?php
                                        $no = 1;
                                        $GetMataPelajaran = query("SELECT * FROM tb_mata_pelajaran_2");
                                        foreach ($GetMataPelajaran as $mata_pelajaran) {
                                            $id_mata_pelajaran = $mata_pelajaran["id"];
                                            $GetDataKartu = query("SELECT * FROM tb_kartu_ujian WHERE id_mata_pelajaran='$id_mata_pelajaran' AND id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik'")[0];
                                        ?>
                                            <option value="<?= $mata_pelajaran["id"]; ?>"><?= $mata_pelajaran["nama_mata_pelajaran"]; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-2">
                                    <input name="jam_mulai[]" type="time" class="form-control">
                                </div>
                                <div class="col-2">
                                    <input name="jam_selesai[]" type="time" class="form-control">
                                </div>
                                <div class="col-3">
                                    <select name="hari[]" id="hari" class="form-select" aria-label="Default select example">
                                        <option selected value="">Pilih...</option>
                                        <option value="Senin">Senin</option>
                                        <option value="Selasa">Selasa</option>
                                        <option value="Rabu">Rabu</option>
                                        <option value="Kamis">Kamis</option>
                                        <option value="Jum'at">Jum'at</option>
                                    </select>
                                </div>
                                <div class="col-1">
                                    <button type="button" class="btn btn-sm btn-success button-add-more" aria-label="Tambah baris"><i class="bi bi-plus-circle-fill"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>




                    <div class="mb-3 row">
                        <div class="col-sm-9">
                            <button type="submit" name="submit" class="btn btn-success">Tambahkan</button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="data-copy d-none">
                <div class="grouping-add">
                    <div class="mb-3 row">
                        <div class="col-4">
                            <select name="id_mata_pelajaran[]" class="form-select">
                                <option selected value="">Pilih...</option>
                                <?php
                                $no = 1;
                                $GetMataPelajaran = query("SELECT * FROM tb_mata_pelajaran_2");
                                foreach ($GetMataPelajaran as $mata_pelajaran) {
                                    $id_mata_pelajaran = $mata_pelajaran["id"];
                                    $GetDataKartu = query("SELECT * FROM tb_kartu_ujian WHERE id_mata_pelajaran='$id_mata_pelajaran' AND id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik'")[0];
                                ?>
                                    <option value="<?= $mata_pelajaran["id"]; ?>"><?= $mata_pelajaran["nama_mata_pelajaran"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-2">
                            <input name="jam_mulai[]" type="time" class="form-control">
                        </div>
                        <div class="col-2">
                            <input name="jam_selesai[]" type="time" class="form-control">
                        </div>
                        <div class="col-3">
                            <select name="hari[]" id="hari" class="form-select" aria-label="Default select example">
                                <option selected value="">Pilih...</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jum'at">Jum'at</option>
                            </select>
                        </div>
                        <div class="col-1">
                            <button type="button" id="tombol-hapus" class="btn btn-sm btn-danger" aria-label="Hapus baris"><i class="bi bi-x-circle-fill"></i></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</section>

<script>
    $(document).ready(function() {
        $(".button-add-more").click(function() {
            let copy = $(".data-copy").html();
            $(".add-after-more").after(copy);
        });

        $("body").on("click", "#tombol-hapus", function() {
            $(this).parents(".grouping-add").remove();
        });
    });
</script>