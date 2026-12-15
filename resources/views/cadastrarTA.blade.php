@extends('layouts.siteLayout')
@section('titulo','RETACE Cadastrar Tecnologia Assistiva')
@section('conteudo')
<div id="app" class="container custom_content cadastro-ta-card mt-5">
    <?php
        $data = [
            ['name' => 'RETACE', 'link' => url('/')],
            ['name' => 'Contribuir', 'current' => true]
        ]
    ?>
    <div class="row breadcrumb-clear-pad">
        <div class="col">
            @include('layouts.breadcrumb', $data)
        </div>
    </div>
    <hr class="mt-0">
    <div class="row custom-container2">
        <div class="col-md-12 p-0">
            <div class="card border-light bg-transparent">
                <div class="card-header bg-transparent p-0 sem-borda">
                    <h2 class="h1 mt-4">
                        {{ __('Cadastrar Tecnologia Assistiva / Material pedagógico') }}
                    </h2>
                    <p class="h1 mt-3 mb-5">Utilize o formulário a seguir para cadastrar um recurso de tecnologia assistiva ou material pedagógico acessível, com aplicação no contexto educacional. Os recursos cadastrados passarão por moderação de nossa equipe antes de serem incluídos no repositório.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="formularios_contribuir">
        <div id="menu_flutuante">
            <ul class="navbar-nav pl-4">
                <li class="nav-item">
                    <a class="nav-link " href="#link-infos-basicas" >1. Informações básicas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#link-fotos">2. Fotos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#link-videos-relacionados">3. Vídeos relacionados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#link-arquivos">4. Arquivos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#link-manuais">5. Manuais</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="#link-infos-contato">6. Informações para contato</a>
                </li>
            </ul>
        </div>

    <div class="row custom-container2">
        <div class="col-md-12 p-0">
            <div class="card border-light bg-transparent">

                <div class="card-body p-0">
                    <div id="alert-erros-formulario" tabindex="-1" class="alert alert-danger d-none">
                        Por favor verifique o formulário novamente, alguns campos não foram preenchidos corretamente.
                    </div>

                    <form id="formCadastroRecursoTA" method="POST" action="{{ route('salvaTA') }}" enctype="multipart/form-data">
                        @csrf
                        <fieldset class="bg-white py-4 px-3 px-sm-4 rounded-lg" id="link-infos-basicas">
                            <div>
                                <legend class="h3">1. Informações básicas</legend>
                            </div>
                            <hr>
                            <div class="form-group required mt-3" role="group">
                                <label for="titulo" class="col-form-label text-md-right">
                                    {{ __('Título') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </label>
                                <div>
                                    <input id="titulo" type="text" class="form-control bg-gray" name="titulo" value="{{ old('titulo') }}"  spellcheck="true">
                                </div>
                            </div>

                            <div class="form-group required" role="group">
                                <label for="descricao" id="descricao-label" class="col-form-label text-md-right">
                                    {{ __('Breve descrição') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </label>
                                <div>
                                    <textarea class="form-control descricao bg-gray" id="descricao" name="descricao" rows="8" spellcheck="true"></textarea>
                                </div>
                            </div>



                            <div class="form-group">
                                <label for="siteFabricante" class="col-form-label text-md-right">
                                    {{ __('Site do recurso') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </label>
                                <div>
                                    <input id="siteFabricante" type="text" class="form-control bg-gray" name="siteFabricante" value="{{ old('siteFabricante') }}">
                                </div>
                            </div>

                            <div id="divLicenca" class="form-group">
                                <label for="licenca" class="col-form-label text-md-right">
                                    {{ __('Licença') }}
                                </label>
                                <div>
                                    <input id="licenca" type="text" class="form-control bg-gray" name="licenca" value="{{ old('licenca') }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="tags" id="tags-label" class="col-form-label text-md-right">
                                    {{ __('Tags') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                    <span class="small">(Informe tags relacionadas as características do recurso e da licença(ex: Pago, Gratuito, ...), priorize a utilização de tags já existentes)</span>
                                </label>
                                <div>
                                    <input type="text" class="form-control bg-gray" name="tags" id="tags"/>
                                </div>
                            </div>
                        </fieldset>

                        <br>

                        <fieldset class="bg-white py-4 px-3 px-sm-4 rounded-lg" id="link-fotos">
                            <div>
                                <legend id="fotos-label-cab" class="obrigatorio h3">
                                    2. Fotos
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </legend>
                            </div>
                            <hr>
                            <ul>
                                <li>Carregue pelo menos uma foto sobre a tecnologia assistiva ou material pedagógico no formato png, jpg ou  jpeg</li>
                                <li>
                                    Em alguns casos pode ser necessário redimensionar sua imagem para ser aceita pelo sistema,
                                    para isso utilize o programa de manipulação de imagens de sua preferência.</li>
                                <li>
                                    Para carregar multiplas imagens, selecione todas as imagens que deseja e arraste até a área abaixo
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

                        <br>

                        <div id="status-adicao-links" class="sr-only" role="status">
                        </div>

                        <fieldset class="bg-white py-4 px-3 px-sm-4 rounded-lg" id="link-videos-relacionados">
                            <div>
                                <legend id="videos-label" class="h3">3. Vídeos relacionados</legend>
                            </div>
                            <hr>
                            <p> Informe o endereço (url) de vídeos sobre a tecnologia assistiva</p>
                            <div id="divVideos" class="form-group" role="group" aria-labelledby="videos-label">
                                <label for="urlVideo" class="col-form-label text-md-right">{{ __('Link para o vídeo') }}</label>
                                <div class="form-inline">
                                    <input id="urlVideo" type="url"  class="bg-gray form-control @error('videos[]') is-invalid @enderror" name="video" value="{{ old('video') }}">
                                    <button id="btnAdicionarVideo" type="button" class="btn btn-primary" aria-label="Adicionar o vídeo">
                                        Inserir
                                    </button>
                                    @error('videos[]')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="bg-gray p-3 mt-4 rounded-8 bloco_videos">
                                    <p>{{__('Vídeos a serem cadastrados para este recurso:')}}</p>
                                    <ul id="videos" class="list-group list-group-flush text-center">
                                        <li id="avisoListaVazia-videos" class="list-group-item">Não serão adicionados vídeos</li>
                                    </ul>
                                </div>
                            </div>
                        </fieldset>

                        <br>

                        <fieldset class="bg-white py-4 px-3 px-sm-4 rounded-lg" id="link-arquivos">
                            <div>
                                <legend id="arquivos-label" class="h3">4. Arquivos</legend>
                            </div>
                            <hr>
                            <p> Carregue os arquivos do projeto em um único arquivo no formato .zip ou .rar. Caso o recurso já possua um site com os arquivos, poderá informar o link no campo abaixo também. </p>
                            <div class="form-group">
                                <div>
                                    <label for="arquivo-upload">Arquivos do projeto</label>
                                </div>

                                <div class="custom-file">
                                    <input id="arquivo-upload" name="arquivo-upload" type="file" class="w-100 form-control bg-gray custom-file-input">
                                    <label class="custom-file-label bg-gray" for="arquivo-upload"></label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div>
                                    <label class="col-form-label" for="manual-url-alternativa">Link para os arquivos</label>
                                </div>
                                <div>
                                    <input class="form-control bg-gray" id="arquivo-url-alternativa" name="arquivo-url-alternativa"/>
                                </div>
                            </div>
                        </fieldset>

                        <br>

                        <fieldset class="bg-white py-4 px-3 px-sm-4 rounded-lg" id="link-manuais">
                            <div>
                                <legend id="manual-label" class="h3">5. Manuais</legend>
                            </div>
                            <hr>
                            <p> Carregue o manual do recurso no formato .pdf ou os manuais nos formatos .zip ou .rar. Caso o recurso já possua um site com os manuais poderá informar o link no campo abaixo também. </p>
                            <div class="form-group">
                                <div>
                                    <label for="manual-upload">Manuais do projeto</label>
                                </div>

                                <div class="custom-file">
                                    <input id="manual-upload" name="manual-upload" type="file" class="w-100 form-control bg-gray custom-file-input">
                                    <label class="custom-file-label bg-gray" for="manual-upload"></label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div>
                                    <label class="col-form-label" for="manual-url-alternativa">Link para os manuais</label>
                                </div>
                                <div>
                                    <input class="form-control bg-gray" id="manual-url-alternativa" name="manual-url-alternativa"/>
                                </div>
                            </div>
                        </fieldset>

                        <br>

                        <fieldset class="bg-white py-4 px-3 px-sm-4 rounded-lg" id="link-infos-contato">
                            <div>
                                <legend class="h3">6. Informações para contato</legend>
                            </div>
                            <hr>
                            <p>Essas informações não ficarão disponíveis na página do recurso.
                                Elas servirão apenas para os moderadores poderem entrar em contato caso haja alguma dúvida sobre o recurso ou material.
                            </p>
                            <div class="form-group required mt-3" role="group">
                                <label for="contato_nome" class="col-form-label text-md-right">
                                    {{ __('Nome') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </label>
                                <div>
                                    <input id="contato_nome" type="text" class="form-control bg-gray" name="contato_nome" value="{{ old('contato_nome') }}" >
                                </div>
                            </div>

                            <div class="form-group required mt-3" role="group">
                                <label for="contato_email" class="col-form-label text-md-right">
                                    {{ __('E-mail') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </label>
                                <div>
                                    <input id="contato_email" type="text" class="form-control bg-gray" name="contato_email" value="{{ old('contato_email') }}" >
                                </div>
                            </div>

                            <div class="form-group required mt-3" role="group">
                                <label for="contato_telefone" class="col-form-label text-md-right">
                                    {{ __('Telefone') }}
                                    <span class="sr-only">&nbsp;(Campo requerido)</span>
                                </label>
                                <div>
                                    <input id="contato_telefone" type="text" class="form-control bg-gray" name="contato_telefone" value="{{ old('contato_telefone') }}" >
                                </div>
                            </div>

                            <div class="form-group mt-3" role="group">
                                <label for="contato_instituicao" class="col-form-label text-md-right">
                                    {{ __('Instituição') }}
                                    <span class="sr-only">&nbsp;(Campo opcional)</span>
                                </label>
                                <div>
                                    <input id="contato_instituicao" type="text" class="form-control bg-gray" name="contato_instituicao" value="{{ old('contato_instituicao') }}" >
                                </div>
                            </div>

                        </fieldset>

                        <br>

                        <div class="form-group mb-5 mt-1">
                            <div class="d-flex justify-content-end">
                                <button id="btnEnviaForm" type="submit" class="btn badge-primary p-4">
                                    <b>{{ __('CADASTRAR') }}</b>
                                    <span class="spinner-border d-none" role="status">
                                        <span class="sr-only">Enviando os dados do recurso...</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<!-- The Modal -->
<div class="modal alert alert-success hide fade in" data-keyboard="false" data-backdrop="static" id="modalCadastroRealizado">
  <div class="modal-dialog">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h3 class="modal-title h4">Sucesso</h3>
    </div>
    <!-- Modal body -->
    <div class="modal-body">
        <p>O Recurso de Tecnologia Assistiva foi cadastrado com sucesso. Deseja adicionar outro recurso ou retornar à pagina inicial?</p>
    </div>
    <!-- Modal footer -->
    <div class="modal-footer">
        <a class="btn btn-primary" href="{{url('/')}}">Ir para a página inicial</a>
        <a class="btn btn-primary" href="{{route('cadastrarTA')}}">Adicionar novo recurso</a>
    </div>
</div>
</div>
</div>
@endsection
@section('scripts')
<script>
    @include('partials.recurso-ta-form-js', ['isAdmin' => false]);
</script>
@endsection
