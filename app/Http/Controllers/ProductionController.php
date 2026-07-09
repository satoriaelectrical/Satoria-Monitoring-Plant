<?php

namespace App\Http\Controllers;

use App\Models\autoclaveaProduction;
use App\Models\autoclavebProduction;
use App\Models\batchProduction;
use App\Models\blowingProduction;
use App\Models\downtimeProduction;
use App\Models\fillingProduction;
use App\Models\mesinProduction;
use App\Models\packagingProduction;
use App\Models\submesinProduction;
use App\Models\visualinspectProduction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ProductionController extends Controller
{

    public function line1Blowing()
    {
        $line ='line1';
        $batchList = batchProduction::where('line',$line)->where('blowing',0)->get();
        $config =  [
          'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formblowing',['config'=>$config]);
    }
    public function line2Blowing()
    {
        $line ='line2';
        $batchList = batchProduction::where('line',$line)->where('blowing',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formblowing',['config'=>$config]);
    }
    public function line3Blowing()
    {
        $line ='line3';
        $batchList = batchProduction::where('line',$line)->where('blowing',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formblowing',['config'=>$config]);
    }
    public function line4Blowing()
    {
        $line ='line4';
        $batchList = batchProduction::where('line',$line)->where('blowing',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formblowing',['config'=>$config]);
    }
    public function line1Filling()
    {
        $line ='line1';
        $batchList = batchProduction::where('line',$line)->where('filling',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formfilling',['config'=>$config]);
    }
    public function line2Filling()
    {
        $line ='line2';
        $batchList = batchProduction::where('line',$line)->where('filling',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formfilling',['config'=>$config]);
    }
    public function line3Filling()
    {
        $line ='line3';
        $batchList = batchProduction::where('line',$line)->where('filling',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formfilling',['config'=>$config]);
    }
    public function line4Filling()
    {
        $line ='line4';
        $batchList = batchProduction::where('line',$line)->where('filling',0)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
        ];

        return view('admin.production.formfilling',['config'=>$config]);
    }
    public function line1Autoclaveb()
    {
        $line ='line1';
        $batchList = batchProduction::where('line',$line)->where('autoclaveb',0)->get();
        $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'fillingList'=>$fillingList,
        ];

        return view('admin.production.formautoclaveb',['config'=>$config]);
    }
    public function line2Autoclaveb()
    {
        $line ='line2';
        $batchList = batchProduction::where('line',$line)->where('autoclaveb',0)->get();
        $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'fillingList'=>$fillingList,
        ];

        return view('admin.production.formautoclaveb',['config'=>$config]);
    }
    public function line3Autoclaveb()
    {
        $line ='line3';
        $batchList = batchProduction::where('line',$line)->where('autoclaveb',0)->get();
        $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'fillingList'=>$fillingList,
        ];

        return view('admin.production.formautoclaveb',['config'=>$config]);
    }
    public function line4Autoclaveb()
    {
        $line ='line4';
        $batchList = batchProduction::where('line',$line)->where('autoclaveb',0)->get();
        $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'fillingList'=>$fillingList,
        ];

        return view('admin.production.formautoclaveb',['config'=>$config]);
    }
    public function line1downtimec()
    {
        $line ='line1';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','c')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line2downtimec()
    {
        $line ='line2';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','c')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line3downtimec()
    {
        $line = 'line3';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','c')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line4downtimec()
    {
        $line ='line4';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','c')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line1downtimef()
    {
        $line ='line1';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','f')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line2downtimef()
    {
        $line ='line2';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','f')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line3downtimef()
    {
        $line ='line3';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','f')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line4downtimef()
    {
        $line ='line4';
        $mesin = mesinProduction::with('subMesins')->where('line',$line)->where('class','f')->get();
        $m_list = [];
        $sm_list = [];
        foreach ($mesin as $m) {
            $m_list[] = ['id'=>$m->id,'nama'=>$m->area];
            $temp = [];
            foreach ($m->subMesins as $s) {
                $temp[] = $s->nama;
            }
            $sm_list[$m->area] = $temp;
        }
        $batchList = batchProduction::where('line',$line)->get();
        // $fillingList = fillingProduction::where('line',$line)->get();
        $config =  [
            'downtime'=>'c',
            'line'=>$line,
            'batchList'=>$batchList,
            'mesin_list'=> $m_list,
            'submesin_list'=> $sm_list,
            // 'fillingList'=>$fillingList,
        ];

        return view('admin.production.formdowntime',['config'=>$config]);
    }
    public function line1Autoclavea()
    {
        $line ='line1';
        $batchList = batchProduction::where('line',$line)->where('autoclavea',0)->get();
        $autoclavebList = autoclavebProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveb'=>$autoclavebList,
        ];

        return view('admin.production.formautoclavea',['config'=>$config]);
    }
    public function line2Autoclavea()
    {
        $line ='line2';
        $batchList = batchProduction::where('line',$line)->where('autoclavea',0)->get();
        $autoclavebList = autoclavebProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveb'=>$autoclavebList,
        ];

        return view('admin.production.formautoclavea',['config'=>$config]);
    }
    public function line3Autoclavea()
    {
        $line ='line3';
        $batchList = batchProduction::where('line',$line)->where('autoclavea',0)->get();
        $autoclavebList = autoclavebProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveb'=>$autoclavebList,
        ];

        return view('admin.production.formautoclavea',['config'=>$config]);
    }
    public function line4Autoclavea()
    {
        $line ='line4';
        $batchList = batchProduction::where('line',$line)->where('autoclavea',0)->get();
        $autoclavebList = autoclavebProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveb'=>$autoclavebList,
        ];

        return view('admin.production.formautoclavea',['config'=>$config]);
    }
    public function line1visualInspect()
    {
        $line ='line1';
        $batchList = batchProduction::where('line',$line)->where('visualinspect',0)->get();
        $autoclaveaList = autoclaveaProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveaList'=>$autoclaveaList,
        ];

        return view('admin.production.formvisualinspect',['config'=>$config]);
    }
    public function line2visualInspect()
    {
        $line ='line2';
        $batchList = batchProduction::where('line',$line)->where('visualinspect',0)->get();
        $autoclaveaList = autoclaveaProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveaList'=>$autoclaveaList,
        ];

        return view('admin.production.formvisualinspect',['config'=>$config]);
    }
    public function line3visualInspect()
    {
        $line ='line3';
        $batchList = batchProduction::where('line',$line)->where('visualinspect',0)->get();
        $autoclaveaList = autoclaveaProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveaList'=>$autoclaveaList,
        ];

        return view('admin.production.formvisualinspect',['config'=>$config]);
    }
    public function line4visualInspect()
    {
        $line ='line4';
        $batchList = batchProduction::where('line',$line)->where('visualinspect',0)->get();
        $autoclaveaList = autoclaveaProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'autoclaveaList'=>$autoclaveaList,
        ];

        return view('admin.production.formvisualinspect',['config'=>$config]);
    }
    public function line1packaging()
    {
        $line ='line1';
        $batchList = batchProduction::where('line',$line)->where('packaging',0)->get();
        $vispekList = visualinspectProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'vispekList'=>$vispekList,
        ];

        return view('admin.production.formpackaging',['config'=>$config]);
    }
    public function line2packaging()
    {
        $line ='line2';
        $batchList = batchProduction::where('line',$line)->where('packaging',0)->get();
        $vispekList = visualinspectProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'vispekList'=>$vispekList,
        ];

        return view('admin.production.formpackaging',['config'=>$config]);
    }
    public function line3packaging()
    {
        $line ='line3';
        $batchList = batchProduction::where('line',$line)->where('packaging',0)->get();
        $vispekList = visualinspectProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'vispekList'=>$vispekList,
        ];

        return view('admin.production.formpackaging',['config'=>$config]);
    }
    public function line4packaging()
    {
        $line ='line4';
        $batchList = batchProduction::where('line',$line)->where('packaging',0)->get();
        $vispekList = visualinspectProduction::where('line',$line)->get();
        $config =  [
            'line'=>$line,
            'batchList'=>$batchList,
            'vispekList'=>$vispekList,
        ];

        return view('admin.production.formpackaging',['config'=>$config]);
    }

    public function blowingPost(Request $request)
    {
        $data = $request->validate([
            'line'=>'string',
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required',
            'shift' => 'required',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'required|date_format:H:i',
            'counterblow' => 'required|numeric',
            'counterpreform' => 'required|numeric',
            'rejectpreform' => 'nullable|numeric',
            'sampelipc' => 'required|numeric',
            'komentar' => 'nullable|string|max:255',
        ], [
            // Pesan kesalahan dalam bahasa Indonesia
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'No Batch harus dipilih.',
            'grup.required' => 'Grup harus dipilih.',
            'shift.required' => 'Shift harus dipilih.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'durasitotal.required' => 'Durasi total harus diisi.',
            'durasitotal.date_format' => 'Format durasi total tidak valid.',
            'counterblow.required' => 'Counter Blow harus diisi.',
            'counterblow.numeric' => 'Counter Blow harus berupa angka.',
            'counterpreform.required' => 'Counter Preform harus diisi.',
            'counterpreform.numeric' => 'Counter Preform harus berupa angka.',
            'rejectpreform.numeric' => 'Reject Preform harus berupa angka.',
            'sampelipc.required' => 'Sample IPC harus diisi.',
            'sampelipc.numeric' => 'Sample IPC harus berupa angka.',
            'komentar.string' => 'Komentar harus berupa teks.',
            'komentar.max' => 'Komentar tidak boleh lebih dari 255 karakter.',
        ]);

        $pBlowing = new blowingProduction();
        $pBlowing->tanggal = $data['tanggal'];
        $pBlowing->line = $data['line'];
        $pBlowing->batch = $data['nobatch'];
        $pBlowing->group = $data['grup'];
        $pBlowing->shift = $data['shift'];
        $pBlowing->start = $data['start'];
        $pBlowing->end = $data['end'];
        $pBlowing->total = $data['durasitotal'];

        $pBlowing->counterblow = $data['counterblow'];
        $pBlowing->counterpreform = $data['counterpreform'];
        $pBlowing->rejectpreform = $data['rejectpreform'];
        $pBlowing->sampelipc = $data['sampelipc'];
        $pBlowing->note = $data['komentar'];
        $pBlowing->save();

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        $batchProc->blowing = 1;
        $batchProc->save();
        $rd = '';
        if($data['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', 'Data berhasil disimpan!');
        } else {
            return redirect()->route('BatchInputForm4')->with('success', 'Data berhasil disimpan!');
        }
    }

    public function fillingPost(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required',
            'shift' => 'required',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'required|date_format:H:i',
            'counterfilling' => 'required|numeric',
            'rejectnocap' => 'nullable|numeric',
            'rejectbocor' => 'nullable|numeric',
            'rejectlain2' => 'nullable|numeric',
            'sampelipc' => 'required|numeric',
            'hasilbaik' => 'required|numeric',
            'komentar' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'No Batch harus dipilih.',
            'grup.required' => 'Grup harus dipilih.',
            'shift.required' => 'Shift harus dipilih.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'durasitotal.required' => 'Durasi total harus diisi.',
            'durasitotal.date_format' => 'Format durasi total tidak valid.',
            'counterfilling.required' => 'Counter Filling harus diisi.',
            'counterfilling.numeric' => 'Counter Filling harus berupa angka.',
            'rejectnocap.numeric' => 'Reject Tanpa Cap harus berupa angka.',
            'rejectbocor.numeric' => 'Reject Bocor harus berupa angka.',
            'rejectlain2.numeric' => 'Reject Lain2 harus berupa angka.',
            'sampelipc.required' => 'Sample IPC harus diisi.',
            'sampelipc.numeric' => 'Sample IPC harus berupa angka.',
            'hasilbaik.required' => 'Hasil Baik harus diisi.',
            'hasilbaik.numeric' => 'Hasil Baik harus berupa angka.',
            'komentar.string' => 'Komentar harus berupa teks.',
            'komentar.max' => 'Komentar tidak boleh lebih dari 255 karakter.',
        ]);

        $pFilling = new fillingProduction();
        $pFilling->tanggal = $data['tanggal'];
        $pFilling->line = $request['line'];
        $pFilling->batch = $data['nobatch'];
        $pFilling->group = $data['grup'];
        $pFilling->shift = $data['shift'];
        $pFilling->start = $data['start'];
        $pFilling->end = $data['end'];
        $pFilling->total = $data['durasitotal'];

        $pFilling->counterfilling = $data['counterfilling'];
        $pFilling->rejectnocap = $data['rejectnocap'];
        $pFilling->rejectbocor = $data['rejectbocor'];
        $pFilling->rejectother = $data['rejectlain2'];
        $pFilling->sampelipc = $data['sampelipc'];
        $pFilling->hasilbaik = $data['hasilbaik'];

        $pFilling->note = $data['komentar'];
        $pFilling->save();

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        $batchProc->filling = 1;
        $batchProc->save();
        $rd = '';
        if($request['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', 'Data berhasil disimpan!');
        } elseif ($request['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', 'Data berhasil disimpan!');
        } elseif ($request['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', 'Data berhasil disimpan!');
        } else {
            return redirect()->route('BatchInputForm4')->with('success', 'Data berhasil disimpan!');
        }
    }

    public function autoclavebPost(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required',
            'shift' => 'required',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'required|date_format:H:i',
            'inputbotol' => 'required|numeric',
            'rejectnocap' => 'nullable|numeric',
            'rejectbocor' => 'nullable|numeric',
            'rejectthermo' => 'nullable|numeric',
            'rejectlain2' => 'nullable|numeric',
            'outputinchamber' => 'required|numeric',
            'startlineclearance' => 'required|date_format:H:i',
            'endlineclearance' => 'required|date_format:H:i',
            'totallineclearance' => 'required|date_format:H:i',
            'komentar' => 'nullable|string|max:255',
        ], [
            // Pesan kesalahan dalam bahasa Indonesia
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'No Batch harus dipilih.',
            'grup.required' => 'Grup harus dipilih.',
            'shift.required' => 'Shift harus dipilih.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'durasitotal.required' => 'Durasi total harus diisi.',
            'durasitotal.date_format' => 'Format durasi total tidak valid.',
            'inputbotol.required' => 'Input Botol harus diisi.',
            'inputbotol.numeric' => 'Input Botol harus berupa angka.',
            'rejectnocap.numeric' => 'Reject Tanpa Cap harus berupa angka.',
            'rejectbocor.numeric' => 'Reject Bocor harus berupa angka.',
            'rejectthermo.numeric' => 'Reject Thermo harus berupa angka.',
            'rejectlain2.numeric' => 'Reject Lain2 harus berupa angka.',
            'outputinchamber.required' => 'Output Masuk Chamber harus diisi.',
            'outputinchamber.numeric' => 'Output Masuk Chamber harus berupa angka.',
            'startlineclearance.required' => 'Waktu mulai line clearance harus diisi.',
            'startlineclearance.date_format' => 'Format waktu mulai line clearance tidak valid.',
            'endlineclearance.required' => 'Waktu selesai line clearance harus diisi.',
            'endlineclearance.date_format' => 'Format waktu selesai line clearance tidak valid.',
            'totallineclearance.required' => 'Total waktu line clearance harus diisi.',
            'totallineclearance.date_format' => 'Format total waktu line clearance tidak valid.',
            'komentar.string' => 'Komentar harus berupa teks.',
            'komentar.max' => 'Komentar tidak boleh lebih dari 255 karakter.',
        ]);

        $pAutoclaveb = new autoclavebProduction();
        $pAutoclaveb->tanggal = $data['tanggal'];
        $pAutoclaveb->line = $request['line'];
        $pAutoclaveb->batch = $data['nobatch'];
        $pAutoclaveb->group = $data['grup'];
        $pAutoclaveb->shift = $data['shift'];
        $pAutoclaveb->start = $data['start'];
        $pAutoclaveb->end = $data['end'];
        $pAutoclaveb->total = $data['durasitotal'];

        $pAutoclaveb->inputbotol = $data['inputbotol'];
        $pAutoclaveb->rejectnocap = $data['rejectnocap'];
        $pAutoclaveb->rejectbocor = $data['rejectbocor'];
        $pAutoclaveb->rejectthermo = $data['rejectthermo'];
        $pAutoclaveb->rejectother = $data['rejectlain2'];
        $pAutoclaveb->outputmasukchamber = $data['outputinchamber'];
        $this->changeValueOfResult($data['nobatch'],'hasilbaikc',$data['outputinchamber']);
        $pAutoclaveb->startlinecr = $data['startlineclearance'];
        $pAutoclaveb->endlinecr = $data['endlineclearance'];
        $pAutoclaveb->totallinecr = $data['totallineclearance'];

        $pAutoclaveb->note = $data['komentar'];
        $pAutoclaveb->save();

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        $batchProc->autoclaveb = 1;
        $batchProc->save();
        $rd = '';
        Artisan::call("productionForm:sheet {$data['nobatch']} C");
        $artisanOutput = Artisan::output();
        if($request['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', $artisanOutput);
        } elseif ($request['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', $artisanOutput);
        } elseif ($request['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', $artisanOutput);
        } else {
            return redirect()->route('BatchInputForm4')->with('success', $artisanOutput);
        }
    }

    public function autoclaveaPost(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'line'=>"required",
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required|in:A,B,C,D',
            'shift' => 'required|in:0,1,2',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'nullable|date_format:H:i',
            'inputbotol' => 'nullable|integer',
            'rejectpatahring' => 'nullable|integer',
            'rejectpatahlidah' => 'nullable|integer',
            'rejectpatahlelehan' => 'nullable|integer',
            'rejectbocor' => 'nullable|integer',
            'sampelipc' => 'nullable|integer',
            'outputinvispek' => 'nullable|integer',
            'startlineclearance' => 'required|date_format:H:i',
            'endlineclearance' => 'required|date_format:H:i',
            'totallineclearance' => 'nullable|date_format:H:i',
            'komentar' => 'nullable|string',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'Nomor batch harus dipilih.',
            'nobatch.exists' => 'Nomor batch tidak ditemukan.',
            'grup.required' => 'Grup harus dipilih.',
            'grup.in' => 'Grup tidak valid.',
            'shift.required' => 'Shift harus dipilih.',
            'shift.in' => 'Shift tidak valid.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'end.after' => 'Waktu selesai harus lebih dari waktu mulai.',
            'startlineclearance.required' => 'Waktu mulai line clearance harus diisi.',
            'startlineclearance.date_format' => 'Format waktu mulai line clearance tidak valid.',
            'endlineclearance.required' => 'Waktu selesai line clearance harus diisi.',
            'endlineclearance.date_format' => 'Format waktu selesai line clearance tidak valid.',
            'endlineclearance.after' => 'Waktu selesai line clearance harus lebih dari waktu mulai line clearance.',
        ]);

        $pAutoclavea = new autoclaveaProduction();
        $pAutoclavea->tanggal = $data['tanggal'];
        $pAutoclavea->line = $request['line'];
        $pAutoclavea->batch = $data['nobatch'];
        $pAutoclavea->group = $data['grup'];
        $pAutoclavea->shift = $data['shift'];
        $pAutoclavea->start = $data['start'];
        $pAutoclavea->end = $data['end'];
        $pAutoclavea->total = $data['durasitotal'];

        $pAutoclavea->inputbotol = $data['inputbotol'];
        $pAutoclavea->rejectbocor = $data['rejectbocor'];
        $pAutoclavea->rejecthangerpatahring = $data['rejectpatahring'];
        $pAutoclavea->rejecthangerpatahlelehan = $data['rejectpatahlelehan'];
        $pAutoclavea->sampelipc = $data['sampelipc'];
        $pAutoclavea->outputmasukvispek = $data['outputinvispek'];

        $pAutoclavea->startlineclearence = $data['startlineclearance'];
        $pAutoclavea->endlineclearence = $data['endlineclearance'];
        $pAutoclavea->totallineclearence = $data['totallineclearance'];
        $pAutoclavea->note = $data['komentar'];
        $pAutoclavea->save();

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        $batchProc->autoclavea = 1;
        $batchProc->save();
        if($data['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', 'Data berhasil disimpan!');
        } else {
            return redirect()->route('BatchInputForm4')->with('success', 'Data berhasil disimpan!');
        }
    }

    public function vispekPost(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'line'=>"required",
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required|in:0,1,2,3',
            'shift' => 'required|in:0,1,2',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'nullable|date_format:H:i',
            'inputbotol' => 'nullable|integer',
            'partikelmelayang' => 'nullable|integer',
            'partikelmenempel' => 'nullable|integer',
            'partikellelehan' => 'nullable|integer',
            'penyok' => 'nullable|integer',
            'miring' => 'nullable|integer',
            'kotmir' => 'nullable|integer',
            'botolkuning' => 'nullable|integer',
            'botolcebol' => 'nullable|integer',
            'botoltipis' => 'nullable|integer',
            'botolbulat' => 'nullable|integer',
            'botolgembungsebelah' => 'nullable|integer',
            'botolgendut' => 'nullable|integer',
            'botolkotak' => 'nullable|integer',
            'leherpenyok' => 'nullable|integer',
            'botollebar' => 'nullable|integer',
            'TBB' => 'nullable|integer',
            'penyokpundak' => 'nullable|integer',
            'goresan' => 'nullable|integer',
            'goresdlm' => 'nullable|integer',
            'mataikanbtl' => 'nullable|integer',
            'mataikancapset' => 'nullable|integer',
            'bottom' => 'nullable|integer',
            'capsobek' => 'nullable|integer',
            'capkuning' => 'nullable|integer',
            'capmiring' => 'nullable|integer',
            'caplepas' => 'nullable|integer',
            'capembun' => 'nullable|integer',
            'hangerpatahlelehan' => 'nullable|integer',
            'hangerpatahringluar' => 'nullable|integer',
            'hangerpatahringdalam' => 'nullable|integer',
            'hkuning' => 'nullable|integer',
            'tanpahanger' => 'nullable|integer',
            'hangerhitam' => 'nullable|integer',
            'hpatahlidah' => 'nullable|integer',
            'volumelebih' => 'nullable|integer',
            'volumekurang' => 'nullable|integer',
            'buram' => 'nullable|integer',
            'relent' => 'nullable|integer',
            'skalatidakterbaca' => 'nullable|integer',
            'sealer' => 'nullable|integer',
            'pinbottommiring' => 'nullable|integer',
            'bocor' => 'nullable|integer',
            'capfiber' => 'nullable|integer',
            'blackspotcap' => 'nullable|integer',
            'sampleipc' => 'required|integer',
            'outputinchamber' => 'nullable|integer',
            'startlineclearance' => 'required|date_format:H:i',
            'endlineclearance' => 'required|date_format:H:i',
            'totallineclearance' => 'nullable|date_format:H:i',
            'sampelqc' => 'nullable|integer',
            'komentar' => 'nullable|string',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'Nomor batch harus dipilih.',
            'nobatch.exists' => 'Nomor batch tidak ditemukan.',
            'grup.required' => 'Grup harus dipilih.',
            'grup.in' => 'Grup tidak valid.',
            'shift.required' => 'Shift harus dipilih.',
            'shift.in' => 'Shift tidak valid.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'end.after' => 'Waktu selesai harus lebih dari waktu mulai.',
            'startlineclearance.required' => 'Waktu mulai line clearance harus diisi.',
            'startlineclearance.date_format' => 'Format waktu mulai line clearance tidak valid.',
            'endlineclearance.required' => 'Waktu selesai line clearance harus diisi.',
            'endlineclearance.date_format' => 'Format waktu selesai line clearance tidak valid.',
            'endlineclearance.after' => 'Waktu selesai line clearance harus lebih dari waktu mulai line clearance.',
            'sampleipc.required' => 'Sampel IPC harus diisi.',
        ]);

        $vispek = new visualinspectProduction();
        $vispek->tanggal = $data['tanggal'];
        $vispek->line = $request['line'];
        $vispek->batch = $data['nobatch'];
        $vispek->group = $data['grup'];
        $vispek->shift = $data['shift'];
        $vispek->start = $data['start'];
        $vispek->end = $data['end'];
        $vispek->total = $data['durasitotal'];

        $vispek->inputbotol = $request->inputbotol;
        $vispek->partikelmelayang = $request->partikelmelayang;
        $vispek->partikelmenempel = $request->partikelmenempel;
        $vispek->partikellelehan = $request->partikellelehan;
        $vispek->penyok = $request->penyok;
        $vispek->miring = $request->miring;
        $vispek->kotmir = $request->kotmir;
        $vispek->botolkuning = $request->botolkuning;
        $vispek->botolcebol = $request->botolcebol;
        $vispek->botoltipis = $request->botoltipis;
        $vispek->botolbulat = $request->botolbulat;
        $vispek->botolgembungsebelah = $request->botolgembungsebelah;
        $vispek->botolgendut = $request->botolgendut;
        $vispek->botolkotak = $request->botolkotak;
        $vispek->leherpenyok = $request->leherpenyok;
        $vispek->botollebar = $request->botollebar;
        $vispek->TBB = $request->TBB;
        $vispek->penyokpundak = $request->penyokpundak;
        $vispek->goresan = $request->goresan;
        $vispek->goresdlm = $request->goresdlm;
        $vispek->mataikanbtl = $request->mataikanbtl;
        $vispek->mataikancapset = $request->mataikancapset;
        $vispek->bottom = $request->bottom;
        $vispek->capsobek = $request->capsobek;
        $vispek->capkuning = $request->capkuning;
        $vispek->capmiring = $request->capmiring;
        $vispek->caplepas = $request->caplepas;
        $vispek->capembun = $request->capembun;
        $vispek->hangerpatahlelehan = $request->hangerpatahlelehan;
        $vispek->hangerpatahringluar = $request->hangerpatahringluar;
        $vispek->hangerpatahringdalam = $request->hangerpatahringdalam;
        $vispek->hkuning = $request->hkuning;
        $vispek->tanpahanger = $request->tanpahanger;
        $vispek->hangerhitam = $request->hangerhitam;
        $vispek->hpatahlidah = $request->hpatahlidah;
        $vispek->volumelebih = $request->volumelebih;
        $vispek->volumekurang = $request->volumekurang;
        $vispek->buram = $request->buram;
        $vispek->relent = $request->relent;
        $vispek->skalatidakterbaca = $request->skalatidakterbaca;
        $vispek->sealer = $request->sealer;
        $vispek->pinbottommiring = $request->pinbottommiring;
        $vispek->bocor = $request->bocor;
        $vispek->capfiber = $request->capfiber;
        $vispek->blackspotcap = $request->blackspotcap;
        $vispek->sampleipc = $request->sampleipc;
        $vispek->outputinchamber = $request->outputinchamber;
        $vispek->sampelqc = $request->sampelqc;

        $vispek->startlineclearance = $request->startlineclearance;
        $vispek->endlineclearance = $request->endlineclearance;
        $vispek->totallineclearance = $request->totallineclearance;
        $vispek->note = $data['komentar'];
        $vispek->save();

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        $batchProc->visualinspect = 1;
        $batchProc->save();
        if($data['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', 'Data berhasil disimpan!');
        } else {
            return redirect()->route('BatchInputForm4')->with('success', 'Data berhasil disimpan!');
        }
    }

    public function packagingPost(Request $request)
    {
        $data = $request->validate([
            'line'=>"required",
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required|in:0,1,2,3',
            'shift' => 'required|in:0,1,2',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'nullable|date_format:H:i',
            'inputbotol' => 'nullable|integer',
            'rejectcpsobek' => 'nullable|integer',
            'rejectbocor' => 'nullable|integer',
            'rejectgoresan' => 'nullable|integer',
            'rejectlain2' => 'nullable|integer',
            'sampelipc' => 'required|integer',
            'finishedgood' => 'nullable|integer',
            'startlineclearance' => 'required|date_format:H:i',
            'endlineclearance' => 'required|date_format:H:i',
            'totallineclearance' => 'nullable|date_format:H:i',
            'komentar' => 'nullable|string',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'Nomor batch harus dipilih.',
            'nobatch.exists' => 'Nomor batch tidak ditemukan.',
            'grup.required' => 'Grup harus dipilih.',
            'grup.in' => 'Grup tidak valid.',
            'shift.required' => 'Shift harus dipilih.',
            'shift.in' => 'Shift tidak valid.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'end.after' => 'Waktu selesai harus lebih dari waktu mulai.',
            'startlineclearance.required' => 'Waktu mulai line clearance harus diisi.',
            'startlineclearance.date_format' => 'Format waktu mulai line clearance tidak valid.',
            'endlineclearance.required' => 'Waktu selesai line clearance harus diisi.',
            'endlineclearance.date_format' => 'Format waktu selesai line clearance tidak valid.',
            'endlineclearance.after' => 'Waktu selesai line clearance harus lebih dari waktu mulai line clearance.',
            'sampelipc.required' => 'Sampel IPC harus diisi.',
        ]);

        $pPackaging = new packagingProduction();
        $pPackaging->tanggal = $data['tanggal'];
        $pPackaging->line = $request['line'];
        $pPackaging->batch = $data['nobatch'];
        $pPackaging->group = $data['grup'];
        $pPackaging->shift = $data['shift'];
        $pPackaging->start = $data['start'];
        $pPackaging->end = $data['end'];
        $pPackaging->total = $data['durasitotal'];

        $pPackaging->inputbotol = $request->inputbotol;
        $pPackaging->rejectcpsobek = $request->rejectcpsobek;
        $pPackaging->rejectbocor = $request->rejectbocor;
        $pPackaging->rejectgoresan = $request->rejectgoresan;
        $pPackaging->rejectlain2 = $request->rejectlain2;
        $pPackaging->sampelipc = $request->sampelipc;
        $pPackaging->finishedgood = $request->finishedgood;
        $this->changeValueOfResult($data['nobatch'],'finishedgood',$request->finishedgood);
        $pPackaging->startlineclearance = $request->startlineclearance;
        $pPackaging->endlineclearance = $request->endlineclearance;
        $pPackaging->totallineclearance = $request->totallineclearance;

        $pPackaging->note = $data['komentar'];
        $pPackaging->save();

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        Artisan::call("productionForm:sheet {$data['nobatch']} f");
        $output = Artisan::output();
        $batchProc->packaging = 1;
        $batchProc->save();
        if($data['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', $output);
        } elseif ($data['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', $output);
        } elseif ($data['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', $output);
        } else {
            return redirect()->route('BatchInputForm4')->with('success', $output);
        }
    }

    public function downtimePost(Request $request)
    {
        $data = $request->validate([
            'line'=> "required",
            'formType'=> "required",
            'tanggal' => 'required|date',
            'nobatch' => 'required',
            'grup' => 'required|in:A,B,C,D',
            'shift' => 'required|in:1,2,3',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i',
            'durasitotal' => 'nullable|date_format:H:i',
            'bagian' => 'required|string',
            'planned_unplanned' => 'required|string',
            'area' => 'required|string',
            'submesin' => 'required|string',
            'kasus' => 'required|string',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'nobatch.required' => 'Nomor batch harus dipilih.',
            'nobatch.exists' => 'Nomor batch tidak ditemukan.',
            'grup.required' => 'Grup harus dipilih.',
            'grup.in' => 'Grup tidak valid.',
            'shift.required' => 'Shift harus dipilih.',
            'shift.in' => 'Shift tidak valid.',
            'start.required' => 'Waktu mulai harus diisi.',
            'start.date_format' => 'Format waktu mulai tidak valid.',
            'end.required' => 'Waktu selesai harus diisi.',
            'end.date_format' => 'Format waktu selesai tidak valid.',
            'end.after' => 'Waktu selesai harus lebih dari waktu mulai.',
            'bagian.required' => 'Bagian harus diisi.',
            'planned_unplanned.required' => 'Planned/Unplanned harus diisi.',
            'area.required' => 'Area harus diisi.',
            'submesin.required' => 'Sub Mesin harus diisi.',
            'kasus.required' => 'Kasus harus diisi.',
        ]);

        $downTime = new downtimeProduction();
        $downTime->tanggal = $data['tanggal'];
        $downTime->batch = $data['nobatch'];
        $downTime->shift = $data['shift'];
        $downTime->group = $data['grup'];
        $downTime->start = $data['start'];
        $downTime->line = $request['line'];
        $downTime->end = $data['end'];
        $downTime->durasitotal = $request->durasitotal;
        $downTime->bagian = $request->bagian;
        $downTime->planned_unplanned = $request->planned_unplanned;
        $downTime->area = $request->area;
        $downTime->submesin = $request->submesin;
        $downTime->kasus = $request->kasus;

        $downTime->save();

        $idDownTime = $downTime->id;

        $batchProc = batchProduction::findOrFail($data['nobatch']);
        if ($data['formType'] == 'c') {
            Artisan::call("productionForm:sheet {$data['nobatch']} dc");
            $batchProc->totaldowntimec = 1 + (int) $batchProc->totaldowntimec;
        } else {
            Artisan::call("productionForm:sheet {$data['nobatch']} df");
            $batchProc->totaldowntimef =  1 + (int) $batchProc->totaldowntimef;
        }
        $batchProc->save();
        if($data['line'] == 'line1'){
            return redirect()->route('BatchInputForm1')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line2') {
            return redirect()->route('BatchInputForm2')->with('success', 'Data berhasil disimpan!');
        } elseif ($data['line'] == 'line3') {
            return redirect()->route('BatchInputForm3')->with('success', 'Data berhasil disimpan!');
        } else {
            return redirect()->route('BatchInputForm4')->with('success', 'Data berhasil disimpan!');
        }
    }

    /**
     * Change the value of a specific column in the result of a given batch ID.
     *
     * @param int $id The ID of the batch.
     * @param string $column The name of the column to be changed.
     * @param mixed $value The new value to be assigned to the column.
     * @return bool Returns true if the value was successfully changed and saved, false otherwise.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the batch with the given ID does not exist.
     */
    protected function changeValueOfResult($id, $column, $value)
    {
        $base =  batchProduction::findOrFail($id);
        $base->$column = $value;
        return $base->save();
    }

    public function machineManajer(){
        $machine = mesinProduction::all();
        return view ('admin.machineManajer.index', compact('machine'));
    }

    public function machineDelete(Request $request,$id)
    {
        $machine = mesinProduction::findOrFail($id);
        $machine->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }

    public function machineAdd(){
        return view ('admin.machineManajer.add');
    }

    public function machinePost(Request $request){
        $messages = [
            'line.required' => 'Silahkan pilih Line',
            'area.required' => 'Masukan Nama Area',
        ];

        $validatedData = $request->validate([
            'line' => 'required',
            'area' => 'required',
        ], $messages);

        $mch = new mesinProduction();
        $mch->line = $request->line;
        $mch->area = $request->area;
        $mch->class = $request->class;
        $mch->save();

        return redirect()->route('machine-manager')->with('success', 'Data berhasil disimpan!');
    }

    public function machineEdit(Request $request){
        $base = mesinProduction::with('subMesins')->findOrFail($request->input('idData'));
        $data = $base->subMesins()->get()->map(function ($row) use ($base) {
            $ret['id'] = $row->id;
            $ret['line'] = $base->line;
            $ret['area'] = $base->area;
            $ret['mesin'] = $row->nama;
            return $ret;
        });
        $data = [
          'mesin_id' => $base->id,
          'list'=> $data
        ];
        return view ('admin.machineManajer.edit', compact('data'));
    }

    /**
     * Calculate the total number of sub-machines for a given machine ID.
     *
     * @param int $id The ID of the machine.
     * @return bool Returns true if the machine's total sub-machines were successfully updated, false otherwise.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the machine with the given ID does not exist.
     */
    protected function calculateTotalSubMesin($id){
        $mesin = mesinProduction::findOrFail($id);
        $totalSubMesin = $mesin->subMesins()->count();
        $mesin->totalsubmesin = $totalSubMesin;
        return $mesin->save();
    }

    public function machineEditPost(Request $request)
    {
        $messages = [
            'mesin_id.required' => 'mesin_id diperlukan.',
            'mesin_id.numeric' => 'mesin_id harus berupa angka.',
            'subMesinName.required' => 'Nama Sub Mesin diperlukan.',
            'subMesinName.string' => 'Nama Sub Mesin harus berupa string.',
            'subMesinName.max' => 'Nama Sub Mesin tidak boleh lebih dari 255 karakter.',
        ];

        $validated = $request->validate([
            'mesin_id' => 'required|numeric',
            'subMesinName' => 'required|string|max:255',
        ], $messages);

        $submesin = new submesinProduction();
        $submesin->mesin_id = $request->mesin_id;
        $submesin->nama = $request->subMesinName;
        $submesin->save();

        $this->calculateTotalSubMesin($submesin->mesin_id);
        return back()->with('success', 'Data berhasil disimpan!');
    }

    public function machineEditDelete(Request $request)
    {
        $submesin = submesinProduction::findOrFail($request->idData);
        $submesin->delete();

        $this->calculateTotalSubMesin($request->mesin_id);
        return back()->with('success', 'Data berhasil dihapus!');
    }

    public function apiDowntimeProduction() {
        return '';
    }

}
