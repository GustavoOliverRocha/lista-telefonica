<div class="modal fade" id="modal-criar-contato" tabindex="-1" aria-labelledby="novoContatoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form @submit.prevent="criarContato">
                <input type="hidden" id="contato-uuid" :value="contatoSelecionado.uuid">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="novoContatoTitulo">
                        <span v-if="!contatoSelecionado.uuid">Criar contato</span>
                        <span v-else>Editar contato {{contatoSelecionado.nome}}</span>
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
    
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <label for="foto-contato" class="d-inline-block" title="Escolher foto do contato">
                            <img v-if="fotoPreview" :src="fotoPreview" alt="Pré-visualização da foto" class="foto-contato rounded-circle">
                            <span v-else class="foto-contato foto-contato-placeholder rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-secondary">
                                <i class="bi bi-camera fs-2"></i>
                            </span>
                        </label>
                        <input id="foto-contato" class="d-none" type="file" accept="image/*" @change="selecionarFoto">
                        <div class="form-text">Escolha uma foto (opcional)</div>
                    </div>
                    <div class="mb-3">
                        <label for="nome-contato" class="form-label">Nome <span class="text-danger">*</span></label>
                        <input id="nome-contato" :value="contatoSelecionado.nome" type="text" class="form-control" placeholder="Nome do contato" required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao-contato" class="form-label">Descrição</label>
                        <textarea id="descricao-contato" :value="contatoSelecionado.descricao" class="form-control" rows="3" placeholder="Descrição do contato"></textarea>
                    </div>

                    <div>
                        <label for="apelido-contato" class="form-label">Apelido</label>
                        <input id="apelido-contato" :value="contatoSelecionado.apelido" type="text" class="form-control" placeholder="Apelido do contato">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" :disabled="salvando">
                        <span v-if="salvando" class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                        {{ salvando ? 'Salvando...' : 'Salvar contato' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>