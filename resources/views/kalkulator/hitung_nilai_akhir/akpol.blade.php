@extends('master.master')

@section('content')
                    <section class="page-section" id="contact">
                        <div class="container">
                            <div class="text-center">
                                <h4 class="section-heading text-uppercase">Hitung Nilai Akhir - AKPOL (Tingkat Panda)</h4>
                                <h3 class="section-subheading text-muted"></h3>
                            </div>
                            <!-- * * * * * * * * * * * * * * *-->
                            <!-- * * SB Forms Contact Form * *-->
                            <!-- * * * * * * * * * * * * * * *-->
                            <!-- This form is pre-integrated with SB Forms.-->
                            <!-- To make this form functional, sign up at-->
                            <!-- https://startbootstrap.com/solution/contact-forms-->
                            <!-- to get an API token!-->
                            <form method="POST" action="{{route('hitung.nilai-akhir-akpol')}}" enctype="multipart/form-data"  id="contactForms">
                                @csrf
                                <div class="row align-items-stretch mb-5">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Akademik</h6>
                                            <input class="form-control" name="akademik" step=".01" value="{{$akademik}}" type="number" placeholder="Nilai Akademik" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Psikologi</h6>
                                            <input class="form-control" name="psikologi" step=".01" value="{{$psikologi}}" type="number" placeholder="Nilai Psikologi" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Nilai Jasmani</h6>
                                            <input class="form-control" name="jasmani" step=".01" value="{{$jasmani}}" type="number" placeholder="Nilai Jasmani" required>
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
                                    <h6 class="">Nilai Akademik (40%) = {{$n_akademik}}</h6>
                                    <h6 class="">Nilai Psikologi (35%) = {{$n_psikologi}}</h6>
                                    <h6 class="">Nilai Jasmani (25%) = {{$n_jasmani}}</h6>

                                </div>
                            </div>
                            @endif
                        </div>
                    </section>

@endsection
