@extends('adminlte::page')

@section('title', 'Painel do Administrador - Revisar Publicação')

@section('content_header')
<h1 class="display-3">Adicionar Recurso de Tecnologia Assitiva</h1>
<p class="mt-3 ml-2"> Preencha o formulário e cadastre o recurso já com as tags e a publicação autorizadas.</p>
@stop

@section('content')
@php ($contadorUrls=0)
<div class="container">
<div id="alert-erros-formulario" tabindex="-1" class="alert alert-danger d-none">
    Por favor verifique o formulário novamente, alguns campos não foram preenchidos corretamente.
</div>
<form id="formCadastroRecursoTA" method="POST" action="{{ route('insereRecursoTA') }}" enctype="multipart/form-data">
	@csrf
	<fieldset>
		<legend class="h3">Informações básicas</legend>

		<div class="form-group required mt-3" role="group">
			<label for="titulo" class="text-md-right">
				{{ __('Título') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
			</label>
			<div class="">
				<input id="titulo" type="text" class="form-control" name="titulo" value="{{ old('titulo') }}" autofocus spellcheck="true">
			</div>
		</div>

		<div class="form-group required mt-3" role="group">
				<label for="slug" class="text-md-right">
					{{ __('Slug') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
					<span class="small">
						(Uma sugestão de slug será gerada com base no título informado, porém, o slug deve ser único para cada
						recurso, assim pode ser necessário editá-lo)
					</span>
				</label>
				<div class="">
					<input id="slug" type="text" class="form-control"
					name="slug" value="{{ old('slug') }}"
					placeholder="Preencha o título para gerar o slug" autofocus spellcheck="true">
				</div>
			</div>

		<div class="form-group required" role="group">
			<label for="descricao" id="descricao-label" class="text-md-right">
				{{ __('Breve descrição') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
			</label>
			<div class="">
				<textarea class="form-control descricao" id="descricao" name="descricao" rows="8" spellcheck="true"></textarea>
			</div>
		</div>



		<div class="form-group required">
			<label for="siteFabricante" class="text-md-right">
				{{ __('Site do recurso') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
			</label>
			<div class="">
				<input id="siteFabricante" type="text" class="form-control" name="siteFabricante" value="{{ old('siteFabricante') }}">
			</div>
		</div>

		<div id="divLicenca" class="form-group">
			<label for="licenca" class="text-md-right">
				{{ __('Licença') }}
			</label>
			<div class="">
				<input id="licenca" type="text" class="form-control" name="licenca" value="{{ old('licenca') }}">
			</div>
		</div>

		<div class="form-group required">
			<label for="tags" id="tags-label" class="text-md-right">
				{{ __('Tags') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
				<span class="small">(Informe tags relacionadas as características do recurso e da licença(ex: Pago, Gratuito, ...), priorize a utilização de tags já existentes)</span>
			</label>
			<div class="">
				<input type="text" class="form-control" name="tags" id="tags"/>
			</div>
		</div>
	</fieldset>

	<hr>

	<div id="status-adicao-links" class="sr-only" role="status">
	</div>

	<fieldset>
		<legend id="videos-label" class="mt-4 h3">Vídeos relacionados</legend>
		<p> Informe o endereço (url) de vídeos sobre a tecnologia assistiva</p>
		<div id="divVideos" class="form-group row" role="group" aria-labelledby="videos-label">
			<label for="urlVideo" class="col-md-2 col-form-label text-md-right">{{ __('Link para o vídeo') }}</label>
			<div class="col-md-10 form-inline">
				<input id="urlVideo" type="url"  class="w-75 form-control @error('videos[]') is-invalid @enderror" name="video" value="{{ old('video') }}">
				<button id="btnAdicionarVideo" type="button" class="w-25 btn btn-primary" aria-label="Adicionar o vídeo">
					<i class="fas fa-check-square fa-1"></i>
				</button>
				@error('videos[]')
				<span class="invalid-feedback" role="alert">
					<strong>{{ $message }}</strong>
				</span>
				@enderror
			</div>
			<div class="offset-md-1 col-md-10 mt-4">
				<p>{{__('Vídeos a serem cadastrados para este recurso:')}}</p>
				<ul id="videos" class="list-group list-group-flush text-center">
					<li id="avisoListaVazia-videos" class="list-group-item">Não serão adicionados vídeos</li>
				</ul>
			</div>
		</div>
	</fieldset>

	<hr>

	<fieldset>
		<legend id="arquivos-label" class="mt-4 h3">Arquivos</legend>
		<p> Informe, se houver, endereços (url) para acessar arquivos relacionados ao recurso a ser cadastrado </p>
		<div id="divArquivos" class="form-group row" role="group" aria-labelledby="arquivos-label">
			<label for="urlArquivo" class="col-md-2 col-form-label text-md-right">{{ __('Link para o arquivo') }}</label>
			<div class="col-md-10 form-inline">
				<input id="urlArquivo" type="url"  class="w-75 form-control @error('arquivos[]') is-invalid @enderror" name="arquivo" value="{{ old('arquivo') }}">
				<button id="btnAdicionarArquivo" type="button" class="w-25 btn btn-primary" aria-label="Adicionar o arquivo">
					<i class="fas fa-check-square fa-1"></i>
				</button>
				@error('arquivos[]')
				<span class="invalid-feedback" role="alert">
					<strong>{{ $message }}</strong>
				</span>
				@enderror
			</div>
			<div class="offset-md-1 col-md-10 mt-4">
				<p>{{__('Arquivos a serem cadastrados para este recurso:')}}</p>
				<ul id="arquivos" class="list-group list-group-flush text-center">
					<li id="avisoListaVazia-arquivos" class="list-group-item">Não serão adicionados arquivos</li>
				</ul>
			</div>
		</div>
	</fieldset>

	<hr>

	<fieldset>
		<legend id="manuais-label" class="mt-4 h3">Manuais</legend>
		<p> Informe, se houver, endereços (url) para acessar manuais relacionados ao recurso a ser cadastrado </p>
		<div id="divManuais" class="form-group row" role="group" aria-labelledby="manuais-label">
			<label for="urlManual" class="col-md-2 col-form-label text-md-right">{{ __('Link para o manual') }}</label>
			<div class="col-md-10 form-inline">
				<input id="urlManual" type="url"  class="w-75 form-control @error('manuais[]') is-invalid @enderror" name="manual" value="{{ old('manual') }}">
				<button id="btnAdicionarManual" type="button" class="w-25 btn btn-primary" aria-label="Adicionar o manual">
					<i class="fas fa-check-square fa-1"></i>
				</button>
				@error('manuais[]')
				<span class="invalid-feedback" role="alert">
					<strong>{{ $message }}</strong>
				</span>
				@enderror
			</div>
			<div class="offset-md-1 col-md-10 mt-4">
				<p>{{__('Manuais a serem cadastrados para este recurso:')}}</p>
				<ul id="manuais" class="list-group list-group-flush text-center">
					<li id="avisoListaVazia-manuais" class="list-group-item">Não serão adicionados manuais</li>
				</ul>
			</div>
		</div>
	</fieldset>

	<hr>

	<fieldset>
		<legend id="fotos-label-cab" class="obrigatorio mt-4 h3">
			Fotos do recurso
			<span class="sr-only">&nbsp;(Campo requerido)</span>
		</legend>
		<ul>
			<li>Carregue pelo menos uma foto sobre a tecnologia assistiva no formato png, jpg ou  jpeg</li>
			<li>
				Em alguns casos pode ser necessário redimensionar sua imagem para ser aceita pelo sistema,
				para isso utilize o programa de manipulação de imagens de sua preferência.</li>
			<li>
				Para carregar múltiplas imagens, selecione todas as imagens que deseja e arraste até a área abaixo
				ou clique no botão "Procurar" e selecione todas as imagens que deseja enviar.
			</li>
		</ul>

		<div id="divFotos" class="form-group required row" role="group" aria-labelledby="fotos-label-cab">
			<div id="fotoDestaque" class="col-md-12">
				<label for="fotos" id="fotos-label" class="sr-only">
					Adicionar imagens do produto
					<span id="fotos-errors-messages"></span>
				</label>
				<input id="fotos" name="fotos[]" accept="image/*" type="file" data-browse-on-zone-click="true"
						multiple data-show-upload="false" data-show-caption="true"
						data-msg-placeholder="Faça o upload de ao menos uma foto do recurso"
						data-allowed-file-extensions='["jpg", "jpeg", "png"]'>
			</div>
			<div id="fotos-invalid-msg-placeholder"></div>
		</div>
	</fieldset>

	<hr>

	<fieldset>
		<legend class="h3">Informações para contato</legend>


		<div class="form-group required mt-3" role="group">
			<label for="contato_nome" class="text-md-right">
				{{ __('Nome') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
			</label>
			<div class="">
				<input id="contato_nome" type="text" class="form-control" name="contato_nome" value="{{ old('contato_nome') }}" autofocus>
			</div>
		</div>

		<div class="form-group required  mt-3" role="group">
			<label for="contato_email" class=" text-md-right">
				{{ __('E-mail') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
			</label>
			<div class="">
				<input id="contato_email" type="text" class="form-control" name="contato_email" value="{{ old('contato_email') }}" autofocus>
			</div>
		</div>

		<div class="form-group required  mt-3" role="group">
			<label for="contato_telefone" class="text-md-right">
				{{ __('Telefone') }}
				<span class="sr-only">&nbsp;(Campo requerido)</span>
			</label>
			<div class="">
				<input id="contato_telefone" type="text" class="form-control" name="contato_telefone" value="{{ old('contato_telefone') }}" autofocus>
			</div>
		</div>

		<div class="form-group mt-3" role="group">
			<label for="contato_instituicao" class="text-md-right">
				{{ __('Instituição') }}
				<span class="sr-only">&nbsp;(Campo opcional)</span>
			</label>
			<div class="">
				<input id="contato_instituicao" type="text" class="form-control" name="contato_instituicao" value="{{ old('contato_instituicao') }}" autofocus>
			</div>
		</div>

	</fieldset>


	<hr>

	<div class="row mt-4">
		<div class="col-md-2 mb-3">
			<a class="btn btn-outline-danger p-4" href="{{route('administrarRecursosTA')}}">
				Cancelar
			</a>
		</div>
		<div class="col-md-2 offset-md-8 mb-3">
			<button id="btnEnviaForm" type="submit" class="btn btn-success p-4">
				<b>{{ __('CADASTRAR') }}</b>
				<span class="spinner-border d-none" role="status">
					<span class="sr-only">Enviando os dados do recurso...</span>
				</span>
			</button>
		</div>
	</div>
</form>
</div>
<!-- The Modal -->
<div class="modal alert alert-success hide fade in" data-keyboard="false" data-backdrop="static" id="modalCadastroRealizado">
  	<div class="modal-dialog">
    	<div class="modal-content">
      		<!-- Modal Header -->
     		<div class="modal-header">
        		<h2 class="modal-title h4">Sucesso</h2>
    		</div>
    		<!-- Modal body -->
    		<div class="modal-body">
       			<p>O Recurso de Tecnologia Assistiva foi cadastrado com sucesso. Deseja adicionar outro recurso ou retornar à administração de recursos?</p>
    		</div>
   			<!-- Modal footer -->
    		<div class="modal-footer">
        		<a class="btn btn-primary" href="{{route('administrarRecursosTA')}}">Ir para administração de recursos</a>
        		<a class="btn btn-primary" href="{{route('adicionarRecursoTA')}}">Adicionar novo recurso</a>
    		</div>
		</div>
	</div>
</div>
@stop

@section('css')
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/personalizacoes-admin.css') }}" rel="stylesheet">
@stop

@section('js')
<script src="{{ asset('node_modules/tinymce/tinymce.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ __('https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js')}}"></script>

<script type="text/javascript">
    @include('partials.recurso-ta-form-js', ['isAdmin' => true]);
</script>
@stop
