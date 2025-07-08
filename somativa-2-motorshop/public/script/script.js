/*================================== Carrossel de imagens ===============================*/
document.addEventListener("DOMContentLoaded", () => {
    const track = document.getElementById("layout-carrossel");
    const dots = document.querySelectorAll(".dot");
    const totalSlides = track?.children.length || 0;
    let currentIndex = 0;
    let interval;

    function updateCarrossel() {
        const offset = -currentIndex * 100;
        track.style.transform = `translateX(${offset}%)`;

        dots.forEach((dot, i) => {
            dot.classList.toggle("opacity-70", i === currentIndex);
            dot.classList.toggle("opacity-50", i !== currentIndex);
        });
    }

    function goToSlide(index) {
        currentIndex = (index + totalSlides) % totalSlides;
        updateCarrossel();
    }

    document.getElementById("prevBtn")?.addEventListener("click", () => {
        goToSlide(currentIndex - 1);
        resetInterval();
    });

    document.getElementById("nextBtn")?.addEventListener("click", () => {
        goToSlide(currentIndex + 1);
        resetInterval();
    });

    dots.forEach((dot, i) => {
        dot.addEventListener("click", () => {
            goToSlide(i);
            resetInterval();
        });
    });

    function startAutoSlide() {
        interval = setInterval(() => goToSlide(currentIndex + 1), 5000);
    }

    function resetInterval() {
        clearInterval(interval);
        startAutoSlide();
    }

    if (totalSlides > 0) {
        updateCarrossel();
        startAutoSlide();
    }
});

/*================================== Abrir e fechar modais ===============================*/

function abrirModalVeiculo() {
    const modal = document.getElementById("modalVeiculo");
    if (modal) modal.classList.remove("hidden");
}

function fecharModalVeiculo() {
    const modal = document.getElementById("modalVeiculo");
    if (modal) modal.classList.add("hidden");
}

function abrirModalVenda() {
    const modal = document.getElementById('modalVenda');
    if (modal) {
        const iframe = modal.querySelector('iframe');
        if (iframe) {
            iframe.src = iframe.src;
        }
        modal.classList.remove('hidden');
    }
}

function fecharModalVenda() {
    const modal = document.getElementById('modalVenda');
    if (modal) modal.classList.add('hidden');
}

function abrirModalCadastroVendedor() {
    const modal = document.getElementById('modalCadastroVendedor');
    if (modal) modal.style.display = 'flex';
}

function fecharModalCadastroVendedor() {
    const modal = document.getElementById('modalCadastroVendedor');
    if (modal) modal.style.display = 'none';
}

function mostrarToast(mensagem, duracao = 3000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'fixed bottom-[40px] right-5 px-4 py-2 mb-2 text-white bg-green-600 rounded shadow-lg animate-fadeInDown z-50';
    toast.textContent = mensagem;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('animate-fadeOutUp');
        toast.addEventListener('animationend', () => toast.remove());
    }, duracao);
}

function cadastroVendedorComSucesso() {
    fecharModalCadastroVendedor();
    setTimeout(() => {
        mostrarToast("Vendedor cadastrado com sucesso!");
        setTimeout(() => location.reload(), 2000);
    }, 300);
}


/*================ Toast / Popup de sucesso =================*/

function mostrarToast(mensagem, duracao = 3000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'fixed bottom-[40px] right-5 px-4 py-2 mb-2 text-white bg-green-600 rounded shadow-lg animate-fadeInDown z-50';
    toast.textContent = mensagem;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('animate-fadeOutUp');
        toast.addEventListener('animationend', () => toast.remove());
    }, duracao);
}

function fecharModalVeiculoComNotificacao(mensagem) {
    fecharModalVeiculo();
    mostrarToast(mensagem);

    setTimeout(() => location.reload(), 3000);
}

function fecharModalVendaComNotificacao(mensagem) {
    fecharModalVenda();
    mostrarToast(mensagem);

    setTimeout(() => location.reload(), 3000);
}

/*================ Auto-preencher combustível com base no motor ================*/

document.addEventListener("DOMContentLoaded", () => {
    const motorSelect = document.getElementById("motor");
    const combustivelInput = document.getElementById("combustivel");

    if (motorSelect && combustivelInput) {
        motorSelect.addEventListener("change", () => {
            const motor = motorSelect.value.toLowerCase();
            let tipo = "";

            if (motor.includes("diesel")) {
                tipo = "Diesel";
            } else if (motor.includes("flex")) {
                tipo = "Flex";
            } else if (motor.includes("tsi") || motor.includes("turbo") || motor.includes("ecoboost")) {
                tipo = "Gasolina ou Flex Turbo";
            } else if (motor.includes("v6") || motor.includes("v8") || motor.includes("v12")) {
                tipo = "Gasolina";
            } else if (motor) {
                tipo = "Gasolina";
            }

            combustivelInput.value = tipo;
        });
    }
});

/*==================== Mostrar nome do arquivo de imagem ====================*/
function mostrarNomeArquivo(input) {
    const nome = input.files.length > 0 ? input.files[0].name : '';
    document.getElementById('nome-arquivo').textContent = nome;
}

/*==================== Limpar cache para garantir quebra de sessão ====================*/
window.onload = function () {
    if (performance.navigation.type === 2) {
        window.location.reload(true);
    }
};
