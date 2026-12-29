<?php
/* View: index
 * Action: Show inital options
 * Return: HTML return
 * Comment: Show the access to principal functions (Here you can add charts, info or other function)
 */

$html_incomes = '';
$html_metric = '';

if ($this->_table == "stocks") {
    $html_metric .= '<div class="col-lg-12">';
    $html_metric .= '       <div class="panel panel-primary">';
    $html_metric .= '        <div class="panel-heading">';
    $html_metric .= '           <h5 class="panel-title"><i class="fa fa-bar-chart" aria-hidden="true"></i> Ventas</h5>';
    $html_metric .= '        </div>';
    $html_metric .= '        <div class="panel-body">';
    $html_metric .= '            <canvas id="lineChart" width="100%" height="30"></canvas>';
    $html_metric .= '        </div>';
    $html_metric .= '    </div>';
    $html_metric .= '</div>';


    $monts = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12);

    // $this->_f->getMonth($number);

    foreach ($monts as $monts_number) {

        ${"html_income_" . $monts_number} = '';

        ${"html_income_" . $monts_number} .= '<div class="col-lg-3">';
        ${"html_income_" . $monts_number} .= '    <div class="ibox card">';
        ${"html_income_" . $monts_number} .= '        <div class="ibox-title">';
        ${"html_income_" . $monts_number} .= '            <span class="label label-success float-right">' . $this->_f->getMonth($monts_number) . '</span>';
        // ${"html_income_" . $monts_number} .= '            <p>&nbsp;Ventas</p>';
        ${"html_income_" . $monts_number} .= '        </div>';
        ${"html_income_" . $monts_number} .= '        <div class="ibox-content">';
        ${"html_income_" . $monts_number} .= '            <h2 class="no-margins" id="valor-sales-' . $monts_number . '"></h2>';
        // ${"html_income_" . $monts_number} .= '            <div class="stat-percent font-bold text-success">98% <i class="fa fa-bolt"></i></div>';
        ${"html_income_" . $monts_number} .= '            <small>Total ventas</small>';
        ${"html_income_" . $monts_number} .= '        </div>';
        ${"html_income_" . $monts_number} .= '    </div>';
        ${"html_income_" . $monts_number} .= '</div>';

        $html_incomes .= ${"html_income_" . $monts_number};
    }
}
$html_main = '<div class="row">
    <div class="col-lg-12">
        <div class="ibox">
            <div class="ibox-title">
                <h5>' . $this->_m->getMessageEntites('view_dashboard', 'dashboard') . ' <small>' . $this->_m->getMessageEntites('view_dashboard', 'section') . '</small></h5>
            </div>
            <div class="ibox-content">
                <div class="row">

                ' . $html_incomes . '
                ' . $html_metric . '
                
                    <div class="col-lg-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h5 class="panel-title">' . $this->_m->getMessageEntites('view_dashboard', 'content_list') . '</h5>
                            </div>
                            <div class="panel-body">
                                <p>' . $this->_m->getMessageEntites('view_dashboard', 'content_list_detail') . '</p>
                            </div>
                            <div class="panel-footer" style="text-align: right">
                                <a href="' . $urlListedEntities . '" class="btn btn-primary btn-xs">' . $this->_m->getMessageEntites('view_dashboard', 'content_list_button') . '</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h5 class="panel-title">' . $this->_m->getMessageEntites('view_dashboard', 'create_content') . '</h5>
                            </div>
                            <div class="panel-body">
                                <p>' . $this->_m->getMessageEntites('view_dashboard', 'create_content_detail') . '</p>
                            </div>
                            <div class="panel-footer" style="text-align: right">
                                <a href="' . $urlCreateEntities . '" class="btn btn-primary btn-xs">' . $this->_m->getMessageEntites('view_dashboard', 'create_content_button') . '</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h5 class="panel-title">' . $this->_m->getMessageEntites('view_dashboard', 'search_contents') . '</h5>
                            </div>
                            <div class="panel-body">
                                <p>' . $this->_m->getMessageEntites('view_dashboard', 'search_contents_detail') . '</p>
                            </div>
                            <div class="panel-footer" style="text-align: right">
                                <a href="' . $urlSearchEntities . '" class="btn btn-primary btn-xs">' . $this->_m->getMessageEntites('view_dashboard', 'search_contents_button') . '</a>
                            </div>
                        </div>
                    </div>
                    ';
if ($this->_data_admin['moderator'] == 1) {
    $html_main .= '<div class="col-lg-4">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h5 class="panel-title">' . $this->_m->getMessageEntites('view_dashboard', 'list_of_api_methods') . '</h5>
                            </div>
                            <div class="panel-body">
                                <p>
                                    <ul>
                                        <li><a href="' . $url_api_list . '" target="_blank">List <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_paginated_list . '" target="_blank">Paginated list <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_detail . '" target="_blank">Detail <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_search . '" target="_blank">Search <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_insert . '" target="_blank">Insert <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_update . '" target="_blank">Update <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_duplicate . '" target="_blank">Duplicate <i class="fa fa-external-link-square"></i></a></li>
                                        <li><a href="' . $url_api_delete . '" target="_blank">Delete <i class="fa fa-external-link-square"></i></a></li>
                                    </ul>
                                </p>
                            </div>
                        </div>
                    </div>';
}
$html_main .= '
                </div>
            </div>
        </div>
    </div>
</div>';

if ($this->_table == "stocks") {
    //  STATS
    $files_1 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-01-01' AND '2023-01-31') AND id_stock_movement_type='2' AND status=1");
    $files_2 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-02-01' AND '2023-02-28') AND id_stock_movement_type='2' AND status=1");
    $files_3 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-03-01' AND '2023-03-31') AND id_stock_movement_type='2' AND status=1");
    $files_4 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-04-01' AND '2023-04-30') AND id_stock_movement_type='2' AND status=1");
    $files_5 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-05-01' AND '2023-05-31') AND id_stock_movement_type='2' AND status=1");
    $files_6 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-06-01' AND '2023-06-30') AND id_stock_movement_type='2' AND status=1");
    $files_7 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-07-01' AND '2023-07-31') AND id_stock_movement_type='2' AND status=1");
    $files_8 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-08-01' AND '2023-08-31') AND id_stock_movement_type='2' AND status=1");
    $files_9 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-09-01' AND '2023-09-30') AND id_stock_movement_type='2' AND status=1");
    $files_10 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-10-01' AND '2023-10-31') AND id_stock_movement_type='2' AND status=1");
    $files_11 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-11-01' AND '2023-11-30') AND id_stock_movement_type='2' AND status=1");
    $files_12 = $this->_model->getInjection("SELECT count(id_stock_movement) as total FROM " . $this->_prefix . "stocks_movements WHERE (load_date BETWEEN '2023-12-01' AND '2023-12-31') AND id_stock_movement_type='2' AND status=1");

    $files_1 = !empty($files_1) ? $files_1[0]->total : '0';
    $files_2 = !empty($files_2) ? $files_2[0]->total : '0';
    $files_3 = !empty($files_3) ? $files_3[0]->total : '0';
    $files_4 = !empty($files_4) ? $files_4[0]->total : '0';
    $files_5 = !empty($files_5) ? $files_5[0]->total : '0';
    $files_6 = !empty($files_6) ? $files_6[0]->total : '0';
    $files_7 = !empty($files_7) ? $files_7[0]->total : '0';
    $files_8 = !empty($files_8) ? $files_8[0]->total : '0';
    $files_9 = !empty($files_9) ? $files_9[0]->total : '0';
    $files_10 = !empty($files_10) ? $files_10[0]->total : '0';
    $files_11 = !empty($files_11) ? $files_11[0]->total : '0';
    $files_12 = !empty($files_12) ? $files_12[0]->total : '0';

    $collector = '
    $(function () {

        var lineData = {
            labels: ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"],
            datasets: [
                {
                    label: "Mes",
                    backgroundColor: "rgba(80, 128, 255,0.5)",
                    borderColor: "rgba(80, 128, 255,0.7)",
                    pointBackgroundColor: "rgba(80, 128, 255,1)",
                    pointBorderColor: "#fff",
                    data: [' . $files_1 . ',' . $files_2 . ',' . $files_3 . ',' . $files_4 . ',' . $files_5 . ',' . $files_6 . ',' . $files_7 . ',' . $files_8 . ',' . $files_9 . ',' . $files_10 . ',' . $files_11 . ',' . $files_11 . ']
                }
            ]
        };

        var lineOptions = {
            responsive: true
        };

        var ctx = document.getElementById("lineChart").getContext("2d");
        new Chart(ctx, {type: "line", data: lineData, options:lineOptions});


    });';

    // ------------------------
    // Total Ingresos
    // Get product


    $months = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12);
    $months_end = array('', '31', '28', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31');

    // $this->_f->getMonth($number);

    foreach ($months as $months_number) {

        $products = $this->_model->getInjection('Select * FROM ' . $this->_prefix . 'products WHERE status=1');
        $data_products_encode = json_encode($products);
        $data_products_decode = json_decode($data_products_encode, true);
        $total_sales = 0;

        foreach ($data_products_decode as $key => $var) {

            if (strlen($months_number) == 1) {
                $month = '0' . $months_number;
            } else {
                $month = $months_number;
            }
            // Get movement for this product
            $query = "Select * FROM " . $this->_prefix . "stocks_movements WHERE id_product=" . $data_products_decode[$key]['id_product'] . " AND (load_date BETWEEN '2023-" . $month . "-01' AND '2023-" . $month . "-" . $months_end[$months_number] . "') AND status=1";
            // echo $query;
            // exit();
            $stocks_movements = $this->_model->getInjection($query);
            $data_movements_encode = json_encode($stocks_movements);
            $data_movements_decode = json_decode($data_movements_encode, true);

            if (is_array($data_movements_decode)) {
                foreach ($data_movements_decode as $k => $v) {

                    $type = '';

                    // Salida
                    if ($data_movements_decode[$k]['id_stock_movement_type'] == '2') {
                        $type = 'Salida';
                        $total_sales = $total_sales + $data_products_decode[$key]['price'];
                    }
                }
            }
        }

        $total_sales = $this->_f->new_format_price($total_sales . '.00');
        if ($total_sales == '.0,00') {
            $total_sales = '0,00';
        }
        $collector .= '$("#valor-sales-' . $months_number . '").html("Gs. ' . $total_sales . '");';
    }
}
# OUPUT Theme & Tepmplate
$common_header_tags = '
        <meta CHARSET="utf-8" />
        <meta HTTP-EQUIV="X-UA-Compatible" CONTENT="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <title>' . TEMPLATE_NAME_TITLE . '</title>
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta name="author" content="David Gustavo Fernandez - fernandezdg@gmail.com" />
        <meta http-equiv="Pragma" content="no-cache" />
        <meta name="language" content="Spanish" />
        <meta http-equiv="content-language" content="es" />
        <meta http-equiv="expires" content="1" />
        <meta content="index,follow" name="robots" />
        
        <!-- Apple -->
        <meta name="apple-mobile-web-app-status-bar-style" content="black"/>
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-touch-fullscreen" content="yes">

        <!-- Favicon -->
        <link rel="shortcut icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon.ico" />
        <link rel="apple-touch-icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon.ico" />

        <!-- Icon -->
        <link rel="apple-touch-icon" sizes="57x57" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-57x57.png" />
        <link rel="apple-touch-icon" sizes="60x60" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-60x60.png" />
        <link rel="apple-touch-icon" sizes="72x72" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-72x72.png" />
        <link rel="apple-touch-icon" sizes="76x76" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-76x76.png" />
        <link rel="apple-touch-icon" sizes="114x114" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-114x114.png" />
        <link rel="apple-touch-icon" sizes="120x120" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-120x120.png" />
        <link rel="apple-touch-icon" sizes="144x144" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-144x144.png" />
        <link rel="apple-touch-icon" sizes="152x152" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-152x152.png" />
        <link rel="apple-touch-icon" sizes="180x180" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-180x180.png" />
        <link rel="fluid-icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-180x180.png" title="Vision QT" />
        <link rel="icon" type="image/png" sizes="16x16" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-16x16.png" />
        <link rel="icon" type="image/png" sizes="32x32" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-32x32.png" />
        <link rel="icon" type="image/png" sizes="96x96" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-96x96.png" />
        <link rel="icon" type="image/png" sizes="192x192"  href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/android-icon-192x192.png" />
        <link rel="manifest" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/manifest.json" />
        <meta name="msapplication-TileColor" CONTENT="#ffffff" />
        <meta name="msapplication-TileImage" CONTENT="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/ms-icon-144x144.png" />
        <meta name="theme-color" CONTENT="#ffffff" />

        <!-- Bootstrap Core CSS -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/bootstrap/css/bootstrap.css" />
        <!-- MetisMenu CSS -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/metisMenu/metisMenu.min.css" />
        <!-- Custom CSS -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/sb-admin-2.css" />
        <!-- Custom Fonts -->
        <link REL="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/font-awesome/css/font-awesome.min.css" />
        <!--[if lt IE 9]>
            <script src="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/3.7.0/html5shiv.js"></script>
            <script src="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- Calendar -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.min.css">
        <!-- Steps -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/custom.css">
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/steps.css">
';

# Instance template
$temp = new Templates();

# Skin
$temp->setSkinPath(FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/');

# Files
$temp->setTemplate('_Index.xml');

# Instance DOMDocument, DOMXPath
$temp->setIni();

# Content  ($path, $index, $data)
# Menu
$temp->setData('/html/body/div/nav/div/ul', 0, $html_menu);
# Main Wellcome
$temp->setData('/html/body/div/div/div/div/h2', 0, $admin_wellcome);
# Data Profile
$temp->setData('/html/body/div/div/div/div/ul', 0, $html_profile);
# Main Breadcrumbs
$temp->setData('/html/body/div/div/div/div/ol', 0, $html_breadcrumbs);
# Main data
$temp->setData('/html/body/div/div/div', 1, $html_main);
# Footer
$temp->setData('/html/body/div/div/div/div/div/footer', 0, $html_footer);

# Set common metatags & files
$temp->setChangeAttribute('/html', array('xml:lang', 'LANG'), array('xml:lang' => 'es', 'LANG' => 'es'));
$temp->setData('/html/head', 0, $common_header_tags);

# Set Js
# jQuery
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/jquery/jquery.min.js'));
# Bootstrap Core JavaScript
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/bootstrap/js/bootstrap.min.js'));
# slimScroll
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/slimscroll-1.3.6/jquery.slimscroll.js'));
# Metis Menu Plugin JavaScript
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/metisMenu/metisMenu.min.js'));
# Custom Theme JavaScript
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/sb-admin-2.js'));
# Sparkline
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/sparkline/jquery.sparkline.js'));
# ChartJs
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/chartjs/Chart.min.js'));
# Steps
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/steps/jquery.steps.min.js'));
# Validate
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/steps/jquery.validate.min.js'));
# Calendar
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.full.js'));

if ($this->_action != 'preview' && $this->_action != 'cargar') {
    # Scripts
    $temp->addChild("body", 0, "script", $collector);
}

echo $temp->getTemplate();
