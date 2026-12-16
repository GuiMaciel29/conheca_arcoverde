function normalizar(texto) {
    return texto.trim().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}

const mostrarSenha = document.getElementById('mostrarSenha');
const senha = document.getElementById('senha');
if (mostrarSenha && senha) {
    mostrarSenha.addEventListener('click', () => {
        const visivel = senha.type === 'password';
        senha.type = visivel ? 'text' : 'password';
        mostrarSenha.innerHTML = visivel ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        mostrarSenha.setAttribute('aria-label', visivel ? 'Ocultar senha' : 'Mostrar senha');
    });
}
