// Obtener los botones de desplazamiento y el contenedor de productos
const scrollLeftBtn = document.querySelector('.scroll-left');
const scrollRightBtn = document.querySelector('.scroll-right');
const productsWrapper = document.querySelector('.products-wrapper');

// Función para verificar si los botones deben ser visibles
function checkProductCount() {
    const totalProducts = productsWrapper.children.length;
    if (totalProducts > 3) {
        // Si hay más de 4 productos, mostrar los botones
        scrollLeftBtn.style.display = 'block';
        scrollRightBtn.style.display = 'block';
    } else {
        // Si hay 4 o menos productos, ocultar los botones
        scrollLeftBtn.style.display = 'none';
        scrollRightBtn.style.display = 'none';
    }
}

// Llamar a la función inicialmente
checkProductCount();

// Desplazamiento a la izquierda
scrollLeftBtn.addEventListener('click', () => {
    productsWrapper.scrollBy({
        left: -330,  // Desplazar 300px a la izquierda
        behavior: 'smooth'  // Desplazamiento suave
    });
});

// Desplazamiento a la derecha
scrollRightBtn.addEventListener('click', () => {
    productsWrapper.scrollBy({
        left: 330,  // Desplazar 300px a la derecha
        behavior: 'smooth'  // Desplazamiento suave
    });
});

// Verificar la cantidad de productos después de que el contenido se cargue
window.addEventListener('load', checkProductCount);

// Verificar la cantidad de productos cuando se actualicen los productos (por ejemplo, cuando se cargue un nuevo lote)
document.querySelectorAll('.card-product').forEach(product => {
    product.addEventListener('DOMNodeInserted', checkProductCount);
});
