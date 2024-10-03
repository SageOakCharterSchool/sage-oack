<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="report_name" class="form-label">{{ __('Report Name') }}</label>
            <input type="text" name="report_name" class="form-control @error('report_name') is-invalid @enderror" value="{{ old('report_name', $report?->report_name) }}" id="report_name" placeholder="Report Name">
            {!! $errors->first('report_name', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="report_description" class="form-label">{{ __('Report Description') }}</label>
            <input type="text" name="report_description" class="form-control @error('report_description') is-invalid @enderror" value="{{ old('report_description', $report?->report_description) }}" id="report_description" placeholder="Report Description">
            {!! $errors->first('report_description', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="report" class="form-label">{{ __('Report') }}</label>
            <textarea rows="10" id="report" placeholder="Build your report" name="report"
                class="form-control @error('report') is-invalid @enderror">{{ old('report', $report?->report) }}</textarea>
            {!! $errors->first('formula', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <input type="hidden" name="cycle_id" value="{{ $cycle->id }}">
    <input type="hidden" name="created_by" value="{{ \Auth::user()->id }}">

    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>
@push('script')
    <script src="/assets/js/tinymce/tinymce.min.js"></script>
    <script>
        var consolidatedVariables = @json($consolidatedVariables ?? '');
        tinymce.init({
            // content_css: "/assets/css/app.css?v=" + myVersion,
            // menubar: false,
            selector: 'textarea#report',
            height: 500,
            force_br_newlines: true,
            force_p_newlines: false,
            forced_root_block: '',
            theme: 'silver',
            relative_urls: false,
            remove_script_host: false,
            convert_urls: true,
            paste_retain_style_properties: "all",
            plugins: ['table wordcount', "advlist autolink lists link image charmap print preview hr anchor pagebreak", "searchreplace wordcount visualblocks visualchars code fullscreen", "insertdatetime media nonbreaking save table contextmenu directionality", "emoticons template paste textcolor  "],
            // toolbar: 'mybutton additem',
            content_style: '.left { text-align: left; } ' + 'img.left { float: left; } ' + 'table.left { float: left; } ' + '.right { text-align: right; } ' + 'img.right { float: right; } ' + 'table.right { float: right; } ' + '.center { text-align: center; } ' + 'img.center { display: block; margin: 0 auto; } ' + 'table.center { display: block; margin: 0 auto; } ' + '.full { text-align: justify; } ' + 'img.full { display: block; margin: 0 auto; } ' + 'table.full { display: block; margin: 0 auto; } ' + '.bold { font-weight: bold; } ' + '.italic { font-style: italic; } ' + '.underline { text-decoration: underline; } ' + '.example1 {} ' + 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }' + '.tablerow1 { background-color: #D3D3D3; }',
            toolbar1: " undo redo | styleselect | bold italic | fontsizeselect | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image ",
            toolbar2: "print preview | forecolor backcolor emoticons | mybutton ",
            style_formats: [{
                title: 'Custom format',
                format: 'customformat'
            }, {
                title: 'Align left',
                format: 'alignleft'
            }, {
                title: 'Align center',
                format: 'aligncenter'
            }, {
                title: 'Align right',
                format: 'alignright'
            }, {
                title: 'Align full',
                format: 'alignfull'
            }, {
                title: 'Bold text',
                inline: 'strong'
            }, {
                title: 'red Title 18 Bold',
                inline: 'span',
                classes: 'redTitle18Bold'
            }, {
                title: 'fontSize 48 Weight 200',
                inline: 'span',
                classes: 'fontSize48Weight200'
            }, {
                title: 'fontSize 24 Weight 500',
                inline: 'span',
                classes: 'fontSize24Weight500'
            }, {
                title: 'bulleted fontSize 20 Weight 300',
                inline: 'span',
                classes: 'bulletsFontSize20Weight300'
            }, {
                title: 'blueTitle',
                inline: 'span',
                classes: 'blueTitles'
            }, {
                title: 'blueButton',
                inline: 'a',
                classes: 'blue-button-tinyMCE'
            }, {
                title: 'Table row 1',
                selector: 'tr',
                classes: 'tablerow1'
            }, {
                title: 'Image formats'
            }, {
                title: 'Image Left',
                selector: 'img',
                styles: {
                'float': 'left',
                'margin': '0 10px 0 10px'
                }
            }, {
                title: 'Image Right',
                selector: 'img',
                styles: {
                'float': 'right',
                'margin': '0 0 10px 10px'
                }
            }, ],
            extended_valid_elements: 'inline[class="blueTitles|fontSize48Weight200|fontSize60Weight700"]',
            setup: function(editor) {
                var items = [];
                consolidatedVariables.forEach(function(myField) {
                    var obj = {
                    type: 'menuitem',
                    text: myField,
                    onAction: function() {
                        editor.insertContent(myField);
                    }
                    };
                    items.push(obj);
                }),
                editor.ui.registry.addMenuButton('mybutton', {
                    text: 'Consolidated Variables',
                    fetch: function(callback) {
                    callback(items);
                    }
                });
            }
            });
    </script>
@endpush
@push('css')
    <style>
        .page-break {
            page-break-after: always;
        }

        table {
            font-size: 12px;
            /* table-layout: fixed */
        }

        th,
        td {
            border: 1px solid;
        }

        th {
            background: #C8D3CA !important;
        }

        .noborder {
            border: none;
        }

        table.noBorder td {
            border: none !important;
        }

        @page {
            margin-top: 0px;
            margin-bottom: 0px;
        }
    </style>
@endpush
