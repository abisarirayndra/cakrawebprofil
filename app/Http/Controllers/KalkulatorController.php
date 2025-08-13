<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\IndexBmi;

use Alert;

class KalkulatorController extends Controller
{
    public function hasil_test_polri_2022()
    {
        return view('kalkulator.hasil_test_polri');
    }
    public function jasmani_polri()
    {
        $jenis_kelamin = "";
        $lari = "";
        $pullup = "";
        $situp = "";
        $pushup = "";
        $shuttlerun = "";
        $renang = "";

        $lari_2 = "";
        $pullup_2 = "";
        $situp_2 = "";
        $pushup_2 = "";
        $shuttlerun_2 = "";
        $renang_2 = "";


        $hasil="";
        return view('kalkulator.jasmani_polri', compact('jenis_kelamin', 'lari', 'pullup', 'situp', 'pushup', 
                                                        'shuttlerun', 'renang', 'hasil', 'lari_2', 'pullup_2', 'situp_2', 'pushup_2', 
                                                        'shuttlerun_2', 'renang_2'));
    }

    public function hitung_jasmani_polri(Request $request)
    {
        if($request->jenis_kelamin == "Pilih Jenis Kelamin"){
            Alert::toast('Pilih Jenis Kelamin terlebih dahulu !','error');
            return redirect()->back();
        }

        $jenis_kelamin = $request->jenis_kelamin;
        $lari_2 = $request->lari;
        $pullup_2 = $request->pullup;
        $situp_2 = $request->situp;
        $pushup_2 = $request->pushup;
        $shuttlerun_2 = $request->shuttlerun;
        $renang_2 = $request->renang;

        if ($jenis_kelamin == "Pria") {
            $lari = $request->lari;
            if ($lari > 3444) {
                $nilaiLari = 100;
                } elseif ($lari > 3422) {
                    $nilaiLari = 99;
                } elseif ($lari > 3401) {
                    $nilaiLari = 98;
                } elseif ($lari > 3380) {
                    $nilaiLari = 97;
                } elseif ($lari > 3369) {
                    $nilaiLari = 96;
                } elseif ($lari > 3338) {
                    $nilaiLari = 95;
                } elseif ($lari > 3317) {
                    $nilaiLari = 94;
                } elseif ($lari > 3296) {
                    $nilaiLari = 93;
                } elseif ($lari > 3274) {
                    $nilaiLari = 92;
                } elseif ($lari > 3253) {
                    $nilaiLari = 91;
                } elseif ($lari > 3232) {
                    $nilaiLari = 90;
                } elseif ($lari > 3211) {
                    $nilaiLari = 89;
                } elseif ($lari > 3190) {
                    $nilaiLari = 88;
                } elseif ($lari > 3169) {
                    $nilaiLari = 87;
                } elseif ($lari > 3148) {
                    $nilaiLari = 86;
                } elseif ($lari > 3126) {
                    $nilaiLari = 85;
                } elseif ($lari > 3105) {
                    $nilaiLari = 84;
                } elseif ($lari > 3084) {
                    $nilaiLari = 83;
                } elseif ($lari > 3062) {
                    $nilaiLari = 82;
                } elseif ($lari > 3041) {
                    $nilaiLari = 81;
                } elseif ($lari > 3021) {
                    $nilaiLari = 80;
                } elseif ($lari > 2999) {
                    $nilaiLari = 79;
                } elseif ($lari > 2978) {
                    $nilaiLari = 78;
                } elseif ($lari > 2957) {
                    $nilaiLari = 77;
                } elseif ($lari > 2936) {
                    $nilaiLari = 76;
                } elseif ($lari > 2914) {
                    $nilaiLari = 75;
                } elseif ($lari > 2893) {
                    $nilaiLari = 74;
                } elseif ($lari > 2872) {
                    $nilaiLari = 73;
                } elseif ($lari > 2851) {
                    $nilaiLari = 72;
                } elseif ($lari > 2820) {
                    $nilaiLari = 71;
                } elseif ($lari > 2809) {
                    $nilaiLari = 70;
                } elseif ($lari > 2788) {
                    $nilaiLari = 69;
                } elseif ($lari > 2767) {
                    $nilaiLari = 68;
                } elseif ($lari > 2746) {
                    $nilaiLari = 67;
                } elseif ($lari > 2725) {
                    $nilaiLari = 66;
                } elseif ($lari > 2703) {
                    $nilaiLari = 65;
                } elseif ($lari > 2682) {
                    $nilaiLari = 64;
                } elseif ($lari > 2661) {
                    $nilaiLari = 63;
                } elseif ($lari > 2639) {
                    $nilaiLari = 62;
                } elseif ($lari > 2618) {
                    $nilaiLari = 61;
                } elseif ($lari > 2597) {
                    $nilaiLari = 60;
                } elseif ($lari > 2576) {
                    $nilaiLari = 59;
                } elseif ($lari > 2555) {
                    $nilaiLari = 58;
                } elseif ($lari > 2534) {
                    $nilaiLari = 57;
                } elseif ($lari > 2513) {
                    $nilaiLari = 56;
                } elseif ($lari > 2491) {
                    $nilaiLari = 55;
                } elseif ($lari > 2470) {
                    $nilaiLari = 54;
                } elseif ($lari > 2449) {
                    $nilaiLari = 53;
                } elseif ($lari > 2428) {
                    $nilaiLari = 52;
                } elseif ($lari > 2407) {
                    $nilaiLari = 51;
                } elseif ($lari > 2386) {
                    $nilaiLari = 50;
                } elseif ($lari > 2364) {
                    $nilaiLari = 49;
                } elseif ($lari > 2343) {
                    $nilaiLari = 48;
                } elseif ($lari > 2322) {
                    $nilaiLari = 47;
                } elseif ($lari > 2301) {
                    $nilaiLari = 46;
                } elseif ($lari > 2280) {
                    $nilaiLari = 45;
                } elseif ($lari > 2259) {
                    $nilaiLari = 44;
                } elseif ($lari > 2237) {
                    $nilaiLari = 43;
                } elseif ($lari > 2216) {
                    $nilaiLari = 42;
                } elseif ($lari > 2195) {
                    $nilaiLari = 41;
                } elseif ($lari > 2174) {
                    $nilaiLari = 40;
                } else {
                    $nilaiLari = 0; // Jika nilai tidak masuk ke dalam rentang di atas
            }

            $pullup = $request->pullup;
            if ($pullup >= 17) {
                $nilaiPullup = 100;
                } elseif ($pullup == 16) {
                    $nilaiPullup = 94;
                } elseif ($pullup == 16) {
                    $nilaiPullup = 94;
                } elseif ($pullup == 15) {
                    $nilaiPullup = 88;
                } elseif ($pullup == 14) {
                    $nilaiPullup = 82;
                } elseif ($pullup == 13) {
                    $nilaiPullup = 76;
                } elseif ($pullup == 12) {
                    $nilaiPullup = 70;
                } elseif ($pullup == 11) {
                    $nilaiPullup = 64;
                } elseif ($pullup == 10) {
                    $nilaiPullup = 58;
                } elseif ($pullup == 9) {
                    $nilaiPullup = 52;
                } elseif ($pullup == 8) {
                    $nilaiPullup = 46;
                } elseif ($pullup == 7) {
                    $nilaiPullup = 39;
                } elseif ($pullup == 6) {
                    $nilaiPullup = 32;
                } elseif ($pullup == 5) {
                    $nilaiPullup = 26;
                } elseif ($pullup == 4) {
                    $nilaiPullup = 20;
                } elseif ($pullup == 3) {
                    $nilaiPullup = 14;
                } elseif ($pullup == 2) {
                    $nilaiPullup = 8;
                } elseif ($pullup == 1) {
                    $nilaiPullup = 4;
                } else {
                    $nilaiPullup = 0;
            }

            $situp = $request->situp;
            if ($situp >= 40) {
                $nilaiSitup = 100;
                } elseif ($situp == 39) {
                    $nilaiSitup = 96;
                } elseif ($situp == 38) {
                    $nilaiSitup = 92;
                } elseif ($situp == 37) {
                    $nilaiSitup = 88;
                } elseif ($situp == 36) {
                    $nilaiSitup = 84;
                } elseif ($situp == 35) {
                    $nilaiSitup = 80;
                } elseif ($situp == 34) {
                    $nilaiSitup = 76;
                } elseif ($situp == 33) {
                    $nilaiSitup = 72;
                } elseif ($situp == 32) {
                    $nilaiSitup = 68;
                } elseif ($situp == 31) {
                    $nilaiSitup = 64;
                } elseif ($situp == 30) {
                    $nilaiSitup = 60;
                } elseif ($situp >= 29) {
                    $nilaiSitup = 56;
                } elseif ($situp >= 28) {
                    $nilaiSitup = 52;
                } elseif ($situp >= 27) {
                    $nilaiSitup = 48;
                } elseif ($situp >= 26) {
                    $nilaiSitup = 44;
                } elseif ($situp >= 25) {
                    $nilaiSitup = 41;
                } elseif ($situp >= 24) {
                    $nilaiSitup = 38;
                } elseif ($situp >= 23) {
                    $nilaiSitup = 35;
                } elseif ($situp >= 22) {
                    $nilaiSitup = 32;
                } elseif ($situp >= 21) {
                    $nilaiSitup = 30;
                } elseif ($situp >= 20) {
                    $nilaiSitup = 28;
                } else {
                    $nilaiSitup = 0;
            }

            $pushup = $request->pushup;
            if ($pushup >= 42) {
                $nilaiPushup = 100;
                } elseif ($pushup == 41) {
                    $nilaiPushup = 97;
                } elseif ($pushup == 40) {
                    $nilaiPushup = 94;
                } elseif ($pushup == 39) {
                    $nilaiPushup = 91;
                } elseif ($pushup == 38) {
                    $nilaiPushup = 88;
                } elseif ($pushup == 37) {
                    $nilaiPushup = 85;
                } elseif ($pushup == 36) {
                    $nilaiPushup = 82;
                } elseif ($pushup == 35) {
                    $nilaiPushup = 79;
                } elseif ($pushup == 34) {
                    $nilaiPushup = 76;
                } elseif ($pushup == 33) {
                    $nilaiPushup = 73;
                } elseif ($pushup == 32) {
                    $nilaiPushup = 70;
                } elseif ($pushup == 31) {
                    $nilaiPushup = 67;
                } elseif ($pushup == 30) {
                    $nilaiPushup = 64;
                } elseif ($pushup == 29) {
                    $nilaiPushup = 61;
                } elseif ($pushup == 28) {
                    $nilaiPushup = 58;
                } elseif ($pushup == 27) {
                    $nilaiPushup = 55;
                } elseif ($pushup == 26) {
                    $nilaiPushup = 52;
                } elseif ($pushup == 25) {
                    $nilaiPushup = 50;
                } elseif ($pushup == 24) {
                    $nilaiPushup = 48;
                } elseif ($pushup == 23) {
                    $nilaiPushup = 46;
                } elseif ($pushup == 22) {
                    $nilaiPushup = 44;
                } elseif ($pushup == 21) {
                    $nilaiPushup = 42;
                } elseif ($pushup == 20) {
                    $nilaiPushup = 40;
                } else {
                    $nilaiPushup = 0;
            }

            $shuttlerun = $request->shuttlerun;
            if ($shuttlerun <= 16.20) {
                $nilaiShuttlerun = 100;
                } elseif ($shuttlerun <= 16.30) {
                    $nilaiShuttlerun = 99;
                } elseif ($shuttlerun <= 16.40) {
                    $nilaiShuttlerun = 98;
                } elseif ($shuttlerun <= 16.50) {
                    $nilaiShuttlerun = 97;
                } elseif ($shuttlerun <= 16.60) {
                    $nilaiShuttlerun = 96;
                } elseif ($shuttlerun <= 16.70) {
                    $nilaiShuttlerun = 95;
                } elseif ($shuttlerun <= 16.80) {
                    $nilaiShuttlerun = 94;
                } elseif ($shuttlerun <= 16.90) {
                    $nilaiShuttlerun = 92;
                } elseif ($shuttlerun <= 17.00) {
                    $nilaiShuttlerun = 90;
                } elseif ($shuttlerun <= 17.10) {
                    $nilaiShuttlerun = 88;
                } elseif ($shuttlerun <= 17.20) {
                    $nilaiShuttlerun = 86;
                } elseif ($shuttlerun <= 17.30) {
                    $nilaiShuttlerun = 84;
                } elseif ($shuttlerun <= 17.40) {
                    $nilaiShuttlerun = 82;
                } elseif ($shuttlerun <= 17.50) {
                    $nilaiShuttlerun = 80;
                } elseif ($shuttlerun <= 17.60) {
                    $nilaiShuttlerun = 78;
                } elseif ($shuttlerun <= 17.70) {
                    $nilaiShuttlerun = 76;
                } elseif ($shuttlerun <= 17.80) {
                    $nilaiShuttlerun = 74;
                } elseif ($shuttlerun <= 17.90) {
                    $nilaiShuttlerun = 72;
                } elseif ($shuttlerun <= 18.00) {
                    $nilaiShuttlerun = 70;
                } elseif ($shuttlerun <= 18.10) {
                    $nilaiShuttlerun = 68;
                } elseif ($shuttlerun <= 18.20) {
                    $nilaiShuttlerun = 66;
                } elseif ($shuttlerun <= 18.30) {
                    $nilaiShuttlerun = 64;
                } elseif ($shuttlerun <= 18.40) {
                    $nilaiShuttlerun = 62;
                } elseif ($shuttlerun <= 18.50) {
                    $nilaiShuttlerun = 60;
                } elseif ($shuttlerun <= 18.60) {
                    $nilaiShuttlerun = 58;
                } elseif ($shuttlerun <= 18.70) {
                    $nilaiShuttlerun = 56;
                } elseif ($shuttlerun <= 18.80) {
                    $nilaiShuttlerun = 54;
                } elseif ($shuttlerun <= 18.90) {
                    $nilaiShuttlerun = 52;
                } elseif ($shuttlerun <= 19.00) {
                    $nilaiShuttlerun = 51;
                } elseif ($shuttlerun <= 19.10) {
                    $nilaiShuttlerun = 49;
                } elseif ($shuttlerun <= 19.20) {
                    $nilaiShuttlerun = 47;
                } elseif ($shuttlerun <= 19.30) {
                    $nilaiShuttlerun = 45;
                } elseif ($shuttlerun <= 19.40) {
                    $nilaiShuttlerun = 43;
                } elseif ($shuttlerun <= 19.50) {
                    $nilaiShuttlerun = 41;
                } elseif ($shuttlerun <= 19.60) {
                    $nilaiShuttlerun = 40;
                } elseif ($shuttlerun <= 19.70) {
                    $nilaiShuttlerun = 38;
                } elseif ($shuttlerun <= 19.80) {
                    $nilaiShuttlerun = 36;
                } elseif ($shuttlerun <= 19.90) {
                    $nilaiShuttlerun = 34;
                } elseif ($shuttlerun <= 20.00) {
                    $nilaiShuttlerun = 32;
                } elseif ($shuttlerun <= 20.10) {
                    $nilaiShuttlerun = 30;
                } elseif ($shuttlerun <= 20.20) {
                    $nilaiShuttlerun = 28;
                } elseif ($shuttlerun <= 20.30) {
                    $nilaiShuttlerun = 26;
                } elseif ($shuttlerun <= 20.40) {
                    $nilaiShuttlerun = 24;
                } elseif ($shuttlerun <= 20.50) {
                    $nilaiShuttlerun = 22;
                } elseif ($shuttlerun > 0) {
                    $nilaiShuttlerun = 0;
            }

            $renang = $request->renang;
            if ($renang <= 14.00) {
                $nilaiRenang = 100;
                } elseif ($renang <= 14.70) {
                    $nilaiRenang = 99;
                } elseif ($renang <= 15.40) {
                    $nilaiRenang = 98;
                } elseif ($renang <= 16.10) {
                    $nilaiRenang = 97;
                } elseif ($renang <= 16.80) {
                    $nilaiRenang = 96;
                } elseif ($renang <= 17.50) {
                    $nilaiRenang = 95;
                } elseif ($renang <= 18.20) {
                    $nilaiRenang = 94;
                } elseif ($renang <= 18.90) {
                    $nilaiRenang = 93;
                } elseif ($renang <= 19.60) {
                    $nilaiRenang = 92;
                } elseif ($renang <= 20.30) {
                    $nilaiRenang = 91;
                } elseif ($renang <= 21.00) {
                    $nilaiRenang = 90;
                } elseif ($renang <= 21.70) {
                    $nilaiRenang = 89;
                } elseif ($renang <= 22.40) {
                    $nilaiRenang = 88;
                } elseif ($renang <= 23.10) {
                    $nilaiRenang = 87;
                } elseif ($renang <= 23.80) {
                    $nilaiRenang = 86;
                } elseif ($renang <= 24.50) {
                    $nilaiRenang = 85;
                } elseif ($renang <= 25.20) {
                    $nilaiRenang = 84;
                } elseif ($renang <= 25.90) {
                    $nilaiRenang = 83;
                } elseif ($renang <= 26.60) {
                    $nilaiRenang = 82;
                } elseif ($renang <= 27.30) {
                    $nilaiRenang = 81;
                } elseif ($renang <= 28.00) {
                    $nilaiRenang = 80;
                } elseif ($renang <= 28.70) {
                    $nilaiRenang = 79;
                } elseif ($renang <= 29.40) {
                    $nilaiRenang = 78;
                } elseif ($renang <= 30.10) {
                    $nilaiRenang = 77;
                } elseif ($renang <= 30.80) {
                    $nilaiRenang = 76;
                } elseif ($renang <= 31.50) {
                    $nilaiRenang = 75;
                } elseif ($renang <= 32.20) {
                    $nilaiRenang = 74;
                } elseif ($renang <= 32.90) {
                    $nilaiRenang = 73;
                } elseif ($renang <= 33.60) {
                    $nilaiRenang = 72;
                } elseif ($renang <= 34.30) {
                    $nilaiRenang = 71;
                } elseif ($renang <= 35.00) {
                    $nilaiRenang = 70;
                } elseif ($renang <= 35.70) {
                    $nilaiRenang = 69;
                } elseif ($renang <= 36.40) {
                    $nilaiRenang = 68;
                } elseif ($renang <= 37.10) {
                    $nilaiRenang = 67;
                } elseif ($renang <= 37.80) {
                    $nilaiRenang = 66;
                } elseif ($renang <= 38.50) {
                    $nilaiRenang = 65;
                } elseif ($renang <= 39.20) {
                    $nilaiRenang = 64;
                } elseif ($renang <= 39.90) {
                    $nilaiRenang = 63;
                } elseif ($renang <= 40.60) {
                    $nilaiRenang = 62;
                } elseif ($renang <= 41.30) {
                    $nilaiRenang = 61;
                } elseif ($renang <= 42.00) {
                    $nilaiRenang = 60;
                } elseif ($renang <= 42.70) {
                    $nilaiRenang = 59;
                } elseif ($renang <= 43.40) {
                    $nilaiRenang = 58;
                } elseif ($renang <= 44.10) {
                    $nilaiRenang = 57;
                } elseif ($renang <= 44.80) {
                    $nilaiRenang = 56;
                } elseif ($renang <= 45.50) {
                    $nilaiRenang = 55;
                } elseif ($renang <= 46.20) {
                    $nilaiRenang = 54;
                } elseif ($renang <= 46.90) {
                    $nilaiRenang = 53;
                } elseif ($renang <= 47.60) {
                    $nilaiRenang = 52;
                } elseif ($renang <= 48.30) {
                    $nilaiRenang = 51;
                } elseif ($renang <= 49.00) {
                    $nilaiRenang = 50;
                } elseif ($renang <= 49.70) {
                    $nilaiRenang = 49;
                } elseif ($renang <= 50.40) {
                    $nilaiRenang = 48;
                } elseif ($renang <= 51.10) {
                    $nilaiRenang = 47;
                } elseif ($renang <= 51.80) {
                    $nilaiRenang = 46;
                } elseif ($renang <= 52.50) {
                    $nilaiRenang = 45;
                } elseif ($renang <= 53.20) {
                    $nilaiRenang = 44;
                } elseif ($renang <= 53.90) {
                    $nilaiRenang = 43;
                } elseif ($renang <= 54.60) {
                    $nilaiRenang = 42;
                } elseif ($renang <= 55.00) {
                    $nilaiRenang = 41;
                } else {
                    $nilaiRenang = 0;
            }

            $lari = $nilaiLari;
            $pullup = $nilaiPullup;
            $situp = $nilaiSitup;
            $pushup = $nilaiPushup;
            $shuttlerun = $nilaiShuttlerun;
            $renang = $nilaiRenang;

            $tes_a = $lari;
            $tes_b = ($pullup+$situp+$pushup+$shuttlerun)/4;

            $NKJ = ($tes_a+$tes_b)/2;
            $NR = $renang;
            
            $hasil = (($NKJ*0.7) + ($NR*0.3));

            $hasil = number_format($hasil, 2);

            return view('kalkulator.jasmani_polri', compact('jenis_kelamin', 'lari', 'pullup', 'situp', 'pushup',
                                                            'shuttlerun', 'renang', 'hasil', 'lari_2', 'pullup_2', 'situp_2', 'pushup_2',
                                                            'shuttlerun_2', 'renang_2', 'NKJ', 'NR'));
        }
        elseif ($jenis_kelamin == "Wanita") {
            $lari = $request->lari;
            if ($lari > 3095) {
                $nilaiLari = 100;
                } elseif ($lari > 3084) {
                    $nilaiLari = 99;
                } elseif ($lari > 3062) {
                    $nilaiLari = 98;
                } elseif ($lari > 3041) {
                    $nilaiLari = 97;
                } elseif ($lari > 3020) {
                    $nilaiLari = 96;
                } elseif ($lari > 2999) {
                    $nilaiLari = 95;
                } elseif ($lari > 2978) {
                    $nilaiLari = 94;
                } elseif ($lari > 2957) {
                    $nilaiLari = 93;
                } elseif ($lari > 2936) {
                    $nilaiLari = 92;
                } elseif ($lari > 2914) {
                    $nilaiLari = 91;
                } elseif ($lari > 2893) {
                    $nilaiLari = 90;
                } elseif ($lari > 2872) {
                    $nilaiLari = 89;
                } elseif ($lari > 2851) {
                    $nilaiLari = 88;
                } elseif ($lari > 2830) {
                    $nilaiLari = 87;
                } elseif ($lari > 2809) {
                    $nilaiLari = 86;
                } elseif ($lari > 2788) {
                    $nilaiLari = 85;
                } elseif ($lari > 2767) {
                    $nilaiLari = 84;
                } elseif ($lari > 2746) {
                    $nilaiLari = 83;
                } elseif ($lari > 2725) {
                    $nilaiLari = 82;
                } elseif ($lari > 2703) {
                    $nilaiLari = 81;
                } elseif ($lari > 2682) {
                    $nilaiLari = 80;
                } elseif ($lari > 2661) {
                    $nilaiLari = 79;
                } elseif ($lari > 2639) {
                    $nilaiLari = 78;
                } elseif ($lari > 2618) {
                    $nilaiLari = 77;
                } elseif ($lari > 2597) {
                    $nilaiLari = 76;
                } elseif ($lari > 2576) {
                    $nilaiLari = 75;
                } elseif ($lari > 2555) {
                    $nilaiLari = 74;
                } elseif ($lari > 2534) {
                    $nilaiLari = 73;
                } elseif ($lari > 2513) {
                    $nilaiLari = 72;
                } elseif ($lari > 2491) {
                    $nilaiLari = 71;
                } elseif ($lari > 2470) {
                    $nilaiLari = 70;
                } elseif ($lari > 2449) {
                    $nilaiLari = 69;
                } elseif ($lari > 2428) {
                    $nilaiLari = 68;
                } elseif ($lari > 2407) {
                    $nilaiLari = 67;
                } elseif ($lari > 2385) {
                    $nilaiLari = 66;
                } elseif ($lari > 2364) {
                    $nilaiLari = 65;
                } elseif ($lari > 2343) {
                    $nilaiLari = 64;
                } elseif ($lari > 2322) {
                    $nilaiLari = 63;
                } elseif ($lari > 2301) {
                    $nilaiLari = 62;
                } elseif ($lari > 2280) {
                    $nilaiLari = 61;
                } elseif ($lari > 2259) {
                    $nilaiLari = 60;
                } elseif ($lari > 2237) {
                    $nilaiLari = 59;
                } elseif ($lari > 2216) {
                    $nilaiLari = 58;
                } elseif ($lari > 2195) {
                    $nilaiLari = 57;
                } elseif ($lari > 2174) {
                    $nilaiLari = 56;
                } elseif ($lari > 2153) {
                    $nilaiLari = 55;
                } elseif ($lari > 2132) {
                    $nilaiLari = 54;
                } elseif ($lari > 2111) {
                    $nilaiLari = 53;
                } elseif ($lari > 2090) {
                    $nilaiLari = 52;
                } elseif ($lari > 2069) {
                    $nilaiLari = 51;
                } elseif ($lari > 2048) {
                    $nilaiLari = 50;
                } elseif ($lari > 2026) {
                    $nilaiLari = 49;
                } elseif ($lari > 2005) {
                    $nilaiLari = 48;
                } elseif ($lari > 1984) {
                    $nilaiLari = 47;
                } elseif ($lari > 1962) {
                    $nilaiLari = 46;
                } elseif ($lari > 1941) {
                    $nilaiLari = 45;
                } elseif ($lari > 1920) {
                    $nilaiLari = 44;
                } elseif ($lari > 1899) {
                    $nilaiLari = 43;
                } elseif ($lari > 1878) {
                    $nilaiLari = 42;
                } elseif ($lari > 1857) {
                    $nilaiLari = 41;
                } elseif ($lari > 1836) {
                    $nilaiLari = 40;
                } else {
                    $nilaiLari = 0; // Jika nilai tidak masuk ke dalam rentang di atas
            }

            $pullup = $request->pullup;
            if ($pullup >= 72) {
                $nilaiPullup = 100;
                } elseif ($pullup == 71) {
                    $nilaiPullup = 97;
                } elseif ($pullup == 70) {
                    $nilaiPullup = 95;
                } elseif ($pullup == 69) {
                    $nilaiPullup = 92;
                } elseif ($pullup == 68) {
                    $nilaiPullup = 90;
                } elseif ($pullup == 67) {
                    $nilaiPullup = 87;
                } elseif ($pullup == 66) {
                    $nilaiPullup = 85;
                } elseif ($pullup == 65) {
                    $nilaiPullup = 82;
                } elseif ($pullup == 64) {
                    $nilaiPullup = 80;
                } elseif ($pullup == 63) {
                    $nilaiPullup = 77;
                } elseif ($pullup == 62) {
                    $nilaiPullup = 75;
                } elseif ($pullup == 61) {
                    $nilaiPullup = 72;
                } elseif ($pullup == 60) {
                    $nilaiPullup = 70;
                } elseif ($pullup == 59) {
                    $nilaiPullup = 67;
                } elseif ($pullup == 58) {
                    $nilaiPullup = 65;
                } elseif ($pullup == 57) {
                    $nilaiPullup = 62;
                } elseif ($pullup == 56) {
                    $nilaiPullup = 60;
                } elseif ($pullup == 55) {
                    $nilaiPullup = 57;
                } elseif ($pullup == 54) {
                    $nilaiPullup = 55;
                } elseif ($pullup == 53) {
                    $nilaiPullup = 52;
                } elseif ($pullup == 52) {
                    $nilaiPullup = 50;
                } elseif ($pullup == 51) {
                    $nilaiPullup = 47;
                } elseif ($pullup == 50) {
                    $nilaiPullup = 45;
                } elseif ($pullup == 49) {
                    $nilaiPullup = 42;
                } elseif ($pullup == 48) {
                    $nilaiPullup = 40;
                } elseif ($pullup == 47) {
                    $nilaiPullup = 37;
                } elseif ($pullup == 46) {
                    $nilaiPullup = 35;
                } elseif ($pullup == 45) {
                    $nilaiPullup = 32;
                } elseif ($pullup == 44) {
                    $nilaiPullup = 30;
                } elseif ($pullup == 43) {
                    $nilaiPullup = 27;
                } elseif ($pullup == 42) {
                    $nilaiPullup = 25;
                } elseif ($pullup == 41) {
                    $nilaiPullup = 22;
                } elseif ($pullup == 40) {
                    $nilaiPullup = 20;
                } elseif ($pullup == 39) {
                    $nilaiPullup = 17;
                } elseif ($pullup == 38) {
                    $nilaiPullup = 15;
                } elseif ($pullup == 37) {
                    $nilaiPullup = 12;
                } elseif ($pullup == 36) {
                    $nilaiPullup = 10;
                } elseif ($pullup == 35) {
                    $nilaiPullup = 7;
                } elseif ($pullup == 34) {
                    $nilaiPullup = 5;
                } elseif ($pullup == 33) {
                    $nilaiPullup = 2;
                } else {
                    $nilaiPullup = 0;
            }

            $situp = $request->situp;
            if ($situp >= 50) {
                $nilaiSitup = 100;
                } elseif ($situp == 49) {
                    $nilaiSitup = 96;
                } elseif ($situp == 48) {
                    $nilaiSitup = 93;
                } elseif ($situp == 47) {
                    $nilaiSitup = 91;
                } elseif ($situp == 46) {
                    $nilaiSitup = 87;
                } elseif ($situp == 45) {
                    $nilaiSitup = 84;
                } elseif ($situp == 44) {
                    $nilaiSitup = 82;
                } elseif ($situp == 43) {
                    $nilaiSitup = 78;
                } elseif ($situp == 42) {
                    $nilaiSitup = 75;
                } elseif ($situp == 41) {
                    $nilaiSitup = 73;
                } elseif ($situp == 40) {
                    $nilaiSitup = 69;
                } elseif ($situp == 39) {
                    $nilaiSitup = 66;
                } elseif ($situp == 38) {
                    $nilaiSitup = 64;
                } elseif ($situp == 37) {
                    $nilaiSitup = 60;
                } elseif ($situp == 36) {
                    $nilaiSitup = 57;
                } elseif ($situp == 35) {
                    $nilaiSitup = 55;
                } elseif ($situp == 34) {
                    $nilaiSitup = 51;
                } elseif ($situp == 33) {
                    $nilaiSitup = 48;
                } elseif ($situp == 32) {
                    $nilaiSitup = 46;
                } elseif ($situp == 31) {
                    $nilaiSitup = 42;
                } elseif ($situp == 30) {
                    $nilaiSitup = 39;
                } elseif ($situp >= 29) {
                    $nilaiSitup = 37;
                } elseif ($situp >= 28) {
                    $nilaiSitup = 33;
                } elseif ($situp >= 27) {
                    $nilaiSitup = 29;
                } elseif ($situp >= 26) {
                    $nilaiSitup = 26;
                } elseif ($situp >= 25) {
                    $nilaiSitup = 24;
                } elseif ($situp >= 24) {
                    $nilaiSitup = 21;
                } elseif ($situp >= 23) {
                    $nilaiSitup = 19;
                } elseif ($situp >= 22) {
                    $nilaiSitup = 15;
                } elseif ($situp >= 21) {
                    $nilaiSitup = 12;
                } elseif ($situp >= 20) {
                    $nilaiSitup = 10;
                } elseif ($situp >= 19) {
                    $nilaiSitup = 6;
                } elseif ($situp >= 18) {
                    $nilaiSitup = 3;
                } elseif ($situp >= 17) {
                    $nilaiSitup = 1;
                } else {
                    $nilaiSitup = 0;
            }

            $pushup = $request->pushup;
            if ($pushup >= 37) {
                $nilaiPushup = 100;
                } elseif ($pushup == 36) {
                    $nilaiPushup = 97;
                } elseif ($pushup == 35) {
                    $nilaiPushup = 93;
                } elseif ($pushup == 34) {
                    $nilaiPushup = 90;
                } elseif ($pushup == 33) {
                    $nilaiPushup = 86;
                } elseif ($pushup == 32) {
                    $nilaiPushup = 83;
                } elseif ($pushup == 31) {
                    $nilaiPushup = 79;
                } elseif ($pushup == 30) {
                    $nilaiPushup = 76;
                } elseif ($pushup == 29) {
                    $nilaiPushup = 72;
                } elseif ($pushup == 28) {
                    $nilaiPushup = 69;
                } elseif ($pushup == 27) {
                    $nilaiPushup = 65;
                } elseif ($pushup == 26) {
                    $nilaiPushup = 62;
                } elseif ($pushup == 25) {
                    $nilaiPushup = 58;
                } elseif ($pushup == 24) {
                    $nilaiPushup = 55;
                } elseif ($pushup == 23) {
                    $nilaiPushup = 51;
                } elseif ($pushup == 22) {
                    $nilaiPushup = 48;
                } elseif ($pushup == 21) {
                    $nilaiPushup = 44;
                } elseif ($pushup == 20) {
                    $nilaiPushup = 41;
                } elseif ($pushup == 19) {
                    $nilaiPushup = 37;
                } elseif ($pushup == 18) {
                    $nilaiPushup = 34;
                } elseif ($pushup == 17) {
                    $nilaiPushup = 30;
                } elseif ($pushup == 16) {
                    $nilaiPushup = 27;
                } elseif ($pushup == 15) {
                    $nilaiPushup = 23;
                } elseif ($pushup == 14) {
                    $nilaiPushup = 20;
                } elseif ($pushup == 13) {
                    $nilaiPushup = 16;
                } elseif ($pushup == 12) {
                    $nilaiPushup = 13;
                } elseif ($pushup == 11) {
                    $nilaiPushup = 9;
                } elseif ($pushup == 10) {
                    $nilaiPushup = 6;
                } elseif ($pushup == 9) {
                    $nilaiPushup = 2;
                } else {
                    $nilaiPushup = 0;
            }

            $shuttlerun = $request->shuttlerun;
            if ($shuttlerun <= 17.60) {
                $nilaiShuttlerun = 100;
                } elseif ($shuttlerun <= 17.70) {
                    $nilaiShuttlerun = 99;
                } elseif ($shuttlerun <= 17.80) {
                    $nilaiShuttlerun = 98;
                } elseif ($shuttlerun <= 17.90) {
                    $nilaiShuttlerun = 97;
                } elseif ($shuttlerun <= 18.00) {
                    $nilaiShuttlerun = 96;
                } elseif ($shuttlerun <= 18.10) {
                    $nilaiShuttlerun = 95;
                } elseif ($shuttlerun <= 18.20) {
                    $nilaiShuttlerun = 94;
                } elseif ($shuttlerun <= 18.30) {
                    $nilaiShuttlerun = 93;
                } elseif ($shuttlerun <= 18.40) {
                    $nilaiShuttlerun = 92;
                } elseif ($shuttlerun <= 18.50) {
                    $nilaiShuttlerun = 91;
                } elseif ($shuttlerun <= 18.60) {
                    $nilaiShuttlerun = 90;
                } elseif ($shuttlerun <= 18.70) {
                    $nilaiShuttlerun = 89;
                } elseif ($shuttlerun <= 18.80) {
                    $nilaiShuttlerun = 88;
                } elseif ($shuttlerun <= 18.90) {
                    $nilaiShuttlerun = 87;
                } elseif ($shuttlerun <= 19.00) {
                    $nilaiShuttlerun = 86;
                } elseif ($shuttlerun <= 19.10) {
                    $nilaiShuttlerun = 85;
                } elseif ($shuttlerun <= 19.20) {
                    $nilaiShuttlerun = 84;
                } elseif ($shuttlerun <= 19.30) {
                    $nilaiShuttlerun = 83;
                } elseif ($shuttlerun <= 19.40) {
                    $nilaiShuttlerun = 82;
                } elseif ($shuttlerun <= 19.50) {
                    $nilaiShuttlerun = 81;
                } elseif ($shuttlerun <= 19.60) {
                    $nilaiShuttlerun = 80;
                } elseif ($shuttlerun <= 19.70) {
                    $nilaiShuttlerun = 79;
                } elseif ($shuttlerun <= 19.80) {
                    $nilaiShuttlerun = 78;
                } elseif ($shuttlerun <= 19.90) {
                    $nilaiShuttlerun = 77;
                } elseif ($shuttlerun <= 20.00) {
                    $nilaiShuttlerun = 76;
                } elseif ($shuttlerun <= 20.10) {
                    $nilaiShuttlerun = 75;
                } elseif ($shuttlerun <= 20.20) {
                    $nilaiShuttlerun = 74;
                } elseif ($shuttlerun <= 20.30) {
                    $nilaiShuttlerun = 73;
                } elseif ($shuttlerun <= 20.40) {
                    $nilaiShuttlerun = 72;
                } elseif ($shuttlerun <= 20.50) {
                    $nilaiShuttlerun = 71;
                } elseif ($shuttlerun <= 20.60) {
                    $nilaiShuttlerun = 70;
                } elseif ($shuttlerun <= 20.70) {
                    $nilaiShuttlerun = 69;
                } elseif ($shuttlerun <= 20.80) {
                    $nilaiShuttlerun = 68;
                } elseif ($shuttlerun <= 20.90) {
                    $nilaiShuttlerun = 67;
                } elseif ($shuttlerun <= 21.00) {
                    $nilaiShuttlerun = 66;
                } elseif ($shuttlerun <= 21.10) {
                    $nilaiShuttlerun = 65;
                } elseif ($shuttlerun <= 21.20) {
                    $nilaiShuttlerun = 64;
                } elseif ($shuttlerun <= 21.30) {
                    $nilaiShuttlerun = 63;
                } elseif ($shuttlerun <= 21.40) {
                    $nilaiShuttlerun = 62;
                } elseif ($shuttlerun <= 21.50) {
                    $nilaiShuttlerun = 61;
                } elseif ($shuttlerun <= 21.60) {
                    $nilaiShuttlerun = 60;
                } elseif ($shuttlerun <= 21.70) {
                    $nilaiShuttlerun = 59;
                } elseif ($shuttlerun <= 21.80) {
                    $nilaiShuttlerun = 58;
                } elseif ($shuttlerun <= 21.90) {
                    $nilaiShuttlerun = 57;
                } elseif ($shuttlerun <= 22.00) {
                    $nilaiShuttlerun = 56;
                } elseif ($shuttlerun <= 22.10) {
                    $nilaiShuttlerun = 55;
                } elseif ($shuttlerun <= 22.20) {
                    $nilaiShuttlerun = 54;
                } elseif ($shuttlerun <= 22.30) {
                    $nilaiShuttlerun = 53;
                } elseif ($shuttlerun <= 22.40) {
                    $nilaiShuttlerun = 52;
                } elseif ($shuttlerun <= 22.50) {
                    $nilaiShuttlerun = 51;
                } elseif ($shuttlerun <= 22.60) {
                    $nilaiShuttlerun = 50;
                } elseif ($shuttlerun <= 22.70) {
                    $nilaiShuttlerun = 49;
                } elseif ($shuttlerun <= 22.80) {
                    $nilaiShuttlerun = 48;
                } elseif ($shuttlerun <= 22.90) {
                    $nilaiShuttlerun = 47;
                } elseif ($shuttlerun <= 23.00) {
                    $nilaiShuttlerun = 46;
                } elseif ($shuttlerun <= 23.10) {
                    $nilaiShuttlerun = 45;
                } elseif ($shuttlerun <= 23.20) {
                    $nilaiShuttlerun = 44;
                } elseif ($shuttlerun <= 23.30) {
                    $nilaiShuttlerun = 43;
                } elseif ($shuttlerun <= 23.40) {
                    $nilaiShuttlerun = 42;
                } elseif ($shuttlerun <= 23.50) {
                    $nilaiShuttlerun = 41;
                } elseif ($shuttlerun <= 23.60) {
                    $nilaiShuttlerun = 40;
                } elseif ($shuttlerun <= 23.70) {
                    $nilaiShuttlerun = 39;
                } elseif ($shuttlerun <= 23.80) {
                    $nilaiShuttlerun = 38;
                } elseif ($shuttlerun <= 23.90) {
                    $nilaiShuttlerun = 37;
                } elseif ($shuttlerun <= 24.00) {
                    $nilaiShuttlerun = 36;
                } elseif ($shuttlerun <= 24.10) {
                    $nilaiShuttlerun = 35;
                } elseif ($shuttlerun <= 24.20) {
                    $nilaiShuttlerun = 34;
                } elseif ($shuttlerun <= 24.30) {
                    $nilaiShuttlerun = 33;
                } elseif ($shuttlerun <= 24.40) {
                    $nilaiShuttlerun = 32;
                } elseif ($shuttlerun <= 24.50) {
                    $nilaiShuttlerun = 31;
                } elseif ($shuttlerun <= 24.60) {
                    $nilaiShuttlerun = 30;
                } elseif ($shuttlerun <= 24.70) {
                    $nilaiShuttlerun = 29;
                } elseif ($shuttlerun <= 24.80) {
                    $nilaiShuttlerun = 28;
                } elseif ($shuttlerun <= 24.90) {
                    $nilaiShuttlerun = 27;
                } elseif ($shuttlerun <= 25.00) {
                    $nilaiShuttlerun = 26;
                } elseif ($shuttlerun <= 25.10) {
                    $nilaiShuttlerun = 25;
                } elseif ($shuttlerun <= 25.20) {
                    $nilaiShuttlerun = 24;
                } elseif ($shuttlerun <= 25.30) {
                    $nilaiShuttlerun = 23;
                } elseif ($shuttlerun <= 25.40) {
                    $nilaiShuttlerun = 22;
                } elseif ($shuttlerun <= 25.50) {
                    $nilaiShuttlerun = 21;
                } elseif ($shuttlerun <= 25.60) {
                    $nilaiShuttlerun = 20;
                } elseif ($shuttlerun <= 25.70) {
                    $nilaiShuttlerun = 19;
                } elseif ($shuttlerun <= 25.80) {
                    $nilaiShuttlerun = 18;
                } elseif ($shuttlerun <= 25.90) {
                    $nilaiShuttlerun = 17;
                } elseif ($shuttlerun <= 26.00) {
                    $nilaiShuttlerun = 16;
                } elseif ($shuttlerun <= 26.10) {
                    $nilaiShuttlerun = 15;
                } elseif ($shuttlerun <= 26.20) {
                    $nilaiShuttlerun = 14;
                } elseif ($shuttlerun <= 26.30) {
                    $nilaiShuttlerun = 13;
                } elseif ($shuttlerun <= 26.40) {
                    $nilaiShuttlerun = 12;
                } elseif ($shuttlerun <= 26.50) {
                    $nilaiShuttlerun = 11;
                } elseif ($shuttlerun <= 26.60) {
                    $nilaiShuttlerun = 10;
                } elseif ($shuttlerun <= 26.70) {
                    $nilaiShuttlerun = 9;
                } elseif ($shuttlerun <= 26.80) {
                    $nilaiShuttlerun = 8;
                } elseif ($shuttlerun <= 26.90) {
                    $nilaiShuttlerun = 7;
                } elseif ($shuttlerun <= 27.00) {
                    $nilaiShuttlerun = 6;
                } elseif ($shuttlerun <= 27.10) {
                    $nilaiShuttlerun = 5;
                } elseif ($shuttlerun <= 27.20) {
                    $nilaiShuttlerun = 4;
                } elseif ($shuttlerun <= 27.30) {
                    $nilaiShuttlerun = 3;
                } elseif ($shuttlerun <= 27.40) {
                    $nilaiShuttlerun = 2;
                } elseif ($shuttlerun <= 27.50) {
                    $nilaiShuttlerun = 1;
                } elseif ($shuttlerun > 0) {
                    $nilaiShuttlerun = 0;
            }

            $renang = $request->renang;
            if ($renang <= 20.00) {
                $nilaiRenang = 100;
                } elseif ($renang <= 20.70) {
                    $nilaiRenang = 99;
                } elseif ($renang <= 21.30) {
                    $nilaiRenang = 98;
                } elseif ($renang <= 22.00) {
                    $nilaiRenang = 97;
                } elseif ($renang <= 22.70) {
                    $nilaiRenang = 96;
                } elseif ($renang <= 23.40) {
                    $nilaiRenang = 95;
                } elseif ($renang <= 24.00) {
                    $nilaiRenang = 94;
                } elseif ($renang <= 24.70) {
                    $nilaiRenang = 93;
                } elseif ($renang <= 25.40) {
                    $nilaiRenang = 92;
                } elseif ($renang <= 26.00) {
                    $nilaiRenang = 91;
                } elseif ($renang <= 26.70) {
                    $nilaiRenang = 90;
                } elseif ($renang <= 27.40) {
                    $nilaiRenang = 89;
                } elseif ($renang <= 28.00) {
                    $nilaiRenang = 88;
                } elseif ($renang <= 28.70) {
                    $nilaiRenang = 87;
                } elseif ($renang <= 29.40) {
                    $nilaiRenang = 86;
                } elseif ($renang <= 30.10) {
                    $nilaiRenang = 85;
                } elseif ($renang <= 30.70) {
                    $nilaiRenang = 84;
                } elseif ($renang <= 31.40) {
                    $nilaiRenang = 83;
                } elseif ($renang <= 32.10) {
                    $nilaiRenang = 82;
                } elseif ($renang <= 32.70) {
                    $nilaiRenang = 81;
                } elseif ($renang <= 33.40) {
                    $nilaiRenang = 80;
                } elseif ($renang <= 34.10) {
                    $nilaiRenang = 79;
                } elseif ($renang <= 34.70) {
                    $nilaiRenang = 78;
                } elseif ($renang <= 35.40) {
                    $nilaiRenang = 77;
                } elseif ($renang <= 36.10) {
                    $nilaiRenang = 76;
                } elseif ($renang <= 36.80) {
                    $nilaiRenang = 75;
                } elseif ($renang <= 37.40) {
                    $nilaiRenang = 74;
                } elseif ($renang <= 38.10) {
                    $nilaiRenang = 73;
                } elseif ($renang <= 38.80) {
                    $nilaiRenang = 72;
                } elseif ($renang <= 39.40) {
                    $nilaiRenang = 71;
                } elseif ($renang <= 40.10) {
                    $nilaiRenang = 70;
                } elseif ($renang <= 40.80) {
                    $nilaiRenang = 69;
                } elseif ($renang <= 41.40) {
                    $nilaiRenang = 68;
                } elseif ($renang <= 42.10) {
                    $nilaiRenang = 67;
                } elseif ($renang <= 42.80) {
                    $nilaiRenang = 66;
                } elseif ($renang <= 43.50) {
                    $nilaiRenang = 65;
                } elseif ($renang <= 44.10) {
                    $nilaiRenang = 64;
                } elseif ($renang <= 44.80) {
                    $nilaiRenang = 63;
                } elseif ($renang <= 45.50) {
                    $nilaiRenang = 62;
                } elseif ($renang <= 46.10) {
                    $nilaiRenang = 61;
                } elseif ($renang <= 46.80) {
                    $nilaiRenang = 60;
                } elseif ($renang <= 47.50) {
                    $nilaiRenang = 59;
                } elseif ($renang <= 48.10) {
                    $nilaiRenang = 58;
                } elseif ($renang <= 48.80) {
                    $nilaiRenang = 57;
                } elseif ($renang <= 49.50) {
                    $nilaiRenang = 56;
                } elseif ($renang <= 50.20) {
                    $nilaiRenang = 55;
                } elseif ($renang <= 50.80) {
                    $nilaiRenang = 54;
                } elseif ($renang <= 51.50) {
                    $nilaiRenang = 53;
                } elseif ($renang <= 52.20) {
                    $nilaiRenang = 52;
                } elseif ($renang <= 52.80) {
                    $nilaiRenang = 51;
                } elseif ($renang <= 53.50) {
                    $nilaiRenang = 50;
                } elseif ($renang <= 54.20) {
                    $nilaiRenang = 49;
                } elseif ($renang <= 54.80) {
                    $nilaiRenang = 48;
                } elseif ($renang <= 55.50) {
                    $nilaiRenang = 47;
                } elseif ($renang <= 56.20) {
                    $nilaiRenang = 46;
                } elseif ($renang <= 56.90) {
                    $nilaiRenang = 45;
                } elseif ($renang <= 57.50) {
                    $nilaiRenang = 44;
                } elseif ($renang <= 58.20) {
                    $nilaiRenang = 43;
                } elseif ($renang <= 58.90) {
                    $nilaiRenang = 42;
                } elseif ($renang <= 60.00) {
                    $nilaiRenang = 41;
                } else {
                    $nilaiRenang = 0;
            }

            $lari = $nilaiLari;
            $pullup = $nilaiPullup;
            $situp = $nilaiSitup;
            $pushup = $nilaiPushup;
            $shuttlerun = $nilaiShuttlerun;
            $renang = $nilaiRenang;

            $tes_a = $lari;
            $tes_b = ($pullup+$situp+$pushup+$shuttlerun)/4;

            $NKJ = ($tes_a+$tes_b)/2;
            $NR = $renang;
            
            $hasil = (($NKJ*0.7) + ($NR*0.3));

            $hasil = number_format($hasil, 2);

            return view('kalkulator.jasmani_polri', compact('jenis_kelamin', 'lari', 'pullup', 'situp', 'pushup',
                                                            'shuttlerun', 'renang', 'hasil', 'lari_2', 'pullup_2', 'situp_2', 'pushup_2',
                                                            'shuttlerun_2', 'renang_2', 'NKJ', 'NR'));
        }
        $lari = $request->lari;
        $pullup = $request->pullup;
        $situp = $request->situp;
        $pushup = $request->pushup;
        $shuttlerun = $request->shuttlerun;
        $renang = $request->renang;

        $hasil = "100%";

        return view('kalkulator.jasmani_polri', compact('jenis_kelamin', 'lari', 'pullup', 'situp', 'pushup',
                                                        'shuttlerun', 'renang', 'hasil'));

    }
    
    public function nilai_akademik_akpol()
    {
        $ipu = "";
        $twk = "";
        $mtk = "";
        $bindo = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akademik.akpol', compact('ipu', 'twk', 'mtk', 'bindo', 'hasil'));
    }

    public function hitung_nilai_akademik_akpol(Request $request)
    {
        $ipu = $request->ipu;
        $twk = $request->twk;
        $mtk = $request->mtk;
        $bindo = $request->bindo;

        $n_ipu = $ipu * 0.3;
        $n_twk = $twk * 0.2;
        $n_mtk = $mtk * 0.2;
        $n_bindo = $bindo * 0.3;
        
        $hasil = $n_ipu + $n_twk + $n_mtk + $n_bindo;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akademik.akpol', compact('hasil', 'ipu', 'twk', 'mtk', 'bindo',
                                                                    'n_ipu', 'n_twk', 'n_mtk', 'n_bindo'));
    }
    
    public function nilai_akademik_ptu()
    {
        $ipu = "";
        $twk = "";
        $mtk = "";
        $binggris = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akademik.ptu', compact('ipu', 'twk', 'mtk', 'binggris', 'hasil'));
    }

    public function hitung_nilai_akademik_ptu(Request $request)
    {
        $ipu = $request->ipu;
        $twk = $request->twk;
        $mtk = $request->mtk;
        $binggris = $request->binggris;

        $n_ipu = $ipu * 0.3;
        $n_twk = $twk * 0.35;
        $n_mtk = $mtk * 0.2;
        $n_binggris = $binggris * 0.15;
        
        $hasil = $n_ipu + $n_twk + $n_mtk + $n_binggris;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akademik.ptu', compact('hasil', 'ipu', 'twk', 'mtk', 'binggris',
                                                                    'n_ipu', 'n_twk', 'n_mtk', 'n_binggris'));
    }
    
    public function nilai_akademik_bakomsus()
    {
        $pengetahuan = "";
        $keterampilan = "";
        $perilaku = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akademik.bakomsus', compact('pengetahuan', 'keterampilan', 'perilaku', 'hasil'));
        
    }

    public function hitung_nilai_akademik_bakomsus(Request $request)
    {
        $pengetahuan = $request->pengetahuan;
        $keterampilan = $request->keterampilan;
        $perilaku = $request->perilaku;

        $n_pengetahuan = $pengetahuan * 0.4;
        $n_keterampilan = $keterampilan * 0.5;
        $n_perilaku = $perilaku * 0.1;
        
        $hasil = $n_pengetahuan + $n_keterampilan + $n_perilaku;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akademik.bakomsus', compact('hasil', 'pengetahuan', 'keterampilan', 'perilaku',
                                                                    'n_pengetahuan', 'n_keterampilan', 'n_perilaku', ));
    }
    
    public function nilai_akademik_tamtama()
    {
        $ipu = "";
        $twk = "";
        $mtk = "";
        $binggris = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akademik.tamtama', compact('ipu', 'twk', 'mtk', 'binggris', 'hasil'));
    }

    public function hitung_nilai_akademik_tamtama(Request $request)
    {
        $ipu = $request->ipu;
        $twk = $request->twk;
        $mtk = $request->mtk;
        $binggris = $request->binggris;

        $n_ipu = $ipu * 0.3;
        $n_twk = $twk * 0.2;
        $n_mtk = $mtk * 0.25;
        $n_binggris = $binggris * 0.25;
        
        $hasil = $n_ipu + $n_twk + $n_mtk + $n_binggris;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akademik.tamtama', compact('hasil', 'ipu', 'twk', 'mtk', 'binggris',
                                                                    'n_ipu', 'n_twk', 'n_mtk', 'n_binggris'));
    }

    public function nilai_mr2_akpol()
    {
        $akademik = "";
        $psikologi = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_mr2.akpol', compact('akademik', 'psikologi', 'hasil'));
    }

    public function hitung_nilai_mr2_akpol(Request $request)
    {
        $akademik = $request->akademik;
        $psikologi = $request->psikologi;

        $n_akademik = $akademik * 0.6;
        $n_psikologi = $psikologi * 0.4;
        
        $hasil = $n_akademik + $n_psikologi ;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_mr2.akpol', compact('hasil', 'akademik', 'psikologi', 'n_akademik', 'n_psikologi'));
    }
    
    public function nilai_mr2_ptu()
    {
        $akademik = "";
        $psikologi = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_mr2.ptu', compact('akademik', 'psikologi', 'hasil'));
    }

    public function hitung_nilai_mr2_ptu(Request $request)
    {
        $akademik = $request->akademik;
        $psikologi = $request->psikologi;

        $n_akademik = $akademik * 0.6;
        $n_psikologi = $psikologi * 0.4;
        
        $hasil = $n_akademik + $n_psikologi ;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_mr2.ptu', compact('hasil', 'akademik', 'psikologi', 'n_akademik', 'n_psikologi'));
    }
    
    public function nilai_mr2_tamtama()
    {
        $akademik = "";
        $psikologi = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_mr2.tamtama', compact('akademik', 'psikologi', 'hasil'));
    }

    public function hitung_nilai_mr2_tamtama(Request $request)
    {
        $akademik = $request->akademik;
        $psikologi = $request->psikologi;

        $n_akademik = $akademik * 0.6;
        $n_psikologi = $psikologi * 0.4;
        
        $hasil = $n_akademik + $n_psikologi ;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_mr2.tamtama', compact('hasil', 'akademik', 'psikologi', 'n_akademik', 'n_psikologi'));
    }
    
    public function nilai_akhir_akpol()
    {
        $akademik = "";
        $psikologi = "";
        $jasmani = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akhir.akpol', compact('akademik', 'psikologi', 'jasmani', 'hasil'));
    }

    public function hitung_nilai_akhir_akpol(Request $request)
    {
        $akademik = $request->akademik;
        $psikologi = $request->psikologi;
        $jasmani = $request->jasmani;

        $n_akademik = $akademik * 0.4;
        $n_psikologi = $psikologi * 0.35;
        $n_jasmani = $jasmani * 0.25;
        
        $hasil = $n_akademik + $n_psikologi + $n_jasmani;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akhir.akpol', compact('hasil', 'akademik', 'psikologi', 'jasmani', 'n_akademik', 'n_psikologi', 'n_jasmani'));
    }
    
    public function nilai_akhir_ptu()
    {
        $akademik = "";
        $psikologi = "";
        $jasmani = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akhir.ptu', compact('akademik', 'psikologi', 'jasmani', 'hasil'));
    }

    public function hitung_nilai_akhir_ptu(Request $request)
    {
        $akademik = $request->akademik;
        $psikologi = $request->psikologi;
        $jasmani = $request->jasmani;

        $n_akademik = $akademik * 0.4;
        $n_psikologi = $psikologi * 0.35;
        $n_jasmani = $jasmani * 0.25;
        
        $hasil = $n_akademik + $n_psikologi + $n_jasmani;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akhir.ptu', compact('hasil', 'akademik', 'psikologi', 'jasmani', 'n_akademik', 'n_psikologi', 'n_jasmani'));
    }
    
    public function nilai_akhir_bakomsus()
    {
        $keahlian = "";
        $psikologi = "";
        $jasmani = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akhir.bakomsus', compact('keahlian', 'psikologi', 'jasmani', 'hasil'));
    }

    public function hitung_nilai_akhir_bakomsus(Request $request)
    {
        $keahlian = $request->keahlian;
        $psikologi = $request->psikologi;
        $jasmani = $request->jasmani;

        $n_keahlian = $keahlian * 0.45;
        $n_psikologi = $psikologi * 0.35;
        $n_jasmani = $jasmani * 0.2;
        
        $hasil = $n_keahlian + $n_psikologi + $n_jasmani;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akhir.bakomsus', compact('hasil', 'keahlian', 'psikologi', 'jasmani', 'n_keahlian', 'n_psikologi', 'n_jasmani'));
    }
    
    public function nilai_akhir_tamtama()
    {
        $akademik = "";
        $psikologi = "";
        $jasmani = "";
        $hasil = "";

        return view('kalkulator.hitung_nilai_akhir.tamtama', compact('akademik', 'psikologi', 'jasmani', 'hasil'));
    }

    public function hitung_nilai_akhir_tamtama(Request $request)
    {
        $akademik = $request->akademik;
        $psikologi = $request->psikologi;
        $jasmani = $request->jasmani;

        $n_akademik = $akademik * 0.25;
        $n_psikologi = $psikologi * 0.35;
        $n_jasmani = $jasmani * 0.4;
        
        $hasil = $n_akademik + $n_psikologi + $n_jasmani;

        $hasil = number_format($hasil, 2);
        
        return view('kalkulator.hitung_nilai_akhir.tamtama', compact('hasil', 'akademik', 'psikologi', 'jasmani', 'n_akademik', 'n_psikologi', 'n_jasmani'));
    }

    public function jasmani_tni()
    {
        return view('kalkulator.jasmani_tni');
    }

    public function hitungTni(Request $request){
        if($request->jenis_kelamin == "Pria"){
            $nilai_lari = $this->skorLari($request->lari);
            $nilai_pullup = $this->skorPullUp($request->pullup);
            $nilai_situp = $this->skorSitUp($request->situp);
            $nilai_lunges = $this->skorLunges($request->lunges);
            $nilai_pushup = $this->skorPushUp($request->pushup);
            $nilai_shuttlerun = $this->skorShuttleRun($request->shuttlerun);
            // $nilai_renang = $this->skorRenang($request->renang_menit, $request->renang_detik);
        }else{
            $nilai_lari = $this->skorLariPr($request->lari);
            $nilai_pullup = $this->skorPullUpPr($request->pullup);
            $nilai_situp = $this->skorSitUpPr($request->situp);
            $nilai_lunges = $this->skorLungesPr($request->lunges);
            $nilai_pushup = $this->skorPushUpPr($request->pushup);
            $nilai_shuttlerun = $this->skorShuttleRunPr($request->shuttlerun);
            // $nilai_renang = $this->skorRenangPr($request->renang_menit, $request->renang_detik);
        }

        $bmi = $this->hitungBmi($request->berat, $request->tinggi);
        $nilai_garjasb = floatval(($nilai_pullup + $nilai_situp + $nilai_lunges + $nilai_pushup + $nilai_shuttlerun)/ 5);
        $nilai_total = floatval(($nilai_garjasb + $nilai_lari) / 2);
        
    
        return response()->json([
            // 'data' => $request->all(),
            'nilai_lari' => $nilai_lari,
            'nilai_pullup' => $nilai_pullup,
            'nilai_situp' => $nilai_situp,
            'nilai_lunges' => $nilai_lunges,
            'nilai_pushup' => $nilai_pushup,
            'nilai_shuttlerun' => $nilai_shuttlerun,
            'bmi' => $bmi,
            'nilai_garjasa' => $nilai_lari,
            'nilai_garjasb' => $nilai_garjasb,
            'nilai_total' => $nilai_total,
        ]);
    }

    private function skorLari($jarak){
        $tabel = [
            771 => 0, 790 => 0, 809 => 0, 828 => 0, 847 => 0, 866 => 0, 885 => 0, 904 => 0, 923 => 0, 942 => 0,
            961 => 0, 980 => 0, 999 => 0, 1018 => 0, 1037 => 0, 1056 => 0, 1075 => 0, 1094 => 0, 1113 => 0, 1132 => 0,
            1151 => 0, 1170 => 0, 1189 => 0, 1208 => 0, 1227 => 0, 1246 => 0, 1265 => 0, 1284 => 0, 1303 => 0, 1322 => 0,
            1341 => 0, 1360 => 0, 1379 => 0, 1398 => 0, 1417 => 0, 1436 => 0, 1455 => 0, 1474 => 0, 1493 => 0, 1512 => 0,
            1531 => 0, 1550 => 0, 1569 => 0, 1588 => 0, 1607 => 0, 1626 => 1, 1645 => 2, 1664 => 3, 1683 => 4, 1702 => 5,
            1721 => 6, 1740 => 7, 1759 => 8, 1778 => 9, 1797 => 10, 1816 => 11, 1835 => 12, 1854 => 13, 1873 => 14, 1892 => 15,
            1911 => 16, 1930 => 17, 1949 => 18, 1968 => 19, 1987 => 20, 2006 => 21, 2025 => 22, 2044 => 23, 2063 => 24, 2082 => 25,
            2101 => 26, 2120 => 27, 2139 => 28, 2158 => 29, 2177 => 30, 2196 => 31, 2215 => 32, 2234 => 33, 2253 => 34, 2272 => 35,
            2291 => 36, 2310 => 37, 2329 => 38, 2348 => 39, 2367 => 40, 2386 => 41, 2405 => 42, 2424 => 43, 2443 => 44, 2462 => 45,
            2481 => 46, 2500 => 47, 2519 => 48, 2538 => 49, 2557 => 50, 2576 => 51, 2595 => 52, 2614 => 53, 2633 => 54, 2652 => 55,
            2671 => 56, 2690 => 57, 2709 => 58, 2728 => 59, 2747 => 60, 2766 => 61, 2785 => 62, 2804 => 63, 2823 => 64, 2842 => 65,
            2861 => 66, 2880 => 67, 2899 => 68, 2918 => 69, 2937 => 70, 2956 => 71, 2975 => 72, 2994 => 73, 3013 => 74, 3032 => 75,
            3051 => 76, 3070 => 77, 3089 => 78, 3108 => 79, 3127 => 80, 3146 => 81, 3165 => 82, 3184 => 83, 3203 => 84, 3222 => 85,
            3241 => 86, 3260 => 87, 3279 => 88, 3298 => 89, 3317 => 90, 3336 => 91, 3355 => 92, 3374 => 93, 3393 => 94, 3412 => 95,
            3431 => 96, 3450 => 97, 3469 => 98, 3488 => 99, 3507 => 100,
        ];

        // Jika jarak lebih besar dari yang tertinggi, nilai 100
        if ($jarak >= 3507) {
            return 100;
        }

        // Jika jarak lebih kecil dari yang terendah, nilai 0
        if ($jarak <= 1607) {
            return 0;
        }

        // Cari nilai terdekat ke bawah
        $jarakKeys = array_keys($tabel);
        sort($jarakKeys);

        $nilai = 0;
        foreach ($jarakKeys as $j) {
            if ($jarak >= $j) {
                $nilai = $tabel[$j];
            } else {
                break;
            }
        }

        return $nilai;
    }

    private function skorLariPr($jarak)
    {
        $tabel = [
            682 => 0, 697 => 0, 712 => 0, 727 => 0, 742 => 0, 757 => 0, 772 => 0, 787 => 0, 802 => 0, 817 => 0,
            832 => 0, 847 => 0, 862 => 0, 877 => 0, 892 => 0, 907 => 0, 922 => 0, 937 => 0, 952 => 0, 967 => 0,
            982 => 0, 997 => 0, 1012 => 0, 1027 => 0, 1042 => 0, 1057 => 0, 1072 => 0, 1087 => 0, 1102 => 0, 1117 => 0,
            1132 => 0, 1147 => 0, 1162 => 0, 1177 => 0, 1192 => 0, 1207 => 0, 1222 => 0, 1237 => 0, 1252 => 0, 1267 => 0,
            1282 => 0, 1297 => 0, 1312 => 0, 1327 => 0, 1342 => 0, 1357 => 1, 1372 => 2, 1387 => 3, 1402 => 4, 1417 => 5,
            1432 => 6, 1447 => 7, 1477 => 8, 1492 => 9, 1507 => 10, 1522 => 11, 1537 => 12, 1552 => 13, 1567 => 14, 1582 => 15,
            1597 => 16, 1612 => 17, 1627 => 18, 1642 => 19, 1667 => 20, 1672 => 21, 1701 => 22, 1714 => 23, 1727 => 24, 1741 => 25,
            1755 => 26, 1769 => 27, 1783 => 28, 1797 => 29, 1810 => 30, 1823 => 31, 1836 => 32, 1849 => 33, 1862 => 34, 1875 => 35,
            1888 => 36, 1901 => 37, 1914 => 38, 1927 => 39, 1940 => 40, 1953 => 41, 1966 => 42, 1979 => 43, 1992 => 44, 2005 => 45,
            2019 => 46, 2033 => 47, 2046 => 48, 2060 => 49, 2074 => 50, 2088 => 51, 2102 => 52, 2113 => 53, 2124 => 54, 2135 => 55,
            2146 => 56, 2157 => 57, 2168 => 58, 2179 => 59, 2190 => 60, 2201 => 61, 2212 => 62, 2223 => 63, 2234 => 64, 2245 => 65,
            2256 => 66, 2267 => 67, 2278 => 68, 2289 => 69, 2300 => 70, 2311 => 71, 2322 => 72, 2333 => 73, 2344 => 74, 2355 => 75,
            2366 => 76, 2377 => 77, 2388 => 78, 2399 => 79, 2410 => 80, 2421 => 81, 2432 => 82, 2443 => 83, 2454 => 84, 2465 => 85,
            2476 => 86, 2487 => 87, 2498 => 88, 2509 => 89, 2520 => 90, 2531 => 91, 2542 => 92, 2553 => 93, 2564 => 94, 2575 => 95,
            2586 => 96, 2597 => 97, 2608 => 98, 2619 => 99, 2630 => 100
        ];
    
        // Jika jarak di bawah minimum, skor 0
        if ($jarak <= 1356) {
            return 0;
        }
    
        // Jika jarak di atas maksimum, skor 100
        if ($jarak >= 2630) {
            return 100;
        }
    
        // Cari skor berdasarkan jarak terdekat ke bawah
        $nilai = 0;
        foreach ($tabel as $batas => $skor) {
            if ($jarak >= $batas) {
                $nilai = $skor;
            } else {
                break;
            }
        }
    
        return $nilai;
    }

    private function skorPullUp($jumlah)
    {
        $tabel = [
            0 => 0,
            1 => 15,
            2 => 20,
            3 => 25,
            4 => 30,
            5 => 35,
            6 => 40,
            7 => 45,
            8 => 50,
            9 => 55,
            10 => 60,
            11 => 65,
            12 => 70,
            13 => 75,
            14 => 80,
            15 => 85,
            16 => 90,
            17 => 95,
            18 => 100
        ];

        // Jika lebih dari 18, tetap 100
        if ($jumlah >= 18) {
            return 100;
        }

        // Jika kurang dari 0, anggap 0
        if ($jumlah <= 0) {
            return 0;
        }

        // Kembalikan skor sesuai tabel
        return $tabel[$jumlah] ?? 0;
    }

    private function skorPullUpPr($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0, 10 => 0, 11 => 0,
            12 => 2, 13 => 4, 14 => 6, 15 => 8, 16 => 10, 17 => 12, 18 => 14, 19 => 16, 20 => 18, 21 => 20, 22 => 22,
            23 => 24, 24 => 26, 25 => 29, 26 => 31, 27 => 33, 28 => 35, 29 => 37, 30 => 39, 31 => 43, 32 => 46,
            33 => 49, 34 => 51, 35 => 53, 36 => 55, 37 => 57, 38 => 58, 39 => 60, 40 => 62, 41 => 63, 42 => 65,
            43 => 67, 44 => 68, 45 => 70, 46 => 72, 47 => 73, 48 => 75, 49 => 77, 50 => 78, 51 => 80, 52 => 82,
            53 => 83, 54 => 85, 55 => 87, 56 => 88, 57 => 90, 58 => 92, 59 => 93, 60 => 95, 61 => 97, 62 => 98,
            63 => 100
        ];

        if ($jumlah <= 11) {
            return 0;
        }

        if ($jumlah >= 63) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorSitUp($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0,
            10 => 0, 11 => 0, 12 => 0, 13 => 0, 14 => 1, 15 => 4, 16 => 7, 17 => 10, 18 => 13, 19 => 16,
            20 => 19, 21 => 22, 22 => 25, 23 => 28, 24 => 31, 25 => 34, 26 => 37, 27 => 40, 28 => 43, 29 => 46,
            30 => 49, 31 => 52, 32 => 55, 33 => 60, 34 => 65, 35 => 70, 36 => 75, 37 => 80, 38 => 85, 39 => 90,
            40 => 95, 41 => 100, 42 => 100, 43 => 100, 44 => 100, 45 => 100
        ];

        if ($jumlah <= 13) {
            return 0;
        }

        if ($jumlah >= 41) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorSitUpPr($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0,
            10 => 0, 11 => 0, 12 => 0, 13 => 0, 14 => 3, 15 => 7, 16 => 11, 17 => 15, 18 => 19, 19 => 23,
            20 => 27, 21 => 31, 22 => 35, 23 => 39, 24 => 43, 25 => 47, 26 => 51, 27 => 55, 28 => 60, 29 => 65,
            30 => 70, 31 => 75, 32 => 80, 33 => 85, 34 => 90, 35 => 95, 36 => 100, 37 => 100, 38 => 100, 39 => 100,
            40 => 100, 41 => 100, 42 => 100
        ];

        if ($jumlah <= 13) {
            return 0;
        }

        if ($jumlah >= 36) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorPushUp($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0,
            10 => 0, 11 => 0, 12 => 0, 13 => 0, 14 => 0, 15 => 0, 16 => 1, 17 => 4, 18 => 7, 19 => 10,
            20 => 13, 21 => 16, 22 => 19, 23 => 22, 24 => 25, 25 => 28, 26 => 31, 27 => 34, 28 => 37, 29 => 40,
            30 => 43, 31 => 46, 32 => 49, 33 => 52, 34 => 55, 35 => 60, 36 => 65, 37 => 70, 38 => 75, 39 => 80,
            40 => 85, 41 => 90, 42 => 95, 43 => 100
        ];

        if ($jumlah <= 15) {
            return 0;
        }

        if ($jumlah >= 43) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorPushUpPr($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 3, 9 => 8,
            10 => 13, 11 => 18, 12 => 23, 13 => 28, 14 => 32, 15 => 37, 16 => 42, 17 => 47, 18 => 51, 19 => 55,
            20 => 60, 21 => 65, 22 => 70, 23 => 75, 24 => 80, 25 => 85, 26 => 90, 27 => 95, 28 => 100
        ];

        if ($jumlah <= 7) {
            return 0;
        }

        if ($jumlah >= 28) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorLunges($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0,
            10 => 0, 11 => 0, 12 => 0, 13 => 0, 14 => 0, 15 => 0, 16 => 0, 17 => 0, 18 => 0, 19 => 0,
            20 => 0, 21 => 0, 22 => 0, 23 => 0, 24 => 0, 25 => 0, 26 => 0, 27 => 1, 28 => 4, 29 => 7,
            30 => 10, 31 => 13, 32 => 16, 33 => 19, 34 => 22, 35 => 25, 36 => 28, 37 => 31, 38 => 34, 39 => 37,
            40 => 40, 41 => 43, 42 => 46, 43 => 49, 44 => 52, 45 => 55, 46 => 60, 47 => 65, 48 => 70, 49 => 75,
            50 => 80, 51 => 85, 52 => 90, 53 => 95, 54 => 100, 55 => 100, 56 => 100, 57 => 100, 58 => 100, 59 => 100
        ];

        if ($jumlah <= 26) {
            return 0;
        }

        if ($jumlah >= 54) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorLungesPr($jumlah)
    {
        $tabel = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0,
            10 => 0, 11 => 0, 12 => 0, 13 => 0, 14 => 0, 15 => 0, 16 => 0, 17 => 0, 18 => 0, 19 => 0,
            20 => 0, 21 => 0, 22 => 0, 23 => 3, 24 => 7, 25 => 11, 26 => 15, 27 => 19, 28 => 23, 29 => 27,
            30 => 31, 31 => 35, 32 => 39, 33 => 43, 34 => 47, 35 => 51, 36 => 55, 37 => 60, 38 => 65, 39 => 70,
            40 => 75, 41 => 80, 42 => 85, 43 => 90, 44 => 95, 45 => 100
        ];

        if ($jumlah <= 22) {
            return 0;
        }

        if ($jumlah >= 45) {
            return 100;
        }

        return $tabel[$jumlah] ?? 0;
    }

    private function skorRenang($menit, $detik)
    {
        $data = [
            "0.27" => 100, "0.28" => 100, "0.29" => 100, "0.30" => 100, "0.31" => 100, "0.32" => 100, "0.33" => 100, "0.34" => 99,
            "0.35" => 98, "0.36" => 97, "0.37" => 96, "0.38" => 95, "0.39" => 94, "0.40" => 93, "0.41" => 92, "0.42" => 91,
            "0.43" => 90, "0.44" => 89, "0.45" => 88, "0.46" => 87, "0.47" => 86, "0.48" => 85, "0.49" => 84, "0.50" => 83,
            "0.51" => 82, "0.52" => 81, "0.53" => 80, "0.54" => 79, "0.55" => 78, "0.56" => 77, "0.57" => 76, "0.58" => 75,
            "0.59" => 74, "1.00" => 73, "1.01" => 72, "1.02" => 71, "1.03" => 70, "1.04" => 69, "1.05" => 68, "1.06" => 67,
            "1.07" => 66, "1.08" => 65, "1.09" => 64, "1.10" => 63, "1.11" => 62, "1.12" => 61, "1.13" => 60, "1.14" => 59,
            "1.15" => 58, "1.16" => 57, "1.17" => 56, "1.18" => 55, "1.19" => 54, "1.20" => 53, "1.21" => 52, "1.22" => 51,
            "1.23" => 50, "1.24" => 49, "1.25" => 48, "1.26" => 47, "1.27" => 46, "1.28" => 45, "1.29" => 44, "1.30" => 43,
            "1.31" => 42, "1.32" => 41, "1.33" => 40, "1.34" => 39, "1.35" => 38, "1.36" => 37, "1.37" => 36, "1.38" => 35,
            "1.39" => 34, "1.40" => 33, "1.41" => 32, "1.42" => 31, "1.43" => 30, "1.44" => 29, "1.45" => 28, "1.46" => 27,
            "1.47" => 26, "1.48" => 25, "1.49" => 24, "1.50" => 23, "1.51" => 22, "1.52" => 21, "1.53" => 20, "1.54" => 19,
            "1.55" => 18, "1.56" => 17, "1.57" => 16, "1.58" => 15, "1.59" => 14, "2.00" => 13, "2.01" => 12, "2.02" => 11,
            "2.03" => 10, "2.04" => 9, "2.05" => 8, "2.06" => 7, "2.07" => 6, "2.08" => 5, "2.09" => 4, "2.10" => 3,
            "2.11" => 2, "2.12" => 1, "2.13" => 0, "2.14" => 0, "2.15" => 0, "2.16" => 0, "2.17" => 0, "2.18" => 0,
            "2.19" => 0, "2.20" => 0, "2.21" => 0, "2.22" => 0, "2.23" => 0, "2.24" => 0, "2.25" => 0, "2.26" => 0,
            "2.27" => 0, "2.28" => 0, "2.29" => 0, "2.30" => 0, "2.31" => 0, "2.32" => 0, "2.33" => 0, "2.34" => 0,
            "2.35" => 0, "2.36" => 0, "2.37" => 0, "2.38" => 0, "2.39" => 0, "2.40" => 0, "2.41" => 0, "2.42" => 0,
            "2.43" => 0, "2.44" => 0, "2.45" => 0, "2.46" => 0, "2.47" => 0, "2.48" => 0, "2.49" => 0,
        ];

        // konversi ke total detik
        $totalDetik = ($menit * 60) + $detik;

        // fallback rule
        if ($totalDetik < (0 * 60 + 27)) {
            return 100;
        }
        if ($totalDetik > (2 * 60 + 49)) {
            return 0;
        }

        // format key sesuai array
        $key = "{$menit}." . str_pad($detik, 2, '0', STR_PAD_LEFT);

        return isset($data[$key]) ? $data[$key] : 0;
    }

    private function skorRenangPr($menit, $detik)
    {
        $data = [
            "0.43" => 100, "0.44" => 99, "0.45" => 98, "0.46" => 97, "0.47" => 96, "0.48" => 95, "0.49" => 94, "0.50" => 93,
            "0.51" => 92, "0.52" => 91, "0.53" => 90, "0.54" => 89, "0.55" => 88, "0.56" => 87, "0.57" => 86, "0.58" => 85,
            "0.59" => 84, "1.00" => 83, "1.01" => 82, "1.02" => 81, "1.03" => 80, "1.04" => 79, "1.05" => 78, "1.06" => 77,
            "1.07" => 76, "1.08" => 75, "1.09" => 74, "1.10" => 73, "1.11" => 72, "1.12" => 71, "1.13" => 70, "1.14" => 69,
            "1.15" => 68, "1.16" => 67, "1.17" => 66, "1.18" => 65, "1.19" => 64, "1.20" => 63, "1.21" => 62, "1.22" => 61,
            "1.23" => 60, "1.24" => 59, "1.25" => 58, "1.26" => 57, "1.27" => 56, "1.28" => 55, "1.29" => 54, "1.30" => 53,
            "1.31" => 52, "1.32" => 51, "1.33" => 50, "1.34" => 49, "1.35" => 48, "1.36" => 47, "1.37" => 46, "1.38" => 45,
            "1.39" => 44, "1.40" => 43, "1.41" => 42, "1.42" => 41, "1.43" => 40, "1.44" => 39, "1.45" => 38, "1.46" => 37,
            "1.47" => 36, "1.48" => 35, "1.49" => 34, "1.50" => 33, "1.51" => 32, "1.52" => 31, "1.53" => 30, "1.54" => 29,
            "1.55" => 28, "1.56" => 27, "1.57" => 26, "1.58" => 25, "1.59" => 24, "2.00" => 23, "2.01" => 22, "2.02" => 21,
            "2.03" => 20, "2.04" => 19, "2.05" => 18, "2.06" => 17, "2.07" => 16, "2.08" => 15, "2.09" => 14, "2.10" => 13,
            "2.11" => 12, "2.12" => 11, "2.13" => 10, "2.14" => 9, "2.15" => 8, "2.16" => 7, "2.17" => 6, "2.18" => 5,
            "2.19" => 4, "2.20" => 3, "2.21" => 2, "2.22" => 1, "2.23" => 0,
        ];
        

        // konversi ke total detik
        $totalDetik = ($menit * 60) + $detik;

        // fallback rule
        if ($totalDetik < (0 * 60 + 43)) {
            return 100;
        }
        if ($totalDetik > (2 * 60 + 23)) {
            return 0;
        }

        // format key sesuai array
        $key = "{$menit}." . str_pad($detik, 2, '0', STR_PAD_LEFT);

        return isset($data[$key]) ? $data[$key] : 0;
    }

    private function hitungBmi(float $berat_kg, float $tinggi_cm): array
    {
        // Validasi input
        if ($tinggi_cm <= 0 || $berat_kg <= 0) {
            return [
                'BMI' => null,
                'Status' => 'Input tidak valid'
            ];
        }

        // Konversi tinggi ke meter
        $tinggi_m = $tinggi_cm / 100;

        // Hitung BMI
        $bmi = round($berat_kg / ($tinggi_m ** 2), 1);

        // Tentukan kategori WHO Asia-Pacific
        if ($bmi <= 19.5) {
            $kategori = 'Luar Limit Bawah';
        } elseif ($bmi >= 19.6 && $bmi <= 20.8) {
            $kategori = 'Limit Bawah';
        } elseif ($bmi >= 20.9 && $bmi <= 22.1) {
            $kategori = 'Harmonis Bawah';
        } elseif ($bmi >= 22.2 && $bmi <= 24.3) {
            $kategori = 'Ideal';
        } elseif ($bmi >= 24.4 && $bmi <= 26.2) {
            $kategori = 'Harmonis Atas';
        } elseif ($bmi >= 26.3 && $bmi <= 27.1) {
            $kategori = 'Normal Atas';
        } elseif ($bmi >= 27.2 && $bmi <= 28.2) {
            $kategori = 'Limit Atas';
        } elseif ($bmi >= 28.2) {
            $kategori = 'Luar Limit Atas';
        }

        return [
            'bmi' => $bmi,
            'status' => $kategori,
        ];
    }

    private function skorShuttleRun($waktu)
    {
        $data = [
            "4.40" => 100, "4.41" => 99, "4.42" => 99, "4.43" => 99,
            "4.44" => 98, "4.45" => 98, "4.46" => 98, "4.47" => 97,
            "4.48" => 97, "4.49" => 97, "4.50" => 96, "4.51" => 96,
            "4.52" => 96, "4.53" => 95, "4.54" => 95, "4.55" => 95,
            "4.56" => 94, "4.57" => 94, "4.58" => 94, "4.59" => 93,
            "4.60" => 93, "4.61" => 93, "4.62" => 92, "4.63" => 92,
            "4.64" => 92, "4.65" => 91, "4.66" => 91, "4.67" => 91,
            "4.68" => 90, "4.69" => 90, "4.70" => 90, "4.71" => 89,
            "4.72" => 89, "4.73" => 89, "4.74" => 88, "4.75" => 88,
            "4.76" => 88, "4.77" => 87, "4.78" => 87, "4.79" => 87,
            "4.80" => 86, "4.81" => 86, "4.82" => 86, "4.83" => 85,
            "4.84" => 85, "4.85" => 85, "4.86" => 84, "4.87" => 84,
            "4.88" => 84, "4.89" => 83, "4.90" => 83, "4.91" => 83,
            "4.92" => 82, "4.93" => 82, "4.94" => 82, "4.95" => 81,
            "4.96" => 81, "4.97" => 81, "4.98" => 80, "4.99" => 80,
            "5.00" => 80, "5.01" => 79, "5.02" => 79, "5.03" => 79,
            "5.04" => 78, "5.05" => 78, "5.06" => 78, "5.07" => 77,
            "5.08" => 77, "5.09" => 77, "5.10" => 76, "5.11" => 76,
            "5.12" => 75, "5.13" => 75, "5.14" => 75, "5.15" => 74,
            "5.16" => 74, "5.17" => 74, "5.18" => 73, "5.19" => 73,
            "5.20" => 73, "5.21" => 72, "5.22" => 72, "5.23" => 72,
            "5.24" => 71, "5.25" => 71, "5.26" => 70, "5.27" => 70,
            "5.28" => 70, "5.29" => 70, "5.30" => 69, "5.31" => 69,
            "5.32" => 69, "5.33" => 69, "5.34" => 68, "5.35" => 68,
            "5.36" => 68, "5.37" => 68, "5.38" => 67, "5.39" => 67,
            "5.40" => 67, "5.41" => 67, "5.42" => 66, "5.43" => 66,
            "5.44" => 66, "5.45" => 66, "5.46" => 65, "5.47" => 65,
            "5.48" => 65, "5.49" => 65, "5.50" => 64, "5.51" => 64,
            "5.52" => 64, "5.53" => 64, "5.54" => 63, "5.55" => 63,
            "5.56" => 63, "5.57" => 63, "5.58" => 62, "5.59" => 62,
            "5.60" => 62, "5.61" => 62, "5.62" => 61, "5.63" => 61,
            "5.64" => 61, "5.65" => 61, "5.66" => 60, "5.67" => 60,
            "5.68" => 60, "5.69" => 60, "5.70" => 59, "5.71" => 59,
            "5.72" => 59, "5.73" => 59, "5.74" => 58, "5.75" => 58,
            "5.76" => 58, "5.77" => 58, "5.78" => 57, "5.79" => 57,
            "5.80" => 57, "5.81" => 57, "5.82" => 56, "5.83" => 56,
            "5.84" => 56, "5.85" => 56, "5.86" => 55, "5.87" => 55,
            "5.88" => 55, "5.89" => 55, "5.90" => 54, "5.91" => 54,
            "5.92" => 54, "5.93" => 54, "5.94" => 53, "5.95" => 53,
            "5.96" => 53, "5.97" => 53, "5.98" => 52, "5.99" => 52,
            "6.00" => 52, "6.01" => 52, "6.02" => 51, "6.03" => 51,
            "6.04" => 51, "6.05" => 51, "6.06" => 50, "6.07" => 50,
            "6.08" => 50, "6.09" => 50, "6.10" => 49, "6.11" => 49,
            "6.12" => 49, "6.13" => 49, "6.14" => 48, "6.15" => 48,
            "6.16" => 48, "6.17" => 48, "6.18" => 47, "6.19" => 47,
            "6.20" => 47, "6.21" => 47, "6.22" => 46, "6.23" => 46,
            "6.24" => 46, "6.25" => 46, "6.26" => 45, "6.27" => 45,
            "6.28" => 45, "6.29" => 45, "6.30" => 44, "6.31" => 44,
            "6.32" => 44, "6.33" => 44, "6.34" => 43, "6.35" => 43,
            "6.36" => 43, "6.37" => 43, "6.38" => 42, "6.39" => 42,
            "6.40" => 42, "6.41" => 42, "6.42" => 41, "6.43" => 41,
            "6.44" => 41, "6.45" => 41, "6.46" => 40, "6.47" => 40,
            "6.48" => 40, "6.49" => 40, "6.50" => 39, "6.51" => 39,
            "6.52" => 39, "6.53" => 39, "6.54" => 38, "6.55" => 38,
            "6.56" => 38, "6.57" => 38, "6.58" => 37, "6.59" => 37,
            "6.60" => 37, "6.61" => 37, "6.62" => 36, "6.63" => 36,
            "6.64" => 36, "6.65" => 36, "6.66" => 35, "6.67" => 35,
            "6.68" => 35, "6.69" => 35, "6.70" => 34, "6.71" => 34,
            "6.72" => 34, "6.73" => 34, "6.74" => 33, "6.75" => 33,
            "6.76" => 33, "6.77" => 33, "6.78" => 32, "6.79" => 32,
            "6.80" => 32, "6.81" => 32, "6.82" => 31, "6.83" => 31,
            "6.84" => 31, "6.85" => 31, "6.86" => 30, "6.87" => 30,
            "6.88" => 30, "6.89" => 30, "6.90" => 29, "6.91" => 29,
            "6.92" => 29, "6.93" => 29, "6.94" => 28, "6.95" => 28,
            "6.96" => 28, "6.97" => 28, "6.98" => 27, "6.99" => 27,
            "7.00" => 27, "7.01" => 27, "7.02" => 26, "7.03" => 26,
            "7.04" => 26, "7.05" => 26, "7.06" => 25, "7.07" => 25,
            "7.08" => 25, "7.09" => 25, "7.10" => 24, "7.11" => 24,
            "7.12" => 24, "7.13" => 24, "7.14" => 23, "7.15" => 23,
            "7.16" => 23, "7.17" => 23, "7.18" => 22, "7.19" => 22,
            "7.20" => 22, "7.21" => 22, "7.22" => 21, "7.23" => 21,
            "7.24" => 21, "7.25" => 21, "7.26" => 20, "7.27" => 20,
            "7.28" => 20, "7.29" => 20, "7.30" => 19, "7.31" => 19,
            "7.32" => 19, "7.33" => 19, "7.34" => 18, "7.35" => 18,
            "7.36" => 18, "7.37" => 18, "7.38" => 17, "7.39" => 17,
            "7.40" => 17, "7.41" => 17, "7.42" => 16, "7.43" => 16,
            "7.44" => 16, "7.45" => 16, "7.46" => 15, "7.47" => 15,
            "7.48" => 15, "7.49" => 15, "7.50" => 14, "7.51" => 14,
            "7.52" => 14, "7.53" => 14, "7.54" => 13, "7.55" => 13,
            "7.56" => 13, "7.57" => 13, "7.58" => 12, "7.59" => 12,
            "7.60" => 12, "7.61" => 12, "7.62" => 11, "7.63" => 11,
            "7.64" => 11, "7.65" => 11, "7.66" => 11, "7.67" => 11,
            "7.68" => 11, "7.69" => 11, "7.70" => 11, "7.71" => 11,
            "7.72" => 11, "7.73" => 11, "7.74" => 10, "7.75" => 10,
            "7.76" => 10, "7.77" => 10, "7.78" => 9,  "7.79" => 9,
            "7.80" => 9,  "7.81" => 9,  "7.82" => 8,  "7.83" => 8,
            "7.84" => 8,  "7.85" => 8,  "7.86" => 7,  "7.87" => 7,
            "7.88" => 7,  "7.89" => 7,  "7.90" => 6,  "7.91" => 6,
            "7.92" => 6,  "7.93" => 6,  "7.94" => 5,  "7.95" => 5,
            "7.96" => 5,  "7.97" => 5,  "7.98" => 4,  "7.99" => 4,
            "8.00" => 4,  "8.01" => 4,  "8.02" => 3,  "8.03" => 3,
            "8.04" => 3,  "8.05" => 3,  "8.06" => 2,  "8.07" => 2,
            "8.08" => 2,  "8.09" => 2,  "8.10" => 1,  "8.11" => 1,
            "8.12" => 1,  "8.13" => 1,  "8.14" => 0
        ];

        // Kalau lebih cepat dari 4.40 → 100
        if ($waktu < 4.40) {
            return 100;
        }

        // Kalau lebih lambat dari 8.14 → 0
        if ($waktu > 8.14) {
            return 0;
        }

        // Kalau ada di tabel langsung ambil
        $key = number_format($waktu, 2);
        if (isset($data[$key])) {
            return $data[$key];
        }

        // Kalau nggak ada, cari waktu terdekat di atasnya
        $keys = array_keys($data);
        sort($keys, SORT_NUMERIC);
        foreach ($keys as $k) {
            if ($waktu <= floatval($k)) {
                return $data[$k];
            }
        }

        return 0;
    }

    private function skorShuttleRunPr($waktu)
    {
        $data = [
            "5.00" => 100, "5.01" => 99, "5.02" => 99, "5.03" => 99,
            "5.04" => 99, "5.05" => 98, "5.06" => 98, "5.07" => 98,
            "5.08" => 98, "5.09" => 97, "5.10" => 97, "5.11" => 97,
            "5.12" => 97, "5.13" => 96, "5.14" => 96, "5.15" => 96,
            "5.16" => 96, "5.17" => 95, "5.18" => 95, "5.19" => 95,
            "5.20" => 95, "5.21" => 94, "5.22" => 94, "5.23" => 94,
            "5.24" => 94, "5.25" => 93, "5.26" => 93, "5.27" => 93,
            "5.28" => 93, "5.29" => 92, "5.30" => 92, "5.31" => 92,
            "5.32" => 92, "5.33" => 91, "5.34" => 91, "5.35" => 91,
            "5.36" => 91, "5.37" => 90, "5.38" => 90, "5.39" => 90,
            "5.40" => 90, "5.41" => 89, "5.42" => 89, "5.43" => 89,
            "5.44" => 89, "5.45" => 88, "5.46" => 88, "5.47" => 88,
            "5.48" => 88, "5.49" => 87, "5.50" => 87, "5.51" => 87,
            "5.52" => 87, "5.53" => 86, "5.54" => 86, "5.55" => 86,
            "5.56" => 86, "5.57" => 85, "5.58" => 85, "5.59" => 85,
            "5.60" => 85, "5.61" => 84, "5.62" => 84, "5.63" => 84,
            "5.64" => 84, "5.65" => 83, "5.66" => 83, "5.67" => 83,
            "5.68" => 83, "5.69" => 82, "5.70" => 82, "5.71" => 82,
            "5.72" => 82, "5.73" => 81, "5.74" => 81, "5.75" => 81,
            "5.76" => 81, "5.77" => 80, "5.78" => 80, "5.79" => 80,
            "5.80" => 80, "5.81" => 79, "5.82" => 79, "5.83" => 79,
            "5.84" => 79, "5.85" => 78, "5.86" => 78, "5.87" => 78,
            "5.88" => 78, "5.89" => 77, "5.90" => 77, "5.91" => 77,
            "5.92" => 77, "5.93" => 76, "5.94" => 76, "5.95" => 76,
            "5.96" => 76, "5.97" => 75, "5.98" => 75, "5.99" => 75,
            "6.00" => 75, "6.01" => 74, "6.02" => 74, "6.03" => 74, "6.04" => 74,
            "6.05" => 73, "6.06" => 73, "6.07" => 73, "6.08" => 73,
            "6.09" => 72, "6.10" => 72, "6.11" => 72, "6.12" => 72,
            "6.13" => 71, "6.14" => 71, "6.15" => 71, "6.16" => 71,
            "6.17" => 70, "6.18" => 70, "6.19" => 70, "6.20" => 70,
            "6.21" => 69, "6.22" => 69, "6.23" => 69, "6.24" => 69,
            "6.25" => 68, "6.26" => 68, "6.27" => 68, "6.28" => 68,
            "6.29" => 67, "6.30" => 67, "6.31" => 67, "6.32" => 67,
            "6.33" => 66, "6.34" => 66, "6.35" => 66, "6.36" => 66,
            "6.37" => 65, "6.38" => 65, "6.39" => 65, "6.40" => 65,
            "6.41" => 64, "6.42" => 64, "6.43" => 64, "6.44" => 64,
            "6.45" => 63, "6.46" => 63, "6.47" => 63, "6.48" => 63,
            "6.49" => 62, "6.50" => 62, "6.51" => 62, "6.52" => 62,
            "6.53" => 61, "6.54" => 61, "6.55" => 61, "6.56" => 61,
            "6.57" => 60, "6.58" => 60, "6.59" => 60, "6.60" => 60,
            "6.61" => 59, "6.62" => 59, "6.63" => 59, "6.64" => 59,
            "6.65" => 58, "6.66" => 58, "6.67" => 58, "6.68" => 58,
            "6.69" => 57, "6.70" => 57, "6.71" => 57, "6.72" => 57,
            "6.73" => 56, "6.74" => 56, "6.75" => 56, "6.76" => 56,
            "6.77" => 55, "6.78" => 55, "6.79" => 55, "6.80" => 55,
            "6.81" => 54, "6.82" => 54, "6.83" => 53, "6.84" => 53,
            "6.85" => 53, "6.86" => 53, "6.87" => 52, "6.88" => 52,
            "6.89" => 52, "6.90" => 51, "6.91" => 51, "6.92" => 51,
            "6.93" => 50, "6.94" => 50, "6.95" => 50, "6.96" => 48,
            "6.97" => 48, "6.98" => 48, "6.99" => 47, "7.00" => 47,
            "7.01" => 46, "7.02" => 46, "7.03" => 45, "7.04" => 45,
            "7.05" => 45, "7.06" => 45, "7.07" => 44, "7.08" => 44,
            "7.09" => 43, "7.10" => 43, "7.11" => 42, "7.12" => 42,
            "7.13" => 41, "7.14" => 41, "7.15" => 41, "7.16" => 41,
            "7.17" => 40, "7.18" => 40, "7.19" => 39, "7.20" => 39,
            "7.21" => 38, "7.22" => 38, "7.23" => 37, "7.24" => 37,
            "7.25" => 37, "7.26" => 37, "7.27" => 36, "7.28" => 36,
            "7.29" => 35, "7.30" => 35, "7.31" => 34, "7.32" => 34,
            "7.33" => 33, "7.34" => 33, "7.35" => 33, "7.36" => 33,
            "7.37" => 32, "7.38" => 32, "7.39" => 31, "7.40" => 31,
            "7.41" => 30, "7.42" => 30, "7.43" => 29, "7.44" => 29,
            "7.45" => 29, "7.46" => 29, "7.47" => 28, "7.48" => 28,
            "7.49" => 27, "7.50" => 27, "7.51" => 26, "7.52" => 26,
            "7.53" => 25, "7.54" => 25, "7.55" => 25, "7.56" => 25,
            "7.57" => 24, "7.58" => 24, "7.59" => 23, "7.60" => 23,
            "7.61" => 22, "7.62" => 22, "7.63" => 21, "7.64" => 21,
            "7.65" => 21, "7.66" => 21, "7.67" => 20, "7.68" => 20,
            "7.69" => 19, "7.70" => 19, "7.71" => 18, "7.72" => 18,
            "7.73" => 17, "7.74" => 17, "7.75" => 17, "7.76" => 17,
            "7.77" => 16, "7.78" => 16, "7.79" => 15, "7.80" => 15,
            "7.81" => 14, "7.82" => 14, "7.83" => 13, "7.84" => 13,
            "7.85" => 13, "7.86" => 13, "7.87" => 12, "7.88" => 12,
            "7.89" => 11, "7.90" => 11, "7.91" => 10, "7.92" => 10,
            "7.93" => 9, "7.94" => 9, "7.95" => 9, "7.96" => 9,
            "7.97" => 8, "7.98" => 8, "7.99" => 7, "8.00" => 7,
            "8.01" => 6, "8.02" => 6, "8.03" => 5, "8.04" => 5,
            "8.05" => 5, "8.06" => 5, "8.07" => 4, "8.08" => 4,
            "8.09" => 3, "8.10" => 3, "8.11" => 2, "8.12" => 2,
            "8.13" => 1, "8.14" => 1, "8.15" => 1, "8.16" => 0
           
        ];

        // kalau di bawah minimum waktu → 100
        if ($waktu <= 5.00) {
            return 100;
        }

        // kalau di atas maksimum waktu → 0
        if ($waktu >= 8.16) {
            return 0;
        }

        // format waktu ke 2 angka desimal
        $key = number_format($waktu, 2);

        // kalau ada di array langsung ambil
        if (isset($data[$key])) {
            return $data[$key];
        }

        // cari nilai terdekat di atasnya
        $keys = array_keys($data);
        sort($keys, SORT_NUMERIC);
        foreach ($keys as $k) {
            if ($waktu <= (float)$k) {
                return $data[$k];
            }
        }

        return 0;
    }


}
