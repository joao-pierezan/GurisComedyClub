<?php

namespace App\Charts;

use App\Enums\TipoIngresso;
use App\Models\IngressoReserva;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class IngressoChart
{
    protected LarapexChart $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\PieChart
    {
        $comum = IngressoReserva::where('tipo_ingresso', TipoIngresso::COMUM->value)->count();
        $vip = IngressoReserva::where('tipo_ingresso', TipoIngresso::VIP->value)->count();
        $vipPlus = IngressoReserva::where('tipo_ingresso', TipoIngresso::VIP_PLUS->value)->count();

        return $this->chart->pieChart()
            ->setTitle('Ingressos por Tipo')
            ->setSubtitle('Distribuição entre Comum, VIP e VIP Plus')
            ->addData([$comum, $vip, $vipPlus])
            ->setLabels(['COMUM', 'VIP', 'VIP_PLUS'])
            ->setColors(['#6c757d', '#c59b27', '#dfb43b']);
    }
}
