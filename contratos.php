<?php include 'header.php'; ?>
<div class="contratos-page">
    <h2>Contratos</h2>
    <button class="btn btn-add" onclick="abrirModal()">Adicionar Contrato</button>
</div>

<!-- Modal Fullscreen -->
<div id="modalContrato" class="modal">
    <div class="modal-content">
        <span class="close" onclick="fecharModal()">&times;</span>
        <h2>Novo Contrato</h2>
        
        <div class="form-group" style="margin-top: 20px;">
            <label>Tipo de Pessoa</label>
            <select id="tipoPessoa" onchange="mudarTipoPessoa()" class="form-control">
                <option value="fisica">Pessoa Física</option>
                <option value="juridica">Pessoa Jurídica</option>
            </select>
        </div>

        <form action="salvar_contrato.php" method="POST" id="formPf" style="display:block;">
            <div class="div-contrato">
                <h3>Dados Contrato</h3>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Número Contrato</label>
                        <input type="text" name="numero" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Data</label>
                        <input type="date" name="data" value="<?php echo date('Y-m-d'); ?>" required class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Valor em R$</label>
                        <input type="number" step="0.01" name="valor" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Parcelas</label>
                        <input type="number" name="parcelas" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Plano</label>
                        <select name="plano" required class="form-control">
                            <option value="">Selecione um plano</option>
                            <option value="basico">Plano Básico</option>
                            <option value="avancado">Plano Avançado</option>
                            <option value="premium">Plano Premium</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="div-contrato">
                <h3>Titular</h3>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Nome</label>
                        <input type="text" name="nome" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Matrícula</label>
                        <input type="text" name="matricula" class="form-control">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label>CPF</label>
                        <input type="text" name="cpf" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>RG</label>
                        <input type="text" name="rg" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Emissão</label>
                        <input type="date" name="rg_emissao" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Órgão Expedidor</label>
                        <input type="text" name="rg_orgao" class="form-control">
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group">
                        <label>CNH</label>
                        <input type="text" name="cnh" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Cartão Saúde</label>
                        <input type="text" name="cartao_saude" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>DNV</label>
                        <input type="text" name="dnv" class="form-control">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label>Data Nascimento</label>
                        <input type="date" name="data_nascimento" id="data_nascimento" onchange="calcularIdade()" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Idade</label>
                        <input type="text" name="idade" id="idade" readonly class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="sexo" class="form-control">
                            <option value="masculino">Masculino</option>
                            <option value="feminino">Feminino</option>
                            <option value="indeterminado">Indeterminado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado Civil</label>
                        <select name="estado_civil" class="form-control">
                            <option value="solteiro">Solteiro</option>
                            <option value="casado">Casado</option>
                            <option value="viuvo">Viúvo</option>
                            <option value="divorciado">Divorciado</option>
                            <option value="separado">Separado</option>
                            <option value="outros">Outros</option>
                        </select>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>E-Mail</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label>Tel. Residencial</label>
                        <input type="text" name="tel_residencial" placeholder="(00) 0000-0000" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Tel. Comercial</label>
                        <input type="text" name="tel_comercial" placeholder="(00) 0000-0000" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Tel. Celular</label>
                        <input type="text" name="tel_celular" placeholder="(00) 00000-0000" class="form-control">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Nome do Pai</label>
                        <input type="text" name="nome_pai" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nome da Mãe</label>
                        <input type="text" name="nome_mae" class="form-control">
                    </div>
                </div>
            </div>

            <div class="div-contrato">
                <h3>Endereço</h3>
                <div class="grid-cep">
                    <div class="form-group">
                        <label>CEP</label>
                        <div style="display: flex; gap: 5px;">
                            <input type="text" name="cep" id="cep" class="form-control">
                            <button type="button" onclick="buscarCep()" class="btn-search"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Logradouro</label>
                        <input type="text" name="logradouro" id="logradouro" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Número</label>
                        <input type="text" name="endereco_numero" class="form-control">
                    </div>
                </div>
                <div class="grid-3">
                    <div class="form-group">
                        <label>Complemento</label>
                        <input type="text" name="complemento" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Bairro</label>
                        <input type="text" name="bairro" id="bairro" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Cidade</label>
                        <input type="text" name="cidade" id="cidade" class="form-control">
                    </div>
                </div>
                <div class="grid-4">
                    <div class="form-group">
                        <label>Estado</label>
                        <input type="text" name="estado" id="estado" maxlength="2" class="form-control">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Salvar Contrato</button>
        </form>
        
        <div id="formPj" style="display:none;" class="div-contrato">
            <h3>Dados - Pessoa Jurídica (Em desenvolvimento)</h3>
        </div>
    </div>
</div>

<script>
function abrirModal() {
    document.getElementById('modalContrato').style.display = 'block';
}

function fecharModal() {
    document.getElementById('modalContrato').style.display = 'none';
}

function mudarTipoPessoa() {
    var tipo = document.getElementById('tipoPessoa').value;
    if(tipo === 'fisica') {
        document.getElementById('formPf').style.display = 'block';
        document.getElementById('formPj').style.display = 'none';
    } else {
        document.getElementById('formPf').style.display = 'none';
        document.getElementById('formPj').style.display = 'block';
    }
}

function calcularIdade() {
    const dataNasc = document.getElementById('data_nascimento').value;
    if (!dataNasc) return;
    
    const hoje = new Date();
    const nasc = new Date(dataNasc);
    let idade = hoje.getFullYear() - nasc.getFullYear();
    const m = hoje.getMonth() - nasc.getMonth();
    
    if (m < 0 || (m === 0 && hoje.getDate() < nasc.getDate())) {
        idade--;
    }
    
    document.getElementById('idade').value = idade;
}

function buscarCep() {
    const cep = document.getElementById('cep').value.replace(/\D/g, '');
    if (cep.length !== 8) {
        alert("CEP inválido");
        return;
    }
    
    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(response => response.json())
        .then(data => {
            if (data.erro) {
                alert("CEP não encontrado");
                return;
            }
            document.getElementById('logradouro').value = data.logradouro;
            document.getElementById('bairro').value = data.bairro;
            document.getElementById('cidade').value = data.localidade;
            document.getElementById('estado').value = data.uf;
        })
        .catch(error => console.error('Erro ao buscar CEP:', error));
}
</script>

<?php include 'footer.php'; ?>