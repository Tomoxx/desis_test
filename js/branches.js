document.addEventListener('DOMContentLoaded', () => {
    const branches = window.branchesData;
    const warehouseSelect = document.getElementById('warehouse');
    const branchSelect = document.getElementById('branch');

    warehouseSelect.addEventListener('change', () => {
    const selectedWarehouse = warehouseSelect.value;

    branchSelect.innerHTML = '<option value=""></option>';

    if (!selectedWarehouse) {
        branchSelect.disabled = true;
        return;
    }

    const filtered = branches.filter(s => s.warehouse_id == selectedWarehouse);

    filtered.forEach(s => {
        const option = document.createElement('option');
        option.value = s.id;
        option.textContent = s.name;
        branchSelect.appendChild(option);
    });

    branchSelect.disabled = false;
});
});
