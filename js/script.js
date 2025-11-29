document.addEventListener('DOMContentLoaded', function() {
    console.log("Sistema Academia Wyden Fit - Script JS Carregado.");

    // Seleciona o formulário na página de login (index.php da raiz)
    // Assumindo que o seu formulário tem o ID 'loginForm'
    const loginForm = document.querySelector('form');

    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            
            const usuarioInput = loginForm.querySelector('input[name="usuario"]');
            const senhaInput = loginForm.querySelector('input[name="senha"]');
            
            // Verifica se o campo de usuário ou senha estão vazios
            if (!usuarioInput || !usuarioInput.value.trim() === '' || !senhaInput || senhaInput.value.trim() === '') {
                
                // Impede o envio do formulário
                event.preventDefault(); 
                
                // Alerta o usuário (poderia ser uma mensagem mais bonita com CSS)
                alert("Por favor, preencha todos os campos (Usuário e Senha) para entrar.");

                // Adiciona um estilo visual de erro
                if (usuarioInput && usuarioInput.value.trim() === '') {
                    usuarioInput.style.border = '2px solid red';
                }
                if (senhaInput && senhaInput.value.trim() === '') {
                    senhaInput.style.border = '2px solid red';
                }
            } else {
                // Remove o estilo de erro se houver
                if (usuarioInput) usuarioInput.style.border = '';
                if (senhaInput) senhaInput.style.border = '';
            }
        });
    }
});