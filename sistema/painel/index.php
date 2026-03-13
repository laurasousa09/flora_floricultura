<?php 
@session_start();
require_once('../conexao.php');
if(@$_SESSION['nome'] == ""){	
	echo '<script>window.location="../index.php"</script>';
	exit();
}

require_once("cabecalho.php");
?>



<form id="form-config">

  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Nome Site</label>
      <input name="nome" type="text" class="form-control" placeholder="Nome do Site" value="<?php echo $nome_sistema ?>" required>
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Email Site</label>
      <input name="email" type="email" class="form-control" placeholder="Email do Site" value="<?php echo $email_sistema ?>" required>
    </div>

    <div class="col-md-2 col-6 mb-3">
      <label class="form-label">Senha Site</label>
      <input name="senha" type="password" class="form-control" placeholder="Senha do Site" value="<?php echo $senha_sistema ?>" required>
    </div>

    <div class="col-md-2 col-6 mb-3">
      <label class="form-label">Telefone Site</label>
      <input name="telefone" id="telefone" type="text" class="form-control" placeholder="Telefone do Site" value="<?php echo $telefone_sistema ?>">
    </div>
  </div>


  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Endereço</label>
      <input name="endereco" type="text" class="form-control" placeholder="Endereço se Houver" value="<?php echo $endereco_sistema ?>">
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Instagram</label>
      <input name="instagram" type="text" class="form-control" placeholder="@flora_floricultura" value="<?php echo $instagram_sistema ?>">
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Twitter</label>
      <input name="twitter" type="text" class="form-control" placeholder="@flora_floricultura" value="<?php echo $twitter_sistema ?>">
    </div>
  </div>

  <div class="row">
    <div class="col-md-3 mb-3">
      <label class="form-label">Facebook</label>
      <input name="facebook" type="text" class="form-control" placeholder="@flora_floricultura" value="<?php echo $facebook_sistema ?>">
    </div>

    <div class="col-md-3 mb-3">
      <label class="form-label">LinkedIn</label>
      <input name="linkedin" type="text" class="form-control" placeholder="@flora_floricultura" value="<?php echo $linkedin_sistema ?>">
    </div>

    <div class="col-md-3 mb-3">
      <label class="form-label">YouTube</label>
      <input name="youtube" type="text" class="form-control"
        placeholder="@flora_floricultura"
        value="<?php echo $youtube_sistema ?>">
    </div>

    <div class="col-md-3 mb-3">
      <label class="form-label">Cor Template (Hex)</label>
      <input name="cor" type="text" class="form-control" placeholder="#d375ff"  value="<?php echo $cor_sistema ?>">
    </div>
  </div>

 
  <div class="row">
    <div class="col-md-12 mb-3">
      <label class="form-label">Texto Rodapé Site</label>
      <input name="texto_rodape" type="text" class="form-control" placeholder="@flora_floricultura" value="<?php echo $texto_rodape ?>">
    </div>
  </div>

  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Título Contato</label>
      <input name="titulo_contato" type="text" class="form-control" placeholder="Entre em contato" value="<?php echo $titulo_contato ?>" required>
    </div>

    
    <div class="col-md-8 mb-3">
      <label class="form-label">Subtítulo Contato</label>
      <input name="subtitulo_contato" type="text" class="form-control" placeholder="Preencha as informações abaixo para entrar em contato conosco!" value="<?php echo $subtitulo_contato ?>" required>
    </div>

</form>

<div class="row">
	
	<div class="col-md-4 col-8">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Logo (*png)</label>
			<input id="logo" name="logo" type="file" class="form-control" onchange="alterarImg('target-logo', 'logo')">			
		</div>
	</div>
	<div class="col-md-2 col-4">
		<div><img id="target-logo" src="../img/logo.png" width="110px" style="margin-top: 15px"></div>
	</div>

	<div class="col-md-4 col-8">
		<div class="mb-3">
			<label for="exampleFormControlInput1" class="form-label">Ícone (*png)</label>
			<input id="icone" name="icone" type="file" class="form-control" onchange="alterarImg('target-icone', 'icone')">			
		</div>
	</div>
	<div class="col-md-2 col-4">
		<div><img id="target-icone" src="../img/icone.png" width="50px" style="margin-top: 25px"></div>
	</div>

</div>

<div align="right">
 <button class="btn btn-primary" type="submit">Salvar</button>
</div>

<small><div id="mensagem" align="center"></div></small>

</form>

<br><br>
</div>





<script type="text/javascript">

$("#form-config").submit(function () {
	$('#mensagem').text('...Carregando!')

    event.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: "scripts/salvar-config.php",
        type: 'POST',
        data: formData,

        success: function (mensagem) {
            $('#mensagem').text('');
            $('#mensagem').removeClass()
            if (mensagem.trim() == "Salvo com Sucesso") {                        
            	location.reload();
            	$('#mensagem').addClass('text-success')
            	$('#mensagem').text(mensagem)
            } else {
                $('#mensagem').addClass('text-danger')
                $('#mensagem').text(mensagem)
            }


        },

        cache: false,
        contentType: false,
        processData: false,

    });

});


</script>