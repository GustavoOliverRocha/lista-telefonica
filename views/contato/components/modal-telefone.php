            <div class="modal fade" id="modal-telefones-contato" tabindex="-1" aria-labelledby="telefonesContatoTitulo" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title fs-5" id="telefonesContatoTitulo">
                                Telefones de {{ contatoSelecionado ? contatoSelecionado.nome : 'contato' }}
                            </h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>

                        <div class="modal-body">
                            <form @submit.prevent="criarTelefone">
                                <input type="hidden" id="contato-id-telefone" :value="contatoSelecionado.id">
                                <input type="hidden" id="contato-uuid-telefone" :value="contatoSelecionado.uuid">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-5 col-sm-12">
                                        <label for="numero-telefone" class="form-label">
                                            Número do telefone <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="numero-telefone"
                                            :value="telefone.numero"
                                            type="text"
                                            class="form-control"
                                            placeholder="Ex: (99) 99999-9999"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-4 col-sm-12">
                                        <label for="tipo-telefone" class="form-label">
                                            Tipo do telefone <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="tipo-telefone"
                                            :value="telefone.tipo"
                                            type="text"
                                            class="form-control"
                                            placeholder="Ex: Celular, Residencial"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-3 col-sm-12">
                                        <button type="submit" class="btn btn-primary w-100">
                                            Gravar
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive mb-4 mt-3">
                                <table class="table table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Número</th>
                                            <th scope="col">Tipo</th>
                                            <th scope="col" class="text-center"><i class="bi bi-gear-fill"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="telefonesContato.length == 0">
                                            <td colspan="3" class="text-center text-muted py-4">
                                                Nenhum telefone cadastrado para este contato.
                                            </td>
                                        </tr>
                                        <tr v-for="telefone in telefonesContato" :key="telefone.id || telefone.numero + '-' + telefone.tipo">
                                            <td>{{ telefone.numero }}</td>
                                            <td>{{ telefone.tipo }}</td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-danger" @click="removerTelefone(telefone)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>