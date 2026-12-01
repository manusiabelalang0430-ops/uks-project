<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_uks_tables_can_be_exported_as_pdf_and_excel(): void
    {
        foreach (['siswa', 'obat', 'kunjungan'] as $type) {
            $this->get(route('export.pdf', $type))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');

            $this->get(route('export.excel', $type))
                ->assertOk()
                ->assertHeader(
                    'content-type',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                );
        }
    }

    public function test_export_rejects_unknown_table_types(): void
    {
        $this->get('/export/pengguna/pdf')->assertNotFound();
        $this->get('/export/pengguna/excel')->assertNotFound();
    }
}
