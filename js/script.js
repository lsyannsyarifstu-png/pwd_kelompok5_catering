// Validasi form menu (form_menu.php dan edit_menu.php)
const forms = document.querySelectorAll(".form-validasi");

for (let i = 0; i < forms.length; i++) {
    forms[i].addEventListener("submit", function (e) {
        const inputs = forms[i].querySelectorAll("input[required], select[required], textarea[required]");
        for (let j = 0; j < inputs.length; j++) {
            if (inputs[j].value === "") {
                alert("Semua kolom wajib harus diisi.");
                inputs[j].focus();
                e.preventDefault();
                return;
            }
        }
    });
}
//untuk fitur transaksi di form transakasi dan detail pelunasan
const formTransaksi = document.getElementById("form_transaksi");
let harusDibayar = 0;

function tambahMenu(id) {
  const baris = document.getElementById("baris-menu-" + id);
  const input = document.getElementById("jumlah-menu-" + id);
  baris.style.display = "table-row";
  input.value = Number(input.value) + 1;
  hitungTotal();
}

function hapusMenu(id) {
  const baris = document.getElementById("baris-menu-" + id);
  const input = document.getElementById("jumlah-menu-" + id);
  input.value = 0;
  baris.style.display = "none";
  hitungTotal();
}

function hitungKembalian() {
  const metodeBayar = document.getElementById("metode");
  const uangDiterima = document.getElementById("uang_diterima");
  const barisKembalian = document.getElementById("baris_kembalian");
  const tampilKembalian = document.getElementById("tampil_kembalian");

  if (metodeBayar.value !== "Tunai") {
    barisKembalian.style.display = "none";
    return;
  }

  barisKembalian.style.display = "block";
  const uang = Number(uangDiterima.value);

  if (uang === 0) {
    tampilKembalian.textContent = "0";
  } else if (uang < harusDibayar) {
    const kurang = harusDibayar - uang;
    tampilKembalian.textContent = "0 (Kurang Rp " + kurang + ")";
  } else {
    const kembali = uang - harusDibayar;
    tampilKembalian.textContent = kembali;
  }
}

function hitungTotal() {
  const inputJumlahList = document.querySelectorAll(".input-jumlah");
  const infoKosong = document.getElementById("info_kosong");
  const tabelPilihan = document.getElementById("tabel_pilihan");
  const tampilTotal = document.getElementById("tampil_total");
  const tampilBayar = document.getElementById("tampil_bayar");
  const skemaBayar = document.getElementById("skema_bayar");

  let total = 0;
  let adaMenu = false;

  for (let i = 0; i < inputJumlahList.length; i++) {
    const id = inputJumlahList[i].getAttribute("data-id");
    const harga = Number(inputJumlahList[i].getAttribute("data-harga"));
    let qty = Number(inputJumlahList[i].value);

    if (qty <= 0) {
      qty = 0;
      inputJumlahList[i].value = 0;
      document.getElementById("baris-menu-" + id).style.display = "none";
    } else {
      adaMenu = true;
    }

    const subtotal = harga * qty;
    document.getElementById("subtotal-menu-" + id).textContent = subtotal;
    total = total + subtotal;
  }

  if (adaMenu) {
    infoKosong.style.display = "none";
    tabelPilihan.style.display = "block";
  } else {
    infoKosong.style.display = "block";
    tabelPilihan.style.display = "none";
  }

  tampilTotal.textContent = total;

  if (skemaBayar.value === "DP") {
    harusDibayar = (total * 30) / 100;
  } else {
    harusDibayar = total;
  }
  tampilBayar.textContent = harusDibayar;
  hitungKembalian();
}

if (formTransaksi) {
  const inputJumlahList = document.querySelectorAll(".input-jumlah");
  const skemaBayar = document.getElementById("skema_bayar");
  const metodeBayar = document.getElementById("metode");
  const uangDiterima = document.getElementById("uang_diterima");
  const selectPelanggan = document.getElementById("id_pelanggan");
  const inputNama = document.getElementById("nama_pelanggan");
  const inputHp = document.getElementById("no_hp");
  const inputAlamat = document.getElementById("alamat_pengantaran");
  const btnReset = document.getElementById("btn_reset");

  selectPelanggan.addEventListener("change", function () {
    const pilihan = selectPelanggan.options[selectPelanggan.selectedIndex];
    if (selectPelanggan.value === "") {
      inputNama.value = "";
      inputHp.value = "";
      inputAlamat.value = "";
    } else {
      inputNama.value = pilihan.getAttribute("data-nama");
      inputHp.value = pilihan.getAttribute("data-hp");
      inputAlamat.value = pilihan.getAttribute("data-alamat");
    }
  });

  for (let i = 0; i < inputJumlahList.length; i++) {
    inputJumlahList[i].addEventListener("change", hitungTotal);
    inputJumlahList[i].addEventListener("keyup", hitungTotal);
  }

  skemaBayar.addEventListener("change", hitungTotal);
  metodeBayar.addEventListener("change", hitungKembalian);
  uangDiterima.addEventListener("change", hitungKembalian);
  uangDiterima.addEventListener("keyup", hitungKembalian);

  btnReset.addEventListener("click", function () {
    for (let i = 0; i < inputJumlahList.length; i++) {
      const id = inputJumlahList[i].getAttribute("data-id");
      document.getElementById("baris-menu-" + id).style.display = "none";
      document.getElementById("subtotal-menu-" + id).textContent = "0";
    }
    document.getElementById("info_kosong").style.display = "block";
    document.getElementById("tabel_pilihan").style.display = "none";
    harusDibayar = 0;
    document.getElementById("tampil_total").textContent = "0";
    document.getElementById("tampil_bayar").textContent = "0";
    document.getElementById("tampil_kembalian").textContent = "0";
    document.getElementById("baris_kembalian").style.display = "block";
  });

  formTransaksi.addEventListener("submit", function (e) {
    if (
      inputNama.value === "" ||
      inputHp.value === "" ||
      inputAlamat.value === ""
    ) {
      alert("Nama pelanggan, nomor HP, dan alamat pengantaran wajib diisi.");
      e.preventDefault();
      return;
    }

    let totalQty = 0;
    for (let i = 0; i < inputJumlahList.length; i++) {
      totalQty = totalQty + Number(inputJumlahList[i].value);
    }

    if (totalQty <= 0) {
      alert("Pilih minimal satu menu dengan jumlah lebih dari 0.");
      e.preventDefault();
      return;
    }
  });
}

const formPelunasan = document.getElementById("form_pelunasan");
if (formPelunasan) {
  const sisaTagihan = Number(formPelunasan.getAttribute("data-sisa"));
  const metodeLunas = document.getElementById("metode_lunas");
  const uangLunas = document.getElementById("uang_tunai_lunas");
  const barisKembaliLunas = document.getElementById("baris_kembali_lunas");
  const tampilKembaliLunas = document.getElementById("tampil_kembali_lunas");

  function hitungKembalianLunas() {
    if (metodeLunas.value !== "Tunai") {
      barisKembaliLunas.style.display = "none";
      return;
    }
    barisKembaliLunas.style.display = "block";
    const uang = Number(uangLunas.value);
    if (uang < sisaTagihan) {
      const kurang = sisaTagihan - uang;
      tampilKembaliLunas.textContent = "0 (Kurang Rp " + kurang + ")";
    } else {
      const kembali = uang - sisaTagihan;
      tampilKembaliLunas.textContent = kembali;
    }
  }

  metodeLunas.addEventListener("change", hitungKembalianLunas);
  uangLunas.addEventListener("change", hitungKembalianLunas);
  uangLunas.addEventListener("keyup", hitungKembalianLunas);
}
