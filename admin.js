document.addEventListener('click', async function(e) {
    const button = e.target.closest('.zap-update');
    if(!button) return;

    const box = button.closest('.zap-status');
    button.disabled = true;
    button.textContent = 'מעדכן...';

    try {
        const response = await fetch(ZapPriceTracker.url, {
            method: 'POST',
            body: new URLSearchParams({
                action: 'zap_update_product',
                nonce: ZapPriceTracker.nonce,
                product: box.dataset.product
            })
        });
        const result = await response.json();
        if(!result.success) throw new Error();

        box.innerHTML = result.data.status;
        box.querySelector('.zap-update')?.focus();

        const price = box.closest('tr')?.querySelector('td.column-price');
        if(price) price.innerHTML = result.data.price;

        const regular = document.getElementById('_regular_price');
        const sale = document.getElementById('_sale_price');
        if(regular) regular.value = result.data.regular_price;
        if(sale) sale.value = result.data.sale_price;
    } catch(err) {
        button.disabled = false;
        button.textContent = 'העדכון נכשל, נסה שוב';
    }
});
