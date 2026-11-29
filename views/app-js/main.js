const hideElement = (element) => {
    document.querySelector(element).classList.add('d-none');
}

const showElement = (element) => {
    document.querySelector(element).classList.remove('d-none');
}


const alert_success = (message, title='Operação executada com sucesso', duration = 3) => {

    const toast = Toastify({
        text: `<strong>${title}</strong><br>${message}`,
        duration: duration * 1000,
        gravity: "top",
        position: "center",
        escapeMarkup: false,
        style: {
            background: "linear-gradient(to right, #00b09b, #96c93d)",
        },
        onClick: () => {
            toast.hideToast();
        }
    });

    toast.showToast();
}


const alert_fail = (message, title='Operação falhou', duration = 3) => {

    const toast = Toastify({
        text: `<strong>${title}</strong><br>${message}`,
        duration: duration * 1000,
        gravity: "top",
        position: "center",
        escapeMarkup: false,
        style: {
            background: "linear-gradient(to right, #ff416c, #ff4b2b)",
        },
        onClick: () => {
            toast.hideToast();
        }
    });

    toast.showToast();
}

const alert_warning = (message, title='Atenção', duration = 3) => {

    const toast = Toastify({
        text: `<strong>${title}</strong><br>${message}`,
        duration: duration * 1000,
        gravity: "top",
        position: "center",
        escapeMarkup: false,
        style: {
            background: "linear-gradient(to right, #f7971e, #ffd200)",
        },
        onClick: () => {
            toast.hideToast();
        }
    });

    toast.showToast();
}

function getUrlParam(key){
    const urlParams = new URLSearchParams(window.location.search);
    return (urlParams.has(key)) ? urlParams.get(key) : false;
}

function validarExtensaoArquivo(file, extensoesPermitidas = []) {
    if (!file || !file.name) {
        return false;
    }

    const extensaoArquivo = file.name.split('.').pop()?.toLowerCase();

    if (!extensaoArquivo) {
        return false;
    }

    const extensoes = extensoesPermitidas
        .map(extensao => extensao.replace('.', '').trim().toLowerCase())
        .filter(extensao => extensao.length > 0);

    if (extensoes.length === 0) {
        return false;
    }

    return extensoes.includes(extensaoArquivo);
}

function abrirModal(elementId){
    bootstrap.Modal.getOrCreateInstance(document.getElementById(elementId)).show();
}

function fecharModal(elementId){
    const modalEl = document.getElementById(elementId);
    if (!modalEl) {
        return;
    }

    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
}