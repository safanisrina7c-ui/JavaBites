(function () {
    const API_BASE = 'http://localhost:8000/api';
    const bookingForm = document.getElementById('booking-form');
    const feedbackEl = document.getElementById('booking-feedback');
    const submitBtn = document.getElementById('booking-submit-btn');

    if (!bookingForm) return;

    function parseRupiah(text) {
        const digits = String(text || '').replace(/\D+/g, '');
        return digits ? parseInt(digits, 10) : 250000;
    }

    function showFeedback(html, isError = false) {
        if (!feedbackEl) return;
        feedbackEl.hidden = false;
        feedbackEl.style.background = isError ? '#fef2f2' : '#ecfdf5';
        feedbackEl.style.borderColor = isError ? '#fecaca' : '#a7f3d0';
        feedbackEl.style.color = isError ? '#991b1b' : '#065f46';
        feedbackEl.innerHTML = html;
    }

    async function updateBookingStatus(payload) {
        const res = await fetch(`${API_BASE}/midtrans/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });
        return res.json();
    }

    bookingForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const userName = document.getElementById('booking-user-name')?.value.trim() || '';
        const phone = document.getElementById('booking-phone')?.value.trim() || '';
        const foodName = document.getElementById('booking-food-name')?.value.trim() || 'Kelas Kuliner';
        const chefSelect = document.getElementById('booking-chef');
        const chefName = chefSelect?.selectedOptions?.[0]?.textContent?.trim() || '';
        const packageSelect = document.getElementById('booking-package');
        const quantity = parseInt(packageSelect?.value || '1', 10);
        const scheduleDate = document.getElementById('booking-date')?.value || '';
        const modeSelect = document.getElementById('booking-location-mode');
        const notes = document.getElementById('booking-notes')?.value.trim() || '';
        const modeLabel = modeSelect?.selectedOptions?.[0]?.textContent?.trim() || '';

        const address = notes || `Lokasi: ${modeLabel} (${document.getElementById('booking-district-field')?.value || '-'})`;
        const grossAmount = parseRupiah(document.getElementById('booking-total-label')?.textContent);

        if (!userName || !phone) {
            showFeedback('Nama pemesan dan nomor HP wajib diisi.', true);
            return;
        }

        const originalText = submitBtn ? submitBtn.textContent : 'Konfirmasi & Bayar';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';
        }

        try {
            const tokenRes = await fetch(`${API_BASE}/midtrans/snap-token`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    user_name: userName,
                    phone: phone,
                    address: address,
                    food_name: foodName,
                    chef_name: chefName,
                    quantity: quantity,
                    schedule_date: scheduleDate || null,
                    gross_amount: grossAmount,
                }),
            });

            const tokenData = await tokenRes.json();

            if (!tokenRes.ok || !tokenData.snap_token) {
                throw new Error(tokenData.message || 'Gagal membuat token pembayaran Midtrans.');
            }

            window.snap.pay(tokenData.snap_token, {
                onSuccess: async function (result) {
                    const updated = await updateBookingStatus({
                        order_id: result.order_id || tokenData.order_id,
                        payment_status: 'paid',
                        transaction_status: result.transaction_status || 'settlement',
                        payment_type: result.payment_type || 'bank_transfer',
                    });

                    showFeedback(
                        `<strong>Pembayaran Berhasil!</strong><br>` +
                        `Order ID: <code>${tokenData.order_id}</code><br>` +
                        `Status: <strong>${updated.booking?.payment_status || 'paid'}</strong>`
                    );
                },
                onPending: function (result) {
                    showFeedback(
                        `<strong>Menunggu Pembayaran (Pending)</strong><br>` +
                        `Order ID: <code>${result.order_id || tokenData.order_id}</code>. ` +
                        `Data booking sudah tersimpan dengan status <strong>pending</strong>.`
                    );
                },
                onError: async function (result) {
                    await updateBookingStatus({
                        order_id: tokenData.order_id,
                        payment_status: 'failed',
                        transaction_status: result?.transaction_status || 'failure',
                    });
                    showFeedback('Pembayaran gagal atau dibatalkan. Silakan coba lagi.', true);
                },
                onClose: function () {
                    showFeedback(
                        `Popup pembayaran ditutup. Order <code>${tokenData.order_id}</code> masih berstatus <strong>pending</strong>.`
                    );
                },
            });
        } catch (err) {
            showFeedback(err.message || 'Terjadi kesalahan saat memproses booking.', true);
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    });
})();