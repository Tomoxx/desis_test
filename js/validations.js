const validateField = (fn) => {
try {
    return fn();
} catch {
    return "Error de validación desconocido.";
}
};

const validateCode = (code) => {
    if (code === '') 
        return "El código del producto no puede estar en blanco.";
    if (code.length < 5 || code.length > 15) 
        return "El código del producto debe tener entre 5 y 15 caracteres.";
    if (!/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/.test(code)) 
        return "El código del producto debe contener letras y números.";
    return null;
};

const validateName = (name) => {
    if (name === '') 
        return "El nombre del producto no puede estar en blanco.";
    if (name.length < 2 || name.length > 50)
        return "El nombre del producto debe tener entre 2 y 50 caracteres.";
    return null;
};

const validateWarehouse = (warehouse) => {
    return warehouse === '' ? "Debe seleccionar una bodega." : null;
};

const validateBranch = (branch) => {
    return branch === '' ? "Debe seleccionar una sucursal." : null;
};

const validateCurrency = (currency) => {
    return currency === '' ? "Debe seleccionar un tipo de moneda." : null;
};

const validatePrice = (price) => {
    if (price === '') 
        return "El precio del producto no puede estar blanco.";
    if (!/^\d+(\.\d{1,2})?$/.test(price))
        return "El precio del producto debe ser un número positivo con hasta dos decimales (Separación por punto).";
    return null;
};

const validateMaterials = (materials) => {
    return materials.length < 2 ? "Debe seleccionar al menos dos materiales." : null;
};

const validateDescription = (description) => {
    if (description === '') 
        return "La descripción del producto no puede estar vacio.";
    if (description.length < 10 || description.length > 1000)
        return "Debe que la descripción tenga entre 10 y 1000 caracteres.";
    return null;
};
