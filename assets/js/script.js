document.addEventListener("DOMContentLoaded", function() {
    // 1. Fitur Auto-Close Alert: Menghilangkan notifikasi sukses/error otomatis setelah 4 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            // Menggunakan library Bootstrap untuk menutup alert dengan halus
            if (typeof bootstrap !== 'undefined') {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                alert.style.display = 'none';
            }
        }, 4000); // 4000 ms = 4 detik
    });

    // 2. Efek Animasi Stagger pada Kartu Barang (Card)
    // Membuat kartu barang muncul satu per satu dengan halus saat halaman dimuat
    const cards = document.querySelectorAll('.card-custom');
    cards.forEach((card, index) => {
        // Set kondisi awal: transparan dan agak turun ke bawah
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease ' + (index * 0.1) + 's'; // Delay bertahap
        
        // Beri sedikit waktu tunggu lalu ubah ke posisi normal
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
            
            // Hapus inline style transisi dan transformasi setelah animasi selesai berjalan
            // agar CSS hover default (.card-custom:hover) bisa berfungsi kembali
            setTimeout(() => {
                card.style.transition = '';
                card.style.transform = '';
            }, 600); // 600ms adalah durasi animasi
        }, 150);
    });
});
