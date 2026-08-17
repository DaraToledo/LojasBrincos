# 📝 Cadastro de Colaboradores - Lojas Brincos e Companhia

Este projeto foi desenvolvido como atividade prática para as Agendas 1 e 2 da matéria de **Desenvolvimento Web II**. Ele simula um sistema de cadastro de novos colaboradores, demonstrando na prática a comunicação entre o lado do cliente (*client-side*) e o lado do servidor (*server-side*).

---

## 🚀 Como Executar o Projeto Localmente

Para rodar este projeto no seu computador, você precisará de um ambiente de servidor local (como o **XAMPP**).

1. **Ative o Servidor Apache:** 
   Abra o painel de controle do seu XAMPP e clique no botão **Start** ao lado do módulo **Apache**. Ele deve ficar com o fundo verde, indicando que está ativo.

2. **Organize os Arquivos:**
   Crie uma pasta chamada `LojasBrincos` dentro do diretório raiz de projetos do Apache:
   📂 `C:\xampp\htdocs\LojasBrincos`

3. **Copie os Códigos:**
   Salve os dois arquivos do projeto dentro dessa nova pasta:
   * `cadastro.html` (o formulário de cadastro)
   * `processaCadastro.php` (o processador de dados)

4. **Acesse no Navegador:**
   Abra o seu navegador (Chrome, Edge, Firefox, etc.) e digite o seguinte endereço:
   🔗 [http://localhost/LojasBrincos/cadastro.html](http://localhost/LojasBrincos/cadastro.html)

---

## 📁 Estrutura dos Arquivos

### 🌐 1. `cadastro.html` (Front-End)
Responsável por estruturar a interface do formulário e coletar as informações do usuário.
* **Campos coletados:** Nome Completo, Idade, Profissão, Salário Pretendido e Experiência Anterior (campo de texto longo).
* **Método de Envio:** Usa o método **POST** para transmitir as informações ao servidor de forma segura e oculta junto ao protocolo HTTP (sem expor dados sensíveis na URL).
* **Estilização (CSS):** Interface moderna com fundo em degradê (*linear-gradient*), cartão centralizado na tela usando *Flexbox* e efeitos visuais suaves nos botões.

### 🐘 2. `processaCadastro.php` (Back-End)
O arquivo responsável por processar as informações de forma dinâmica no servidor de forma segura.
* **Captura de Dados:** Utiliza a variável superglobal padrão `$_POST` para extrair os valores enviados pelos campos numéricos do HTML.
* **Variáveis Dinâmicas:** Armazena as informações coletadas em variáveis PHP (identificadas pelo caractere `$`) que possuem tipagem dinâmica, ou seja, são definidas automaticamente conforme os valores atribuídos.
* **Exibição e Feedback:** Exibe os dados informados linha por linha e gera uma mensagem de boas-vindas totalmente personalizada utilizando o nome, profissão e experiência profissional informados.
* **Interface Integrada:** O próprio arquivo PHP possui uma estrutura híbrida com HTML e o mesmo CSS do formulário, garantindo que a tela de confirmação de cadastro mantenha a identidade visual bonita e centralizada.

---

## 🧠 Conceitos Teóricos Praticados

* **Client-Side vs. Server-Side:** O navegador do usuário renderiza e processa o HTML/CSS do formulário, enquanto o servidor interpreta e executa a lógica de programação do arquivo PHP, enviando de volta apenas o resultado interpretado.
* **Segurança e Envio (POST):** Uso do método POST para garantir integridade e ocultar parâmetros de requisição sensíveis.
* **Concatenação em PHP:** Junção de textos fixos com variáveis do sistema usando o operador de ponto final (`.`).
* **Interpretação de Variáveis em Strings:** Uso de aspas duplas (`""`) para permitir que o interpretador do PHP processe o valor de variáveis diretamente dentro do texto.
