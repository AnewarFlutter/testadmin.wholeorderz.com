@extends('layouts.admin-layout.main')
@section('GestionPage')
@include('sweetalert::alert')

<div class="pagetitle">
    <h1 class="fw-bold"><i class="bi bi-file-text"></i>Détails</h1>
    <nav class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('Commande+Entreprise.index') }}">Commande</a></li>
            <li class="breadcrumb-item">Détails commande</li>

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

                <table class="table table-striped table-bordered table-hover" data-toolbar="#btnModalFormGestionStation" id="table" data-toggle="table" data-search="true" data-pagination="true" data-buttons-class="cronos" data-show-refresh="true" data-show-toggle="true" data-show-footer="false" data-footer-style="footerStyle" data-show-fullscreen="true" data-show-columns="true" data-show-columns-toggle-all="true" data-show-export="true" data-click-to-select="true" data-select-item-name="toolbar" data-sort-name="name" data-page-list="[10, 25, 50, 100, all]" data-page-size="20" data-sort-order="desc">
                    <thead>
                        <tr>
                            @if (in_array('Lecture', $userTasks))
                            <th data-field="nomEntreprise" data-sortable="true">Nom Entreprise (Client)</th>
                            <th data-field="nomProduit" data-sortable="true">Produit</th>
                            <th data-field="nomCommercial" data-sortable="true">Nom fournisseur</th>
                            <th data-field="quantite" data-sortable="true">Quantité</th>
                            <th data-field="status" data-sortable="true">Statut</th>
                            <th data-field="telephone" data-sortable="true">Téléphone</th>

                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($paniers as $panier)
                        <tr>
                            <td>{{ $panier->nomEntreprise }}</td>
                            <td>{{ $panier->nomProduit }}</td>
                            <td>{{ $panier->nomCommercial }}</td>
                            <td>{{ $panier->quantite }}</td>
                            <td>{{ $panier->status }}</td>
                            <td>{{ $panier->telephone }}</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</section>

<!-- End #main -->
@endsection
@section('script')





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
