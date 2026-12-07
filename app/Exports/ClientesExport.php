<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClientesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    private $clientes;

    public function __construct(Collection $clientes)
    {
        $this->clientes = $clientes;
    }

    public function collection()
    {
        return $this->clientes->map(function ($c) {
            return [
                $c->nombre,
                trim($c->tipo_documento.' - '.$c->num_documento),
                $c->telefono,
                $c->email,
                $c->direccion,
                $c->user,
            ];
        });
    }

    public function headings(): array
    {
        return ['Cliente', 'Documento', 'Telefono', 'Email', 'Direccion', 'Autor'];
    }
}
