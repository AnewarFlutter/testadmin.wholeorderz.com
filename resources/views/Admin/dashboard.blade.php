@extends('layouts.admin-layout.main')
@section('GestionPage')
    <div class="pagetitle">
        <h1 class="fw-bold">Dashboard</h1>

    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">

            <div class="col-lg-12">
                <div class="row">
                  <!-- Sales Card -->
                    <div class="col-xxl-6 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>

                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Nombre d'entreprises</span></h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                       <i class="bi bi-people"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="badgeEntrepriseCount">...</h6>
                                       

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- End Sales Card -->

                    <!-- Sales Card -->
                    <div class="col-xxl-6 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>

                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Commandes  en attente</span></h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="25"
                                            viewBox="0 0 22 25" fill="none">
                                            <path
                                                d="M17.6666 1.3335H4.33329C2.86053 1.3335 1.66663 2.5274 1.66663 4.00016V21.3335C1.66663 22.8063 2.86053 24.0002 4.33329 24.0002H17.6666C19.1394 24.0002 20.3333 22.8063 20.3333 21.3335V4.00016C20.3333 2.5274 19.1394 1.3335 17.6666 1.3335Z"
                                                stroke="#2563EB" stroke-width="2" />
                                            <path d="M7 8H15M7 13.3333H15M7 18.6667H12.3333" stroke="#2563EB"
                                                stroke-width="2" stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <div class="ps-3">
                                        <h6  id="badgeCommandeCountdash">...</h6>
                                        

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- End Sales Card -->

                <!-- Sales Card -->  <!-- Sales Card -->
                    <div class="col-xxl-6 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>

                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Nombre de fournisseurs</span></h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                       <i class="bi bi-people"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="badgeFournisseurCount">0</h6>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- End Sales Card -->

                    <div class="col-xxl-6 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown"><i
                                        class="bi bi-three-dots"></i></a>

                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Total des produits</span></h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="25"
                                            viewBox="0 0 22 25" fill="none">
                                            <path
                                                d="M17.6666 1.3335H4.33329C2.86053 1.3335 1.66663 2.5274 1.66663 4.00016V21.3335C1.66663 22.8063 2.86053 24.0002 4.33329 24.0002H17.6666C19.1394 24.0002 20.3333 22.8063 20.3333 21.3335V4.00016C20.3333 2.5274 19.1394 1.3335 17.6666 1.3335Z"
                                                stroke="#2563EB" stroke-width="2" />
                                            <path d="M7 8H15M7 13.3333H15M7 18.6667H12.3333" stroke="#2563EB"
                                                stroke-width="2" stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <div class="ps-3">
                                        <h6 >{{$produits}}</h6>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div><!-- End Sales Card -->


                </div>
            </div>
             <div class="col-lg-12">
                <div class="row">

                    <div class="col-xxl-6 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Top 5 produits</h5>

                                <!-- Donut Chart -->
                                <div id="donutChart"></div>

                               
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Top 5 Catégories</h5>

                                <!-- Donut Chart -->
                                <div id="donutChart2"></div>

                                

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </section>

    <!-- End #main -->
@endsection
@section('script')

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Effectuer la requête AJAX pour récupérer les données
        $.ajax({
            url: "{{ route('topProduitVentesMois.count') }}",
            method: 'GET',
            success: function(response) {
                if (response.status === "00") {
                    // Vérifier si les séries ou les labels sont vides
                    if (response.series.length === 0 || response.labels.length === 0) {
                        // Afficher le message "Aucun résultat"
                        document.querySelector("#donutChart").innerHTML = "<p style='text-align: center; font-size: 18px;'>Aucun résultat</p>";
                    } else {
                        // Initialiser et rendre le graphique donut avec les données de la réponse
                        new ApexCharts(document.querySelector("#donutChart"), {
                            series: response.series.map(Number), // Convertir les séries en nombres
                            chart: {
                                height: 350,
                                type: 'donut',
                                toolbar: {
                                    show: true
                                }
                            },
                            labels: response.labels,
                        }).render();
                    }
                } else {
                    console.error('Erreur: Status non valide', response.status);
                }
            },
            error: function(err) {
                console.error('Erreur lors de la récupération des données:', err);
            }
        });
    });
</script>



<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Effectuer la requête AJAX pour récupérer les données
        $.ajax({
            url: "{{ route('topCategorieMois.count') }}",
            method: 'GET',
            success: function(response) {
                if (response.status === "00") {
                    // Vérifier si les séries ou les labels sont vides
                    if (response.series.length === 0 || response.labels.length === 0) {
                        // Afficher le message "Aucun résultat"
                        document.querySelector("#donutChart2").innerHTML = "<p style='text-align: center; font-size: 18px;'>Aucun résultat</p>";
                    } else {
                        // Initialiser et rendre le graphique donut avec les données de la réponse
                        new ApexCharts(document.querySelector("#donutChart2"), {
                            series: response.series.map(Number), // Convertir les séries en nombres
                            chart: {
                                height: 350,
                                type: 'donut',
                                toolbar: {
                                    show: true
                                }
                            },
                            labels: response.labels,
                        }).render();
                    }
                } else {
                    console.error('Erreur: Status non valide', response.status);
                }
            },
            error: function(err) {
                console.error('Erreur lors de la récupération des données:', err);
            }
        });
    });
</script>

@endsection
