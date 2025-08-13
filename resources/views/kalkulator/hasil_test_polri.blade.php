@extends('master.master')

@section('content')
        <section class="page-section bg-dark" id="portfolio">
            <div class="container">
                <div class="text-center">
                    <h3 class="section-heading text-uppercase text-warning">KALKULATOR HASIL TEST POLRI</h3>
                    <h3 class="section-subheading text-white">HITUNG NILAI TEST MENUJU RIKKES II & NILAI AKHIR PENERIMAAN TERPADU ANGGOTA POLRI</h3>
                </div>
                <div class="row">
                    <div class="col-xl-4 pl-1 pr-1">
                        <center>
                            <div class="card card-artikel" style="width: 100%; background-color: #525252;">
                                <h5 class="card-title pt-3 text-white">Hitung Nilai Akademik</h5>
                                <div class="card-body text-left">
                                    <ul>
                                        <li><a href="{{route('nilai-akademik-akpol')}}">Akpol (Tingkat Panda)</a></li>
                                        <li><a href="{{route('nilai-akademik-ptu')}}">Bintara PTU</a></li>
                                        <li><a href="{{route('nilai-akademik-bakomsus')}}">Bintara Kompetensi Khusus</a></li>
                                        <li><a href="{{route('nilai-akademik-tamtama')}}">Tamtama Polri</a></li>
                                    </ul>
                                </div>
                            </div>
                        </center>
                    </div>
                    <div class="col-xl-4 pl-1 pr-1">
                        <center>
                            <div class="card card-artikel" style="width: 100%; background-color: #525252;">
                                <h5 class="card-title pt-3 text-white">Hitung Nilai Menuju Rikkes II</h5>
                                <div class="card-body text-left">
                                    <ul>
                                        <li><a href="{{route('nilai-mr2-akpol')}}">Akpol</a></li>
                                        <li><a href="{{route('nilai-mr2-ptu')}}">Bintara PTU</a></li>
                                        <li><a href="{{route('nilai-mr2-tamtama')}}">Tamtama Polri</a></li>
                                        <li style="color: #525252;"></li>
                                    </ul>
                                </div>
                            </div>
                        </center>
                    </div>
                    <div class="col-xl-4 pl-1 pr-1">
                        <center>
                            <div class="card card-artikel" style="width: 100%; background-color: #525252;">
                                <h5 class="card-title pt-3 text-white">Hitung Nilai Akhir</h5>
                                <div class="card-body text-left">
                                    <ul>
                                        <li><a href="{{route('nilai-akhir-akpol')}}">Akpol (Tingkat Panda)</a></li>
                                        <li><a href="{{route('nilai-akhir-ptu')}}">Bintara PTU</a></li>
                                        <li><a href="{{route('nilai-akhir-bakomsus')}}">Bintara Kompetensi Khusus</a></li>
                                        <li><a href="{{route('nilai-akhir-tamtama')}}">Tamtama Polri</a></li>
                                    </ul>
                                </div>
                            </div>
                        </center>
                    </div>
                </div>
        </section>


@endsection
