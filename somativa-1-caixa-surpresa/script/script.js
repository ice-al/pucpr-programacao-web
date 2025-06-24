/*==================Menu lateral animado===============*/

const itens = document.querySelectorAll('.sidebar li');
const selectionside = document.querySelector('.selectionside');

let activeItem = document.querySelector('.sidebar li.active');

function selectionAnimated(animated) {
    selectionside.style.top = animated.offsetTop + 'px';
}

selectionAnimated(activeItem);
activeItem.classList.add('selectionItem');

itens.forEach(item => {
    item.addEventListener('mouseenter', () => {
        itens.forEach(i => i.classList.remove('selectionItem'));
        item.classList.add('selectionItem');
        selectionAnimated(item);
    })

    item.addEventListener('mouseleave', () => {
        itens.forEach(i => i.classList.remove('selectionItem'));
        activeItem.classList.add('selectionItem');
        selectionAnimated(activeItem);
    })

    item.addEventListener('click', () => {
        itens.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        activeItem = item;
    })
})


/*=========================Buttons====================*/

const btnOpen = document.querySelectorAll('.btn-open')

btnOpen.forEach(buttonOpn => {
    buttonOpn.addEventListener('click', () => {
        alertaOn()
    })
})

/*=========================Alert======================*/

const alerta = document.getElementById('alerta');
const btns = document.querySelectorAll('.btn-open');
const imgAlerta = alerta.querySelector('.cards-alert img');
const mensagemTexto = alerta.querySelector('.cards-alert p');

const mensagens = [
    "Parabéns! Você ganhou uma batata 🥔",
    "Parabéns! Você desbloqueou um prêmio misterioso 🎁",
    "Parabéns! Hoje a sorte está do seu lado 🍀",
    "Parabéns! Você encontrou um segredo escondido ✨",
    "Parabéns! Uma surpresa especial chegou até você 🎉",
    "Parabéns! Você ganhou um vale abraço virtual 🤗"
];

function mensagemAleatoria() {
    const index = Math.floor(Math.random() * mensagens.length);
    return mensagens[index];
}

function alertaOn() {
    alerta.style.display = "flex";
}

function alertaOff() {
    alerta.style.display = "none";
}

function caixaOpen(openCaixa) {
    const btn = openCaixa.currentTarget;
    const id = btn.id;

    const num = id.replace('caixa', '');
    imgAlerta.src = `img/CAIXA_ABERTA(${num}).png`;
    imgAlerta.alt = `Caixa Aberta ${num}`;

    mensagemTexto.textContent = mensagemAleatoria();

    alertaOn();
}

btns.forEach(btn => {
    btn.addEventListener('click', caixaOpen);
});


/*=========================Form======================*/

// Máscara para telefone
document.getElementById('telefone').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 11) {
        value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    } else if (value.length >= 7) {
        value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
    } else if (value.length >= 3) {
        value = value.replace(/(\d{2})(\d{0,5})/, '($1) $2');
    }
    e.target.value = value;
});


// Validação em tempo real
function validateField(field, validator) {
    const value = field.type === 'checkbox' ? field.checked : field.value;
    const isValid = validator(value);
    const errorElement = document.getElementById(field.id + 'Error');

    if (isValid) {
        field.classList.remove('error');
        field.classList.add('success');
        errorElement.style.display = 'none';
    } else {
        field.classList.remove('success');
        field.classList.add('error');
        errorElement.style.display = 'block';
    }

    return isValid;
}

// Validadores
const validators = {
    nome: (value) => value.trim().length >= 2,
    idade: (value) => {
        if (!value) return false;
        const birthDate = new Date(value);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        return age >= 16 && age <= 120;
    },
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    telefone: (value) => /^\(\d{2}\)\s\d{4,5}-\d{4}$/.test(value),
    termos: (value) => value === true
};

// Adicionar eventos de validação
Object.keys(validators).forEach(fieldName => {
    const field = document.getElementById(fieldName);
    if (field) {
        if (field.type === 'checkbox') {
            field.addEventListener('change', () => validateField(field, validators[fieldName]));
        } else {
            field.addEventListener('blur', () => validateField(field, validators[fieldName]));
            field.addEventListener('input', () => {
                if (field.classList.contains('error')) {
                    validateField(field, validators[fieldName]);
                }
            });
        }
    }
});

// Submissão do formulário
document.getElementById('cadastroForm').addEventListener('submit', function (e) {
    e.preventDefault();

    let isFormValid = true;

    // Validar todos os campos obrigatórios
    Object.keys(validators).forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field) {
            const fieldValue = field.type === 'checkbox' ? field.checked : field.value;
            if (!validateField(field, validators[fieldName])) {
                isFormValid = false;
            }
        }
    });

    //Verificação dos elementos para debug
    Object.keys(validators).forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field) {
            const fieldValue = field.type === 'checkbox' ? field.checked : field.value;
            const isValid = validators[fieldName](fieldValue);
            console.log(`${fieldName}:`, fieldValue, '→', isValid ? 'válido' : 'inválido');
        }
    });

    console.log("Formulário válido?", isFormValid);
    if (isFormValid) {
        // Simular envio dos dados

        const formData = new FormData(this);
        const dados = Object.fromEntries(formData.entries());

        localStorage.setItem("dadosFormulario", JSON.stringify(dados));
        //Log pra debug do caminho para nova pagina
        console.log("Salvando no localStorage:", dados);
        window.location.href = "formAction.html";

        // Mostrar mensagem de sucesso
        document.getElementById('successMessage').style.display = 'block';

        // Resetar formulário
        this.reset();

        // Remover classes de validação
        document.querySelectorAll('.success, .error').forEach(el => {
            el.classList.remove('success', 'error');
        });

        // Scroll para o topo
        document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });

        // Ocultar mensagem após 5 segundos
        setTimeout(() => {
            document.getElementById('successMessage').style.display = 'none';
        }, 5000);
    } else {
        // Scroll para o primeiro campo inválido
        const firstError = document.querySelector('.error');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    }
});