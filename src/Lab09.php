<?php

class NilaiTidakValidException extends Exception {}
class SaldoTidakCukupException extends Exception {}

class Siswa
{
    private int $nilai = 0;

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException('Nilai harus antara 0 dan 100.');
        }
        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

class Rekening
{
    private float $saldo;

    public function __construct(float $saldo)
    {
        if (!is_finite($saldo) || $saldo < 0) {
            throw new InvalidArgumentException('Saldo awal tidak valid.');
        }
        $this->saldo = $saldo;
    }

    public function tarik(float $jumlah): void
    {
        if (!is_finite($jumlah) || $jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah penarikan harus positif.');
        }
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException('Saldo tidak cukup.');
        }
        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
