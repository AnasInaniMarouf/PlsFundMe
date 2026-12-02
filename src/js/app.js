const pista = document.getElementById('pista');
const izq = document.getElementById('flecha-izq');
const der = document.getElementById('flecha-der');

//solo se ejecuta si la pagina tieneel carrusel
if (pista && izq && der) {
    //cada clic desplaza la pista un 80% de su ancho visible
    const desplazar = (direccion) => {
        pista.scrollBy({ left: direccion * pista.clientWidth * 0.8, behavior: 'smooth' });
    };
    izq.addEventListener('click', () => desplazar(-1));
    der.addEventListener('click', () => desplazar(1));
}
