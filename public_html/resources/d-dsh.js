$(document).ready(function () {
    setTimeout(
        function () {
            $.ajax({
                url: '/dashboard/desa/api/chart1',
                success: function (response) {
                    (async function () {
                        $("#chart2").parent().removeClass('placeholder');
                        $("#chart2").parent().siblings().removeClass('placeholder');
                        new Chart(
                            document.getElementById('chart2'), {
                            type: 'pie',
                            data: {
                                labels: response.data.map(row => row.nama),
                                datasets: [{
                                    label: 'Total pengajuan',
                                    data: response.data.map(row => row.pengajuan_count),
                                    backgroundColor: response.data.map(row => row.bg),
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    subtitle: {
                                        display: true,
                                        position: 'bottom',
                                        text: 'Total rekomendasi: ' + response.total,
                                        padding: {
                                            top: 10
                                        }
                                    }
                                }
                            }
                        }
                        );
                    })();
                },
                error: function (error) {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
            });
        }, 500);
    setTimeout(
        function () {
            $.ajax({
                url: '/dashboard/desa/api/chart2',
                success: function (response) {
                    (async function () {
                        $("#chart3").parent().removeClass('placeholder');
                        $("#chart3").parent().siblings().removeClass('placeholder');

                        new Chart(
                            document.getElementById('chart3'), {
                            type: 'pie',
                            data: {
                                labels: response.data.map(row => row.nama),
                                datasets: [{
                                    label: 'Total pengajuan',
                                    data: response.data.map(row => row.total),
                                    backgroundColor: response.data.map(row => row.bg),
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    subtitle: {
                                        display: true,
                                        position: 'bottom',
                                        text: 'Total pencairan: ' + easyWang(response.total),
                                        padding: {
                                            top: 10
                                        }
                                    }
                                }
                            }
                        }
                        );
                    })();
                },
                error: function (error) {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
            });
        }, 1000);
    setTimeout(
        function () {
            $.ajax({
                url: '/dashboard/desa/api/chart3',
                success: function (response) {
                    let dataset = [];
                    let obj = {};
                    dataset.push({
                        label: 'Total',
                        data: response.year.map(row => row.angka),
                        borderColor: '#999999',
                        backgroundColor: '#999999',
                        pointStyle: 'circle',
                        pointRadius: 6,
                        pointHoverRadius: 10,
                        pointBackgroundColor: '#999',
                        pointBorderWidth: 2,
                    });

                    $.each(response.data, function (key, value) {
                        obj = {
                            label: value.label,
                            data: value.data,
                            borderColor: value.bg,
                            backgroundColor: value.bg,
                            pointStyle: 'circle',
                            pointRadius: 6,
                            pointHoverRadius: 10,
                            pointBackgroundColor: value.bg,
                            pointBorderWidth: 2,
                        }
                        dataset.push(obj);
                    });

                    // console.log(dataset);
                    (async function () {
                        $("#chart").parent().removeClass('placeholder');
                        $("#chart").parent().siblings().removeClass('placeholder');

                        new Chart(
                            document.getElementById('chart'), {
                            type: 'line',
                            data: {
                                labels: response.year.map(row => row.bulan),
                                datasets: dataset
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        labels: {
                                            // filter: (l) => (l.text !== 'Total Pencairan')
                                        }
                                    }
                                }
                            }
                        }
                        );
                    })();
                },
                error: function (error) {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
            });
        }, 1500);
    setTimeout(
        function () {
            $.ajax({
                url: '/dashboard/desa/api/chart4',
                success: function (response) {
                    let bulan = response.bulan;
                    let dat = response.data;
                    let dataset = [];
                    let obj = {};
                    $.each(dat, function (key, value) {
                        obj = {
                            label: value.label,
                            data: value.data,
                            backgroundColor: value.bg,
                        }
                        dataset.push(obj);
                    });

                    (async function () {
                        $("#chart4").parent().removeClass('placeholder');
                        $("#chart4").parent().siblings().removeClass('placeholder');

                        new Chart(
                            document.getElementById('chart4'), {
                            type: 'bar',
                            data: {
                                labels: bulan,
                                datasets: dataset
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        // display: false
                                    }
                                }
                            }
                        }
                        );
                    })();
                },
                error: function (error) {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
            });
        }, 2000);









});
