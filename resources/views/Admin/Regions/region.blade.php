@extends('layouts.admin-layout.main')
@section('GestionPage')
    @include('sweetalert::alert')

    <div class="pagetitle">
        <h1 class="fw-bold"><i class="bi bi-folder"></i> Régions</h1>
        <nav class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Territoires d'intervention</a></li>
                <li class="breadcrumb-item">Régions</li>

            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="container mt-4">
            <div class="card">
                <div class="card-body mt-4">
                    <button type="button" class="btn text-white mb-4 bg-success"
                        data-bs-toggle="modal" data-bs-target="#basicModal"><i class="fas fa-plus-circle"></i> <span>Ajouter
                            une région</span></button>
 @php
        // Convertir la chaîne en tableau et supprimer les espaces blancs autour des valeurs
        $userTasks = array_map('trim', explode(',', auth()->user()->task));
    @endphp

               <table class="table table-striped table-bordered table-hover" data-toolbar="#btnModalFormGestionStation" id="table" data-toggle="table" data-search="true" data-pagination="true" data-ajax="ajaxRequest" data-buttons-class="cronos" data-show-refresh="true" data-show-toggle="true" data-show-footer="false" data-footer-style="footerStyle" data-show-fullscreen="true" data-show-columns="true" data-show-columns-toggle-all="true" data-show-export="true" data-click-to-select="true" data-select-item-name="toolbar" data-export-types="['csv','excel','pdf']" data-sort-name="name" data-page-list="[10, 25, 50, 100, all]" data-page-size="20" data-sort-order="desc">
                        <thead>
                            <tr>
                                @if (in_array('Lecture', $userTasks))
                                <th data-field="nomZone" data-sortable="true">Nom de la région</th>
                                <th data-field="nomPays" data-sortable="true">Nom du pays</th>
                                @endif
                                @if (in_array('Ecriture', $userTasks))
                                <th data-formatter="actionFormatter" data-events="actionEvents">Action</th>
                                @endif
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- End #main -->



    @php
        // Convertir la chaîne en tableau et supprimer les espaces blancs autour des valeurs
        $userTasks = array_map('trim', explode(',', auth()->user()->task));
    @endphp

    @if (in_array('Ecriture', $userTasks))
        @include('Admin.Regions.editRegion')
        @include('Admin.Regions.addRegion')
    @endif
    @if (in_array('suppression', $userTasks))
        @include('Admin.Regions.deleteRegion')
    @endif
@endsection
@section('script')
    <script>
        // your custom ajax request here
        function ajaxRequest(params) {
            var url = '{{ route('Gestion+Region.create') }}'
            $.get(url + '?' + $.param(params.data)).then(function(res) {
                params.success(res)
            })
        }
    </script>
    <script>
        function actionFormatter(value, row, index) {
            return [
                '<a class="editProviders" style="color:blue" href="javascript:void(0)" title="Modifier">',
                '<i class="fas fa-edit" aria-hidden="true"></i>',
                '</a>',
                ' &nbsp &nbsp',
                '<a class="deleteProviders" style="color:red" href="javascript:void(0)" title="Supprimer">',
                '<i class="fas fa-trash" aria-hidden="true"></i>',
                '</a>'

            ].join('');
        }
        window.actionEvents = {
            'click .editProviders': function(e, value, row, index) {
                var id = row.id;

                $('#ModalEdit').modal('show');
                $.ajax({
                    type: "GET",
                    url: "{{ route('gestionRegion.edit', ['id' => ':id']) }}".replace(':id', id),
                    success: function(response) {
                        console.log(response.Regions);
                        if (response.Regions.length > 0) {
                            var region = response.Regions[0];
                            $('#nomPays').val(region.codePays);
                            $('#nomZone').val(region.nomZone);
                            $('#id').val(region.id);
                        }
                    }
                });
            },

            'click .deleteProviders': function(e, value, row, index) {
                var id = row.id;
                $('#ModalDelete').modal('show');
                $('#deleteing_id').val(id);
            }
        };
    </script>



    <script>
        $(function() {
            $('.toastrDefaultSuccess').each(function() {
                toastr.success($(this).text());
            });
            $('.toastrDefaultWarning').each(function() {
                toastr.warning($(this).text());
            });
            $('.toastrDefaultError').each(function() {
                toastr.error($(this).text());
            });
        });
    </script>

    <script>
        window.addEventListener('online', function() {
            toastr.success('Internet connection restored.');
        });

        window.addEventListener('offline', function() {
            toastr.error('Internet connection lost.');
        });
    </script>
@endsection
