<?php
use PHPUnit\Framework\TestCase;

final class Lab09Test extends TestCase
{
    public function testNilaiDalamRentangDiterima(): void
    {
        $siswa = new Siswa();
        foreach ([0, 85, 100] as $nilai) {
            $siswa->setNilai($nilai);
            self::assertSame($nilai, $siswa->getNilai());
        }
    }

    public function testTarikSebagian(): void
    {
        $rekening = new Rekening(100000);
        $rekening->tarik(40000);
        self::assertSame(60000.0, $rekening->getSaldo());
    }

    public function testTarikSeluruhSaldo(): void
    {
        $rekening = new Rekening(100000);
        $rekening->tarik(100000);
        self::assertSame(0.0, $rekening->getSaldo());
    }

    public function testNilaiTerlaluTinggiDitolak(): void
    {
        $this->expectException(NilaiTidakValidException::class);
        (new Siswa())->setNilai(150);
    }

    public function testNilaiNegatifDitolak(): void
    {
        $this->expectException(NilaiTidakValidException::class);
        (new Siswa())->setNilai(-1);
    }

    public function testSaldoTidakCukup(): void
    {
        $rekening = new Rekening(100000);
        $this->expectException(SaldoTidakCukupException::class);
        try {
            $rekening->tarik(120000);
        } finally {
            self::assertSame(100000.0, $rekening->getSaldo());
        }
    }
}
