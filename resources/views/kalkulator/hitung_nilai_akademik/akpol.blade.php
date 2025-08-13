@extends('master.master')

@section('content')
                    <section class="page-section" id="contact">
                        <div class="container">
                            <div class="text-center">
                                <h4 class="section-heading text-uppercase">Hitung Nilai Akademik - AKPOL (Tingkat Panda)</h4>
                                <h3 class="section-subheading text-muted"></h3>
                            </div>
                            <!-- * * * * * * * * * * * * * * *-->
                            <!-- * * SB Forms Contact Form * *-->
                            <!-- * * * * * * * * * * * * * * *-->
                            <!-- This form is pre-integrated with SB Forms.-->
                            <!-- To make this form functional, sign up at-->
                            <!-- https://startbootstrap.com/solution/contact-forms-->
                            <!-- to get an API token!-->
                            <form method="POST" action="{{route('hitung.nilai-akademik-akpol')}}" enctype="multipart/form-data"  id="contactForms">
                                @csrf
                                <div class="row align-items-stretch mb-5">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Pengetahuan Umum</h6>
                                            <input class="form-control" name="ipu" step=".01" value="{{$ipu}}" type="number" placeholder="Nilai Pengetahuan Umum" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Wawasan Kebangsaan</h6>
                                            <input class="form-control" name="twk" step=".01" value="{{$twk}}" type="number" placeholder="Nilai Wawasan Kebangsaan" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Matematika</h6>
                                            <input class="form-control" name="mtk" step=".01" value="{{$mtk}}" type="number" placeholder="Nilai Matematika" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Bahasa Indonesia</h6>
                                            <input class="form-control" name="bindo" step=".01" value="{{$bindo}}" type="number" placeholder="Nilai Bahasa Indonesia" required>
                                        </div>
                                    </div>

                                </div>
                                <div class="text-center">
                                    <a class="btn btn-danger btn-xl text-uppercase" href="{{route('kalkulator-hasil-test-polri')}}">Kembali</a>
                                    <button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Hitung</button>
                                </div>
                            </form>

                            @if($hasil)
                            <div class="card text-bg-light mt-4">
                                <div class="card-body">
                                    <h6 class="text-center">Hasil Penilaian</h6>
                                    <h2 class="text-center">{{$hasil}}</h2>
                                    <h6 class="">Nilai Pengetahuan Umum (30%) = {{$n_ipu}}</h6>
                                    <h6 class="">Nilai Wawasan Kebangsaan (20%) = {{$n_twk}}</h6>
                                    <h6 class="">Nilai Matematika (20%) = {{$n_mtk}}</h6>
                                    <h6 class="">Nilai Bahasa Indonesia (30%) {{$n_bindo}}</h6>

                                </div>
                            </div>
                            @endif
                        </div>
                    </section>

@endsection
