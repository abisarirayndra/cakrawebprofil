@extends('master.master')

@section('content')
    <section class="page-section" id="contact">
        <div class="container">
            <div class="text-center">
                <h4 class="section-heading text-uppercase">Hitung Nilai Jasmani TNI</h4>
                <h3 class="section-subheading text-muted"></h3>
            </div>
            <!-- * * * * * * * * * * * * * * *-->
            <!-- * * SB Forms Contact Form * *-->
            <!-- * * * * * * * * * * * * * * *-->
            <!-- This form is pre-integrated with SB Forms.-->
            <!-- To make this form functional, sign up at-->
            <!-- https://startbootstrap.com/solution/contact-forms-->
            <!-- to get an API token!-->
            <form method="POST" action="javascript:onHitung(this)" id="contactForms">
                @csrf
                <div class="row align-items-stretch mb-5">
                    <div class="col-12">
                        <div class="form-group">
                            <h6 class="text-white">Pilih Jenis Kelamin</h6>
                            <select class="form-control" name="jenis_kelamin">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Pria">Pria</option>
                                <option value="Wanita">Wanita</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Tinggi (cm)</h6>
                            <input class="form-control" name="tinggi" type="number" placeholder="Tinggi Badan (cm)" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Berat (kg)</h6>
                            <input class="form-control" name="berat" type="number" placeholder="Berat Badan (kg)" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Index BMI</h6>
                            <input class="form-control" id="nilai-bmi" name="bmi" type="number" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <!-- Name input-->
                            <h6 class="text-white">Kategori</h6>
                            <input class="form-control" id="nilai-kategori" name="kategori" type="text" placeholder="" readonly>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">GARJAS A - Jarak Lari 12 Menit (Meter)</h6>
                            <input class="form-control" id="input-lari" name="lari" type="number" placeholder="Jarak Lari 12 Menit (Meter)" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-lari" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div>
            
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">GARJAS B1 - Pull Up / Chinning (1 Menit)</h6>
                            <input class="form-control" id="input-pullup" name="pullup" type="number" placeholder="Pull Up (1 Menit)" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-pullup" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div>
            
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">GARJAS B2 - Sit Up (1 Menit)</h6>
                            <input class="form-control" id="input-situp" name="situp" type="number" placeholder="Sit Up (1 Menit)" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-situp" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div>
            
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">GARJAS B3 - Lunges</h6>
                            <input class="form-control" id="input-lunges" name="lunges" type="number" placeholder="Lunges" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-lunges" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div>
            
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">GARJAS B4 - Push Up (1 Menit)</h6>
                            <input class="form-control" id="input-pushup" name="pushup" type="number" placeholder="Push Up (1 Menit)" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-pushup" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div>
            
                <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">GARJAS B5 - Shuttle Run</h6>
                            <input class="form-control" id="input-shuttlerun" name="shuttlerun" type="number" step=".01" placeholder="Shuttle Run" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-shuttlerun" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-4">
                        <div class="form-group">
                            <h6 class="text-white">Nilsi Garjas A</h6>
                            <input class="form-control" id="nilai-garjasa" type="text" readonly>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <h6 class="text-white">Nilsi Garjas B</h6>
                            <input class="form-control" id="nilai-garjasb" type="text" readonly>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai Akhir</label>
                            <input class="form-control" id="nilai-total" type="text" readonly>
                        </div>
                    </div>
                </div>
            
                {{-- <div class="row mb-3">
                    <div class="col-8">
                        <div class="form-group">
                            <h6 class="text-white">Renang (Menit & Detik)</h6>
                            <div class="d-flex gap-2">
                                <input class="form-control mr-3" id="input-renang-menit" name="renang_menit" type="number" min="0" placeholder="Menit" required>
                                <input class="form-control" id="input-renang-detik" name="renang_detik" type="number" min="0" max="59" placeholder="Detik" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label class="text-white">Nilai</label>
                            <input class="form-control" id="nilai-renang" type="text" placeholder="Nilai" readonly>
                        </div>
                    </div>
                </div> --}}
                <div class="text-center"><button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Hitung</button></div>
            </form>

            {{-- @if($hasil)
            <div class="card text-bg-light mt-4">
                <div class="card-body">
                    <h6 class="text-center">Hasil Penilaian</h6>
                    <h2 class="text-center">{{$hasil}}</h2>
                    <h6 class="">Nilai Kesemaptaan Jasmani (70%)</h6>
                    <h6 class="">Nilai Renang (30%)</h6>
                </div>
            </div>
            @endif --}}
        </div>
    </section>

@endsection

@section('js')
    <script>
        function onHitung() {
            let form = $('#contactForms')[0]; // Ambil DOM element dari jQuery
            let formData = new FormData(form); 

            $.ajax({
                url: "{{ route('hitung-tni') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    $('#nilai-lari').val(res.nilai_lari);
                    $('#nilai-pullup').val(res.nilai_pullup);
                    $('#nilai-situp').val(res.nilai_situp);
                    $('#nilai-lunges').val(res.nilai_lunges);
                    $('#nilai-pushup').val(res.nilai_pushup);
                    $('#nilai-shuttlerun').val(res.nilai_shuttlerun);
                    // $('#nilai-renang').val(res.nilai_renang);
                    $('#nilai-kategori').val(res.bmi.status);
                    $('#nilai-bmi').val(res.bmi.bmi);
                    $('#nilai-garjasa').val(res.nilai_garjasa);
                    $('#nilai-garjasb').val(res.nilai_garjasb);
                    $('#nilai-total').val(res.nilai_total);
                },
                error: function (xhr) {
                    alert('Terjadi kesalahan: ' + xhr.responseText);
                }
            });
        }
    </script>
@endsection
