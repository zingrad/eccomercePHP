# E-commerce PHP

## Descrição

Este é um projeto de e-commerce simples e funcional desenvolvido em PHP, utilizando conceitos de Programação Orientada a Objetos (POO) para demonstrar boas práticas de desenvolvimento. O sistema permite o gerenciamento básico de produtos, clientes, carrinho de compras e processamento de pagamentos através de diferentes métodos, como boleto, cartão de crédito e PayPal. Este projeto foi criado como parte do meu portfólio para demonstrar habilidades em desenvolvimento web backend com PHP.

## Funcionalidades Principais

- **Gerenciamento de Produtos**: Cadastro e exibição de produtos disponíveis para venda.
- **Gerenciamento de Clientes**: Sistema básico para cadastro e administração de clientes.
- **Carrinho de Compras**: Adição, remoção e visualização de itens no carrinho.
- **Métodos de Pagamento**: Implementação de diferentes formas de pagamento utilizando interfaces e polimorfismo (Boleto, Cartão de Crédito, PayPal).
- **Notificações**: Sistema de notificações para eventos como confirmação de pagamento.
- **Interface Responsiva**: Utiliza CSS e JavaScript (jQuery) para uma experiência de usuário básica.

## Tecnologias Utilizadas

- **Backend**: PHP 7+ com POO, interfaces e herança.
- **Frontend**: HTML5, CSS3, JavaScript e jQuery para interatividade.
- **Servidor Local**: XAMPP (Apache + MySQL) para desenvolvimento e testes.
- **Arquitetura**: Padrão MVC básico, com separação de lógica de negócio (classes), apresentação (views) e controle (controlador).

## Instalação e Execução

### Pré-requisitos
- XAMPP instalado (ou similar, como WAMP).
- Navegador web moderno.

### Passos para Instalação
1. **Clone ou Baixe o Projeto**: Coloque a pasta `eccomercePHP` dentro da pasta `htdocs` do XAMPP (geralmente `C:\xampp\htdocs\`).
2. **Inicie o XAMPP**: Abra o painel de controle do XAMPP e inicie os módulos Apache e MySQL.
3. **Acesse o Projeto**: Abra o navegador e vá para `http://localhost/eccomercePHP/`.
4. **Configuração Adicional**: Se o projeto utilizar banco de dados, importe o arquivo SQL (se disponível) para o MySQL via phpMyAdmin.

### Como Executar
- Navegue pelas páginas: home, carrinho, etc.
- Teste as funcionalidades de adicionar produtos ao carrinho e simular pagamentos.

## Estrutura do Projeto

```
eccomercePHP/
├── index.php                 # Página principal e ponto de entrada
├── classes/                  # Classes PHP para lógica de negócio
│   ├── Boleto.php            # Implementação do pagamento por boleto
│   ├── CartaoCredito.php     # Implementação do pagamento por cartão
│   ├── Clientes.php          # Gerenciamento de clientes
│   ├── Controlador.php       # Controlador principal (MVC)
│   ├── Notification.php      # Sistema de notificações
│   ├── PagamentoInterface.php # Interface para métodos de pagamento
│   ├── PayPal.php            # Implementação do pagamento via PayPal
│   ├── Produto.php           # Classe para produtos
│   └── Venda.php             # Classe para vendas
├── lib/                      # Recursos estáticos
│   ├── aurora.css            # Estilos CSS adicionais
│   ├── site.css              # Estilos principais
│   ├── img/                  # Imagens do site
│   └── js/
│       └── jquery.js         # Biblioteca JavaScript jQuery
└── public/                   # Páginas públicas (views)
    ├── carrinho/
    │   └── index.php         # Página do carrinho
    ├── home/
    │   └── home.php          # Página inicial
    └── shared/
        ├── footer.php        # Rodapé compartilhado
        └── header.php        # Cabeçalho compartilhado
```

## Arquitetura e Boas Práticas

- **Programação Orientada a Objetos**: Utiliza classes, interfaces e herança para promover reutilização e manutenção de código.
- **Interface de Pagamento**: A `PagamentoInterface` permite extensibilidade, facilitando a adição de novos métodos de pagamento sem alterar o código existente (princípio Open/Closed do SOLID).
- **Separação de Responsabilidades**: As classes estão organizadas por domínio (produtos, clientes, vendas), seguindo o padrão Single Responsibility.
- **Estrutura MVC**: Embora básica, separa a lógica de apresentação da lógica de negócio.

## Melhorias Futuras

- Integração com banco de dados MySQL para persistência de dados.
- Implementação de autenticação de usuários.
- Adição de testes unitários com PHPUnit.
- Refatoração para frameworks como Laravel ou Symfony para maior escalabilidade.

## Contribuição

Este projeto é parte do meu portfólio pessoal. Sugestões e feedbacks são bem-vindos! Para contribuir:
1. Faça um fork do repositório.
2. Crie uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`).
3. Commit suas mudanças (`git commit -am 'Adiciona nova funcionalidade'`).
4. Push para a branch (`git push origin feature/nova-funcionalidade`).
5. Abra um Pull Request.

## Licença

Este projeto é de código aberto e está sob a licença MIT. Sinta-se à vontade para usar e modificar conforme necessário.

---

**Desenvolvido por [Erick Gomes]** - Projeto demonstrativo para portfólio.

![Preview do projeto](public/eccomerce.png)