document.addEventListener('DOMContentLoaded', () => {
const form = document.getElementById('formProduct');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const data = {
        code: document.getElementById('code').value.trim(),
        name: document.getElementById('name').value.trim(),
        warehouse: document.getElementById('warehouse').value,
        branch: document.getElementById('branch').value,
        currency: document.getElementById('currency').value,
        price: document.getElementById('price').value.trim(),
        materials: Array.from(document.querySelectorAll('input[name="materials[]"]:checked')).map(c => c.value),
        description: document.getElementById('description').value.trim()
    };

    const validaciones = [
    validateField(() => validateCode(data.code)),
    validateField(() => validateName(data.name)),
    validateField(() => validateWarehouse(data.warehouse)),
    validateField(() => validateBranch(data.branch)),
    validateField(() => validateCurrency(data.currency)),
    validateField(() => validatePrice(data.price)),
    validateField(() => validateMaterials(data.materials)),
    validateField(() => validateDescription(data.description)),
    ];

    const errores = validaciones.filter(msg => msg !== null);
    if (errores.length > 0) {
        alert(errores.join('\n'));
        return;
    }

    if (await checkIfCodeExists(data.code)) {
        alert("El código del producto ya está registrado.");
        return;
    }

    try {
        const result = await saveProduct(data);

    if (result.success) {
        alert('Producto guardado correctamente.');
        form.reset();
        const branchSelect = document.getElementById('branch');
        branchSelect.innerHTML = '<option value=""></option>';
        branchSelect.disabled = true;
    } else {
        alert('Error al guardar el producto: ' + (result.error || 'Error desconocido.'));
    }

    } catch (error) {
        console.error("Error al comunicarse con el servidor:", error);
        alert('Error al comunicarse con el servidor.');
    }
});
});
