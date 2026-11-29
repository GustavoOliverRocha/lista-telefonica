<div class="modal fade" id="modal-remover-contato" tabindex="-1" aria-labelledby="confirmarRemocaoContatoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="confirmarRemocaoContatoTitulo">Remover contato</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    Tem certeza que deseja remover o contato <strong>{{ contatoParaRemover ? contatoParaRemover.nome : '' }}</strong>?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" @click="confirmarRemocaoContato" :disabled="salvando">
                    <span v-if="salvando" class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                    {{ salvando ? 'Removendo...' : 'Remover' }}
                </button>
            </div>
        </div>
    </div>
</div>