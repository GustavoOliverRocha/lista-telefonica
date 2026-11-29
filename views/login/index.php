<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    @import(partials.header)
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-12 col-sm-10 col-md-8 col-lg-5">

                <div class="card shadow border-0">
                    <div class="card-body p-4 p-md-5">

                        <h1 class="text-center mb-4">
                            Minha Aplicação
                        </h1>

                        <!-- Abas -->
                        <ul class="nav nav-tabs nav-fill mb-4" id="authTabs" role="tablist">

                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link active"
                                    id="login-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#login"
                                    type="button"
                                    role="tab"
                                >
                                    Login
                                </button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link"
                                    id="cadastro-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#cadastro"
                                    type="button"
                                    role="tab"
                                >
                                    Cadastro
                                </button>
                            </li>

                        </ul>

                        <!-- Conteúdo das abas -->
                        <div class="tab-content">
                            <!-- LOGIN -->
                            @import(login.components.div-login)

                            <!-- CADASTRO -->
                            @import(login.components.div-cadastro)
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <!-- Vue 3 via CDN -->
     <script src="[[baseUri]]/views/app-js/main.js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        if(getUrlParam('session_expired')){
            alert_fail('Sua sessão expirou. Faça login novamente.','Sessão expirada');
        }

        function limparCampos() {
            document.querySelector('#login-email').value = '';
            document.querySelector('#login-senha').value = '';
            document.querySelectorAll('.form-cadastro-input').forEach(input => input.value = '');
        }
        
        function atualizarLoading(botaoId, carregando, texto) {
            const botao = document.querySelector(`#${botaoId}`);
            botao.disabled = carregando;
            botao.innerHTML = carregando
                ? '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Aguarde...'
                : texto;
        }

        async function logar(event) {

            const url = `${BASE_API_URL}/usuario/logar/`;
            event.preventDefault();
            atualizarLoading('login-submit', true, 'Entrar');

            try {
                const login = document.querySelector('#login-email').value;
                const senha = document.querySelector('#login-senha').value;
                const data = {login: login, senha: senha};
                
                const response = await fetch(url, {
                  method: 'POST',
                  headers: {
                    'Content-Type': 'application/json',
                  },
                  body: JSON.stringify(data),
                });
                
                const result = await response.json();
                if (!response.ok || !result.success) {
                    alert_fail(result.data?.message || `Erro ao fazer login (${response.status})`,'Erro ao fazer login');
                    return;
                }
                window.location.href = `${BASE_URI}/home/`;
            } catch (error) {
                alert_fail('Não foi possível realizar o login. Tente novamente.','Erro ao fazer login');
            } finally {
                atualizarLoading('login-submit', false, 'Entrar');
            }
        }

        async function cadastrar(event) {
            const url = `${BASE_API_URL}/usuario/cadastrar/`;

            event.preventDefault();

            atualizarLoading('cadastro-submit', true, 'Cadastrar');
            let body = Object.fromEntries(new FormData(event.target));
            try {
                const formulario = event.target;
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(body),
                });

                const result = await response.json();
                if (!response.ok || !result.success) {
                    alert_fail(result.data?.message || `Erro ao realizar cadastro (${response.status})`,'Erro ao cadastrar');
                } else {
                    alert_success('Cadastro realizado com sucesso!');
                    limparCampos();
                    bootstrap.Tab.getOrCreateInstance(document.querySelector('#login-tab')).show();
                }
            } catch (error) {
                console.log(error);
                alert_fail('Não foi possível realizar o cadastro. Tente novamente.','Erro ao cadastrar');
            } finally {
                atualizarLoading('cadastro-submit', false, 'Cadastrar');
            }
        }
    </script>

</body>
</html>