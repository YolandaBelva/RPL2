<?php

namespace App\Repositories;

use App\Models\FotoBukti;

class FotoBuktiRepository
{
    public function create(array $data): FotoBukti
    {
        return FotoBukti::create($data);
    }

    public function findById(int $id): ?FotoBukti
    {
        return FotoBukti::find($id);
    }

    public function delete(FotoBukti $fotoBukti): void
    {
        $fotoBukti->delete();
    }
}
