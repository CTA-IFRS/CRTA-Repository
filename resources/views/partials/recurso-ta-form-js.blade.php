{{--
    Unified RecursoTA Form & FileInput JavaScript Partial
    Usage:
      - Public Create:       @include('partials.recurso-ta-form-js', ['isAdmin' => false])
      - Admin Create / Edit: @include('partials.recurso-ta-form-js', ['isAdmin' => true])
--}}

@php
    $isAdmin = (bool) ($isAdmin ?? false);
    $temFotosExistentes = $isAdmin && isset($recursoTA) && $recursoTA->fotos && $recursoTA->fotos->isNotEmpty();
    $contadorArquivos = (int) ($contadorArquivos ?? 0);
    $contadorUrls = (int) ($contadorUrls ?? 0);
    $listaTags = $tagsDoSistema ?? ($tags ?? []);
@endphp

var form = $('#formCadastroRecursoTA').length ? $('#formCadastroRecursoTA') : $('#revisaoRecursoTA');

// ============================================================================
// 1. Krajee Bootstrap FileInput Setup
// ============================================================================
var fotoDestaque = "";
let arquivosSelecionados = [];
let ignorarProximoChange = false;

$("<style>")
    .prop("type", "text/css")
    .html(`
        .file-preview-initial .btn-remover-nova { display: none !important; }
        .file-preview-frame:not(.file-preview-initial) .kv-file-remove { display: none !important; }
    `)
    .appendTo("head");

function sincronizarInputFileList() {
    const dt = new DataTransfer();
    arquivosSelecionados.forEach(file => dt.items.add(file));
    document.getElementById("fotos").files = dt.files;
}

function removerImagemNova(event, btn) {
    event.preventDefault();
    event.stopPropagation();

    const $container = $("#fotos").closest(".file-input");
    const $linhaAtual = $(btn).closest(".file-preview-frame");
    const $novasLinhas = $container.find(".file-preview-thumbnails > .file-preview-frame:not(.file-preview-initial)");
    const newRowIndex = $novasLinhas.index($linhaAtual);

    if (newRowIndex >= 0) {
        arquivosSelecionados.splice(newRowIndex, 1);
    }

    sincronizarInputFileList();

    const frameId = $linhaAtual.attr("id");
    $linhaAtual.remove();
    if (frameId) {
        $container.find('.kv-zoom-cache [id="' + frameId + '"]').remove();
    }

    const totalRestante = $container.find(".file-preview-thumbnails > .file-preview-frame").length;
    if (totalRestante === 0) {
        ignorarProximoChange = true;
        $("#fotos").fileinput("clear");
    }
}

const $fotosInput = $("#fotos");
const isFieldRequired = $fotosInput.prop("required");
$fotosInput.removeAttr("required");

$fotosInput.fileinput({
    theme: "explorer-fa4",
    language: "pt-BR",
    uploadAsync: false,
    showUpload: false,
    showCaption: false,
    showClose: false,
    browseOnZoneClick: false,
    previewFileType: "image",
    browseClass: "btn btn-success",
    browseIcon: "<i class='fa fa-file' aria-hidden='true'></i>",
    removeClass: "btn btn-danger mr-2 me-2",
    removeIcon: "<i class='fa fa-trash' aria-hidden='true'></i>",
    removeLabel: "Remover todas imagens",
    removeFromPreviewOnError: true,
    fileActionSettings: {
        showUpload: false,
        showZoom: true,
        showRemove: true,
        removeIcon: '<i class="fa fa-trash" aria-hidden="true"></i>',
        zoomIcon: '<i class="fa fa-search-plus" aria-hidden="true"></i>',
        zoomClass: 'btn btn-sm btn-kv btn-default btn-outline-secondary',
        indicatorNew: '<i class="fa fa-exclamation-triangle text-warning"></i>'
    },
    overwriteInitial: false,
    previewZoomButtonIcons: {
        prev: '<i class="fa fa-arrow-left"></i>',
        next: '<i class="fa fa-arrow-right"></i>',
        toggleheader: '<i class="fa fa-expand"></i>',
        fullscreen: '<i class="fa fa-arrows-alt"></i>',
        borderless: '<i class="fa fa-compress"></i>',
        close: '<i class="fa fa-times"></i>'
    },
    previewZoomButtonClasses: {
        prev: 'btn btn-navigate',
        next: 'btn btn-navigate',
        toggleheader: 'btn btn-kv btn-default btn-outline-secondary',
        fullscreen: 'btn btn-kv btn-default btn-outline-secondary',
        borderless: 'btn btn-kv btn-default btn-outline-secondary',
        close: 'btn btn-kv btn-default btn-outline-secondary'
    },
    previewThumbTags: {
        '{ID_FOTO_BANCO}': '',
        '{ID_FOTO_NOVA}': '{ID_FOTO_NOVA}',
        '{FOTO_DESTAQUE}': '',
        '{ALT_TEXT}': ''
    },
    @if($temFotosExistentes)
        initialPreview: [
            @foreach($recursoTA->fotos as $foto)
                '<img src="{{ url(Storage::url("public/" . $foto->caminho_arquivo)) }}" class="file-preview-image kv-preview-data" alt="@json(e($foto->texto_alternativo))">',
            @endforeach
        ],
        initialPreviewConfig: [
            @foreach($recursoTA->fotos as $foto)
                {
                    caption: @json(basename($foto->caminho_arquivo)),
                    size: "{{ file_exists(storage_path('app/public/' . $foto->caminho_arquivo)) ? filesize(storage_path('app/public/' . $foto->caminho_arquivo)) : 0 }}",
                    url: "{{ url('/remover/foto/' . $foto->id) }}"
                },
            @endforeach
        ],
        initialPreviewThumbTags: [
            @foreach($recursoTA->fotos as $foto)
                {
                    '{ID_FOTO_BANCO}': "{{ $foto->id }}",
                    '{ID_FOTO_NOVA}': '',
                    '{FOTO_DESTAQUE}': "{{ $foto->destaque ? 'checked' : '' }}",
                    '{ALT_TEXT}': @json(e($foto->texto_alternativo))
                },
            @endforeach
        ],
    @endif
    initialPreviewShowDelete: true,
    uploadExtraData: { _token: '{{ csrf_token() }}' },
    deleteExtraData: { _token: '{{ csrf_token() }}' },
    validateInitialCount: true,
    layoutTemplates: {
        main1: '{preview}\n' +
               '<div class="kv-upload-progress kv-hidden"></div><div class="clearfix"></div>\n' +
               '<div class="d-flex justify-content-center align-items-center mt-3" style="gap: 10px;">\n' +
               '   {remove} {browse}\n' +
               '</div>',

        actions: '<div class="file-actions">' +
                 '<div class="file-footer-buttons">' +
                 '<button type="button" class="btn btn-sm btn-kv btn-default btn-outline-secondary btn-remover-nova" title="Remover arquivo" onclick="removerImagemNova(event, this)">' +
                 '<i class="fa fa-trash" aria-hidden="true"></i>' +
                 '</button>' +
                 '{delete} {zoom}' +
                 '</div>' +
                 '{drag}<div class="clearfix"></div>\n' +
                 '</div>',

        footer: '<div class="file-details-cell">' +
                '<div class="explorer-caption" title="{caption}">{caption}</div> ' +
                '<div class="clearfix pl-4">' +
                    '<label>' +
                    '<input class="form-check-input" type="radio" id="{ID_FOTO_BANCO}{ID_FOTO_NOVA}" name="fotoDestaque" value="{ID_FOTO_BANCO}{ID_FOTO_NOVA}" {FOTO_DESTAQUE}>' +
                    '<span class="sr-only">Informe se a imagem {caption} é</span> Destaque' +
                    '</label>' +
                    '<input name="textosAlternativos[{ID_FOTO_BANCO}{ID_FOTO_NOVA}][textoAlternativo]"' +
                    ' type="text" class="form-control" placeholder="Informe o texto alternativo" value="{ALT_TEXT}" aria-label="Texto alternativo para a imagem {caption}">' +
                '</div>' +
                '{size}{progress}' +
                '</div>' +
                '<div class="file-actions-cell">{indicator} {actions}</div>'
    }
}).on("filebatchselected", function () {
    if (ignorarProximoChange) {
        ignorarProximoChange = false;
        return;
    }

    const novosArquivos = Array.from(document.getElementById("fotos").files);

    novosArquivos.forEach(novo => {
        const jaExiste = arquivosSelecionados.some(
            existente => existente.name === novo.name && existente.size === novo.size
        );
        if (!jaExiste) {
            arquivosSelecionados.push(novo);
        }
    });

    sincronizarInputFileList();
}).on("fileloaded", function (event, file, previewId, fileId) {
    const $frame = $('div[id="' + previewId + '"]');
    const novoId = 'nova-' + fileId;

    $frame.find('input[name="fotoDestaque"]')
        .attr('id', novoId)
        .val(novoId);

    $frame.find('input[name*="{ID_FOTO_NOVA}"]')
        .attr('name', 'textosAlternativos[' + novoId + '][textoAlternativo]');
}).on("filepredelete", function () {
    return !confirm("Tem certeza que deseja excluir a imagem?");
}).on("fileclear", function () {
    arquivosSelecionados = [];
});

// ============================================================================
// 2. Helpers & Form Logic
// ============================================================================
function isUrlValid(url) {
    return /^(https?|s?ftp):\/\/(((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:)*@)?(((\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5]))|((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?)(:\d*)?)(\/((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)+(\/(([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)*)*)?)?(\?((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|[\uE000-\uF8FF]|\/|\?)*)?(#((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|\/|\?)*)?$/i.test(url);
}

function escapeHtmlAttr(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

@if($isAdmin)
function buildAnexoAdminFields(tipo, arrayName, index, labelSingular) {
    return (
        '<label for="nome-' + tipo + '-' + index + '" class="form-group d-block"><span class="sr-only">Nome do ' + labelSingular + '</span>' +
        '<input id="nome-' + tipo + '-' + index + '" name="' + arrayName + '[' + index + '][nome]" class="form-control mt-2" type="text" placeholder="Nome do ' + labelSingular + '"/>' +
        '</label>' +
        '<div class="form-check text-left">' +
        '<input id="link-externo-' + tipo + '-' + index + '" name="' + arrayName + '[' + index + '][link_externo]" class="form-check-input" type="checkbox"/>' +
        '<label for="link-externo-' + tipo + '-' + index + '" class="form-check-label">Link externo</label>' +
        '</div>' +
        '<label for="formato-' + tipo + '-' + index + '" class="form-group d-block"><span class="sr-only">Formato do ' + labelSingular + '</span>' +
        '<input id="formato-' + tipo + '-' + index + '" name="' + arrayName + '[' + index + '][formato]" class="form-control mt-2" type="text" placeholder="Formato/extensão do ' + labelSingular + '"/>' +
        '</label>' +
        '<label for="tamanho-' + tipo + '-' + index + '" class="form-group d-block"><span class="sr-only">Tamanho do ' + labelSingular + '</span>' +
        '<input id="tamanho-' + tipo + '-' + index + '" name="' + arrayName + '[' + index + '][tamanho]" class="form-control mt-2" type="text" placeholder="Tamanho do ' + labelSingular + ' (em Megabytes)"/>' +
        '</label>'
    );
}
@endif

$(document).ready(function () {
    $('#contato_telefone').mask('(00) 0000-00009', {
        onKeyPress: function (value, event, field, options) {
            var rawValue = value.replace(/\D/g, '');
            $(field).mask(
                (rawValue.length > 10) ? '(00) 00000-0000' : '(00) 0000-00009',
                options
            );
        }
    });

    @if($isAdmin)
    if ($("#slug").length && $("#titulo").length) {
        $("#titulo").on("change", function () {
            var titulo = $("#titulo").val();

            $.ajax({
                type: "POST",
                url: "{{ route('criarSlug') }}",
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                dataType: 'json',
                cache: false,
                data: {
                    "titulo": titulo
                },
                success: function (resposta) {
                    $("#slug").val(resposta);
                }
            });
        });
    }
    @endif

    $("#divFotos .file-caption-name").attr("tabindex", "-1");
    $('[tabindex="500"]').removeAttr("tabindex");

    var contadorUrls = {{ $contadorUrls }};
    var temCamposExtrasAnexo = @json($isAdmin) && $('textarea.descricao').length > 0;

    $("#modalCadastroRealizado").modal("hide");
    @if($isAdmin)
        $("#modalRevisarRecurso").modal("hide");
    @endif

    // --- Form AJAX Submit ---
    form.submit(function (e) {
        e.preventDefault();

        const fotosNoBanco = $(".file-preview-thumbnails > .file-preview-initial").length;
        if (isFieldRequired && arquivosSelecionados.length === 0 && fotosNoBanco === 0) {
            alert("Por favor, selecione pelo menos uma imagem.");
            return false;
        }

        @if($isAdmin)
            if (typeof tinymce !== 'undefined' && tinymce.get('descricao')) {
                tinymce.triggerSave();
                $('#descricao').val(tinymce.get('descricao').getContent());
            }
        @endif

        var formData = new FormData(form[0]);
        var btnSubmitter = (e.originalEvent && e.originalEvent.submitter) ? e.originalEvent.submitter : document.getElementById('btnEnviaForm');
        var $btn = $(btnSubmitter);

        @if($isAdmin)
            if (btnSubmitter && btnSubmitter.value) {
                formData.append('enviar', btnSubmitter.value);
            }
        @endif

        $btn.children().first().addClass("d-none");
        $btn.children().last().removeClass("d-none");
        $btn.prop("disabled", true);

        $.ajax({
            type: "POST",
            url: form.attr('action'),
            dataType: 'json',
            cache: false,
            processData: false,
            contentType: false,
            data: formData,
            beforeSend: function (xhr) {
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
            },
            complete: function () {
                $btn.children().first().removeClass("d-none");
                $btn.children().last().addClass("d-none");
                $btn.prop("disabled", false);
            },
            success: function () {
                @if($isAdmin)
                    if ($("#modalRevisarRecurso").length) {
                        var msg = (btnSubmitter && btnSubmitter.value === 'publicar')
                            ? "Recurso de Tecnologia Assistiva revisado e publicado com sucesso!"
                            : "Recurso de Tecnologia Assistiva salvo com sucesso!";
                        $("#modalRevisarRecurso .server-response").text(msg);
                        $("#modalRevisarRecurso").modal("show");
                        return;
                    }
                @endif
                $("#modalCadastroRealizado").modal("show");
            },
            error: function (respostaServidor) {
                $('.invalid-feedback').remove();
                $('.sr-error-msg').remove();
                $("#alert-erros-formulario").addClass("d-none");

                var erros = null;
                try {
                    erros = JSON.parse(respostaServidor.responseText);
                } catch (err) {
                    erros = null;
                }

                if (erros) {
                    $.map(erros, function (val, key) {
                        var textoErro = Array.isArray(val) ? val.join(' ') : String(val);

                        if (key.lastIndexOf(".") === -1) {
                            $('<span class="invalid-feedback font-weight-bold d-block"></span>')
                                .text(textoErro)
                                .insertAfter('#' + CSS.escape(key));
                            $('<span class="sr-only sr-error-msg"></span>')
                                .text(' ' + textoErro)
                                .appendTo('label[for="' + key.replace(/"/g, '\"') + '"]');
                            $('#legend-label-' + CSS.escape(key)).empty().append(
                                $('<span class="sr-only sr-error-msg"></span>').text(' ' + textoErro)
                            );
                        } else {
                            if (key.indexOf("textoAlternativo") !== -1) {
                                $('[name^="textosAlternativos"][name$="[textoAlternativo]"]').each(function () {
                                    if (!$(this).val() && !$(this).next('.invalid-feedback').length) {
                                        $('<span class="invalid-feedback font-weight-bold d-block"></span>')
                                            .text(textoErro)
                                            .insertAfter(this);
                                    }
                                });
                            } else if (key.indexOf("fotos.") !== -1) {
                                var listaErros = Array.isArray(val) ? val : [val];
                                listaErros.forEach(function (v) {
                                    $('<span class="invalid-feedback font-weight-bold d-block"></span>')
                                        .text(v)
                                        .appendTo("#fotos-invalid-msg-placeholder");
                                    $('<span class="sr-error-msg"></span>')
                                        .text(v)
                                        .appendTo("#fotos-errors-messages");
                                });
                            } else {
                                var nomeArray = key.split('.');
                                var $alvo = $('[name^="' + nomeArray[0] + '"][name$="[' + nomeArray[1] + '][' + nomeArray[2] + ']"]');
                                $('<span class="sr-error-msg sr-only"></span>')
                                    .text(textoErro)
                                    .insertAfter($alvo);
                                $('<span class="invalid-feedback font-weight-bold d-block"></span>')
                                    .text(textoErro)
                                    .insertAfter($alvo);
                            }
                        }
                    });

                    $('html,body').animate({
                        scrollTop: $('#alert-erros-formulario').offset().top
                    }, {
                        duration: 'slow',
                        complete: function () {
                            $('#alert-erros-formulario').focus();
                        }
                    });

                    $("#alert-erros-formulario").removeClass("d-none");
                }
            }
        });
    });

    @if($temFotosExistentes)
    // --- Pre-fill DB Photos (Admin Edit) ---
        @foreach($recursoTA->fotos as $foto)
            $('input[name="textosAlternativos[{{ $foto->id }}][textoAlternativo]"]').val(@json($foto->texto_alternativo));
            @if($foto->destaque)
                $('input[name="fotoDestaque"][value="{{ $foto->id }}"]').prop('checked', true);
            @endif
        @endforeach
    @endif

    // --- Vídeos ---
    var btnAdicionarVideo = $('#btnAdicionarVideo');
    var inputUrlVideo = $('#urlVideo');
    btnAdicionarVideo.click(function () {
        inputUrlVideo.removeClass('is-invalid');
        inputUrlVideo.closest('div').find('.invalid-feedback').remove();
        $('label[for="urlVideo"] .sr-error-msg').remove();

        var urlVideo = inputUrlVideo.val().trim();
        if (urlVideo.length !== 0) {
            if (isUrlValid(urlVideo)) {
                $('#videos').find('#avisoListaVazia-videos').remove();

                var safeUrlVideo = escapeHtmlAttr(urlVideo);
                $("#videos").append(
                    '<li class="list-group-item">' +
                    '<div class="card">' +
                    '<div class="card-body">' +
                    '<a href="' + safeUrlVideo + '" class="col-md-10">' +
                    '<span class="sr-only">Endereço do vídeo: </span>' + safeUrlVideo + '</a>' +
                    '<button type="button" aria-label="Remover vídeo" class="btn-remover-video btn btn-danger">' +
                    '<i class="fa fa-trash" aria-hidden="true"></i>' +
                    '</button>' +
                    '<input name="videos[' + contadorUrls + '][url]" class="form-control" type="hidden" value="' + safeUrlVideo + '"/>' +
                    '</div>' +
                    '</div>' +
                    '</li>'
                );
                contadorUrls++;
                inputUrlVideo.val('');
                $("#status-adicao-links").text("Link para o vídeo foi adicionado");
            } else {
                inputUrlVideo.addClass("is-invalid");
                inputUrlVideo.closest('div').append('<span class="invalid-feedback"><strong>Informe uma URL válida</strong></span>');
                inputUrlVideo.focus();
                $('label[for="urlVideo"]').append('<span class="sr-error-msg sr-only"><strong>Informe uma URL válida</strong></span>');
            }
        } else {
            inputUrlVideo.addClass("is-invalid");
            inputUrlVideo.closest('div').append('<span class="invalid-feedback"><strong>Informe uma URL antes de associar um vídeo ao recurso</strong></span>');
            inputUrlVideo.focus();
            $('label[for="urlVideo"]').append('<span class="sr-error-msg sr-only"><strong>Informe uma URL antes de associar um vídeo ao recurso</strong></span>');
        }
    });

    $('#divVideos').on('click', '.btn-remover-video', function (evento) {
        evento.preventDefault();
        $(this).closest('li').remove();

        if ($('#videos li').length === 0) {
            $("#videos").append('<li id="avisoListaVazia-videos" class="list-group-item">Não serão adicionados vídeos</li>');
        }
    });

    // --- Arquivos ---
    var btnAdicionarArquivo = $('#btnAdicionarArquivo');
    var inputUrlArquivo = $('#urlArquivo');
    btnAdicionarArquivo.click(function () {
        inputUrlArquivo.removeClass('is-invalid');
        inputUrlArquivo.closest('div').find('.invalid-feedback').remove();
        $('label[for="urlArquivo"] .sr-error-msg').remove();

        var urlArquivo = inputUrlArquivo.val().trim();
        if (urlArquivo.length !== 0) {
            if (isUrlValid(urlArquivo)) {
                $('#arquivos').find('#avisoListaVazia-arquivos').remove();

                var safeUrlArquivo = escapeHtmlAttr(urlArquivo);
                var hiddenUrlInput = '<input name="arquivos[' + contadorUrls + '][url]" class="form-control mt-2" type="hidden" value="' + safeUrlArquivo + '"/>';
                var camposExtrasArquivo = '';
                @if($isAdmin)
                if (temCamposExtrasAnexo) {
                    camposExtrasArquivo = buildAnexoAdminFields('arquivo', 'arquivos', contadorUrls, 'arquivo');
                }
                @endif

                $("#arquivos").append(
                    '<li class="list-group-item">' +
                    '<div class="card">' +
                    '<div class="card-body">' +
                    '<a class="col-md-10 mx-4" href="' + safeUrlArquivo + '">' +
                    '<span class="sr-only">Endereço do arquivo: </span>' + safeUrlArquivo + '</a>' +
                    '<button type="button" aria-label="Remover arquivo" class="btn-remover-arquivo btn btn-danger">' +
                    '<i class="fa fa-trash" aria-hidden="true"></i>' +
                    '</button>' +
                    hiddenUrlInput +
                    camposExtrasArquivo +
                    '</div>' +
                    '</div>' +
                    '</li>'
                );

                $("#status-adicao-links").text("Link para o arquivo foi adicionado");
                if (temCamposExtrasAnexo) {
                    $("#nome-arquivo-" + contadorUrls).focus();
                }
                inputUrlArquivo.val('');
                contadorUrls++;
            } else {
                inputUrlArquivo.addClass("is-invalid");
                inputUrlArquivo.closest('div').append('<span class="invalid-feedback"><strong>Informe uma URL válida</strong></span>');
                inputUrlArquivo.focus();
                $('label[for="urlArquivo"]').append('<span class="sr-error-msg sr-only"><strong>Informe uma URL válida</strong></span>');
            }
        } else {
            inputUrlArquivo.addClass("is-invalid");
            inputUrlArquivo.closest('div').append('<span class="invalid-feedback"><strong>Informe uma URL antes de associar um arquivo ao recurso</strong></span>');
            inputUrlArquivo.focus();
            $('label[for="urlArquivo"]').append('<span class="sr-error-msg sr-only"><strong>Informe uma URL antes de associar um arquivo ao recurso</strong></span>');
        }
    });

    $('#divArquivos').on('click', '.btn-remover-arquivo', function (evento) {
        evento.preventDefault();
        $(this).closest('li').remove();

        if ($('#arquivos li').length === 0) {
            $("#arquivos").append('<li id="avisoListaVazia-arquivos" class="list-group-item">Não serão adicionados arquivos</li>');
        }
    });

    // --- Manuais ---
    var btnAdicionarManual = $('#btnAdicionarManual');
    var inputUrlManual = $('#urlManual');
    btnAdicionarManual.click(function () {
        inputUrlManual.removeClass('is-invalid');
        inputUrlManual.closest('div').find('.invalid-feedback').remove();
        $('label[for="urlManual"] .sr-error-msg').remove();

        var urlManual = inputUrlManual.val().trim();
        if (urlManual.length !== 0) {
            if (isUrlValid(urlManual)) {
                $('#manuais').find('#avisoListaVazia-manuais').remove();

                var safeUrlManual = escapeHtmlAttr(urlManual);
                var hiddenUrlInput = '<input name="manuais[' + contadorUrls + '][url]" class="form-control mt-2" type="hidden" value="' + safeUrlManual + '"/>';
                var camposExtrasManual = '';
                @if($isAdmin)
                if (temCamposExtrasAnexo) {
                    camposExtrasManual = buildAnexoAdminFields('manual', 'manuais', contadorUrls, 'manual');
                }
                @endif

                $("#manuais").append(
                    '<li class="list-group-item">' +
                    '<div class="card">' +
                    '<div class="card-body">' +
                    '<a class="col-md-10 mx-4" href="' + safeUrlManual + '">' +
                    '<span class="sr-only">Endereço do manual: </span>' + safeUrlManual + '</a>' +
                    '<button type="button" aria-label="Remover manual" class="btn-remover-manual btn btn-danger">' +
                    '<i class="fa fa-trash" aria-hidden="true"></i>' +
                    '</button>' +
                    hiddenUrlInput +
                    camposExtrasManual +
                    '</div>' +
                    '</div>' +
                    '</li>'
                );

                $("#status-adicao-links").text("Link para o manual foi adicionado");
                if (temCamposExtrasAnexo) {
                    $("#nome-manual-" + contadorUrls).focus();
                }
                inputUrlManual.val('');
                contadorUrls++;
            } else {
                inputUrlManual.addClass("is-invalid");
                inputUrlManual.closest('div').append('<span class="invalid-feedback"><strong>Informe uma URL válida</strong></span>');
                inputUrlManual.focus();
                $('label[for="urlManual"]').append('<span class="sr-error-msg sr-only"><strong>Informe uma URL válida</strong></span>');
            }
        } else {
            inputUrlManual.addClass("is-invalid");
            inputUrlManual.closest('div').append('<span class="invalid-feedback"><strong>Informe uma URL antes de associar um manual ao recurso</strong></span>');
            inputUrlManual.focus();
            $('label[for="urlManual"]').append('<span class="sr-error-msg sr-only"><strong>Informe uma URL antes de associar um manual ao recurso</strong></span>');
        }
    });

    $('#divManuais').on('click', '.btn-remover-manual', function (evento) {
        evento.preventDefault();
        $(this).closest('li').remove();

        if ($('#manuais li').length === 0) {
            $("#manuais").append('<li id="avisoListaVazia-manuais" class="list-group-item">Não serão adicionados manuais</li>');
        }
    });

    // --- Tags ---
    if ($('input[name="tags"]').length) {
        $('input[name="tags"]').amsifySuggestags({
            showAllSuggestions: true,
            selectOnHover: true,
            keepLastOnHoverTag: false,
            printValues: false,
            suggestions: @json($listaTags),
            defaultTagClass: 'tagChip',
            noSuggestionMsg: 'Tag não encontrada, tecle enter para criar uma nova',
        });

        $('input[class="amsify-suggestags-input"]')
            .attr("placeholder", "Digite a tag")
            .attr("aria-labelledby", "tags-label");
    }

    @if($isAdmin)
    // --- TinyMCE (Admin Only) ---
    if ($('textarea.descricao').length && typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: 'textarea.descricao',
            language: 'pt_BR',
            browser_spellcheck: true,
            contextmenu: false,
            max_width: 400,
            height: 400,
            plugins: 'preview link lists code',
            toolbar: 'preview | styleselect | fontsizeselect forecolor | bold italic underline | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | link | code ',
            default_link_target: '_blank',
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave();
                });
            }
        });
    }
    @endif
});
