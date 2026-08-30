# Lista Telefônica

Projeto simples desenvolvido como prática de conceitos de **comunicação entre front-end e back-end através de uma API RESTful**, além do desenvolvimento e execução da aplicação em **containers Docker**.

## Objetivo

O principal objetivo deste projeto é praticar conceitos relacionados ao desenvolvimento web, principalmente:

* Comunicação entre front-end e back-end
* Desenvolvimento de APIs RESTful
* Consumo de APIs utilizando JavaScript/Vue.js
* Operações com banco de dados MySQL
* Desenvolvimento utilizando containers Docker

## Funcionalidades

* Cadastro e Login de usuários
* Cadastro de contatos
* Cadastro de telefones para os contatos
* Comunicação entre front-end e back-end através de API RESTful

## Tecnologias

### Back-end / API

* Apache `2.4.68`
* PHP `8.2.33`
* MySQL `8.0.46`

### Front-end

* HTML
* CSS
* JavaScript
* Vue.js `3`

O PHP também é utilizado no front-end para o carregamento das views.

### Testes

* Postman - para testar as requisições

## Estrutura

A aplicação é dividida em duas partes principais:

**Front-end**

* Responsável pela interface e interação com o usuário.
* Consome os endpoints disponibilizados pela API.

**Back-end**

* Disponibiliza a API RESTful.
* Responsável pelas regras de negócio e comunicação com o banco de dados.


## Instalação

1.Acessar o diretório app/config/config.php e inserir os dados do host,nome do banco de dados, usuario e senha do banco de dados e a porta
2.Acessar o diretório public/config/config.php e inserir a URL completa da API que está em (/app)
3.Acessar na url public/login/ para começar a mexer no sistema  
