Projeto PHP + Tailwind CSS

Requisitos

- PHP (versão 7.4 ou superior): https://www.php.net/downloads
- Node.js e npm (Node.js já inclui o npm): https://nodejs.org/en/download/

Como rodar o projeto

1. Abra o terminal na pasta do projeto.

2. Instale as dependências do Node.js (Tailwind CSS):

npm install

3. Gere o CSS do Tailwind em modo de desenvolvimento (fica monitorando mudanças):

npm run dev

4. Em outro terminal, rode o servidor PHP apontando para a pasta pública:

php -S localhost:8000 -t public

5. Abra o navegador e acesse:

http://localhost:8000

Estrutura do projeto

- public/ — arquivos públicos (HTML/PHP e CSS gerado)
- src/ — arquivo CSS de entrada do Tailwind (input.css)
- package.json — configurações e dependências do Node.js
- tailwind.config.js — configuração do Tailwind CSS

Links Úteis

- Documentação oficial do PHP: https://www.php.net/manual/pt_BR/
- Documentação oficial do Node.js: https://nodejs.org/en/docs/
- Documentação do Tailwind CSS: https://tailwindcss.com/docs/installation

Se tiver dúvidas ou problemas, me avise!
