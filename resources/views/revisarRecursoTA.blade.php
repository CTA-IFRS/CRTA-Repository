@extends('adminlte::page')

@section('title', 'Painel do Administrador - Revisar Publicação')

@section('content_header')
<h1 class="display-3">Revisão para Publicação de Recurso de Tecnologia Assistiva</h1>
<p class="mt-3 ml-2"> Revise abaixo os dados cadastrados para o recurso, marcando os itens que estão em conformidade com o esperado</p>
@stop

@section('content')
<div class="container">
	<div id="alert-erros-formulario" tabindex="-1" class="alert alert-danger d-none">
		Por favor verifique o formulário novamente, alguns campos não foram preenchidos corretamente.
	</div>
	<form id="revisaoRecursoTA" method="post" action="{{ route('editarRecursoTA', [ 'idRecursoTA' => $recursoTA->id]) }}" enctype="multipart/form-data">
		@csrf
		<fieldset>
			<legend class="h3">Informações básicas</legend>

			<div class="form-group required mt-3" role="group">
				<label for="titulo" class="text-md-right">
					{{ __('Título') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
				</label>
				<div class="">
					<input id="titulo" type="text" class="form-control" name="titulo" value="{{ $recursoTA->titulo }}" autofocus spellcheck="true">
				</div>
			</div>

			<div class="form-group required mt-3" role="group">
				<label for="slug" class="text-md-right">
					{{ __('Slug') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
					<span class="small">
						(Cuidado ao alterar o slug de recursos publicados, pois os links compartilhados com o slug antigo deixarão de funcionar)
					</span>
					<!-- <span class="small">
						(Uma sugestão de slug será gerada com base no título informado, porém, o slug deve ser único para cada
						recurso, assim pode ser necessário editá-lo)
					</span> -->
				</label>
				<div class="">
					<input id="slug" type="text" class="form-control" name="slug" value="{{ $recursoTA->slug }}" autofocus spellcheck="true">
				</div>
			</div>

			<div class="form-group required" role="group">
				<label for="descricao" id="descricao-label" class="text-md-right">
					{{ __('Breve descrição') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
				</label>
				<div class="">
					<textarea class="form-control descricao" id="descricao" name="descricao" rows="8" spellcheck="true">{{$recursoTA->descricao}}</textarea>
				</div>
			</div>



			<div class="form-group required">
				<label for="siteFabricante" class="text-md-right">
					{{ __('Site do recurso') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
				</label>
				<div class="">
					<input id="siteFabricante" type="text" class="form-control" name="siteFabricante" value="{{ $recursoTA->site_fabricante }}">
				</div>
			</div>

			<div id="divLicenca" class="form-group">
				<label for="licenca" class="text-md-right">
					{{ __('Licença') }}
				</label>
				<div class="">
					<input id="licenca" type="text" class="form-control" name="licenca" value="{{ $recursoTA->licenca }}">
				</div>
			</div>

			<div class="form-group required">
				<label for="tags" id="tags-label" class="text-md-right">
					{{ __('Tags') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
					<span class="small">(Informe tags relacionadas as características do recurso e da licença(ex: Pago, Gratuito, ...), priorize a utilização de tags já existentes)</span>
				</label>
				<div class="">
					<input type="text" class="form-control" name="tags" id="tags" value="{{$tagsDoRecursoTA}}"/>
				</div>
			</div>
		</fieldset>

		<hr>

		<div id="status-adicao-links" class="sr-only" role="status"></div>


		<fieldset>
			<legend id="videos-label" class="mt-4 h3">Vídeos relacionados</legend>
			<p> Informe o endereço (url) de vídeos sobre a tecnologia assistiva</p>
			<div id="divVideos" class="form-group row" role="group" aria-labelledby="videos-label">
				<label for="urlVideo" class="col-md-2 col-form-label text-md-right">{{ __('Link para o vídeo') }}</label>
				<div class="col-md-10 form-inline">
					<input id="urlVideo" type="url"  class="w-75 form-control @error('videos[]') is-invalid @enderror" name="video" value="{{ old('video') }}">
					<button id="btnAdicionarVideo" type="button" class="w-25 btn btn-primary" aria-label="Adicionar o vídeo">
						<i class="fa fa-plus-square fa-1"></i>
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
						@if($recursoTA->videos->count()==0)
						<li id="avisoListaVazia-videos" class="list-group-item">Não serão adicionados vídeos</li>
						@else
						@foreach($recursoTA->videos as $video)
						<li class="list-group-item">
							<div class="card">
							<div class="card-body">
								<a href="{{$video->url}}" class="col-md-10">
								<span class="sr-only">Endereço do vídeo: </span>{{$video->url}}</a>
								<button type="button" aria-label="Remover vídeo" class="btn-remover-video btn btn-danger">
									<i class="fa fa-trash" aria-hidden="true"></i>
								</button>
								<input name="videos[{{$contadorUrls}}][url]" class="form-control" type="hidden" value="{{$video->url}}"/>
							</div>
							</div>
						</li>
						@php ($contadorUrls++)
						@endforeach
						@endif
					</ul>
				</div>
			</div>
		</fieldset>

		<hr>


		<fieldset>
			<legend>Arquivos e manuais enviados para revisão</legend>
			<p class="alert alert-info">
				Verifique os arquivos enviados pelo usuário contribuinte e caso estejam em conformidades com os termos de uso do sistema, pode-se
				hospedá-los no Google Drive e posteriormente registrar os novos links nas seções "Arquivos" e "Manuais" abaixo.
			</p>

			@if ($recursoTA->uploads->count() > 0)
				<fieldset class="ml-3 mb-3">
					<legend class="h5">Arquivos enviados pelo usuário contribuidor</legend>
					<ul class="list-group">
					@foreach ($recursoTA->getUploadArquivos() as $upload)
						<li class="list-group-item">
							<div class="row">
								<div class="col">
									@if ($upload->arquivo)
										<a href="{{url($upload->arquivo)}}" class="d-block">Arquivos</a>
									@endif
									@if ($upload->url_alternativa)
										<a href="{{$upload->url_alternativa}}" class="d-block">Link alternativo para os arquivos</a>
									@endif
								</div>
								<div class="col-2 text-right">
									<a href="{{route('excluirUpload', [$upload->id])}}" class="btn btn-danger">
										<i class="fa fa-trash" aria-hidden="true"></i>
										Remover <span class="sr-only">arquivo do usuário</span>
									</a>
								</div>
							</div>
						</li>
					@endforeach
					</ul>
				</fieldset>

				<fieldset class="ml-3">
					<legend class="h5">Manuais enviados pelo usuário contribuidor</legend>
					<ul class="list-group">
					@foreach ($recursoTA->getUploadManuais() as $upload)
						<li class="list-group-item">
							<div class="row">
								<div class="col">
									@if ($upload->arquivo)
										<a href="{{url($upload->arquivo)}}" class="d-block">Manuais</a>
									@endif
									@if ($upload->url_alternativa)
										<a href="{{$upload->url_alternativa}}" class="d-block">Link alternativo para os manuais</a>
									@endif
								</div>
								<div class="col-2 text-right">
									<a href="{{route('excluirUpload', [$upload->id])}}" class="btn btn-danger">
										<i class="fa fa-trash" aria-hidden="true"></i>
										Remover <span class="sr-only">manuais do usuário</span>
									</a>
								</div>
							</div>
						</li>
					@endforeach
					</ul>
				</fieldset>
			@endif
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
						<i class="fa fa-plus-square fa-1"></i>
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
						@if($recursoTA->arquivos->count()==0)
						<li id="avisoListaVazia-arquivos" class="list-group-item">Não serão adicionados arquivos</li>
						@else
						@foreach($recursoTA->arquivos as $arquivo)
						<li class="list-group-item">
							<div class="card">
								<div class="card-body">
									<a class="col-md-10" href="{{$arquivo->url}}" class="mx-4">
									<span class="sr-only">Endereço do arquivo: </span>{{$arquivo->url}}</a>
									<button type="button" aria-label="Remover arquivo" class="btn-remover-arquivo btn btn-danger">
									<i class="fa fa-trash" aria-hidden="true"></i>
									</button>
									<input name="arquivos[{{$contadorUrls}}][url]" class="form-control mt-2" type="hidden" value="{{$arquivo->url}}"/>
									<label for="nome-arquivo-{{$contadorUrls}}" class="form-group d-block"><span class="sr-only">Nome do arquivo</span>
									<input id="nome-arquivo-{{$contadorUrls}}" name="arquivos[{{$contadorUrls}}][nome]" class="form-control mt-2"
											type="text" placeholder="Nome do arquivo" value="{{$arquivo->nome}}"/>
									</label>
									<div class="form-check text-left">
									<input id="link-externo-arquivo-{{$contadorUrls}}" name="arquivos[{{$contadorUrls}}][link_externo]"
										{{$arquivo->link_externo ? 'checked' : ''}} class="form-check-input" type="checkbox"/>
									<label for="link-externo-arquivo-{{$contadorUrls}}" class="form-check-label">Link externo</label>
									</div>
									<label for="formato-arquivo-{{$contadorUrls}}" class="form-group d-block"><span class="sr-only">Formato do arquivo</span>
									<input id="formato-arquivo-{{$contadorUrls}}"name="arquivos[{{$contadorUrls}}][formato]" class="form-control mt-2"
										type="text" placeholder="Formato/extensão do arquivo" value="{{$arquivo->formato}}"/>
									</label>
									<label for="tamanho-arquivo-{{$contadorUrls}}" class="form-group d-block"><span class="sr-only">Tamanho do arquivo</span>
									<input id="tamanho-arquivo-{{$contadorUrls}}" name="arquivos[{{$contadorUrls}}][tamanho]" class="form-control mt-2"
										type="text" placeholder="Tamanho do arquivo (em Megabytes)" value="{{$arquivo->tamanho}}"/>
									</label>
								</div>
							</div>
						</li>
						@php ($contadorUrls++)
						@endforeach
						@endif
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
						<i class="fa fa-plus-square fa-1"></i>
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
						@if($recursoTA->manuais->count()==0)
						<li id="avisoListaVazia-manuais" class="list-group-item">Não serão adicionados manuais</li>
						@else
						@foreach($recursoTA->manuais as $manual)
						<li class="list-group-item">
							<div class="card">
								<div class="card-body">
									<a class="col-md-10" href="{{$manual->url}}" class="mx-4">
									<span class="sr-only">Endereço do arquivo: </span>{{$manual->url}}</a>
									<button type="button" aria-label="Remover manual" class="btn-remover-manual btn btn-danger">
									<i class="fa fa-trash" aria-hidden="true"></i>
									</button>
									<input name="manuais[{{$contadorUrls}}][url]" class="form-control mt-2" type="hidden" value="{{$manual->url}}"/>
									<label for="nome-manual-{{$contadorUrls}}" class="form-group d-block"><span class="sr-only">Nome do arquivo</span>
									<input id="nome-manual-{{$contadorUrls}}" name="manuais[{{$contadorUrls}}][nome]" class="form-control mt-2"
											type="text" placeholder="Nome do arquivo" value="{{$manual->nome}}"/>
									</label>
									<div class="form-check text-left">
									<input id="link-externo-manual-{{$contadorUrls}}" name="manuais[{{$contadorUrls}}][link_externo]"
											{{$manual->link_externo ? 'checked' : ''}} class="form-check-input" type="checkbox"/>
									<label for="link-externo-manual-{{$contadorUrls}}" class="form-check-label">Link externo</label>
									</div>
									<label for="formato-manual-{{$contadorUrls}}" class="form-group d-block"><span class="sr-only">Formato do arquivo</span>
									<input id="formato-manual-{{$contadorUrls}}"name="manuais[{{$contadorUrls}}][formato]" class="form-control mt-2"
										type="text" placeholder="Formato/extensão do arquivo" value="{{$manual->formato}}"/>
									</label>
									<label for="tamanho-manual-{{$contadorUrls}}" class="form-group d-block"><span class="sr-only">Tamanho do arquivo</span>
									<input id="tamanho-manual-{{$contadorUrls}}" name="manuais[{{$contadorUrls}}][tamanho]" class="form-control mt-2"
										type="text" placeholder="Tamanho do arquivo (em Megabytes)" value="{{$manual->tamanho}}"/>
									</label>
								</div>
							</div>
						</li>
						@php ($contadorUrls++)
						@endforeach
						@endif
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
			<p>Carregue pelo menos uma foto sobre a tecnologia assistiva no formato png, jpg ou  jpeg</p>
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
					<input id="contato_nome" type="text" class="form-control" name="contato_nome" value="{{ $recursoTA->contato_nome }}" autofocus>
				</div>
			</div>

			<div class="form-group required  mt-3" role="group">
				<label for="contato_email" class=" text-md-right">
					{{ __('E-mail') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
				</label>
				<div class="">
					<input id="contato_email" type="text" class="form-control" name="contato_email" value="{{ $recursoTA->contato_email }}" autofocus>
				</div>
			</div>

			<div class="form-group required  mt-3" role="group">
				<label for="contato_telefone" class="text-md-right">
					{{ __('Telefone') }}
					<span class="sr-only">&nbsp;(Campo requerido)</span>
				</label>
				<div class="">
					<input id="contato_telefone" type="text" class="form-control" name="contato_telefone" value="{{ $recursoTA->contato_telefone }}" autofocus>
				</div>
			</div>

			<div class="form-group mt-3" role="group">
				<label for="contato_instituicao" class="text-md-right">
					{{ __('Instituição') }}
					<span class="sr-only">&nbsp;(Campo opcional)</span>
				</label>
				<div class="">
					<input id="contato_instituicao" type="text" class="form-control" name="contato_instituicao" value="{{ $recursoTA->contato_instituicao }}" autofocus>
				</div>
			</div>

		</fieldset>


		<hr>

		<div class="row py-4">
			<div class="col-3"	>
				<a id="btnRejeitar" href="{{route('administrarRecursosTA')}}" class="btn btn-outline-danger p-4"><b>{{__('Cancelar')}}</b></a>
			</div>
			<div class="offset-5 col-2">
				<button id="btnEnviaFormSalvar" type="submit" name="enviar" value="salvar" class="btn btn-outline-success p-4">
					<b>{{ __('SALVAR') }}</b>
					<span class="spinner-border d-none" role="status">
						<span class="sr-only">Salvando os dados do recurso...</span>
					</span>
				</button>
			</div>
			<div class="col-2">
				<button id="btnEnviaFormPublicar" type="submit" name="enviar" value="publicar" class="btn btn-success p-4">
					<b>{{ __('PUBLICAR') }}</b>
					<span class="spinner-border d-none" role="status">
						<span class="sr-only">Publicando os dados do recurso...</span>
					</span>
				</button>
			</div>
		</div>
	</form>
</div>

<div class="modal alert alert-success hide fade in" data-keyboard="false" data-backdrop="static" id="modalRevisarRecurso">
  <div class="modal-dialog">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h3 class="modal-title h4">Sucesso</h3>
    </div>
    <!-- Modal body -->
    <div class="modal-body">
        <p class="server-response"></p>
    </div>
    <!-- Modal footer -->
    <div class="modal-footer">
        <a class="btn btn-primary" href="{{route('administrarRecursosTA')}}">Ok</a>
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
