<?php

namespace Tests\Feature;

use App\Enums\Community;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_downloads_with_filters(): void
    {
        $u = User::factory()->create(['community' => Community::FAD, 'role' => 'admin']);
        $cat = Category::factory()->create(['community' => Community::FAD]);
        Report::factory()->count(2)->for($u)->create([
            'community' => Community::FAD, 'category_id' => $cat->id, 'start_date' => '2026-03-10',
        ]);
        Report::factory()->for($u)->create([
            'community' => Community::FAD, 'category_id' => $cat->id, 'start_date' => '2026-05-20',
        ]);

        $this->actingAs($u)->get('/fad/reports/export?month=3&year=2026')
            ->assertOk()
            ->assertDownload('laporan-fad-2026-03.xlsx');
    }

    public function test_export_neutralizes_formula_injection(): void
    {
        $u = User::factory()->create(['community' => Community::FAD, 'role' => 'admin']);
        $cat = Category::factory()->create(['community' => Community::FAD]);
        Report::factory()->for($u)->create([
            'community' => Community::FAD,
            'category_id' => $cat->id,
            'start_date' => '2026-03-10',
            'title' => '=2+3',
            'location' => '+SUM(1,1)',
            'description' => '@SUM(1,2)',
        ]);

        $bin = \Maatwebsite\Excel\Facades\Excel::raw(
            new \App\Exports\ReportExport(Community::FAD, []),
            \Maatwebsite\Excel\Excel::XLSX,
        );
        $path = tempnam(sys_get_temp_dir(), 'xlsx').'.xlsx';
        file_put_contents($path, $bin);

        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet();
        @unlink($path);

        $formulaCells = [];
        $titleValue = null;
        foreach ($sheet->getRowIterator() as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if ($cell->getDataType() === \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_FORMULA) {
                    $formulaCells[] = $cell->getCoordinate().'='.$cell->getValue();
                }
                if ($cell->getValue() === '=2+3') {
                    $titleValue = $cell->getValue();
                }
            }
        }

        $this->assertSame([], $formulaCells, 'Ekspor tidak boleh mengandung sel bertipe formula');
        $this->assertSame('=2+3', $titleValue, 'Judul harus tersimpan sebagai teks literal, bukan formula');
    }

    public function test_export_session_guest_denied(): void
    {
        $this->get('/fad/reports/export')->assertRedirect('/fad/login');
    }
}