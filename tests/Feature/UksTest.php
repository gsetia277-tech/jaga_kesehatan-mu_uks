<?php
namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UksTest extends TestCase
{
    use RefreshDatabase;

    private function siswaData(): array
    {
        return ['nama'=>'Siswa Uji','kelas'=>'XI PPLG 1','jurusan'=>'PPLG','jenis_kelamin'=>'L','no_hp'=>'081234567890'];
    }

    private function obatData(): array
    {
        return ['nama_obat'=>'Obat Uji','kategori'=>'P3K','jumlah_stok'=>10,'satuan'=>'pcs','tanggal_kadaluarsa'=>'2028-12-31'];
    }

    public function test_siswa_and_obat_crud_and_views(): void
    {
        foreach (['siswa'=>[Siswa::class,$this->siswaData()], 'obat'=>[Obat::class,$this->obatData()]] as $route=>[$model,$data]) {
            $this->get("/$route")->assertOk();
            $this->get("/$route/create")->assertOk();
            $this->post("/$route",$data)->assertSessionHasNoErrors()->assertRedirect("/$route");
            $record=$model::firstOrFail();
            $this->assertNotNull($record->created_at);
            $this->get("/$route/{$record->id}/edit")->assertOk();
            $key=$route==='siswa'?'nama':'nama_obat';
            $data[$key]='Nama diperbarui';
            $this->put("/$route/{$record->id}",$data)->assertSessionHasNoErrors();
            $this->assertEquals('Nama diperbarui',$record->fresh()->$key);
            $this->get("/$route")->assertSee('Nama diperbarui');
            $this->delete("/$route/{$record->id}")->assertRedirect("/$route");
            $this->assertModelMissing($record);
        }
    }

    public function test_kunjungan_crud_preserves_stock_and_relations(): void
    {
        $siswa=Siswa::create($this->siswaData());
        $obat=Obat::create($this->obatData());
        $other=Obat::create(array_replace($this->obatData(),['nama_obat'=>'Obat kedua']));
        $data=['siswa_id'=>$siswa->id,'obat_id'=>$obat->id,'tanggal_kunjungan'=>'2026-12-01','keluhan'=>'Keluhan uji','jumlah_obat'=>3];
        $this->get('/kunjungan/create')->assertOk()->assertSee('Siswa Uji');
        $this->post('/kunjungan',$data)->assertSessionHasNoErrors()->assertRedirect('/kunjungan');
        $record=Kunjungan::firstOrFail();
        $this->assertEquals(7,$obat->fresh()->jumlah_stok);
        $this->assertEquals($siswa->id,$record->siswa->id);
        $this->get('/kunjungan')->assertOk()->assertSee('Keluhan uji')->assertSee('Obat Uji');
        $this->get("/kunjungan/{$record->id}/edit")->assertOk();
        $this->delete("/siswa/{$siswa->id}")->assertSessionHas('error');
        $this->delete("/obat/{$obat->id}")->assertSessionHas('error');
        $data['jumlah_obat']=5;
        $this->put("/kunjungan/{$record->id}",$data)->assertSessionHasNoErrors();
        $this->assertEquals(5,$obat->fresh()->jumlah_stok);
        $data['obat_id']=$other->id;
        $data['jumlah_obat']=2;
        $this->put("/kunjungan/{$record->id}",$data)->assertSessionHasNoErrors();
        $this->assertEquals(10,$obat->fresh()->jumlah_stok);
        $this->assertEquals(8,$other->fresh()->jumlah_stok);
        $data['jumlah_obat']=11;
        $this->put("/kunjungan/{$record->id}",$data)->assertSessionHasErrors('jumlah_obat');
        $this->assertEquals(8,$other->fresh()->jumlah_stok);
        $this->assertEquals(2,$record->fresh()->jumlah_obat);
        $this->delete("/kunjungan/{$record->id}")->assertRedirect('/kunjungan');
        $this->assertEquals(10,$other->fresh()->jumlah_stok);
        $this->assertModelMissing($record);
    }

    public function test_invalid_data_does_not_write_or_reduce_stock(): void
    {
        $this->post('/siswa',[])->assertSessionHasErrors(['nama','kelas','jurusan','jenis_kelamin','no_hp']);
        $this->post('/obat',array_replace($this->obatData(),['jumlah_stok'=>-1]))->assertSessionHasErrors('jumlah_stok');
        $siswa=Siswa::create($this->siswaData());
        $obat=Obat::create($this->obatData());
        $data=['siswa_id'=>$siswa->id,'obat_id'=>$obat->id,'tanggal_kunjungan'=>'2026-12-01','keluhan'=>'Uji','jumlah_obat'=>11];
        $this->post('/kunjungan',$data)->assertSessionHasErrors('jumlah_obat');
        $this->assertEquals(10,$obat->fresh()->jumlah_stok);
        $this->assertDatabaseCount('kunjungan',0);
        $this->post('/kunjungan',array_replace($data,['siswa_id'=>999,'obat_id'=>999,'jumlah_obat'=>0]))->assertSessionHasErrors(['siswa_id','obat_id','jumlah_obat']);
        $this->get('/siswa/999/edit')->assertNotFound();
    }

    public function test_seeder_can_be_repeated_without_duplicates(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('siswa',3);
        $this->assertDatabaseCount('obat',3);
    }
}
