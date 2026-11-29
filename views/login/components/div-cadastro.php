                            <div
                                class="tab-pane fade"
                                id="cadastro"
                                role="tabpanel"
                            >

                                <form action="/cadastro" method="POST" onsubmit="cadastrar(event)">

                                    <div id="cadastro-error" class="alert alert-danger d-none" role="alert"></div>

                                    <div class="mb-3">
                                        <label for="nome" class="form-label">
                                            Nome <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control form-cadastro-input"
                                            id="nome"
                                            name="nome"
                                            placeholder="Digite seu nome"
                                            required
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="login-cadastro" class="form-label">
                                            Login <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control form-cadastro-input"
                                            id="login-cadastro"
                                            name="login"
                                            placeholder="Escolha um login"
                                            required
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="senha-cadastro" class="form-label">
                                            Senha <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="password"
                                            class="form-control form-cadastro-input"
                                            id="senha-cadastro"
                                            name="senha"
                                            placeholder="Digite sua senha"
                                            required
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="confirmar-senha" class="form-label">
                                            Confirmar senha <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="password"
                                            class="form-control form-cadastro-input"
                                            id="confirmar-senha"
                                            name="confirma-senha"
                                            placeholder="Digite sua senha novamente"
                                            required
                                        >
                                    </div>

                                    <div class="d-grid mt-4">
                                        <button
                                            type="submit"
                                            class="btn btn-success"
                                            id="cadastro-submit"
                                        >
                                            Cadastrar
                                        </button>
                                    </div>

                                </form>

                            </div>