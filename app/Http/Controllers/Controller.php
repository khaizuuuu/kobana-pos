<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve effective branch scope; cashiers without an assigned branch are rejected.
     */
    protected function resolveBranchFilter(Request $request, ?int $fallbackBranchId = null): ?int
    {
        $user = $request->user();
        if ($user && $user->isKasir()) {
            abort_if(! $user->branch_id, 403, 'Akun kasir belum ditugaskan ke cabang mana pun.');

            return (int) $user->branch_id;
        }

        return $request->filled('branch_id')
            ? (int) $request->input('branch_id')
            : $fallbackBranchId;
    }

    /**
     * Enforce branch ownership on single-record actions for cashiers.
     */
    protected function authorizeBranchRecord(Request $request, ?int $recordBranchId): void
    {
        $user = $request->user();
        if ($user && $user->isKasir()) {
            abort_if(
                ! $user->branch_id || ! $recordBranchId || (int) $recordBranchId !== (int) $user->branch_id,
                403,
                'Anda tidak memiliki hak akses untuk data cabang ini.'
            );
        }
    }
}
