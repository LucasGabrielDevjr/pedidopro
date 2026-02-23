# 🍽️ Pedido Pro

> Plataforma SaaS multi-tenant de gestão de pedidos para restaurantes — cardápio digital, PDV, cozinha e painel administrativo integrados.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![Nginx](https://img.shields.io/badge/Nginx-009639?style=flat&logo=nginx&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-D22128?style=flat&logo=apache&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📋 Sobre o Projeto

O **Pedido Pro** é uma solução completa de automação para restaurantes, desenvolvida com arquitetura multi-tenant. Cada restaurante recebe uma instância própria com URL personalizada, isolamento de dados e painel administrativo independente.

O sistema está em produção e sendo utilizado por restaurantes reais, com pedidos processados diariamente.

**Demo:** [https://pedidopro.duckdns.org/espetinhorei/](https://pedidopro.duckdns.org/espetinhorei/)

---

## ✨ Funcionalidades

### 🛒 Cardápio Digital (Cliente)
- Navegação por categorias com imagens dos produtos
- Carrinho de compras com persistência de sessão
- Suporte a produtos com opcionais, tamanhos e meio a meio
- Fluxo completo de pedido: delivery ou retirada
- Integração com ViaCEP para preenchimento automático de endereço
- Verificação de horário de funcionamento em tempo real
- Interface responsiva para mobile e desktop

### 🖥️ PDV (Ponto de Venda)
- Gestão de pedidos em tempo real com atualização automática (30s)
- Alertas sonoros para novos pedidos
- Múltiplos tipos de pedido: delivery, balcão e mesa
- Visualização detalhada de cada pedido
- Controle de status: novo → aceito → saiu para entrega → finalizado
- Relatório de faturamento do dia
- Filtro automático por data (exibe apenas pedidos do dia atual)

### 👨‍🍳 Cozinha (KDS - Kitchen Display System)
- Visualização em tempo real dos pedidos em preparo
- Interface simplificada focada na operação da cozinha
- Atualização automática de status

### 🪑 Mesa
- Cardápio digital para pedidos na mesa via QR Code
- Carrinho individual por mesa
- Acompanhamento do pedido pelo cliente

### ⚙️ Painel Administrativo
- Cadastro e edição de produtos, categorias e grupos
- Gestão de opcionais e variações (tamanhos)
- Configuração de taxas de delivery por bairro
- Personalização visual: logo, banner e cores
- Gestão de mesas e funcionários
- Relatórios de vendas por período
- Controle de horários de funcionamento

---

## 🏗️ Arquitetura

```
┌─────────────────────────────────────────────┐
│                   Cliente                    │
│         https://dominio.com/{slug}/          │
└────────────────────┬────────────────────────┘
                     │ HTTPS
┌────────────────────▼────────────────────────┐
│              Nginx (Reverse Proxy)           │
│         SSL Termination + Clean URLs         │
│         Rotas públicas → Arquivos PHP        │
└────────────────────┬────────────────────────┘
                     │ HTTP :8080
┌────────────────────▼────────────────────────┐
│              Apache + PHP 8.x               │
│         /var/www/html/cardapio/{slug}/       │
└────────────────────┬────────────────────────┘
                     │
┌────────────────────▼────────────────────────┐
│              MySQL (porta 3307)              │
│           Database: cardapio                 │
└─────────────────────────────────────────────┘
```

### Multi-tenant
Cada cliente (restaurante) é um diretório baseado em um template (`basecard`). O sistema usa resolução dinâmica de slug via `$_SERVER['REQUEST_URI']`, sem hardcode de caminhos.

```
/cardapio/
├── basecard/          ← Template base para novos clientes
├── espetinhorei/      ← Instância do restaurante "Espetinho Rei"
├── funcoes/           ← Conexão global ao banco de dados
└── Conexao.php
```

---

## 🔐 Segurança

- **Acesso direto bloqueado** via Nginx (403) para `ajax/`, `master/`, `pdv/`, `cozinha/`, `db/`, `funcoes/`
- **Clean URLs** para todos os endpoints — nenhum arquivo `.php` exposto publicamente
- **SQL Injection** mitigado com `mysqli_real_escape_string()` em todas as queries com input do usuário
- **Display errors** desativado globalmente em produção
- **Directory listing** desabilitado

### Mapeamento de rotas (exemplos)

| URL Pública | Arquivo Interno |
|---|---|
| `/{slug}/api/carrinho/adicionar` | `ajax/produtom.php` |
| `/{slug}/api/pedido/finalizar` | `ajax/pedido.php` |
| `/{slug}/pdv/pedidos` | `pdv/pdv.php` |
| `/{slug}/pdv/detalhes` | `pdv/verpedido.php` |
| `/{slug}/admin` | `master/home.php` |
| `/{slug}/cozinha/pedidos` | `cozinha/tela.php` |

---

## 🚀 Deploy de Novo Cliente

O sistema usa um template base (`basecard`) para gerar novas instâncias:

```bash
# Copiar template
cp -r /var/www/html/cardapio/basecard /var/www/html/cardapio/novo-restaurante

# Criar banco de dados
mysql -u erp_user -p -e "CREATE DATABASE cardapio_novorestaurante;"

# Importar estrutura
mysql -u erp_user -p cardapio_novorestaurante < estrutura.sql

# Configurar base.php com a URL do cliente
sed -i "s|pedidopro.duckdns.org/basecard|dominio.com/novo-restaurante|g" \
  /var/www/html/cardapio/novo-restaurante/db/base.php
```

---

## 🛠️ Stack Técnica

| Tecnologia | Uso |
|---|---|
| PHP 8.x | Backend / server-side rendering |
| MySQL | Banco de dados relacional |
| Nginx | Reverse proxy, SSL, roteamento limpo |
| Apache | Servidor PHP na porta 8080 |
| jQuery / AJAX | Interatividade no frontend |
| Let's Encrypt | Certificado SSL gratuito |
| DuckDNS | Gerenciamento de domínio dinâmico |
| Ubuntu 24.04 | Sistema operacional do VPS |

---

## 📁 Estrutura de Módulos

```
{slug}/
├── index.php              ← Cardápio digital (cliente)
├── ajax/                  ← Endpoints de API (bloqueado externamente)
├── include/               ← Componentes do cardápio
├── db/                    ← Funções e conexão do cardápio
├── master/                ← Painel administrativo (bloqueado externamente)
│   ├── index.php          ← Login admin
│   ├── home.php           ← Dashboard
│   ├── produtos.php       ← Gestão de produtos
│   ├── categorias.php     ← Gestão de categorias
│   ├── db/Funcoes.php     ← Lógica de negócio
│   └── relatorios/        ← Relatórios
├── pdv/                   ← Ponto de venda (bloqueado externamente)
│   ├── index.php          ← Login PDV
│   ├── pdv.php            ← Tela principal
│   ├── ajax/              ← Endpoints do PDV
│   └── db/                ← Funções do PDV
├── cozinha/               ← KDS - Kitchen Display System
│   ├── index.php          ← Login cozinha
│   └── tela.php           ← Tela da cozinha
└── mesa/                  ← Pedidos por mesa
    ├── index.php
    ├── menu.php
    └── ajax/
```

---

## 👨‍💻 Autor

**Lucas Gabriel**
- Desenvolvimento full-stack, infraestrutura e deploy
- [LinkedIn](https://linkedin.com/in/seu-perfil)
- [GitHub](https://github.com/seu-usuario)

---

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.
