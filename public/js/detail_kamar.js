document.addEventListener('DOMContentLoaded', function() {

    const checkinEl = document.getElementById('checkin');
    const checkoutEl = document.getElementById('checkout');
    const jmlKamarEl = document.getElementById('jml_kamar');
    const sarapanEl = document.getElementById('sarapan');

    const durasiTxt = document.getElementById('durasiTxt');
    const totalTxt = document.getElementById('totalTxt');
    const sarapanTxt = document.getElementById('sarapanTxt');
    const hargaEl = document.getElementById('hargaPerMalam');

    const hargaPerMalam = hargaEl ? parseInt(hargaEl.getAttribute('data-harga')) : 0;
    const hargaSarapan = 100000;

    function updateHarga() {
        const valCheckin = checkinEl.value;
        const valCheckout = checkoutEl.value;
        const valJml = parseInt(jmlKamarEl.value) || 1;
        const pakaiSarapan = sarapanEl.checked;

        if (valCheckin && valCheckout) {
            const d1 = new Date(valCheckin);
            const d2 = new Date(valCheckout);

            const daysDiff = (d2 - d1) / (1000 * 3600 * 24);

            if (daysDiff > 0) {
                let totalKamar = daysDiff * valJml * hargaPerMalam;
                let totalSarapan = pakaiSarapan ? daysDiff * valJml * hargaSarapan : 0;

                durasiTxt.innerText = daysDiff + " Malam";
                sarapanTxt.innerText = "Rp " + totalSarapan.toLocaleString('id-ID');
                totalTxt.innerText = "Rp " + (totalKamar + totalSarapan).toLocaleString('id-ID');
            } else {
                durasiTxt.innerText = "0 Malam";
                sarapanTxt.innerText = "Rp 0";
                totalTxt.innerText = "Rp 0";
            }
        }
    }

    checkinEl.addEventListener('change', updateHarga);
    checkoutEl.addEventListener('change', updateHarga);
    jmlKamarEl.addEventListener('input', updateHarga);
    sarapanEl.addEventListener('change', updateHarga);
});
