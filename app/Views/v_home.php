<section class="content">
    <div class="row">
        <div class="col-xs-14">
            <div class="box">
                <div class="box-header">
                    <h2 class="mt-4 mb-4" style="text-align: center; font-weight: 500; letter-spacing: 2px;">Selamat datang di Website E-Number</h2>
                </div>
                <?php if (session()->getFlashdata('message')) : ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert"><b>x</b></button>
                            <?= session()->getFlashdata('message'); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <hr style="margin-top: 0px; margin-bottom: 0px;width: 98%;">
                <div class="box-body">
                    <div class="col-lg-4 col-xs-12">
                        <!-- small box -->
                        <div class="small-box bg-red-active">
                            <div class="inner">
                                <h3><?= $users; ?></h3>
                                <p>Jumlah Akun User</p>
                                <br>
                            </div>
                            <div class="icon">
                                <i class="fa fa-users"></i>
                            </div>
                            <?php if (userLogin()->hak_akses == 'Admin') : ?>
                                <a href="<?= site_url('user'); ?>" class="small-box-footer">Detail <i class="fa fa-arrow-circle-right"></i></a>
                            <?php else : ?>
                                <div class="small-box-footer"> - </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-xs-12">
                        <!-- small box -->
                        <div class="small-box bg-blue-gradient">
                            <div class="inner">
                                <h3><?= $tot_surat; ?></h3>
                                <p>Jumlah Surat</p>
                                <br>
                            </div>
                            <div class="icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="small-box-footer"> - </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-xs-12">
                        <!-- small box -->
                        <div class="small-box bg-green-active">
                            <div class="inner">
                                <h3><?= $surat_up; ?></h3>
                                <p>File Surat Terupload</p>
                                <br>
                            </div>
                            <div class="icon">
                                <i class="fa fa-file-pdf-o"></i>
                            </div>
                            <div class="small-box-footer"> - </div>
                        </div>
                    </div>

                </div>
                <div class="box-body">
                    <div class="col-lg-4 col-xs-12">
                        <!-- BAR CHART -->
                        <div class="box box-danger">
                            <div class="box-header with-border">
                                <h3 class="box-title">Senior Manager IT</h3>
                            </div>
                            <div class="box-body">
                                <div class="chart">
                                    <canvas id="barChartSMIT" style="height:230px"></canvas>
                                </div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->

                    </div>
                    <div class="col-lg-4 col-xs-12">
                        <!-- BAR CHART -->
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Manager IT Plan., Rel., Gov. & Security</h3>
                            </div>
                            <div class="box-body">
                                <div class="chart">
                                    <canvas id="barChartITPRGS" style="height:230px"></canvas>
                                </div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->

                    </div>
                    <div class="col-lg-4 col-xs-12">
                        <!-- BAR CHART -->
                        <div class="box box-success">
                            <div class="box-header with-border">
                                <h3 class="box-title">Manager IT Bussines Solutions</h3>
                            </div>
                            <div class="box-body">
                                <div class="chart">
                                    <canvas id="barChartITBusol" style="height:230px"></canvas>
                                </div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<script>
    $(function() {
        var areaChartDataSMIT = {
            labels: ['BA', 'NR', 'SP3', 'SPK', 'WO', 'PC', 'PKS', 'FPSTI'],
            datasets: [{
                    label: 'Tersimpan',
                    fillColor: 'rgba(210, 214, 222, 1)',
                    strokeColor: 'rgba(210, 214, 222, 1)',
                    pointColor: 'rgba(210, 214, 222, 1)',
                    pointStrokeColor: '#c1c7d1',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(220,220,220,1)',
                    data: <?= json_encode($smp_smit); ?>
                },
                {
                    label: 'Terupload',
                    fillColor: 'rgba(60,141,188,0.9)',
                    strokeColor: 'rgba(60,141,188,0.8)',
                    pointColor: '#3b8bba',
                    pointStrokeColor: 'rgba(60,141,188,1)',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(60,141,188,1)',
                    data: <?= json_encode($upl_smit); ?>,
                },
            ]
        }
        var areaChartDataITPRGS = {
            labels: ['BA', 'NR', 'SP3', 'SPK', 'WO', 'PC', 'PKS', 'FPSTI'],
            datasets: [{
                    label: 'Tersimpan',
                    fillColor: 'rgba(210, 214, 222, 1)',
                    strokeColor: 'rgba(210, 214, 222, 1)',
                    pointColor: 'rgba(210, 214, 222, 1)',
                    pointStrokeColor: '#c1c7d1',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(220,220,220,1)',
                    data: <?= json_encode($smp_itprgs); ?>
                },
                {
                    label: 'Terupload',
                    fillColor: 'rgba(60,141,188,0.9)',
                    strokeColor: 'rgba(60,141,188,0.8)',
                    pointColor: '#3b8bba',
                    pointStrokeColor: 'rgba(60,141,188,1)',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(60,141,188,1)',
                    data: <?= json_encode($upl_itprgs); ?>
                },
            ]
        }
        var areaChartDataITBusol = {
            labels: ['BA', 'NR', 'SP3', 'SPK', 'WO', 'PC', 'PKS', 'FPSTI'],
            datasets: [{
                    label: 'Tersimpan',
                    fillColor: 'rgba(210, 214, 222, 1)',
                    strokeColor: 'rgba(210, 214, 222, 1)',
                    pointColor: 'rgba(210, 214, 222, 1)',
                    pointStrokeColor: '#c1c7d1',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(220,220,220,1)',
                    data: <?= json_encode($smp_itbusol); ?>
                },
                {
                    label: 'Terupload',
                    fillColor: 'rgba(60,141,188,0.9)',
                    strokeColor: 'rgba(60,141,188,0.8)',
                    pointColor: '#3b8bba',
                    pointStrokeColor: 'rgba(60,141,188,1)',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(60,141,188,1)',
                    data: <?= json_encode($upl_itbusol); ?>
                },
            ]
        }
        var barChartCanvas = $('#barChartSMIT').get(0).getContext('2d')
        var barChart = new Chart(barChartCanvas)
        var barChartData = areaChartDataSMIT
        barChartData.datasets[1].fillColor = '#f56954'
        barChartData.datasets[1].strokeColor = '#f56954'
        barChartData.datasets[1].pointColor = '#f56954'
        var barChartOptions = {
            //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
            scaleBeginAtZero: true,
            //Boolean - Whether grid lines are shown across the chart
            scaleShowGridLines: true,
            //String - Colour of the grid lines
            scaleGridLineColor: 'rgba(0,0,0,.05)',
            //Number - Width of the grid lines
            scaleGridLineWidth: 1,
            //Boolean - Whether to show horizontal lines (except X axis)
            scaleShowHorizontalLines: true,
            //Boolean - Whether to show vertical lines (except Y axis)
            scaleShowVerticalLines: true,
            //Boolean - If there is a stroke on each bar
            barShowStroke: true,
            //Number - Pixel width of the bar stroke
            barStrokeWidth: 2,
            //Number - Spacing between each of the X value sets
            barValueSpacing: 5,
            //Number - Spacing between data sets within X values
            barDatasetSpacing: 1,
            //String - A legend template
            legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
            //Boolean - whether to make the chart responsive
            responsive: true,
            maintainAspectRatio: true,
            legend: {
                display: true,
                position: 'bottom',
                labels: {
                    fontColor: "#000080",
                }
            },
        }
        barChartOptions.datasetFill = false
        barChart.Bar(barChartData, barChartOptions)

        // IT PRGS
        var barChartCanvas = $('#barChartITPRGS').get(0).getContext('2d')
        var barChart = new Chart(barChartCanvas)
        var barChartData = areaChartDataITPRGS
        var barChartOptions = {
            //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
            scaleBeginAtZero: true,
            //Boolean - Whether grid lines are shown across the chart
            scaleShowGridLines: true,
            //String - Colour of the grid lines
            scaleGridLineColor: 'rgba(0,0,0,.05)',
            //Number - Width of the grid lines
            scaleGridLineWidth: 1,
            //Boolean - Whether to show horizontal lines (except X axis)
            scaleShowHorizontalLines: true,
            //Boolean - Whether to show vertical lines (except Y axis)
            scaleShowVerticalLines: true,
            //Boolean - If there is a stroke on each bar
            barShowStroke: true,
            //Number - Pixel width of the bar stroke
            barStrokeWidth: 2,
            //Number - Spacing between each of the X value sets
            barValueSpacing: 5,
            //Number - Spacing between data sets within X values
            barDatasetSpacing: 1,
            //String - A legend template
            legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
            //Boolean - whether to make the chart responsive
            responsive: true,
            maintainAspectRatio: true
        }
        barChartOptions.datasetFill = false
        barChart.Bar(barChartData, barChartOptions)

        // IT Busol
        var barChartCanvas = $('#barChartITBusol').get(0).getContext('2d')
        var barChart = new Chart(barChartCanvas)
        var barChartData = areaChartDataITBusol
        barChartData.datasets[1].fillColor = '#00a65a'
        barChartData.datasets[1].strokeColor = '#00a65a'
        barChartData.datasets[1].pointColor = '#00a65a'
        var barChartOptions = {
            //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
            scaleBeginAtZero: true,
            //Boolean - Whether grid lines are shown across the chart
            scaleShowGridLines: true,
            //String - Colour of the grid lines
            scaleGridLineColor: 'rgba(0,0,0,.05)',
            //Number - Width of the grid lines
            scaleGridLineWidth: 1,
            //Boolean - Whether to show horizontal lines (except X axis)
            scaleShowHorizontalLines: true,
            //Boolean - Whether to show vertical lines (except Y axis)
            scaleShowVerticalLines: true,
            //Boolean - If there is a stroke on each bar
            barShowStroke: true,
            //Number - Pixel width of the bar stroke
            barStrokeWidth: 2,
            //Number - Spacing between each of the X value sets
            barValueSpacing: 5,
            //Number - Spacing between data sets within X values
            barDatasetSpacing: 1,
            //String - A legend template
            legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
            //Boolean - whether to make the chart responsive
            responsive: true,
            maintainAspectRatio: true
        }
        barChartOptions.datasetFill = false
        barChart.Bar(barChartData, barChartOptions)
    })
</script>