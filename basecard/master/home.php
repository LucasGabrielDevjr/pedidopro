<?php
require_once "topo.php";

$msg =  "🙋‍♀️ 😍 *".$nomeempresa."* 😱 😎\n";
$msg .= "\n";
$msg .= "Click no link abaixo 👇 para você acessar e fazer seu pedido com mais agilidade.\n";
$msg .= "\n";
$msg .= "🍱 ".$sitexx."\n";
$msg .= "\n";
$msg .= "Estamos aguardando o seu pedido.\n";
$msg .= "🍟 🍔 🍕 🥟 🍧 🍽\n";
$msg;

?>

<style>
/* Estilos específicos para home.php - Cards verticais */
.home-cards-container {
    max-width: 900px;
    margin: 0 auto;
}

.home-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 24px;
    overflow: hidden;
    border-left: 4px solid #EA1D2C;
}

.home-card-header {
    background: linear-gradient(135deg, rgba(234,29,44,0.05), rgba(234,29,44,0.02));
    border-bottom: 1px solid #e8e8e8;
    padding: 20px 25px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.home-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
    flex-shrink: 0;
}

.icon-whatsapp {
    background: linear-gradient(135deg, #25D366, #128C7E);
    box-shadow: 0 4px 10px rgba(37,211,102,0.3);
}

.icon-qrcode {
    background: linear-gradient(135deg, #667eea, #764ba2);
    box-shadow: 0 4px 10px rgba(102,126,234,0.3);
}

.icon-link {
    background: linear-gradient(135deg, #EA1D2C, #C41E3A);
    box-shadow: 0 4px 10px rgba(234,29,44,0.3);
}

.home-card-title h3 {
    margin: 0 0 5px 0;
    font-size: 18px;
    font-weight: 700;
    color: #333;
}

.home-card-title p {
    margin: 0;
    font-size: 13px;
    color: #666;
}

.home-card-body {
    padding: 25px;
}

.home-content {
    display: flex;
    gap: 25px;
    align-items: flex-start;
}

.home-image {
    flex-shrink: 0;
}

.home-image img {
    max-width: 150px;
    height: auto;
}

.home-text {
    flex: 1;
}

/* WhatsApp */
.whatsapp-input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
    background: #f8f9fa;
    margin-bottom: 15px;
}

.whatsapp-input:focus {
    outline: none;
    border-color: #25D366;
    background: white;
    box-shadow: 0 0 0 3px rgba(37,211,102,0.1);
}

.btn-whatsapp {
    background: linear-gradient(135deg, #25D366, #128C7E);
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 10px rgba(37,211,102,0.3);
    transition: all 0.3s;
}

.btn-whatsapp:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(37,211,102,0.4);
}

/* QR Code */
.qr-container {
    text-align: center;
}

.qr-image {
    display: inline-block;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 15px;
    transition: all 0.3s;
}

.qr-image:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(102,126,234,0.3);
}

.qr-info {
    background: #f5f7fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: left;
}

.qr-info p {
    margin: 0;
    font-size: 13px;
    color: #666;
    line-height: 1.6;
}

.btn-download-qr {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #667eea;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 12px;
    background: rgba(102,126,234,0.1);
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-download-qr:hover {
    background: rgba(102,126,234,0.2);
    color: #5568d3;
}

/* URLs */
.url-main {
    background: linear-gradient(135deg, #EA1D2C, #C41E3A);
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 15px;
    box-shadow: 0 4px 10px rgba(234,29,44,0.3);
}

.url-main p {
    margin: 0;
    color: white;
    font-weight: 600;
    word-break: break-all;
    font-size: 14px;
}

.url-info {
    background: #f5f7fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.url-info p {
    margin: 0;
    font-size: 13px;
    color: #666;
    line-height: 1.6;
}

.url-list {
    background: #f5f7fa;
    padding: 15px;
    border-radius: 8px;
}

.url-item {
    padding: 10px 0;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    gap: 10px;
    align-items: center;
}

.url-item:last-child {
    border-bottom: none;
}

.url-label {
    font-weight: 600;
    color: #333;
    min-width: 100px;
    font-size: 13px;
}

.url-value {
    color: #EA1D2C;
    font-weight: 600;
    word-break: break-all;
    font-size: 13px;
}

/* Responsivo */
@media (max-width: 768px) {
    .home-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .home-text {
        text-align: left;
    }
    
    .url-item {
        flex-direction: column;
        gap: 5px;
        align-items: flex-start;
    }
}
</style>

<div class="slim-mainpanel">
    <div class="container">
        <div class="home-cards-container">
            
            <!-- Card WhatsApp -->
            <div class="home-card">
                <div class="home-card-header">
                    <div class="home-icon icon-whatsapp">
                        <i class="fa fa-whatsapp"></i>
                    </div>
                    <div class="home-card-title">
                        <h3>Enviar Link no WhatsApp</h3>
                        <p>Compartilhe seu cardápio</p>
                    </div>
                </div>
                <div class="home-card-body">
                    <div class="home-content">
                        <div class="home-image">
                            <img src="../img/wp.png" alt="WhatsApp">
                        </div>
                        <div class="home-text">
                            <form onsubmit="event.preventDefault();">
                                <input type="hidden" id="mensagem" value="<?php echo htmlspecialchars($msg); ?>">
                                
                                <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                                    <i class="fa fa-mobile"></i> Número do Cliente
                                </label>
                                <input 
                                    type="text" 
                                    class="whatsapp-input" 
                                    id="celular" 
                                    placeholder="(00) 00000-0000"
                                    maxlength="15"
                                >
                                
                                <button type="submit" class="btn-whatsapp" onclick="enviarMensagem()">
                                    <i class="fa fa-paper-plane"></i>
                                    Enviar no WhatsApp
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card QR Code -->
            <div class="home-card">
                <div class="home-card-header">
                    <div class="home-icon icon-qrcode">
                        <i class="fa fa-qrcode"></i>
                    </div>
                    <div class="home-card-title">
                        <h3>QR Code Delivery</h3>
                        <p>Acesso rápido ao cardápio</p>
                    </div>
                </div>
                <div class="home-card-body">
                    <div class="home-content">
                        <div class="home-image qr-container">
                            <div class="qr-image">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?php print urlencode($sitexx); ?>&size=200x200" alt="QR Code">
                            </div>
                        </div>
                        <div class="home-text">
                            <div class="qr-info">
                                <p><strong>💡 Como usar:</strong><br>
                                Seus clientes podem escanear este QR Code para acessar o cardápio. Use em impressos, adesivos ou displays.</p>
                            </div>
                            <a href="https://api.qrserver.com/v1/create-qr-code/?data=<?php print urlencode($sitexx); ?>&size=800x800" download="qrcode-cardapio.png" class="btn-download-qr" target="_blank">
                                <i class="fa fa-download"></i>
                                Clique para alta resolução
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card URLs -->
            <div class="home-card">
                <div class="home-card-header">
                    <div class="home-icon icon-link">
                        <i class="fa fa-link"></i>
                    </div>
                    <div class="home-card-title">
                        <h3>URLs do Sistema</h3>
                        <p>Links de acesso</p>
                    </div>
                </div>
                <div class="home-card-body">
                    <div class="home-content">
                        <div class="home-image">
                            <img src="../img/logomarca/<?php print $dlogo->foto; ?>" alt="Logo" style="max-width: 120px;">
                        </div>
                        <div class="home-text" style="width: 100%;">
                            <div class="url-main">
                                <p><i class="fa fa-globe"></i> <?php print $sitexx; ?></p>
                            </div>
                            
                            <div class="url-info">
                                <p><strong>📱 Link Principal:</strong><br>
                                Compartilhe via WhatsApp ou redes sociais.</p>
                            </div>
                            
                            <div class="url-list">
                                <div class="url-item">
                                    <span class="url-label">🖥️ PDV:</span>
                                    <span class="url-value"><?=$sitexx;?>pdv</span>
                                </div>
                                <div class="url-item">
                                    <span class="url-label">👨‍🍳 Cozinha:</span>
                                    <span class="url-value"><?=$sitexx;?>cozinha</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div><!-- home-cards-container -->
    </div><!-- container -->
</div><!-- slim-mainpanel -->

<script src="../lib/jquery/js/jquery.js"></script>
<script src="../js/slim.js"></script>

<script>
function enviarMensagem(){
    var celular = document.querySelector("#celular").value;
    celular = celular.replace(/\D/g,'');
    
    if(celular.length < 10) {
        alert('Digite um número válido com DDD!');
        return;
    }
    
    // Adicionar código do país se necessário
    if(celular.length < 13){
        celular = "55" + celular;
    }
    
    var texto = document.querySelector("#mensagem").value;
    texto = encodeURIComponent(texto);
    
    window.open("https://api.whatsapp.com/send?phone=" + celular + "&text=" + texto, "_blank");
}

// Máscara de telefone
document.addEventListener('DOMContentLoaded', function() {
    const celular = document.getElementById('celular');
    
    if(celular) {
        celular.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 11) {
                if (value.length <= 2) {
                    e.target.value = value;
                } else if (value.length <= 7) {
                    e.target.value = `(${value.slice(0, 2)}) ${value.slice(2)}`;
                } else {
                    e.target.value = `(${value.slice(0, 2)}) ${value.slice(2, 7)}-${value.slice(7, 11)}`;
                }
            } else {
                e.target.value = e.target.value.slice(0, 15);
            }
        });
    }
});
</script>

</body>
</html>
<?php
ob_end_flush();
?>