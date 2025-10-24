// document.addEventListener('DOMContentLoaded', function () {
//     console.log('✅ datatable-vanilla.js loaded!');
//     // Pastikan library terdefinisi
//     if (typeof simpleDatatables === 'undefined') {
//         console.error('❌ simpleDatatables belum dimuat!');
//         return;
//     }

//     // Inisialisasi DataTable
//     const table = new simpleDatatables.DataTable('#data_tabels', {
//         searchable: true,    // aktifkan fitur search
//         sortable: true,      // aktifkan sorting
//         fixedHeight: true,   // agar tampilan tabel rapi
//         perPage: 5,          // tampilkan 5 data per halaman
//         perPageSelect: [5, 10, 20, 50],
//         labels: {
//             placeholder: "Cari data...",
//             perPage: "{select} data per halaman",
//             noRows: "Tidak ada data yang ditemukan",
//             info: "Menampilkan {start} - {end} dari {rows} data",
//         }
//     });

//     // Contoh filter berdasarkan kategori (opsional)
//     const filterInput = document.createElement('select');
//     filterInput.classList.add('form-select', 'w-auto', 'mb-3');
//     filterInput.innerHTML = `
//         <option value="">Semua Kategori</option>
//         <option value="Minuman">Minuman</option>
//         <option value="Makanan">Makanan</option>
//         <option value="Sembako">Sembako</option>
//     `;
//     document.querySelector('.container').insertBefore(filterInput, document.querySelector('#data_tabels'));

//     // Event listener untuk filter
//     filterInput.addEventListener('change', function () {
//         const value = this.value.toLowerCase();
//         table.search(value);
//     });

// });
