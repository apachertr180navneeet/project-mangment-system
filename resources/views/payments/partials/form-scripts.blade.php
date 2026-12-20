@push('scripts')
<script>
$(function () {
  $('#paymentForm').validate({
    rules: {
      project_id: { required: true },
      amount: { required: true, number: true, min: 1 },
      payment_date: { required: true },
      mode: { required: true }
    },
    errorPlacement: function (error, element) {
      if (element.parent('.input-group').length) {
        error.insertAfter(element.parent());
      } else {
        error.insertAfter(element);
      }
    }
  });

  function fmt(n) {
    return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
  }

  function updateFinSummary() {
    const sel = document.getElementById('prjSelect').selectedOptions[0];
    if (!sel || !sel.value) {
      $('#sumProject').text('Select a project');
      $('#sumClient').text('—');
      $('#sumTotal, #sumPaid, #sumEntry, #sumRemaining').text('₹0');
      return;
    }

    const total = Number(sel.dataset.total || 0);
    const paid = Number(sel.dataset.paid || 0);
    const entry = Number(document.getElementById('pAmount').value || 0);
    const afterPaid = paid + entry;
    const remaining = Math.max(0, total - afterPaid);

    $('#sumProject').text(sel.dataset.project || sel.textContent.trim());
    $('#sumClient').text(sel.dataset.client || '—');
    $('#sumTotal').text(fmt(total));
    $('#sumPaid').text(fmt(paid));
    $('#sumEntry').text(fmt(entry));
    $('#sumRemaining').text(fmt(remaining));
  }

  $('#prjSelect, #pAmount').on('input change', updateFinSummary);
  updateFinSummary();

  // Stage pill selector
  document.querySelectorAll('.stage-pill').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.stage-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      document.getElementById('pStatus').value = pill.dataset.stage;
    });
  });

  // Fill remaining balance button
  document.getElementById('btnFillRemaining')?.addEventListener('click', () => {
    const sel = document.getElementById('prjSelect').selectedOptions[0];
    if (!sel || !sel.value) return;
    const rem = Math.max(0, Number(sel.dataset.rem || 0));
    if (rem > 0) {
      $('#pAmount').val(rem).trigger('input');
    }
  });
});
</script>
@endpush
