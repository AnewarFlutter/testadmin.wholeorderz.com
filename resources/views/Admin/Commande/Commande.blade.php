@extends('layouts.admin-layout.main')
@section('GestionPage')
    @include('sweetalert::alert')

    <div class="pagetitle">
        <h1 class="fw-bold"><i class="bi bi-file-text"></i> Commande</h1>
        <nav class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Informations</a></li>
                <li class="breadcrumb-item">Commande</li>

            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="container mt-4">
            <div class="card">
                <div class="card-body mt-4">

                    @php
                        // Convertir la chaîne en tableau et supprimer les espaces blancs autour des valeurs
                        $userTasks = array_map('trim', explode(',', auth()->user()->task));
                    @endphp

                    <table class="table table-striped table-bordered table-hover" data-toolbar="#btnModalFormGestionStation" id="table" data-toggle="table" data-search="true" data-pagination="true" data-ajax="ajaxRequest" data-buttons-class="cronos" data-show-refresh="true" data-show-toggle="true" data-show-footer="false" data-footer-style="footerStyle" data-show-fullscreen="true" data-show-columns="true" data-show-columns-toggle-all="true" data-show-export="true" data-click-to-select="true" data-select-item-name="toolbar" data-export-types="['csv','excel','pdf']" data-sort-name="name" data-page-list="[10, 25, 50, 100, all]" data-page-size="20" data-sort-order="desc" data-detail-view="true" data-detail-formatter="detailFormatter">
                        <thead>
                            <tr>
                                @if (in_array('Lecture', $userTasks))
                                   <th data-field="codeCommande" data-sortable="true">Commande ID</th>
                                    <th data-field="nombreArticle" data-halign="center" data-align="center" data-sortable="true">Nombre d'article</th>
                                    <th data-field="total" data-sortable="true">Total</th>
                                    <th data-field="created_at" data-sortable="true">Date commande</th>
                                    <th data-field="etatPaiement" data-sortable="true">Statut</th>
                                @endif
                                @if (in_array('Ecriture', $userTasks))
                                    <th data-formatter="actionFormatter" data-events="actionEvents" data-halign="center" data-align="center">Validation</th>
                                    <th data-formatter="panierFormatter" data-events="actionDetail" data-halign="center" data-align="center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
  @include('Admin.Commande.deleteCommande')
    <!-- End #main -->
@endsection
@section('script')
    <script>
        // your custom ajax request here
        function ajaxRequest(params) {
            var url = '{{ route('Commande+Entreprise.create') }}'
            $.get(url + '?' + $.param(params.data)).then(function(res) {
                params.success(res)
            })
        }
    </script>

  <script>
    function actionFormatter(value, row, index) {
        var html = []
        console.log(row.etatPaiement);
        if ( row.etatPaiement == 'Payée'){
        var btn = `<input type="checkbox" name="statusDemande" checked data-bootstrap-switch data-off-color="danger" data-on-color="success">`;
        }
        else{
            var btn = `<input type="checkbox" name="statusDemande" data-bootstrap-switch data-off-color="danger" data-on-color="success">`;
        }
        html.push(btn);
        return html.join('');
    }

 window.actionEvents = {
    'change input[name=statusDemande]': function(e, value, row, index) {
        var actif = e.target.checked ? '1' : '0';
        console.log(actif);
        var id = row.id;

        // Get CSRF token from meta tag
        var token = $('meta[name="csrf-token"]').attr('content');

        // Envoi de la requête AJAX
        $.ajax({
            url: '{{ route('Commande+Entreprise.store') }}', // Remplacez cette URL par l'URL de votre endpoint
            method: 'POST',
            data: {
                id: id,
                actif: actif,
                _token: token // Include CSRF token
            },
            success: function(response) {
                console.log('Succès :', response);

                // Display success toast notification
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: "success",
                    title: "Demande effectuée"
                });


                    location.reload();

            },
            error: function(error) {
                console.error('Erreur :', error);
            }
        });
    }
};

  function panierFormatter(value, row, index) {
              return [
                '<a class="editProduits" style="color:blue" href="javascript:void(0)" title="Modifier">',
                '<i class="fas fa-info-circle" aria-hidden="true"></i>',
                '</a>',
                , ' &nbsp &nbsp'
                , '<a class="deleteCommande" style="color:red" href="javascript:void(0)" title="Supprimer">'
                , '<i class="fas fa-trash" aria-hidden="true"></i>'
                , '</a>',
            ].join('');
        }

        window.actionDetail = {
            'click .editProduits': function(e, value, row, index) {
                var id = row.codePanier;
              console.log(id);

              //window.location.href = '/vue/panier/';
              window.location.href = '/detail/panier/' + id;
            },

            'click .deleteCommande': function(e, value, row, index) {
                var id = row.id;

                $('#ModalDelete').modal('show');
                $('#deleteing_id').val(id);
            }
        };





   function detailFormatter(index, row) {
        var html = []
        html.push('<p><b>Branche : </b> ' + row.branche + '</p>');
        html.push('<p><b>Adresse : </b> ' + row.adresseBranche + '</p>');
        html.push('<p><b>Date de livraison : </b> ' + row.dateLivraison + '</p>');
        html.push('<p><b>Code panier : </b> ' + row.codePanier + '</p>');
        html.push('<p><b>Commentaire : </b> ' + row.commentaire + '</p>');
        html.push('<p><b>Moyen de paiement : </b> ' + row.moyenPaiement + '</p>');
        return html.join('');
    }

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
