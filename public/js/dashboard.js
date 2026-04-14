document.addEventListener('DOMContentLoaded', function() {
    
    // Ambil elemen input
    const checkinInput = document.getElementById('checkin');
    const checkoutInput = document.getElementById('checkout');

    // Cek apakah elemen ada di halaman ini (penting agar tidak error di halaman lain)
    if (checkinInput && checkoutInput) {

        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);

        // Fungsi Format Tanggal (YYYY-MM-DD)
        const formatDate = (date) => {
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        };

        // 1. Set Default Value (Hari ini & Besok)
        if (!checkinInput.value) {
            checkinInput.value = formatDate(today);
            checkinInput.min = formatDate(today);
        }

        if (!checkoutInput.value) {
            checkoutInput.value = formatDate(tomorrow);
            checkoutInput.min = formatDate(tomorrow);
        }

        // 2. Validasi: Checkout harus setelah Checkin
        checkinInput.addEventListener('change', function() {
            const checkinDate = new Date(this.value);
            const checkoutDate = new Date(checkoutInput.value);

            // Jika user pilih checkin lebih besar dari checkout saat ini
            if (checkinDate >= checkoutDate) {
                const newCheckout = new Date(checkinDate);
                newCheckout.setDate(newCheckout.getDate() + 1);
                checkoutInput.value = formatDate(newCheckout);
            }
            
            // Update batas minimal checkout
            const minCheckout = new Date(checkinDate);
            minCheckout.setDate(minCheckout.getDate() + 1);
            checkoutInput.min = formatDate(minCheckout);
        });
    }
});