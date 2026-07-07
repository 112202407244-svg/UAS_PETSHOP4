document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('checkout-form');

  if (!form) {
    return;
  }

  const destinationSearch = document.getElementById('destination-search');
  const destinationResults = document.getElementById('destination-results');
  const destinationIdInput = document.getElementById('destination-id');
  const courierSelect = document.getElementById('courier-select');
  const checkOngkirButton = document.getElementById('check-ongkir-button');
  const shippingOptions = document.getElementById('shipping-options');
  const shippingStatus = document.getElementById('shipping-status');
  const shippingCostInput = document.getElementById('shipping-cost');
  const selectedCourierInput = document.getElementById('selected-courier');
  const shippingSummary = document.getElementById('shipping-summary');
  const grandTotalSummary = document.getElementById('grand-total-summary');

  let searchTimeout = null;

  const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      maximumFractionDigits: 0,
    }).format(Number(value || 0));

  const updateGrandTotal = () => {
    const subtotal = Number(grandTotalSummary?.dataset.subtotal || 0);
    const shippingCost = Number(shippingCostInput?.value || 0);
    const grandTotal = subtotal + shippingCost;

    if (shippingSummary) {
      shippingSummary.innerHTML = `<span>Ongkir</span><strong>${formatCurrency(shippingCost)}</strong>`;
    }

    if (grandTotalSummary) {
      grandTotalSummary.innerHTML = `<span>Total Bayar</span><strong>${formatCurrency(grandTotal)}</strong>`;
    }
  };

  const extractDestinationLabel = (item) => {
    return [
      item.label,
      item.subdistrict_name,
      item.district_name,
      item.city_name,
      item.province_name,
    ]
      .filter(Boolean)
      .join(', ');
  };

  const normalizeServices = (rows) => {
    if (!Array.isArray(rows)) {
      return [];
    }

    const services = [];

    rows.forEach((row) => {
      if (Array.isArray(row.costs)) {
        row.costs.forEach((costItem) => {
          services.push({
            courier: row.name || row.code || courierSelect.value,
            service: costItem.service || row.service || 'Regular',
            description: costItem.description || '',
            cost:
              Number(costItem.cost) ||
              Number(costItem.value) ||
              Number(costItem.price) ||
              0,
            etd: costItem.etd || costItem.estimation || '-',
          });
        });
        return;
      }

      services.push({
        courier: row.name || row.code || courierSelect.value,
        service: row.service || row.description || 'Regular',
        description: row.description || '',
        cost: Number(row.cost) || Number(row.price) || Number(row.value) || 0,
        etd: row.etd || row.estimation || '-',
      });
    });

    return services.filter((service) => service.cost > 0);
  };

  const renderDestinationResults = (rows) => {
    if (!Array.isArray(rows) || rows.length === 0) {
      destinationResults.innerHTML = '<div class="empty-state">Tujuan tidak ditemukan.</div>';
      return;
    }

    destinationResults.innerHTML = rows
      .map((row) => {
        const label = extractDestinationLabel(row);
        const id = row.id || row.destination_id || '';

        return `
          <button type="button" class="search-result-item" data-destination-id="${String(id)}" data-destination-label="${label}">
            ${label}
          </button>
        `;
      })
      .join('');
  };

  const renderShippingOptions = (rows) => {
    const services = normalizeServices(rows);

    if (services.length === 0) {
      shippingOptions.innerHTML = '<div class="empty-state">Opsi pengiriman belum tersedia.</div>';
      shippingCostInput.value = '0';
      selectedCourierInput.value = '';
      updateGrandTotal();
      return;
    }

    shippingOptions.innerHTML = services
      .map((service, index) => {
        const value = `${service.courier} - ${service.service}`;

        return `
          <label class="shipping-option">
            <input
              type="radio"
              name="shipping_option"
              value="${value}"
              data-cost="${service.cost}"
              ${index === 0 ? 'checked' : ''}
            >
            <div>
              <strong>${service.courier} - ${service.service}</strong>
              <p>${service.description || 'Layanan pengiriman'} | Estimasi ${service.etd}</p>
            </div>
            <span>${formatCurrency(service.cost)}</span>
          </label>
        `;
      })
      .join('');

    const firstOption = shippingOptions.querySelector('input[name="shipping_option"]');

    if (firstOption) {
      shippingCostInput.value = firstOption.dataset.cost || '0';
      selectedCourierInput.value = firstOption.value;
      updateGrandTotal();
    }
  };

  destinationSearch?.addEventListener('input', () => {
    const keyword = destinationSearch.value.trim();
    destinationIdInput.value = '';
    shippingOptions.innerHTML = '';
    shippingCostInput.value = '0';
    selectedCourierInput.value = '';
    updateGrandTotal();

    if (searchTimeout) {
      clearTimeout(searchTimeout);
    }

    if (keyword.length < 3) {
      destinationResults.innerHTML = '';
      return;
    }

    searchTimeout = setTimeout(async () => {
      destinationResults.innerHTML = '<div class="empty-state">Mencari tujuan...</div>';

      try {
        const response = await fetch(
          `${form.dataset.ongkirSearchUrl}&keyword=${encodeURIComponent(keyword)}`,
          {
            headers: {
              Accept: 'application/json',
            },
          }
        );
        const result = await response.json();
        renderDestinationResults(result.data || []);
      } catch (error) {
        destinationResults.innerHTML = '<div class="empty-state">Gagal mengambil data tujuan.</div>';
      }
    }, 350);
  });

  destinationResults?.addEventListener('click', (event) => {
    const target = event.target.closest('.search-result-item');

    if (!target) {
      return;
    }

    destinationIdInput.value = target.dataset.destinationId || '';
    destinationSearch.value = target.dataset.destinationLabel || '';
    destinationResults.innerHTML = '';
    shippingStatus.textContent = 'Tujuan dipilih. Klik cek ongkir untuk melihat layanan.';
  });

  checkOngkirButton?.addEventListener('click', async () => {
    if (!destinationIdInput.value) {
      shippingStatus.textContent = 'Pilih tujuan pengiriman terlebih dahulu.';
      return;
    }

    shippingStatus.textContent = 'Mengambil data ongkir...';
    shippingOptions.innerHTML = '';

    try {
      const body = new URLSearchParams({
        destination: destinationIdInput.value,
        weight: form.dataset.weight || '1000',
        courier: courierSelect.value,
      });

      const response = await fetch(form.dataset.ongkirCheckUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          Accept: 'application/json',
        },
        body: body.toString(),
      });

      const result = await response.json();

      if (result.status !== 'success') {
        shippingStatus.textContent = result.message || 'Gagal mengambil ongkir.';
        renderShippingOptions([]);
        return;
      }

      shippingStatus.textContent = 'Pilih salah satu layanan pengiriman.';
      renderShippingOptions(result.data || []);
    } catch (error) {
      shippingStatus.textContent = 'Terjadi kesalahan saat menghubungi endpoint ongkir.';
      renderShippingOptions([]);
    }
  });

  shippingOptions?.addEventListener('change', (event) => {
    const target = event.target;

    if (!(target instanceof HTMLInputElement) || target.name !== 'shipping_option') {
      return;
    }

    shippingCostInput.value = target.dataset.cost || '0';
    selectedCourierInput.value = target.value;
    updateGrandTotal();
  });

  updateGrandTotal();
});
