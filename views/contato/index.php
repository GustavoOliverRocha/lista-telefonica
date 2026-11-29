<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>

    @import(partials.header)
    <script>
       
    </script>

    <style>
        .spin {
            display: inline-block;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .foto-contato {
            width: 112px;
            height: 112px;
            object-fit: cover;
            cursor: pointer;
        }

        .foto-contato-placeholder {
            border: 2px dashed #adb5bd;
            cursor: pointer;
        }

        .card-contato {
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
        }

        .card-contato:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.5rem rgba(13, 110, 253, 0.12) !important;
            border-color: rgba(13, 110, 253, 0.35) !important;
        }
    </style>
</head>

<body class="bg-light">
    <div id="app">
        <!-- Tela de carregamento -->
        <div v-if="loading" class="vh-100 d-flex justify-content-center align-items-center">
            <div class="text-center">
                <i class="bi bi-arrow-repeat fs-1 text-primary spin"></i>
                <p class="text-muted mt-3 mb-0">Carregando contatos...</p>
            </div>
        </div>

        <!-- Conteúdo só aparece após o carregamento -->
        <div v-else>
            <!-- Barra de navegação -->
            @import(partials.navbar)

            <main class="container py-5">
                <div class="mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h2 class="mb-2">Bem-vindo, {{ usuario.nome }}!</h2>
                            <h4 class="mb-2">Meus contatos</h4>
                            <p class="text-muted mb-0">Lista de contatos pessoais.</p>
                        </div>

                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-criar-contato" @click=editarContato()>
                            <i class="bi bi-person-plus me-1"></i>
                            Novo contato
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    <div
                        v-for="contato in contatos"
                        :key="contato.uuid || contato.id"
                        class="col-12 col-md-6 col-lg-4"
                    >
                        <div
                            class="card card-contato h-100 shadow-sm border-0 position-relative"
                            @click="abrirModalTelefones(contato)"
                            role="button"
                            tabindex="0"
                            @keydown.enter.prevent="abrirModalTelefones(contato)"
                            @keydown.space.prevent="abrirModalTelefones(contato)"
                        >
                            <div class="dropdown card-actions position-absolute top-0 end-0 m-2" style="z-index: 2;">
                                <button
                                    type="button"
                                    class="btn btn-light btn-sm rounded-circle border shadow-sm d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    @click.stop
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                    <li>
                                        <button type="button" class="dropdown-item" @click.stop="editarContato(contato)">
                                            <i class="bi bi-pencil-square me-2"></i>Editar
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item text-danger" @click.stop="abrirModalRemoverContato(contato)">
                                            <i class="bi bi-trash me-2"></i>Remover
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body text-center pt-5">
                                <img
                                    :src="contato.foto_url || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(contato.nome || 'Contato') + '&background=dee2e6&color=495057'"
                                    :alt="'Foto de ' + contato.nome"
                                    class="rounded-circle border mb-3"
                                    style="width: 112px; height: 112px; object-fit: cover;"
                                >
                                <h5 class="card-title mb-2">
                                    <span v-if="contato.apelido">
                                        {{contato.apelido}}
                                        <br>
                                        <span class="text-muted" style="font-size: 15px;">({{contato.nome}})</span>
                                    </span>
                                    <span v-else>{{contato.nome}}</span>
                                </h5>
                                <p class="card-text text-muted mb-0">{{ contato.descricao || 'Sem descrição adicionada.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div v-if="contatos.length === 0" class="col-12">
                        <div class="alert alert-info mb-0">
                            Nenhum contato encontrado.
                        </div>
                    </div>
                </div>
            </main>
            @import(contato.components.modal-criar-contato)
            @import(contato.components.modal-remover-contato)
            @import(contato.components.modal-telefone)
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="[[baseUri]]/views/app-js/main.js"></script>
    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    usuario: {},
                    telefone:{},
                    loading: true,
                    contatos: [],
                    contatoSelecionado: {},
                    telefonesContato: [],
                    salvando: false, // Indica se o contato está sendo salvo
                    fotoPreview: '',
                    fotoSelecionada: null,
                    contatoParaRemover: null,
                    novoTelefone: {
                        numero: '',
                        tipo: ''
                    }
                };
            },

            async mounted() {
                await validarSessao(this);
                await this.getContatos();
            },

            methods: {
                selecionarFoto(event) {
                    const foto = event.target.files[0];

                    if (!foto) {
                        return;
                    }

                    const extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

                    if (!validarExtensaoArquivo(foto, extensoesPermitidas)) {
                        alert_fail('Arquivo inválido. Envie apenas JPG, JPEG, PNG ou WEBP.', 'Arquivo não permitido',6);
                        event.target.value = '';
                        this.fotoSelecionada = null;
                        this.fotoPreview = '';
                        return;
                    }

                    this.fotoSelecionada = foto;
                    this.fotoPreview = URL.createObjectURL(foto);
                },

                resetarFormularioContato() {
                    this.contatoSelecionado = {
                        nome: '',
                        descricao: '',
                        apelido: '',
                        foto_url: ''
                    };
                },

                editarContato(contato = {}) {
                    this.contatoSelecionado = contato;
                    this.fotoPreview = contato.foto_url || '';
                    this.fotoSelecionada = null;
                    abrirModal('modal-criar-contato');
                },

                abrirModalRemoverContato(contato) {
                    this.contatoParaRemover = contato;
                    abrirModal('modal-remover-contato');
                },

                async confirmarRemocaoContato() {
                    if (!this.contatoParaRemover) {
                        return;
                    }

                    this.salvando = true;

                    try {
                        const response = await fetch(BASE_API_URL + '/contato/remover', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                uuid: this.contatoParaRemover.uuid
                            })
                        });

                        if (!response.ok) {
                            throw new Error(`Response status: ${response.status}`);
                        }

                        const json = await response.json();
                        if (!json.success) {
                            alert_fail(json.data?.message || 'Não foi possível remover o contato.', 'Erro ao remover contato');
                            return;
                        }

                        alert_success('Contato removido com sucesso!');
                        fecharModal('modal-confirmar-remocao-contato');
                        this.contatoParaRemover = null;
                        await this.getContatos();
                    } catch (error) {
                        console.error('Erro ao remover contato:', error);
                        alert_fail('Não foi possível remover o contato no momento.', 'Erro ao remover contato');
                    } finally {
                        this.salvando = false;
                    }
                },

                async criarContato() {
                    const url = BASE_API_URL + '/contato/cadastrar';
                    this.salvando = true;

                    const dados = {
                        nome: document.querySelector('#nome-contato').value,
                        descricao: document.querySelector('#descricao-contato').value,
                        apelido: document.querySelector('#apelido-contato').value,
                    };

                    const formData = new FormData();
                    if(this.contatoSelecionado.uuid){
                        formData.append('uuid', this.contatoSelecionado.uuid);
                    }
                    formData.append('nome', dados.nome);
                    formData.append('descricao', dados.descricao);
                    formData.append('apelido', dados.apelido);

                    if (this.fotoSelecionada) {
                        formData.append('foto', this.fotoSelecionada, this.fotoSelecionada.name);
                    }
                    dados.foto = this.fotoSelecionada ? this.fotoSelecionada.name : null;
        
                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            body: formData,
                        });

                        if (!response.ok) {
                            throw new Error(`Response status: ${response.status}`);
                        }

                        let json = await response.json();
                        if(!json.success) {
                           console.log('Erro ao salvar contato:', json);
                           alert_fail(json.data.message);
                           return;
                        }
                        alert_success(this.contatoSelecionado.uuid ? 'Contato atualizado com sucesso!' : 'Contato criado com sucesso!');
                        await this.getContatos();
                        this.resetarFormularioContato();
                        fecharModal('modal-criar-contato');
                        
                    } catch (error) {
                        console.log('Erro ao salvar contato:', error);
                        alert_fail(error || 'Não foi possível salvar o contato.');
                    } finally {
                        this.salvando = false;
                    }
                },

                async getContatos() {
                    try {
                        const url = BASE_API_URL + '/contato/listar'
                        const response = await fetch(url);

                        if (!response.ok) {
                            throw new Error(`Response status: ${response.status}`);
                        }

                        const result = await response.json();
                        this.contatos = (result.data.contatos || []).map((contato) => ({
                            ...contato,
                            telefones: Array.isArray(contato.telefones) ? contato.telefones : []
                        }));
                    } catch (error) {
                        console.error("Erro ao carregar contatos:", error);
                        this.contatos = [];
                    } finally {
                        this.loading = false;
                    }
                },



                abrirModalTelefones(contato) {
                    this.contatoSelecionado = contato;
                    this.getTelefonesByContato(contato);
                    abrirModal('modal-telefones-contato');
                },

                async getTelefonesByContato(contato) {
                    this.telefonesContato = [];

                    const url = BASE_API_URL + '/contato/telefones/?contato_uuid=' + contato.uuid;

                    const response = await fetch(url);

                    if (!response.ok) {
                        throw new Error(`Response status: ${response.status}`);
                    }

                    const result = await response.json();
                    console.log(result);

                    if(result.success){
                        this.telefonesContato = result.data.telefones;
                    }
                },

                async criarTelefone() {
                    const url = BASE_API_URL + '/telefone/cadastrar';
                    this.salvando = true;

                    const formData = new FormData();
                    formData.append('contato_id', document.querySelector('#contato-id-telefone').value);
                    formData.append('contato_uuid', document.querySelector('#contato-uuid-telefone').value);
                    formData.append('numero', document.querySelector('#numero-telefone').value);
                    formData.append('tipo', document.querySelector('#tipo-telefone').value);

                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            body: formData,
                        });

                        if (!response.ok) {
                            throw new Error(`Response status: ${response.status}`);
                        }

                        let json = await response.json();
                        if(!json.success) {
                           alert_fail(json.data.message, 'Erro ao criar telefone de contato');
                           return;
                        }
                        
                        alert_success('Telefone criado com sucesso!');
                        this.getTelefonesByContato(this.contatoSelecionado);
                    } catch (error) {
                        console.log('Erro ao criar contato:', error);
                        alert_fail(error, 'Erro ao criar telefone');
                    } finally {
                        this.salvando = false;
                    }
                },

                async removerTelefone(telefone){
                    const url = BASE_API_URL + '/telefone/remover';

                    console.log(telefone.uuid);

                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                uuid: telefone.uuid
                            }),
                        });

                        if (!response.ok) {
                            throw new Error(`Response status: ${response.status}`);
                        }

                        let json = await response.json();
                        console.log(json);
                        if(!json.success) {
                           alert_fail(json.data.message, 'Erro ao remover telefone do contato');
                           return;
                        }
                        
                        alert_success('Telefone removido com sucesso!');
                        this.getTelefonesByContato(this.contatoSelecionado);
                    } catch (error) {
                        console.log('Erro ao criar contato:', error);
                        alert_fail(error, 'Erro ao criar telefone');
                    } finally {
                        this.salvando = false;
                    }
                }
            }
        }).mount("#app");
    </script>
</body>
</html>
