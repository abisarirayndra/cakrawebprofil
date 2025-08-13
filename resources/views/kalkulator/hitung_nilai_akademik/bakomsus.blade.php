@extends('master.master')

@section('content')
    <section class="page-section" id="contact">
        <div class="container">
            <div class="text-center">
                <h4 class="section-heading text-uppercase">Hitung Nilai Akademik - BAKOMSUS</h4>
                <h3 class="section-subheading text-muted"></h3>
            </div>
            <!-- * * * * * * * * * * * * * * *-->
            <!-- * * SB Forms Contact Form * *-->
            <!-- * * * * * * * * * * * * * * *-->
            <!-- This form is pre-integrated with SB Forms.-->
            <!-- To make this form functional, sign up at-->
            <!-- https://startbootstrap.com/solution/contact-forms-->
            <!-- to get an API token!-->
            <form method="POST" action="{{route('hitung.nilai-akademik-bakomsus')}}" enctype="multipart/form-data"  id="contactForms">
                @csrf
                <div class="row align-items-stretch mb-5">
                    <div class="col-12">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Nilai Pengetahuan</h6>
                            <input class="form-control" name="pengetahuan" type="number" step=".01" value="{{ $pengetahuan }}" placeholder="Nilai Pengetahuan" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Nilai Keterampilan</h6>
                            <input class="form-control" name="keterampilan" type="number" step=".01" value="{{ $keterampilan }}" placeholder="Nilai Keterampilan" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Nilai Perilaku</h6>
                            <input class="form-control" name="perilaku" type="number" step=".01" value="{{ $perilaku }}" placeholder="Nilai Perilaku" required>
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
                    <h6 class="">Nilai Pengetahuan (40%) = {{ $n_pengetahuan }}</h6>
                    <h6 class="">Nilai Keterampilan (50%) = {{ $n_keterampilan }}</h6>
                    <h6 class="">Nilai Perilaku (10%) = {{ $n_perilaku }}</h6>
                </div>
            </div>
            @endif

        </div>
    </section>

@endsection
