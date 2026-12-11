<?php

namespace App\Charts;

use App\Models\Pagamento;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class PagamentoChart
{
    protected LarapexChart $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\DonutChart
    {
        $porOrigem = Pagamento::selectRaw('origem, count(*) as total')
            ->groupBy('origem')
            ->pluck('total', 'origem');

        $labels = $porOrigem->keys()->map(fn ($v) => strtoupper((string) $v))->values()->all();
        $dados = $porOrigem->values()->map(fn ($v) => (int) $v)->all();

        if (empty($dados)) {
            $labels = ['SEM DADOS'];
            $dados = [0];
        }

        return $this->chart->donutChart()
            ->setTitle('Pagamentos por Origem')
            ->setSubtitle('Distribuição de pagamentos registrados')
            ->addData($dados)
            ->setLabels($labels)
            ->setColors(['#c59b27', '#6c757d', '#dfb43b']);
    }
}
