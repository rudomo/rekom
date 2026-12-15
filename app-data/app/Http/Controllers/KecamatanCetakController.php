<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Element\TextRun;
use App\Helpers\MergeTemplateProcessor;
use App\Models\Verifikator;
use App\Models\Pengajuan;
use App\Models\Template;
use App\Http\Requests\TTERequest;

class KecamatanCetakController extends Controller
{
    public function ttd(TTERequest $post)
    {
        $post->status();
        // $post->checkArrayNull();
        $admin = Auth::user();

        $data = Pengajuan::where('uuid', $post->uuid)
        ->with('user')
        ->with('unit')
        ->first();

        $verifikator = $post->getVerifikator($data->sumberdana_id);

        $lampiran = $post->getLampiran($data->id);
        $master = $post->getMaster($data->sumberdana_id);
        $template = $post->getTemplate($data->sumberdana_id);
        $save_location = $post->getSaveLocation($data, "TT-BASAH", "storage");
        $temp_file = storage_path("app/temp/temp-".$post->uuid.".docx");


        $doc = new TemplateProcessor($master);

        foreach (explode("\n", $template->paragrafatas) as $i => $p) {
            $p1[] = array('paragraf_1' => $p, 'i' => $i + 1);
        }

        foreach (explode("\n", $template->paragrafbawah) as $i => $p) {
            $p2[] = array('paragraf_2' => $p, 'i' => $i + 1);
        }

        $doc->cloneRowAndSetValues('paragraf_1', $p1);
        $doc->cloneRowAndSetValues('paragraf_2', $p2);
        $doc->setValue('kec_nama_kapital', strtoupper($admin->unit->nama));
        $doc->setValue('kec_nama', ucfirst(strtolower($admin->unit->nama)));
        $doc->setValue('kec_alamat', $admin->unit->atr->alamat);
        $doc->setValue('kec_kodepos', $admin->unit->atr->kodepos);
        $doc->setValue('kec_telepon', $admin->unit->atr->telp);
        $doc->setValue('kec_website', $admin->unit->atr->website);
        $doc->setValue('kec_email', $admin->unit->atr->email);
        $doc->setValue('kec_email', $admin->unit->atr->email);
        $doc->setValue('pangkat_camat', $admin->unit->atr->pangkat);
        $doc->setValue('nama_desa', $data->unit->nama);
        $doc->setValue('nama_desa_kapital', strtoupper($data->unit->nama));
        $doc->setValue('tahun_anggaran', date("Y"));
        $doc->setValue('nomor_spp', $data->nomor);
        $doc->setValue('ada', 'ada');

        if (in_array("dokumen", $doc->getVariables())) {
            $doc->cloneRowAndSetValues('dokumen', $lampiran);
        }

        switch ($admin->unit->atr->st_kepala) {
            case "Definitif":
                $jabatan_camat = "Camat ";
                break;
            case "Plt":
                $jabatan_camat = "Plt. Camat ";
                break;
            case "Plh":
                $jabatan_camat = "Plh. Camat ";
                break;
            default:
                $jabatan_camat = "Camat ";
        }

        // 400.10 2.4
        $doc->setValue('nomor_naskah', '400.10.2.4/KH/          /'.$admin->unit->atr->kode.'/'.date("Y"));
        $doc->setValue('tanggal_naskah', dateId(date("Y-m-j")));
        $doc->setValue('jabatan_pengirim', $jabatan_camat.$admin->unit->nama);
        $doc->setValue('nama_pengirim', '<w:br/><w:br/>'.$admin->unit->atr->kepala);
        $doc->setValue('pangkat', $admin->unit->atr->pangkat);
        $doc->setValue('nip_pengirim', $admin->unit->atr->nip);
        $doc->cloneBlock('tteblok', 0, true, true);

        $doc->saveAs($temp_file); //temp, doc dengan verifikasi depan.

        $doc_depan = new MergeTemplateProcessor($temp_file);
        $doc_belakang = new MergeTemplateProcessor($temp_file);

        $cell_head = array('name' => 'Arial', 'size' => '11', 'bold' => true);
        $cell_row = array('name' => 'Arial', 'size' => '11');

        $table = new Table(array('borderSize' => 8, 'borderColor' => 'black', 'width' => 4500, 'unit' =>  TblWidth::TWIP));
        $table->addRow();
        $table->addCell(100)->addText('Verifikator', $cell_head);
        $table->addCell(50)->addText('Paraf', $cell_head, ['align' => 'center']);

        foreach ($verifikator as $row) {
            if ($row['nama'] != null) {
                $table->addRow();
                $table->addCell(100)->addText($row['jabatan']."<w:br/>".$row['nama'], $cell_row);
                $table->addCell(50)->addText('');
            }
        }

        $doc_depan->setComplexBlock('ttd_pengirim', $table);
        $doc_depan->setComplexBlock('ttd_pengirim', $table);
        $doc_belakang->setValue('ttd_pengirim', '');




        $innerXml = $doc_belakang->__get('tempDocumentMainPart');
        $innerXml = preg_replace('/^[\s\S]*<w:body>(.*)<\/w:body>.*/', '$1', $innerXml);
        $innerXml = preg_replace('/<w:sectPr>.*<\/w:sectPr>/', '', $innerXml);
        $mainXml = $doc_depan->__get('tempDocumentMainPart');
        $mainXml = preg_replace('/<\/w:body>/', '<w:p><w:r><w:br w:type="page" /><w:lastRenderedPageBreak/></w:r></w:p>' . $innerXml . '</w:body>', $mainXml);
        $doc_depan->__set('tempDocumentMainPart', $mainXml);

        $doc_depan->saveAs($save_location);
        File::delete($temp_file);


        return response()->json([
            'success' => true,
            'file' => $post->getSaveLocation($data, "TT-BASAH", "filename")
        ]);

    }

    public function tte(TTERequest $post)
    {
        $post->status();
        $admin = Auth::user();

        $data = Pengajuan::where('uuid', $post->uuid)
        ->with('user')
        ->with('unit')
        ->first();

        $lampiran = $post->getLampiran($data->id);
        $master = $post->getMaster($data->sumberdana_id);
        $template = $post->getTemplate($data->sumberdana_id);
        $save_location = $post->getSaveLocation($data, 'TT-ELEKTRONIK', 'storage');



        // dd($template);

        $doc = new TemplateProcessor($master);

        foreach (explode("\n", $template->paragrafatas) as $i => $p) {
            $p1[] = array('paragraf_1' => $p, 'n1' => $i + 1);
        }

        foreach (explode("\n", $template->paragrafbawah) as $i => $p) {
            $p2[] = array('paragraf_2' => $p, 'n2' => $i + 1);
        }

        $doc->cloneRowAndSetValues('paragraf_1', $p1);
        $doc->cloneRowAndSetValues('paragraf_2', $p2);
        $doc->setValue('kec_nama_kapital', strtoupper($admin->unit->nama));
        $doc->setValue('kec_nama', ucfirst(strtolower($admin->unit->nama)));
        $doc->setValue('kec_alamat', $admin->unit->atr->alamat);
        $doc->setValue('kec_kodepos', $admin->unit->atr->kodepos);
        $doc->setValue('kec_telepon', $admin->unit->atr->telp);
        $doc->setValue('kec_website', $admin->unit->atr->website);
        $doc->setValue('kec_email', $admin->unit->atr->email);
        $doc->setValue('kec_email', $admin->unit->atr->email);
        $doc->setValue('pangkat_camat', $admin->unit->atr->pangkat);
        $doc->setValue('nama_desa', $data->unit->nama);
        $doc->setValue('nama_desa_kapital', strtoupper($data->unit->nama));
        $doc->setValue('tahun_anggaran', date("Y"));
        $doc->setValue('nomor_spp', $data->nomor);
        $doc->setValue('ada', 'ada');
        $doc->setValue('pangkat', $admin->unit->atr->pangkat);
        $doc->setValue('verifikator', '');
        // $doc->setValue('keterangan_tte', 'Ditandatangani secara elektronik oleh :');
        // $doc->cloneBlock('tteblok', 1, true, true);
        $textrun = new TextRun();
        $textrun->addText('Ditandatangani secara elektronik oleh :', array('name' => 'Arial', 'size' => '10'));
        $textrun->addTextBreak();

        switch ($admin->unit->atr->st_kepala) {
            case "Definitif":
                $jabatan_camat = "Camat ";
                break;
            case "Plt":
                $jabatan_camat = "Plt. Camat ";
                break;
            case "Plh":
                $jabatan_camat = "Plh. Camat ";
                break;
            default:
                $jabatan_camat = "Camat ";
        }


        $textrun->addText($jabatan_camat.$admin->unit->nama, array('name' => 'Arial', 'size' => '12'));
        // $textrun->addText('aaaaa');
        $doc->setComplexValue('jabatan_pengirim', $textrun);
        $doc->setComplexValue('jabatan_pengirim', $textrun);

        if (in_array("dokumen", $doc->getVariables())) {
            $doc->cloneRowAndSetValues('dokumen', $lampiran);
        }

        $doc->saveAs($save_location);

        return response()->json([
            'success' => true,
            'file' => $post->getSaveLocation($data, 'TT-ELEKTRONIK', 'filename')
        ]);
    }

    public function ver($id)
    {
        $d = Verifikator::where('user_id', Auth::user()->id)->where('sumberdana_id', $id)->latest()->first();
        return response()->json([
            'success' => true,
            'data'    => $d
        ]);
    }

    public function checklist(TTERequest $post)
    {
        // $post->checkArrayNull();
        $admin = Auth::user();

        $data = Pengajuan::where('uuid', $post->uuid)
        ->with('bidang')
        ->with('sumberdana')
        ->with('user')
        ->with('unit')
        ->first();

        $verifikator = $post->getVerifikator($data->sumberdana_id);
        $checklist = $post->getChecklist($data->id);

        $save_location = $post->getSaveLocation($data, "checklist", "storage");

        $master = storage_path("app/checklist.docx");


        $doc = new TemplateProcessor($master);

        $doc->setValue('desa', strtoupper($data->unit->nama));
        $doc->setValue('bidang', ucfirst(strtolower($data->bidang->nama)));
        $doc->setValue('judul', $data->judul);
        $doc->setValue('nomor', $data->nomor);
        $doc->setValue('sumber', $data->sumberdana->nama." (".$data->sumberdana->singkat.")");
        $doc->setValue('nilai', "Rp.".number_format($data->nilai, 0, ',', '.'));

        $doc->cloneRowAndSetValues('lampiran', $checklist['list']);
        $doc->setValue('catatan', str_replace("\r\n", '</w:t><w:br/><w:t xml:space="preserve">', $checklist['note']));

        foreach ($verifikator as $i => $d) {
            $doc->setValue('jab'.$i, $d['jabatan']);
            $doc->setValue('nama'.$i, $d['nama']);
            if ($d['nip'] != null) {
                $doc->setValue('nip'.$i, 'NIP. '.$d['nip']);
            } else {
                $doc->setValue('nip'.$i, '');
            }
        }

        $doc->saveAs($save_location);

        return response()->json([
            'success' => true,
            'file' => $post->getSaveLocation($data, "checklist", "filename")
        ]);

    }


}
