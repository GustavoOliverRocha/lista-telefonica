                            <!-- LOGIN -->
                            <div
                                class="tab-pane fade show active"
                                id="login"
                                role="tabpanel"
                            >

                                <form action="/login" method="POST" onsubmit="logar(event)">
                                    <div class="mb-3">
                                        <label for="login" class="form-label">
                                            Login
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="login-email"
                                            name="login"
                                            placeholder="Digite seu login"
                                            required
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="senha-login" class="form-label">
                                            Senha
                                        </label>

                                        <input
                                            type="password"
                                            class="form-control"
                                            id="login-senha"
                                            name="senha"
                                            placeholder="Digite sua senha"
                                            required
                                        >
                                    </div>

                                    <div class="d-grid mt-4">
                                        <button
                                            type="submit"
                                            class="btn btn-primary"
                                            id="login-submit"
                                        >
                                            Entrar
                                        </button>
                                    </div>

                                </form>

                            </div>