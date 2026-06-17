<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IdentityResolver
{
    public function resolve(string $accountType, string $identifier, string $dateOfBirth): ?array
    {
        $identifier = trim($identifier);
        $birthDate = Carbon::parse($dateOfBirth)->toDateString();

        return match ($accountType) {
            'student' => $this->resolveStudent($identifier, $birthDate),
            'employee' => $this->resolveEmployee($identifier, $birthDate),
            default => null,
        };
    }

    private function resolveStudent(string $nis, string $birthDate): ?array
    {
        $row = DB::connection('sisfo')
            ->table('master_siswa')
            ->leftJoin('users', 'master_siswa.user_id', '=', 'users.id')
            ->where('master_siswa.nis', $nis)
            ->whereDate('master_siswa.tanggal_lahir', $birthDate)
            ->select([
                'master_siswa.id as person_id',
                'master_siswa.nis as identifier',
                'master_siswa.nama_lengkap as name',
                'users.id as user_id',
                'users.email',
            ])
            ->first();

        return $this->formatIdentity($row, 'student', 'sisfo');
    }

    private function resolveEmployee(string $nip, string $birthDate): ?array
    {
        $sisfo = DB::connection('sisfo')
            ->table('dapodik_gurus')
            ->leftJoin('master_gurus', 'dapodik_gurus.master_guru_id', '=', 'master_gurus.id')
            ->leftJoin('users', 'master_gurus.user_id', '=', 'users.id')
            ->where('dapodik_gurus.nip', $nip)
            ->whereDate('dapodik_gurus.tanggal_lahir', $birthDate)
            ->select([
                'dapodik_gurus.id as person_id',
                'dapodik_gurus.nip as identifier',
                DB::raw('COALESCE(master_gurus.nama_lengkap, dapodik_gurus.nama) as name'),
                'users.id as user_id',
                DB::raw('COALESCE(users.email, dapodik_gurus.email_dapodik) as email'),
            ])
            ->first();

        if ($identity = $this->formatIdentity($sisfo, 'employee', 'sisfo')) {
            return $identity;
        }

        $aset = DB::connection('aset')
            ->table('employees')
            ->leftJoin('users', 'employees.user_id', '=', 'users.id')
            ->where('employees.nip', $nip)
            ->whereDate('employees.tanggal_lahir', $birthDate)
            ->select([
                'employees.id as person_id',
                'employees.nip as identifier',
                'employees.name',
                'users.id as user_id',
                'users.email',
            ])
            ->first();

        return $this->formatIdentity($aset, 'employee', 'aset');
    }

    private function formatIdentity(?object $row, string $accountType, string $sourceSystem): ?array
    {
        if (! $row || ! $row->email || ! filter_var($row->email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        return [
            'account_type' => $accountType,
            'identifier' => (string) $row->identifier,
            'name' => Str::title((string) $row->name),
            'email' => Str::lower((string) $row->email),
            'source_system' => $sourceSystem,
            'source_user_id' => $row->user_id,
            'source_person_id' => $row->person_id,
        ];
    }
}
