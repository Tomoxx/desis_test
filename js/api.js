async function saveProduct(data) {
    const response = await fetch('php/save_product.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });

    const responseText = await response.text();
    console.log("Respuesta cruda del servidor:", responseText);

    return JSON.parse(responseText);
}

async function checkIfCodeExists(code) {
    try {
        const response = await fetch(`php/check_code.php?code=${encodeURIComponent(code)}`);
        if (!response.ok) 
            throw new Error("Error al verificar el código.");
        const data = await response.json();
        return data.exists === true;
    } catch (error) {
        console.error("Error al verificar el código:", error);
        alert("Error al verificar el código. Intenta nuevamente.");
        return true;
    }
}
