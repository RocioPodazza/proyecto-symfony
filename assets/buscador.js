document.addEventListener('DOMContentLoaded', () => {
    const formBuscador = document.querySelector('.navbar-buscador');
    const inputBuscador = document.getElementById('input-buscador');
    const listaSugerencias = document.getElementById('lista-sugerencias');

    if (!formBuscador || !inputBuscador || !listaSugerencias) {
        return;
    }

    // No lo envia si el input esta vacío
    formBuscador.addEventListener('submit', (e) => {
        if (inputBuscador.value.trim() === '') {
            e.preventDefault();
            inputBuscador.focus();
        }
    });

    const urlBusqueda = inputBuscador.dataset.url;
    let timer = null;

    inputBuscador.addEventListener('input', () => {
        clearTimeout(timer);
        const query = inputBuscador.value.trim();

        timer = setTimeout(() => {
            if (query.length < 2) {
                listaSugerencias.innerHTML = '';
                return;
            }

            fetch(`${urlBusqueda}?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(posts => {
                    listaSugerencias.innerHTML = '';

                    if (posts.length === 0) {
                        listaSugerencias.innerHTML = '<li class="sin-resultados">No se encontraron posts</li>';
                        return;
                    }

                    posts.forEach(post => {
                        const li = document.createElement('li');
                        const enlace = document.createElement('a');
                        enlace.href = post.url;
                        enlace.textContent = post.title;
                        li.appendChild(enlace);
                        listaSugerencias.appendChild(li);
                    });
                })
                .catch(err => console.error('Error en la búsqueda:', err));
        }, 300);
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.navbar-buscador')) {
            listaSugerencias.innerHTML = '';
        }
    });
});