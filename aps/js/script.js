// Captura o formulário
const form = document.querySelector('form');
const resultado = document.getElementById('resultado');



form.addEventListener('submit', function(event) {
    event.preventDefault(); // Impede o envio tradicional

    const formData = new FormData(form);

    fetch('dados.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        resultado.innerHTML = data;
    })
    .catch(error => {
        resultado.innerHTML = 'Erro ao enviar: ' + error;
    });
});

// Preview da imagem do produto antes do upload
document.addEventListener('DOMContentLoaded', function() {
    const fotoInput = document.getElementById('foto_produto');
    if (fotoInput) {
        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Criar ou atualizar preview
                    let preview = document.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview';
                        fotoInput.parentNode.insertBefore(preview, fotoInput.nextSibling);
                    }
                    preview.src = event.target.result;
                    preview.classList.add('show');
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
