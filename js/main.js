// Funções de Modal
function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.toggle("active");

        // Limpar formulários ao fechar, exceto o de detalhes
        if (!modal.classList.contains("active") && modalId !== "modalDetalhes") {
            const forms = modal.querySelectorAll("form");
            forms.forEach(form => form.reset());
        }
    }
}

// Funções específicas para o modal de fornecedor
function openAddFornecedorModal() {
    document.getElementById("modalFornecedorTitle").textContent = "Cadastrar Novo Fornecedor";
    document.getElementById("fornecedorAction").value = "add_fornecedor";
    document.getElementById("fornecedorId").value = "";
    document.getElementById("formFornecedor").reset();
    toggleModal("modalFornecedor");
}

function closeFornecedorModal() {
    toggleModal("modalFornecedor");
    document.getElementById("formFornecedor").reset();
}

// Fechar modal ao clicar fora do conteúdo
document.addEventListener("click", function(event) {
    if (event.target.classList.contains("modal")) {
        event.target.classList.remove("active");
    }
});

// Função para salvar/editar fornecedor
async function salvarFornecedor(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    try {
        const response = await fetch("includes/fornecedores.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();

        if (result.success) {
            mostrarNotificacao(result.message, "success");
            closeFornecedorModal();
            setTimeout(() => {
                window.location.href = "?page=fornecedores";
            }, 1000);
        } else {
            mostrarNotificacao(result.message, "error");
        }
    } catch (error) {
        console.error("Erro ao salvar fornecedor:", error);
        mostrarNotificacao("Erro de comunicação com o servidor.", "error");
    }

    return false;
}

// Função para editar fornecedor (preencher modal)
async function editFornecedor(id) {
    try {
        const response = await fetch(`includes/fornecedores.php?action=get_fornecedor&id=${id}`);
        const result = await response.json();

        if (result.success) {
            const fornecedor = result.data;
            document.getElementById("modalFornecedorTitle").textContent = "Editar Fornecedor";
            document.getElementById("fornecedorAction").value = "edit_fornecedor";
            document.getElementById("fornecedorId").value = fornecedor.id;
            document.getElementById("nome").value = fornecedor.nome;
            document.getElementById("cnpj").value = fornecedor.cnpj;
            document.getElementById("email").value = fornecedor.email;
            document.getElementById("telefone").value = fornecedor.telefone || "";
            document.getElementById("endereco").value = fornecedor.endereco || "";
            toggleModal("modalFornecedor");
        } else {
            mostrarNotificacao(result.message, "error");
        }
    } catch (error) {
        console.error("Erro ao buscar fornecedor para edição:", error);
        mostrarNotificacao("Erro de comunicação com o servidor.", "error");
    }
}

// Função para excluir fornecedor
async function deleteFornecedor(id) {
    if (confirm("Tem certeza que deseja excluir este fornecedor? Esta ação é irreversível e excluirá todas as ordens de compra associadas.")) {
        const formData = new FormData();
        formData.append("action", "delete_fornecedor");
        formData.append("id", id);

        try {
            const response = await fetch("includes/fornecedores.php", {
                method: "POST",
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                mostrarNotificacao(result.message, "success");
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                mostrarNotificacao(result.message, "error");
            }
        } catch (error) {
            console.error("Erro ao excluir fornecedor:", error);
            mostrarNotificacao("Erro de comunicação com o servidor.", "error");
        }
    }
}

// Função para salvar ordem de compra
async function salvarOrdem(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    // Validação básica
    if (!formData.get("fornecedor_id") || !formData.get("descricao") || !formData.get("valor")) {
        mostrarNotificacao("Por favor, preencha todos os campos obrigatórios.", "error");
        return false;
    }

    try {
        const response = await fetch("includes/ordens.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();

        if (result.success) {
            mostrarNotificacao(result.message, "success");
            toggleModal("modalOrdem");
            setTimeout(() => {
                window.location.href = "?page=ordens";
            }, 1000);
        } else {
            mostrarNotificacao(result.message, "error");
        }
    } catch (error) {
        console.error("Erro ao salvar ordem de compra:", error);
        mostrarNotificacao("Erro de comunicação com o servidor.", "error");
    }

    return false;
}

// Função para filtrar ordens por status
function filtrarOrdens() {
    const filtro = document.getElementById("filtroStatus").value;
    const tabela = document.getElementById("tabelaOrdens");
    const linhas = tabela.querySelectorAll("tbody tr");

    linhas.forEach(linha => {
        const status = linha.getAttribute("data-status");

        if (filtro === "" || status === filtro) {
            linha.style.display = "";
        } else {
            linha.style.display = "none";
        }
    });
}

// Função para ver detalhes da ordem
async function verDetalhes(ordemId) {
    try {
        const response = await fetch(`includes/ordens.php?action=get_detalhes&id=${ordemId}`);
        const detalhes = await response.json();

        if (detalhes.success) {
            const conteudo = `
                <div class="detalhe-item">
                    <div class="detalhe-label">ID da Ordem</div>
                    <div class="detalhe-valor">#${detalhes.data.id}</div>
                </div>
                <div class="detalhe-item">
                    <div class="detalhe-label">Descrição</div>
                    <div class="detalhe-valor">${detalhes.data.descricao}</div>
                </div>
                <div class="detalhe-item">
                    <div class="detalhe-label">Fornecedor</div>
                    <div class="detalhe-valor">${detalhes.data.fornecedor_nome}</div>
                </div>
                <div class="detalhe-item">
                    <div class="detalhe-label">Valor Total</div>
                    <div class="detalhe-valor">R$ ${parseFloat(detalhes.data.valor).toLocaleString("pt-BR", {minimumFractionDigits: 2, maximumFractionDigits: 2})}</div>
                </div>
                <div class="detalhe-item">
                    <div class="detalhe-label">Status</div>
                    <div class="detalhe-valor"><span class="status-badge status-${detalhes.data.status.toLowerCase().replace(/ /g, "-")}">${detalhes.data.status}</span></div>
                </div>
                <div class="detalhe-item">
                    <div class="detalhe-label">Data de Criação</div>
                    <div class="detalhe-valor">${new Date(detalhes.data.data_criacao).toLocaleDateString("pt-BR")}</div>
                </div>
                <div class="detalhe-item">
                    <div class="detalhe-label">Observações</div>
                    <div class="detalhe-valor">${detalhes.data.observacoes || "N/A"}</div>
                </div>
            `;

            document.getElementById("conteudoDetalhes").innerHTML = conteudo;
            toggleModal("modalDetalhes");
        } else {
            mostrarNotificacao(detalhes.message, "error");
        }
    } catch (error) {
        console.error("Erro ao buscar detalhes da ordem:", error);
        mostrarNotificacao("Erro de comunicação com o servidor.", "error");
    }
}

// Função para aprovar ordem
async function aprovarOrdem(ordemId) {
    if (confirm("Deseja realmente aprovar esta ordem de compra?")) {
        const formData = new FormData();
        formData.append("action", "aprovar_ordem");
        formData.append("ordem_id", ordemId);

        try {
            const response = await fetch("includes/ordens.php", {
                method: "POST",
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                mostrarNotificacao(result.message, "success");
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                mostrarNotificacao(result.message, "error");
            }
        } catch (error) {
            console.error("Erro ao aprovar ordem:", error);
            mostrarNotificacao("Erro de comunicação com o servidor.", "error");
        }
    }
}

// Função para gerar relatório (a lógica de filtragem já está no PHP, aqui apenas aciona o submit do formulário)
function gerarRelatorio() {
    // O formulário de relatório já tem method="GET" e action="index.php",
    // então um submit simples recarregará a página com os filtros aplicados.
    document.getElementById("formRelatorio").submit();
}

// Função para exportar relatório
function exportarRelatorio(formato) {
    console.log("Exportando relatório em formato:", formato);

    if (formato === "pdf") {
        mostrarNotificacao("Funcionalidade de exportação PDF em desenvolvimento.", "info");
    } else if (formato === "excel") {
        mostrarNotificacao("Funcionalidade de exportação Excel em desenvolvimento.", "info");
    }
}

// Função para mostrar notificações
function mostrarNotificacao(mensagem, tipo = "info") {
    // Criar elemento de notificação
    const notificacao = document.createElement("div");
    notificacao.className = `notificacao notificacao-${tipo}`;
    notificacao.textContent = mensagem;

    // Estilos inline para a notificação
    notificacao.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background-color: ${tipo === "success" ? "#10b981" : tipo === "error" ? "#ef4444" : "#06b6d4"};
        color: white;
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        font-weight: 500;
    `;

    // Adicionar ao body
    document.body.appendChild(notificacao);

    // Remover após 3 segundos
    setTimeout(() => {
        notificacao.style.animation = "slideOutRight 0.3s ease";
        setTimeout(() => {
            document.body.removeChild(notificacao);
        }, 300);
    }, 3000);
}

// Adicionar animações CSS dinamicamente
const style = document.createElement("style");
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Formatação automática de campos
document.addEventListener("DOMContentLoaded", function() {
    // Formatação de CNPJ
    const cnpjInputs = document.querySelectorAll("input[name=\"cnpj\"]");
    cnpjInputs.forEach(input => {
        input.addEventListener("input", function(e) {
            let value = e.target.value.replace(/\D/g, "");
            if (value.length <= 14) {
                value = value.replace(/^(\d{2})(\d)/, "$1.$2");
                value = value.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
                value = value.replace(/\.(\d{3})(\d)/, ".$1/$2");
                value = value.replace(/(\d{4})(\d)/, "$1-$2");
                e.target.value = value;
            }
        });
    });

    // Formatação de valor monetário
    const valorInputs = document.querySelectorAll("input[name=\"valor\"]");
    valorInputs.forEach(input => {
        input.addEventListener("blur", function(e) {
            if (e.target.value) {
                const valor = parseFloat(e.target.value);
                e.target.value = valor.toFixed(2);
            }
        });
    });
});

// Log de inicialização
console.log("PayFlow Systems - Sistema inicializado com sucesso!");
console.log("Desenvolvido pela Equipe #5 - Projeto de Gerência de Projetos");

