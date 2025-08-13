@extends('master.master')

@section('content')
                    <section class="page-section" id="contact">
                        <div class="container">
                            <div class="text-center">
                                <h4 class="section-heading text-uppercase">Hitung Nilai Jasmani Polri T.A. 2023</h4>
                                <h3 class="section-subheading text-muted"></h3>
                            </div>
                            <!-- * * * * * * * * * * * * * * *-->
                            <!-- * * SB Forms Contact Form * *-->
                            <!-- * * * * * * * * * * * * * * *-->
                            <!-- This form is pre-integrated with SB Forms.-->
                            <!-- To make this form functional, sign up at-->
                            <!-- https://startbootstrap.com/solution/contact-forms-->
                            <!-- to get an API token!-->
                            <form method="POST" action="{{route('hitung.kalkulator-jasmani-polri')}}" enctype="multipart/form-data"  id="contactForms">
                                @csrf
                                <div class="row align-items-stretch mb-5">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <h6 class="text-white">Pilih Jenis Kelamin</h6>
                                            <select class="form-control" name="jenis_kelamin">
                                                <option @if($jenis_kelamin=='a' ) {{'selected="selected"'}} @endif selected>Pilih Jenis Kelamin</option>
                                                <option @if($jenis_kelamin=='Pria' ) {{'selected="selected"'}} @endif value="Pria">Pria</option>
                                                <option @if($jenis_kelamin=='Wanita' ) {{'selected="selected"'}} @endif value="Wanita">Wanita</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="form-group">
                                            <!-- Name input-->
                                            <h6 class="text-white">Jarak Lari 12 Menit (Meter)</h6>
                                            <input class="form-control" name="lari" type="number" value="{{ $lari_2 }}" placeholder="Jarak Lari 12 Menit (Meter)" required>
                                        </div>
                                        <div class="form-group">
                                            <!-- Phone number input-->
                                            <h6 class="text-white">Pull Up / Chinning (1 Menit)</h6>
                                            <input class="form-control" name="pullup" type="number" value="{{ $pullup_2 }}" placeholder="Pull Up (1 Menit)" required>
                                        </div>
                                        <div class="form-group">
                                            <!-- Phone number input-->
                                            <h6 class="text-white">Sit Up (1 Menit)</h6>
                                            <input class="form-control" name="situp" type="number" value="{{ $situp_2 }}" placeholder="Sit Up (1 Menit)" required>
                                        </div>
                                        <div class="form-group">
                                            <!-- Phone number input-->
                                            <h6 class="text-white">Push Up (1 Menit)</h6>
                                            <input class="form-control" name="pushup" type="number" value="{{ $pushup_2 }}" placeholder="Push Up (1 Menit)" required>
                                        </div>
                                        <div class="form-group">
                                            <!-- Phone number input-->
                                            <h6 class="text-white">Shuttle Run</h6>
                                            <input class="form-control" name="shuttlerun" step=".01" type="number" value="{{ $shuttlerun_2 }}" placeholder="Shuttle Run" required>
                                        </div>
                                        <hr />
                                        <div class="form-group">
                                            <!-- Phone number input-->
                                            <h6 class="text-white">Renang</h6>
                                            <input class="form-control" name="renang" step=".01" type="number" value="{{ $renang_2 }}" placeholder="Renang" required>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="form-group mt-1">
                                            <!-- Name input-->
                                            <br>
                                            <input class="form-control" type="text" placeholder="Nilai" value="{{ $lari }}" readonly>
                                        </div>
                                        <div class="form-group mt-1">
                                            <!-- Name input-->
                                            <br>
                                            <input class="form-control" type="text" placeholder="Nilai" value="{{ $pullup }}" readonly>
                                        </div>
                                        <div class="form-group mt-3">
                                            <!-- Name input-->
                                            <br>
                                            <input class="form-control" type="text" placeholder="Nilai" value="{{ $situp }}" readonly>
                                        </div>
                                        <div class="form-group mt-3">
                                            <!-- Name input-->
                                            <br>
                                            <input class="form-control" type="text" placeholder="Nilai" value="{{ $pushup }}" readonly>
                                        </div>
                                        <div class="form-group mt-4">
                                            <!-- Name input-->
                                            <br>
                                            <input class="form-control" type="text" placeholder="Nilai" value="{{ $shuttlerun }}" readonly>
                                        </div>
                                        <hr />
                                        <div class="form-group mt-4">
                                            <!-- Name input-->
                                            <br>
                                            <input class="form-control" type="text" placeholder="Nilai" value="{{ $renang }}" readonly>
                                        </div>
                                        <!-- <div class="form-group form-group-textarea mb-md-0">
                                            <textarea class="form-control" id="message" placeholder="Your Message *" required></textarea>
                                            <div class="invalid-feedback" data-sb-feedback="message:required">A message is required.</div>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="text-center"><button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Hitung</button></div>
                            </form>

                            @if($hasil)
                            <div class="card text-bg-light mt-4">
                                <div class="card-body">
                                    <h6 class="text-center">Hasil Penilaian</h6>
                                    <h2 class="text-center">{{$hasil}}</h2>
                                    <h6 class="">Nilai Kesemaptaan Jasmani (70%)</h6>
                                    <h6 class="">Nilai Renang (30%)</h6>
                                </div>
                            </div>
                            @endif
                        </div>
                    </section>

@endsection
