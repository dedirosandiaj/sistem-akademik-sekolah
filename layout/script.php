<script src="assets/js/bootstrap.js"></script>
<script>
    if (typeof window.body === "undefined") {
        Object.defineProperty(window, "body", {
            configurable: true,
            get: function() {
                return document.body;
            }
        });
    }
</script>
<script src="assets/js/app.js"></script>

<script src="assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script>
    if (document.getElementById("table1")) {
        var dtScript = document.createElement("script");
        dtScript.src = "assets/js/pages/simple-datatables.js";
        document.body.appendChild(dtScript);
    }
</script>
<script src="assets/extensions/tinymce/tinymce.min.js"></script>
<script>
    if (document.getElementById("default") || document.getElementById("dark")) {
        var tinymceScript = document.createElement("script");
        tinymceScript.src = "assets/js/pages/tinymce.js";
        document.body.appendChild(tinymceScript);
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.form-select-2').select2();
    });
</script>

<script>
    $('#select-field,#select-field2,#select-field3, #select-siswa').select2({
        theme: 'bootstrap-5'
    });
</script>


<script type="text/javascript">
    var messageModalEl = document.getElementById("message");
    if (messageModalEl) {
        var myModal = new bootstrap.Modal(messageModalEl, {});
        document.onreadystatechange = function() {
            myModal.show();
        };
    }
</script>

<script>
    function hitungGrade(idSiswa) {
        var tugas = parseFloat(document.getElementById("tugas-" + idSiswa).value);
        var ulanganHarian = parseFloat(document.getElementById("ulangan-harian-" + idSiswa).value);
        var uts = parseFloat(document.getElementById("uts-" + idSiswa).value);
        var uas = parseFloat(document.getElementById("uas-" + idSiswa).value);

        var rataRata = (tugas + ulanganHarian + uts + uas) / 4;

        var grade, keterangan;

        if (isNaN(rataRata)) {
            grade = "";
            keterangan = "";
        } else {
            if (rataRata >= 80) {
                grade = "A";
                keterangan = "Terlampaui";
            } else if (rataRata >= 70) {
                grade = "B";
                keterangan = "Tuntas";
            } else if (rataRata >= 60) {
                grade = "C";
                keterangan = "Cukup";
            } else {
                grade = "D";
                keterangan = "Tidak Tuntas";
            }
        }

        document.getElementById("grade-" + idSiswa).value = grade;
        document.getElementById("keterangan-" + idSiswa).value = keterangan;
    }
</script>
<script src="assets/extensions/choices.js/public/assets/scripts/choices.js"></script>
<script src="assets/js/pages/form-element-select.js"></script>
<script>
    if (!isAdmin) {
        var elementsToHide = document.querySelectorAll('[id="hide"]');
        elementsToHide.forEach(function(element) {
            element.style.display = 'none';
        });
    }
</script>