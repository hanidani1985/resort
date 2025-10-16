// Chart Data
var lineChartData = [
    {
        label: '2021.08',
        data: [[1,60], [2,30], [3,50], [4,100], [5,10], [6,90], [7,85]],
        color: '#fff'
    },
];

// Chart Options
var lineChartOptions = {
    series: {
        lines: {
            show: true,
            barWidth: 0.05,
            fill: 0
        }
    },
    shadowSize: 0.1,
    grid : {
        borderWidth: 1,
        borderColor: 'rgba(255,255,255,0.1)',
        show : true,
        hoverable : true,
        clickable : true
    },
    yaxis: {
        tickColor: 'rgba(255,255,255,0.1)',
        tickDecimals: 0,
        font: {
            lineHeight: 13,
            style: 'normal',
            color: 'rgba(255,255,255,0.75)',
            size: 11
        },
        shadowSize: 0
    },

    xaxis: {
        tickColor: 'rgba(255,255,255,0.1)',
        tickDecimals: 0,
        font: {
            lineHeight: 13,
            style: 'normal',
            color: 'rgba(255,255,255,0.75)',
            size: 11
        },
        shadowSize: 0
    },
    legend:{
        container: '.flot-chart-legends--line',
        backgroundOpacity: 0.5,
        noColumns: 0,
        lineWidth: 0,
        labelBoxBorderColor: 'rgba(255,255,255,0)'
    }
};

// Create chart
if ($('.flot-line-1')[0]) {
    $.plot($('.flot-line-1'), lineChartData, lineChartOptions);
}
if ($('.flot-line-2')[0]) {
    $.plot($('.flot-line-2'), lineChartData, lineChartOptions);
}