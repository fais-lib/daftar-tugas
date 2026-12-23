const tombolFilter = document.querySelectorAll('#filterKategori button');
const inputCari = document.getElementById('cariTugas');
const barisTugas = document.querySelectorAll('.baris-tugas');

let kategoriAktif = 'Semua';

function saringTabel() {
  const kataKunci = inputCari.value.toLowerCase();
  let jumlahTampil = 0;

  barisTugas.forEach(baris => {
    const kategoriBaris = baris.getAttribute('data-kategori');
    const namaTugas = baris.cells[1].textContent.toLowerCase();

    const cocokKategori = (kategoriAktif === 'Semua' || kategoriBaris === kategoriAktif);
    const cocokCari = namaTugas.includes(kataKunci);

    if (cocokKategori && cocokCari) {
      baris.style.display = '';
      jumlahTampil++;
    } else {
      baris.style.display = 'none';
    }
  });

  const barisKosong = document.getElementById('barisKosong');
  if (barisKosong) {
    barisKosong.style.display = (jumlahTampil === 0 && barisTugas.length > 0) ? '' : 'none';
  }
}


tombolFilter.forEach(btn => {
  btn.addEventListener('click', () => {
    tombolFilter.forEach(b => {
      b.classList.remove('btn-primary', 'active');
      b.classList.add('btn-outline-primary');
    });
    btn.classList.remove('btn-outline-primary');
    btn.classList.add('btn-primary', 'active');

    kategoriAktif = btn.getAttribute('data-filter');
    saringTabel();
  });
});

inputCari.addEventListener('input', saringTabel);

// Mengisi data pop-up modal saat tombol Detail diklik
const tombolDetail = document.querySelectorAll('.btn-detail');
tombolDetail.forEach(btn => {
    btn.addEventListener('click', () => {
        const judul = btn.getAttribute('data-judul');
        const deskripsi = btn.getAttribute('data-deskripsi');

        document.getElementById('modalJudulTugas').textContent = judul;
        document.getElementById('modalIsiDeskripsi').textContent = 
            deskripsi.trim() !== '' ? deskripsi : 'Tidak ada deskripsi tambahan untuk tugas ini.';
    });
});
