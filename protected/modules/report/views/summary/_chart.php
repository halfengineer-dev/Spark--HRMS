<?php
/**
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author     : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use miloschuman\highcharts\Highcharts;

?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="card-title font-weight-bold text-dark mb-0">
            <i class="fa fa-line-chart text-primary mr-2"></i> Financial & Project Trajectory Analysis
        </h5>
        <span class="badge badge-light-primary px-3 py-2 rounded-pill">12 Months Trend</span>
    </div>
    <div class="card-body">
        <?php
        echo Highcharts::widget([
            'options' => [
                'credits' => ['enabled' => false],
                'title' => ['text' => ''],
                'chart' => [
                    'type' => 'areaspline',
                    'height' => 380,
                    'backgroundColor' => 'transparent',
                    'style' => ['fontFamily' => 'inherit']
                ],
                'colors' => ['#4e73df', '#f6c23e', '#e74a3b', '#2e59d9', '#f68b1e', '#1cc88a', '#d9534f'],
                'xAxis' => [
                    'categories' => array_values($months),
                    'labels' => ['style' => ['fontSize' => '12px', 'color' => '#5a5c69']],
                    'gridLineWidth' => 1,
                    'gridLineColor' => '#eaecf4'
                ],
                'yAxis' => [
                    'title' => ['text' => 'Amount / Volume', 'style' => ['color' => '#5a5c69']],
                    'gridLineColor' => '#eaecf4',
                    'min' => 0
                ],
                'tooltip' => [
                    'shared' => true,
                    'crosshairs' => true,
                    'borderRadius' => 8,
                    'shadow' => true
                ],
                'plotOptions' => [
                    'areaspline' => [
                        'fillOpacity' => 0.15,
                        'marker' => [
                            'enabled' => true,
                            'radius' => 4,
                            'symbol' => 'circle'
                        ]
                    ]
                ],
                'legend' => [
                    'align' => 'center',
                    'verticalAlign' => 'bottom',
                    'borderWidth' => 0,
                    'itemStyle' => ['fontWeight' => 'bold', 'color' => '#4e73df']
                ],
                'series' => [
                    [
                        'name' => 'Projected Projects',
                        'data' => array_values($projected_projects),
                        'dashStyle' => 'ShortDot',
                        'color' => '#4e73df',
                        'fillOpacity' => 0.05
                    ],
                    [
                        'name' => 'Projected Income',
                        'data' => array_values($projected_income),
                        'dashStyle' => 'ShortDot',
                        'color' => '#f6c23e',
                        'fillOpacity' => 0.05
                    ],
                    [
                        'name' => 'Projected Expenses',
                        'data' => array_values($projected_expenses),
                        'dashStyle' => 'ShortDot',
                        'color' => '#e74a3b',
                        'fillOpacity' => 0.05
                    ],
                    [
                        'name' => 'New / Extended Projects',
                        'data' => array_values($new_project),
                        'color' => '#2e59d9'
                    ],
                    [
                        'name' => 'Gross Invoiced ($)',
                        'data' => array_values($gross_income),
                        'color' => '#f68b1e'
                    ],
                    [
                        'name' => 'Net Income ($)',
                        'data' => array_values($income),
                        'color' => '#1cc88a'
                    ],
                    [
                        'name' => 'Actual Expense ($)',
                        'data' => array_values($expense),
                        'color' => '#d9534f'
                    ]
                ]
            ]
        ]);
        ?>
    </div>
</div>
