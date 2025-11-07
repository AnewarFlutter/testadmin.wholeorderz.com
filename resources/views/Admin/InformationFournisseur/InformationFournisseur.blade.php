@extends('layouts.admin-layout.main')
@section('GestionPage')
    @include('sweetalert::alert')

    <div class="pagetitle">
        <h1 class="fw-bold"><i class="bi bi-folder"></i>Fournisseurs</h1>
        <nav class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Informations</a></li>
                <li class="breadcrumb-item">KYV Fournisseur</li>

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
                                   <th data-field="matricule" data-sortable="true">Entreprise ID</th>
                                      <th data-field="created_at" data-sortable="true">Date de création</th>
                                    <th data-formatter="logo" data-halign="center" data-align="center">Logo</th>
                                    <th data-formatter="pictureProfil" data-halign="center" data-align="center" data-sortable="true">Profile image</th>

                                    <th data-field="nomCommercial" data-sortable="true">Nom commercial</th>
                                    <th data-formatter="documentIdentite" data-halign="center" data-align="center" data-sortable="true">CNI</th>
                                    <th data-formatter="documentEntreprise" data-halign="center" data-align="center" data-sortable="true">Document Entreprise</th>
                                   
                                    
                                    <th data-field="statusDemande" data-sortable="true">Statut</th>
                                @endif
                                @if (in_array('Ecriture', $userTasks))
                                    <th data-formatter="actionFormatter" data-events="actionEvents" data-halign="center" data-align="center">Action KYC</th>
                                     <th data-formatter="accesFormatter" data-events="accesEvents" data-halign="center" data-align="center">Accès à WholeOrder</th>
                                @endif
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- End #main -->
@endsection
@section('script')
    <script>
        // your custom ajax request here
        function ajaxRequest(params) {
            var url = '{{ route('Information+Fournisseur.create') }}'
            $.get(url + '?' + $.param(params.data)).then(function(res) {
                params.success(res)
            })
        }
    </script>

  <script>
    function actionFormatter(value, row, index) {
        var html = []
        console.log(row.statusDemande);
        if(row.statusDemande == "Pas demande KYC"){
            
        }
        else if ( row.statusDemande == 'valider'){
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
        var actif = e.target.checked ? '1' : '2';
        console.log(actif);
        var id = row.id;

        // Get CSRF token from meta tag
        var token = $('meta[name="csrf-token"]').attr('content');

        // Envoi de la requête AJAX
        $.ajax({
            url: '{{ route('Information+Fournisseur.store') }}', // Remplacez cette URL par l'URL de votre endpoint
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
                    title: "Demande validée"
                });


                    location.reload();

            },
            error: function(error) {
                console.error('Erreur :', error);
            }
        });
    }
};


</script>

 <script>
    function accesFormatter(value, row, index) {
        var html = []
        console.log(row.autorisationAcces);
         if ( row.autorisationAcces == '1'){
        var btn = `<input type="checkbox" name="autorisationAcces" checked data-bootstrap-switch data-off-color="danger" data-on-color="success">`;
        }
        else{
            var btn = `<input type="checkbox" name="autorisationAcces" data-bootstrap-switch data-off-color="danger" data-on-color="success">`;
        }
        html.push(btn);
        return html.join('');
    }

 window.accesEvents = {
    'change input[name=autorisationAcces]': function(e, value, row, index) {
        var actif = e.target.checked ? '1' : '0';
        console.log(actif);
        var id = row.id;

        // Get CSRF token from meta tag
        var token = $('meta[name="csrf-token"]').attr('content');

        // Envoi de la requête AJAX
        $.ajax({
            url: '{{ route('autorisationAcces.fournisseur') }}', // Remplacez cette URL par l'URL de votre endpoint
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
                    title: "Demande validée"
                });


                    location.reload();

            },
            error: function(error) {
                console.error('Erreur :', error);
            }
        });
    }
};


</script>
    <script>

        function logo(value, row, index) {
            if (row.logo) {
                // Si l'image existe, retournez l'élément img avec le chemin de l'image spécifié
                return '<img src="logo/' + row.logo + '" alt=""  height="75" width="75"></img>';
            } else {
                // Si l'image n'existe pas, retournez un élément img avec un chemin par défaut
                return '<img src="assets/dist/img/logo/logo.png" alt=""  height="75" width="75"></img>';
            }
        };

        function pictureProfil(value, row, index) {
            if (row.pictureProfil) {
                // Si l'image existe, retournez l'élément img avec le chemin de l'image spécifié
                return '<img src="profilPicture/' + row.pictureProfil + '" alt=""  height="75" width="75"></img>';
            } else {
                // Si l'image n'existe pas, retournez un élément img avec un chemin par défaut
                return '<img src="assets/dist/img/logo/logo.png" alt=""  height="75" width="75"></img>';
            }
        };

      function documentIdentite(value, row, index) {
        if (row.carteNationnale) {
            // Si le document PDF existe, affichez une image avec un lien vers le document
            return '<a href="document/' + row.carteNationnale + '" target="_blank"><img src="assets/dist/img/logo/cni.png" alt="" height="75" width="75"></a>';
        } else {
            // Si le document PDF n'existe pas, affichez une image par défaut
            return '<img src="assets/dist/img/logo/logo.png" alt="" height="75" width="75"></img>';
        }
        };

      function documentEntreprise(value, row, index) {
        if (row.papierEntreprise) {
            // Si le document PDF existe, affichez une image avec un lien vers le document
            return '<a href="document/' + row.papierEntreprise + '" target="_blank"><img src="assets/dist/img/logo/pdf.png" alt="" height="75" width="75"></a>';
        } else {
            // Si le document PDF n'existe pas, affichez une image par défaut
            return '<img src="assets/dist/img/logo/logo.png" alt="" height="75" width="75"></img>';
        }
        };

     function detailFormatter(index, row) {
        var html = []
        
        html.push('<p><b>Nom Entreprise : </b> ' + row.nomFournisseur + '</p>');  
        html.push('<p><b>Catégorie : </b> ' + row.fournisseur_categorie + '</p>');  
        html.push('<p><b>Nom : </b> ' + row.name + '</p>');
        html.push('<p><b>Prénoms : </b> ' + row.first_name + '</p>');
        html.push('<p><b>Email : </b> ' + row.email + '</p>');
        html.push('<p><b>Pays : </b> ' + row.nomPays + '</p>');
        html.push('<p><b>Zone : </b> ' + row.nomZone + '</p>');
        html.push('<p><b>Téléphone : </b> ' + row.telephone + '</p>');
        html.push('<p><b>Adresse : </b> ' + row.adresse + '</p>');
        html.push('<p><b>Code pays : </b> ' + row.codePays + '</p>');    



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
