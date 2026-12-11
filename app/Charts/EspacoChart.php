<?php

namespace App\Charts;

use App\Enums\TipoEspaco;
use App\Models\Espaco;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class EspacoChart
{
    protected LarapexChart $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\BarChart
    {
        $mesas = Espaco::where('tipo', TipoEspaco::MESA->value)->count();
        $camarotes = Espaco::where('tipo', TipoEspaco::CAMAROTE->value)->count();

        return $this->chart->barChart()
            ->setTitle('Espaços por Tipo')
            ->setSubtitle('Distribuição entre Mesas e Camarotes')
            ->addData([$mesas, $camarotes])
            ->setXAxis(['MESA', 'CAMAROTE'])
            ->setColors(['#c59b27']);
    }
}
